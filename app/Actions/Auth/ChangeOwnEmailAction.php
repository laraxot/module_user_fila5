<?php

declare(strict_types=1);

namespace Modules\User\Actions\Auth;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Modules\User\Enums\AuthThrottleScope;
use Modules\Xot\Actions\Cast\SafeStringCastAction;
use Modules\Xot\Contracts\UserContract;
use Spatie\QueueableAction\QueueableAction;
use Throwable;

/**
 * Corregge l'indirizzo email dell'utente in sessione e manda la mail di verifica al nuovo (#1310).
 *
 * L'ordine dei controlli e' la garanzia: prima la password, perche' chi cambia l'indirizzo puo' poi reimpostarla; poi il
 * freno, che conta anche i tentativi su indirizzi gia' presi; solo alla fine «gia' in uso», che direbbe chi ha un account.
 *
 * Il freno conta l'utente, non l'indirizzo scritto: contando quello, chiunque scrivesse l'indirizzo di un altro gli
 * bloccava per dieci minuti il reinvio del link.
 */
final class ChangeOwnEmailAction
{
    use QueueableAction;

    /**
     * @param  string  $emailField  campo su cui mostrare gli errori dell'indirizzo
     * @param  string  $passwordField  campo su cui mostrare gli errori della password attuale
     * @return bool falso se l'indirizzo e' cambiato ma la mail di verifica non e' partita
     *
     * @throws ValidationException
     */
    public function execute(UserContract&Model $user, string $email, string $password, string $emailField, string $passwordField, ?string $ip): bool
    {
        $email = Str::lower(trim($email));
        $this->validateEmail($emailField, $email, ['required', 'email', 'max:255']);
        if ($email === Str::lower((string) $user->email)) {
            throw ValidationException::withMessages([$emailField => __('user::auth_pages.verify.change_email.same_address')]);
        }

        app(ConfirmCurrentPasswordAction::class)->execute($user, $password, $passwordField);

        $secondsToWait = app(ConsumeAuthSubmissionSlotAction::class)->execute(AuthThrottleScope::ChangeEmail, SafeStringCastAction::cast($user->getKey()), $ip);
        if ($secondsToWait > 0) {
            throw ValidationException::withMessages([
                $emailField => __('user::throttle.auth_form.retry.message', ['seconds' => $secondsToWait]),
            ]);
        }

        // La classe, non la tabella: gli utenti stanno su una connessione propria.
        $this->validateEmail($emailField, $email, [Rule::unique($user::class, 'email')->ignore($user->getKey())]);

        $this->saveUnverifiedEmail($user, $email, $emailField);

        // L'indirizzo e' gia' salvato: un errore qui farebbe credere che il cambio non sia riuscito.
        try {
            $user->sendEmailVerificationNotification();
        } catch (Throwable $exception) {
            report($exception);

            return false;
        }

        return true;
    }

    /**
     * Il modello in sessione puo' essere vecchio: se intanto il vecchio indirizzo e' stato verificato, `null` su `null` non
     * risulta una modifica, l'UPDATE scrive solo l'email e il nuovo indirizzo nasce verificato senza esserlo.
     *
     * @throws ValidationException
     */
    private function saveUnverifiedEmail(UserContract&Model $user, string $email, string $emailField): void
    {
        $wasVerified = $user->hasVerifiedEmail();

        $user->getConnection()->transaction(function () use ($user, $email, $emailField, $wasVerified): void {
            $current = $user->newModelQuery()->whereKey($user->getKey())->lockForUpdate()->firstOrFail();
            if (! $wasVerified && $current->getAttribute('email_verified_at') !== null) {
                throw ValidationException::withMessages([$emailField => __('user::auth_pages.verify.change_email.already_verified')]);
            }

            $current->forceFill(['email' => $email, 'email_verified_at' => null])->save();
            // Esplicito, perche' `save()` scrive solo le differenze e SQLite ignora `lockForUpdate()`.
            $user->newModelQuery()->whereKey($user->getKey())->update(['email' => $email, 'email_verified_at' => null]);
        });

        $user->refresh();
    }

    /**
     * @param  array<int, mixed>  $rules  regole Laravel: testi od oggetti
     *
     * @throws ValidationException
     */
    private function validateEmail(string $field, string $email, array $rules): void
    {
        Validator::make(Arr::undot([$field => $email]), [$field => $rules], [], [$field => 'email'])->validate();
    }
}
