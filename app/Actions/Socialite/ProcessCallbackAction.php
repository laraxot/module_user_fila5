<?php

declare(strict_types=1);

namespace Modules\User\Actions\Socialite;

use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Contracts\User as SocialiteUserContract;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
use Modules\User\Events\RegistrationNotEnabled;
use Modules\User\Events\UserNotAllowed;
use Modules\User\Models\SsoProvider;
use Modules\Xot\Contracts\UserContract;
use Modules\Xot\Datas\XotData;
use Spatie\QueueableAction\QueueableAction;

use function Safe\preg_replace;

/**
 * @see docs/contracts/process-callback-action.md
 *
 * @contract docs/contracts/process-callback-action.md
 */
final class ProcessCallbackAction
{
    use QueueableAction;

    public function execute(string $lang, string $provider): RedirectResponse
    {
        $entryLang = session()->pull(ProcessCallbackSession::KEY);
        $supported = LaravelLocalization::getSupportedLanguagesKeys();
        app()->setLocale(is_string($entryLang) && in_array($entryLang, $supported, true) ? $entryLang : $lang);

        app(ValidateProviderAction::class)->execute($provider);
        $oauthUser = app(RetrieveOauthUserAction::class)->execute($provider);
        if ($oauthUser === null || ! $this->hasUsableProviderId($oauthUser) || ! $this->hasUsableEmail($oauthUser)) {
            // Nessun utente, nessuna email, o email che il provider dichiara
            // NON verificata: stesso esito generico, senza dire quale dei tre
            // (niente enumerazione, niente dati dell'IdP in pagina, #122).
            return app(RedirectToLoginAction::class)->execute('auth.login-failed');
        }
        if (! app(IsUserAllowedAction::class)->execute($oauthUser, $provider)) {
            UserNotAllowed::dispatch($oauthUser);

            return app(RedirectToLoginAction::class)->execute('auth.user-not-allowed');
        }

        $socialiteUser = app(RetrieveSocialiteUserAction::class)->execute($provider, $oauthUser);
        if ($socialiteUser) {
            return app(LoginUserAction::class)->execute(
                $socialiteUser,
                app(IsMfaSatisfiedByIdpAction::class)->execute($provider, $oauthUser),
            );
        }
        if (! app(IsRegistrationEnabledAction::class)->execute()) {
            // Decisione D1 #122: a registrazione chiusa resta l'aggancio
            // stretto per email verificata (claim vero, allowlist del
            // gestore, un solo account locale, audit + notifica). Se una
            // condizione manca, stesso rifiuto di sempre, nessun account
            // nuovo nasce da qui.
            $linked = app(LinkVerifiedEmailWhenRegistrationClosedAction::class)->execute($provider, $oauthUser);
            if ($linked !== null) {
                return app(LoginUserAction::class)->execute(
                    $linked,
                    app(IsMfaSatisfiedByIdpAction::class)->execute($provider, $oauthUser),
                );
            }
            RegistrationNotEnabled::dispatch($provider, $oauthUser);

            return app(RedirectToLoginAction::class)->execute('auth.registration-not-enabled');
        }

        $userClass = XotData::make()->getUserClass();
        // Stessa identita' a meno di maiuscole e spazi ai bordi: il cancello
        // li ripulisce gia', il lookup no, e ` Vittima@Example.COM ` creava
        // un secondo account invece di agganciare quello esistente (#122,
        // undicesimo giro). Solo qui, a registrazione abilitata: a
        // registrazione chiusa l'aggancio per email a registrazione chiusa segue la decisione D1 #122 sopra.
        $normalizedEmail = SsoProvider::normalizeEmail((string) $oauthUser->getEmail());
        // Quattordicesimo giro #122: anche il lato tabella va letto in
        // forma normalizzata. Un account locale legacy con NBSP/BOM ai
        // bordi dell'email non combaciava con LOWER(TRIM(email)) (TRIM
        // toglie solo spazi ASCII) e il ritorno SSO creava un secondo
        // account invece di agganciare quello esistente. E se due
        // account locali collidono nella forma normalizzata (pulito +
        // NBSP), first() agganciava il primo in silenzio: ambiguo =
        // stesso rifiuto generico, nessun aggancio e nessun terzo
        // account, come i provider duplicati dell'unione AH.
        $emailExpression = 'email';
        $bindings = [];
        foreach (["\t", "\n", "\r", "\u{00A0}", "\u{1680}", "\u{2000}", "\u{2001}", "\u{2002}", "\u{2003}", "\u{2004}", "\u{2005}", "\u{2006}", "\u{2007}", "\u{2008}", "\u{2009}", "\u{200A}", "\u{202F}", "\u{205F}", "\u{3000}", "\u{00AD}", "\u{061C}", "\u{200B}", "\u{200C}", "\u{200D}", "\u{200E}", "\u{200F}", "\u{202A}", "\u{202B}", "\u{202C}", "\u{202D}", "\u{202E}", "\u{2060}", "\u{2061}", "\u{2062}", "\u{2063}", "\u{2064}", "\u{2066}", "\u{2067}", "\u{2068}", "\u{2069}", "\u{206A}", "\u{206B}", "\u{206C}", "\u{206D}", "\u{206E}", "\u{206F}", "\u{FEFF}"] as $invisible) {
            $emailExpression = "REPLACE({$emailExpression}, ?, '')";
            $bindings[] = $invisible;
        }
        // Quindicesimo giro #122: anche il dominio salvato si legge in
        // forma canonica. Un account locale legacy con punto finale
        // FQDN (`utente@gestore.it.`) o dominio Unicode
        // (`utente@münchen.example`) non combaciava con l'email IdP
        // normalizzata e ne nasceva un secondo. I candidati si cercano
        // per parte locale (la SQL non sa rendere punycode) e decide il
        // confronto PHP su normalizeEmail() di entrambi i lati; la
        // collisione fra due account resta ambigua e rifiutata sopra.
        $localPart = substr($normalizedEmail, 0, (int) strpos($normalizedEmail, '@'));
        /** @var Collection<int, UserContract> $matches */
        $matches = $userClass::query()
            ->whereRaw(
                "LEFT(LOWER(TRIM({$emailExpression})), ?) = ?",
                [...$bindings, strlen($localPart) + 1, $localPart.'@'],
            )
            ->get()
            ->filter(static fn (UserContract $row): bool => SsoProvider::normalizeEmail(
                preg_replace('/[\p{Cf}\p{Z}\t\n\r]+/u', '', (string) $row->email),
            ) === $normalizedEmail)
            ->values();
        if ($matches->count() > 1) {
            return app(RedirectToLoginAction::class)->execute('auth.login-failed');
        }
        /** @var UserContract|null $user */
        $user = $matches->first();
        $socialiteUser = $user !== null
            ? app(RegisterSocialiteUserAction::class)->execute($provider, $oauthUser, $user)
            : app(RegisterOauthUserAction::class)->execute($provider, $oauthUser);
        $socialiteUserObj = $socialiteUser->user;
        if ($socialiteUserObj === null || ! $socialiteUserObj->canAccessSocialite()) {
            return app(RedirectToLoginAction::class)->execute('auth.user-not-allowed');
        }
        /** @var UserContract|null $authUser */
        $authUser = Auth::user();
        if ($authUser !== null && method_exists($authUser, 'canAccessSocialite') && ! $authUser->canAccessSocialite()) {
            return redirect()->route(Auth::check() ? 'filament.user.pages.dashboard' : 'filament.user.auth.login');
        }

        return app(LoginUserAction::class)->execute($socialiteUser);
    }

