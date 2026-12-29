<?php

declare(strict_types=1);

namespace Modules\User\Actions\Auth;

use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Route;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
use Modules\Xot\Actions\Route\HasNamedRouteAction;
use Modules\Xot\Datas\XotData;
use Spatie\QueueableAction\QueueableAction;
use Webmozart\Assert\Assert;

/**
 * URL della pagina di accesso effettivamente servita.
 *
 * Con Folio montato la rotta named `login` esiste e l'indirizzo resta
 * `/{lang}/auth/login`. In PTVX Cms non c'è e Folio non è montato: quella
 * pagina risponde 404, mentre il login vivo è il pannello Filament. Vale anche dove Folio c'è ma il dominio non accende
 * il tema pubblico (`register_pub_theme`): lì la pagina del sito non ha il suo layout e darebbe errore 500.
 */
final class GetLoginUrlAction
{
    use QueueableAction;

    public function execute(): string
    {
        $locale = trim(app()->getLocale(), '/');
        if (! in_array($locale, LaravelLocalization::getSupportedLanguagesKeys(), true)) {
            $locale = Config::string('app.locale', 'it');
        }

        if ($this->isSiteLogin()) {
            $loginUrl = LaravelLocalization::localizeURL('/auth/login', $locale);
            Assert::string($loginUrl);

            return $loginUrl;
        }

        if (Route::has('filament.admin.auth.login')) {
            return route('filament.admin.auth.login');
        }

        return url('/admin/login');
    }

    /** Vero se si accede dalla pagina del sito, falso se dal pannello. */
    public function isSiteLogin(): bool
    {
        return XotData::make()->register_pub_theme && app(HasNamedRouteAction::class)->execute('login');
    }
}