    /**
     * L'aggancio all'account locale avviene per email (INV-7 del contratto):
     * serve un'email presente e non dichiarata falsa dal provider. Il claim
     * `email_verified` assente non blocca (Entra ID di un tenant gestore puo'
     * non emetterlo: la fiducia e' nel tenant concordato, #84); un `false`
     * esplicito si', perche' altrimenti chi registra quell'email presso un
     * provider permissivo entra nell'account locale altrui.
     */
    /**
     * Un provider_id vuoto non e' un'identita': cercarlo aggancerebbe il
     * primo collegamento con id vuoto in tabella e farebbe login come
     * quell'utente (#122, quarto giro). `0` resta un id possibile.
     */
    private function hasUsableProviderId(SocialiteUserContract $oauthUser): bool
    {
        $id = $oauthUser->getId();

        // Solo NBSP/spazi Unicode: vuoto come l'id vuoto ASCII, non
        // un'identita' da cercare in tabella (#122, dodicesimo giro).
        return (is_string($id) || is_int($id)) && SsoProvider::trimUnicodeBorders((string) $id) !== '';
    }

    private function hasUsableEmail(SocialiteUserContract $oauthUser): bool
    {
        $email = $oauthUser->getEmail();
        if (! is_string($email) || SsoProvider::trimUnicodeBorders($email) === '') {
            return false;
        }

        if (method_exists($oauthUser, 'getRaw')) {
            $raw = $oauthUser->getRaw();
            if (is_array($raw)) {
                // `email_verified` OIDC e `xms_edov` Entra (dominio email
                // verificato dal tenant): un falso esplicito chiude in
                // qualunque serializzazione, anche stringa con maiuscole
                // o spazi (`FALSE`, ` False `) da un IdP che non emette
                // booleani JSON. Assente non blocca, come sopra.
                // Chiave nuda o con namespace (Auth0
                // `https://host/email_verified`), maiuscole incluse:
                // confronto sull'ultimo segmento, come i claim gruppi.
                // Valore falso anche in lista o `disabled` (quinto giro).
                if (self::rawDeclaresUnverifiedEmail($raw, 0)) {
                    return false;
                }
            }
        }

        return true;
    }

    /**
     * Claim di verifica non verificata nel raw, anche annidato
     * (`claims`/`userinfo`/`id_token`) o con chiave a punto
     * (`email.verified`): D56 (#122) quelle forme non chiudevano e
     * l'aggancio per email all'account locale restava aperto.
     * Profondita' limitata: il raw viene dall'IdP, non e' fidato.
     *
     * @param  array<array-key, mixed>  $raw
     */
    private static function rawDeclaresUnverifiedEmail(array $raw, int $depth): bool
    {
        // D75 (#122): scansione iterativa con budget di nodi, non
        // profondita' 5: un claim falso annidato oltre il quinto
        // livello o dentro un oggetto (`claims` stdClass da un IdP)
        // non chiudeva e l'aggancio per email restava aperto. Il raw
        // non e' fidato: tetto a 10000 nodi e profondita' 32.
        // D89 (#122): oltre budget o profondita' la scansione smetteva
        // di guardare e dichiarava verificato (fail-open): un raw con
        // diecimila nodi di riempimento prima del claim falso, o
        // annidato oltre il tetto, riapriva l'aggancio. Ora l'eccesso
        // chiude con lo stesso rifiuto generico; tetti configurabili
        // (`socialite.raw_claim_scan_max_nodes` / `_max_depth`) e
        // reversibili per un tenant legittimo con raw piu' grande.
        $maxNodes = config('socialite.raw_claim_scan_max_nodes', 10000);
        $maxNodes = is_int($maxNodes) && $maxNodes > 0 ? $maxNodes : 10000;
        $maxDepth = config('socialite.raw_claim_scan_max_depth', 32);
        $maxDepth = is_int($maxDepth) && $maxDepth > 0 ? $maxDepth : 32;
        $stack = [[$raw, $depth]];
        $nodes = 0;
        while ($stack !== []) {
            [$current, $currentDepth] = array_pop($stack);
            if ($currentDepth > $maxDepth) {
                return true;
            }
            foreach ($current as $key => $verified) {
                if (++$nodes > $maxNodes) {
                    return true;
                }
                if (is_string($key)) {
                    // Chiave nuda o con namespace (Auth0
                    // `https://host/email_verified`), maiuscole incluse.
                    // D75: separatori punto/trattino/due-punti/spazio/
                    // pipe/slash sono lo stesso claim.
                    // D89 (#122): anche camelCase (`isEmailVerified`,
                    // `verifiedEmail`), omoglifi e accenti combinanti
                    // sono lo stesso claim: confronto compatto senza
                    // separatori sulla forma ripiegata, ultimo segmento
                    // o suffisso dell'intera chiave con namespace.
                    $canonicalKey = self::foldClaimText(SsoProvider::canonicalConfigText($key));
                    $last = (string) substr(strrchr('/'.trim($canonicalKey, '/'), '/') ?: '', 1);
                    $compact = static fn (string $claim): string => preg_replace(
                        '/[^a-z0-9]+/', '', mb_strtolower($claim)
                    ) ?? '';
                    $claims = ['emailverified', 'verifiedemail', 'isemailverified', 'emailisverified', 'xmsedov'];
                    $compactLast = $compact($last);
                    $compactFull = $compact($canonicalKey);
                    $isClaim = in_array($compactLast, $claims, true);
                    if (! $isClaim) {
                        foreach ($claims as $claim) {
                            if (str_ends_with($compactFull, $claim)) {
                                $isClaim = true;
                                break;
                            }
                        }
                    }
                    if ($isClaim && self::claimDeclaresUnverified($verified)) {
                        return true;
                    }
                }
                if (is_array($verified)) {
                    $stack[] = [$verified, $currentDepth + 1];
                } elseif ($verified instanceof \Traversable) {
                    $stack[] = [iterator_to_array($verified), $currentDepth + 1];
                } elseif (is_object($verified)) {
                    $stack[] = [get_object_vars($verified), $currentDepth + 1];
                }
            }
        }

        return false;
    }

    /**
     * Testo claim in forma ripiegata (D89 #122): omoglifi
     * cirillici/greci, small caps e accenti combinanti sono la stessa
     * chiave per chi legge; NFKC non li ripiega.
     */
    private static function foldClaimText(string $value): string
    {
        $value = strtr($value, [
            "\u{0430}" => 'a', "\u{0435}" => 'e', "\u{043E}" => 'o', "\u{0440}" => 'p',
            "\u{0441}" => 'c', "\u{0443}" => 'y', "\u{0445}" => 'x', "\u{0456}" => 'i',
            "\u{03B1}" => 'a', "\u{03B5}" => 'e', "\u{03B9}" => 'i', "\u{03BA}" => 'k',
            "\u{03BF}" => 'o', "\u{03C1}" => 'p', "\u{03C4}" => 't', "\u{03C7}" => 'x',
            "\u{1D00}" => 'a', "\u{0299}" => 'b', "\u{1D04}" => 'c', "\u{1D05}" => 'd',
            "\u{1D07}" => 'e', "\u{0262}" => 'g', "\u{029C}" => 'h', "\u{026A}" => 'i',
            "\u{1D0A}" => 'j', "\u{1D0B}" => 'k', "\u{029F}" => 'l', "\u{1D0D}" => 'm',
            "\u{0274}" => 'n', "\u{1D0F}" => 'o', "\u{1D18}" => 'p', "\u{0280}" => 'r',
            "\u{1D1B}" => 't', "\u{1D1C}" => 'u', "\u{1D20}" => 'v', "\u{028F}" => 'y',
            "\u{1D22}" => 'z',
        ]);

        // NFKC compone l'accento sulla lettera: si decompone prima
        // di togliere i segni combinanti, o `e` accentata resta tale.
        if (class_exists(\Normalizer::class)) {
            $decomposed = \Normalizer::normalize($value, \Normalizer::FORM_D);
            $value = is_string($decomposed) ? $decomposed : $value;
        }

        return preg_replace('/\p{Mn}+/u', '', $value) ?? $value;
    }

    /** Un claim di verifica dichiara falso, in qualunque serializzazione. */
    private static function claimDeclaresUnverified(mixed $verified): bool
    {
        // D89 (#122): null esplicito non e' claim assente: il provider
        // ha dichiarato di non avere una verifica, e l'aggancio per
        // email resta chiuso finche' non la dichiara vera.
        if ($verified === null) {
            return true;
        }
        if ($verified instanceof \Traversable) {
            foreach ($verified as $item) {
                if (self::claimDeclaresUnverified($item)) {
                    return true;
                }
            }

            return false;
        }
        if (is_array($verified) || is_object($verified)) {
            if ($verified instanceof \Stringable) {
                $verified = (string) $verified;
            } else {
                foreach (is_object($verified) ? get_object_vars($verified) : $verified as $item) {
                    if (self::claimDeclaresUnverified($item)) {
                        return true;
                    }
                }

                return false;
            }
        }

        if ($verified === false || $verified === 0 || $verified === 0.0) {
            return true;
        }
        if (! is_string($verified)) {
            return false;
        }
        // D75 (#122): falso italiano, punteggiato (`false.`) o zero
        // con segno/esponente (`-0`, `0e0`) dichiara lo stesso falso.
        // D89 (#122): anche quotato o in parentesi (`"false"`,
        // `(false)`, `(0)`), zero con piu' o esponente non nullo
        // (`+0`, `0e5`) e separatori ripetuti (`non__verificata`).
        $lower = trim(
            mb_strtolower(self::foldClaimText(SsoProvider::canonicalConfigText($verified))),
            " \t\n\r.!;:\"'()[]{}<>"
        );
        if (preg_match('/\A[+-]?(?:0+(?:[.,]0*)?|[.,]0+)(?:e[+-]?\d+)?\z/', $lower) === 1) {
            return true;
        }
        $normalized = preg_replace('/[-_\/\s]+/', '_', $lower) ?? $lower;

        return in_array($normalized, [
            'false', 'falso', 'falsa', 'no', 'off', 'disabled', 'unverified',
            'not_verified', 'un_verified', 'non_verificata', 'non_verificato',
            'zero', 'null', 'none', 'nil', 'undefined', 'unknown', 'pending',
        ], true);
    }
}
