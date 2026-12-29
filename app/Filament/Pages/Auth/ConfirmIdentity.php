<?php

declare(strict_types=1);

namespace Modules\User\Filament\Pages\Auth;

use Filament\Actions\Action;
use Filament\Facades\Filament;
use Filament\Forms\Components\OneTimeCodeInput;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Livewire\Features\SupportRedirects\Redirector;
use Modules\User\Actions\Auth\ConfirmCurrentPasswordAction;
use Modules\User\Actions\Auth\ConfirmSecondFactorCodeAction;
use Modules\User\Actions\Auth\RecordIdentityConfirmationAction;
use Modules\Xot\Filament\Pages\XotBasePage;

/**
 * Conferma dell'identita' prima di esportazioni e cambi di ruolo (discussione 605): la password, oppure il codice del
 * secondo fattore per chi non ha una password (SPID, CIE, accesso unico). Chi non ha ne' l'una ne' l'altro puo' solo
 * uscire e rientrare: un accesso nuovo vale come conferma.
 *
 * @property Schema $form
 */
class ConfirmIdentity extends XotBasePage
{
    /** @var array<string, mixed> */
    public array $data = [];

    protected string $view = 'user::filament.auth.pages.confirm-identity';

    protected static bool $shouldRegisterNavigation = false;

    public static function getNavigationLabel(): string
    {
        return (string) __('user::confirm_identity.title');
    }

    public function getTitle(): string|Htmlable
    {
        return (string) __('user::confirm_identity.title');
    }

    public function getSubheading(): string|Htmlable|null
    {
        return (string) __('user::confirm_identity.description.'.$this->method());
    }

    public function mount(): void
    {
        $this->form->fill();
    }

    public function form(Schema $schema): Schema
    {
        $field = match ($this->method()) {
            'password' => TextInput::make('password')
                ->label((string) __('user::confirm_identity.fields.password.label'))
                ->password()
                ->revealable()
                ->autocomplete('current-password')
                ->autofocus()
                ->required(),
            // Non un campo numerico: un codice che inizia per 0 perderebbe lo zero.
            'code' => OneTimeCodeInput::make('code')
                ->label((string) __('user::confirm_identity.fields.code.label'))
                ->required(),
            default => null,
        };

        return $schema->components(array_filter([$field]))->statePath('data');
    }

    public function confirm(): Redirector|RedirectResponse|null
    {
        $user = $this->user();
        $method = $this->method();
        if ($method === 'none') {
            return null;
        }
        $state = $this->form->getState();
        $secret = is_scalar($state[$method] ?? null) ? (string) $state[$method] : '';
        if ($method === 'password') {
            app(ConfirmCurrentPasswordAction::class)->execute($user, $secret, 'data.password');
        } else {
            app(ConfirmSecondFactorCodeAction::class)->execute($user, $secret, 'data.code');
        }
        app(RecordIdentityConfirmationAction::class)->execute($user);

        return redirect()->intended(Filament::getUrl());
    }

    /** @return array<Action> */
    public function getFormActions(): array
    {
        return [
            Action::make('confirm')
                ->label((string) __('user::confirm_identity.actions.confirm'))
                ->submit('confirm'),
        ];
    }

    /** Per tutti: anche chi ha dimenticato la password o perso il telefono puo' confermare rientrando. */
    public function logoutUrl(): string
    {
        return Filament::getLogoutUrl();
    }

    public function canConfirmHere(): bool
    {
        return $this->method() !== 'none';
    }

    /** @return 'password'|'code'|'none' */
    private function method(): string
    {
        $user = $this->user();
        if (filled($user->getAuthPassword())) {
            return 'password';
        }

        return ConfirmSecondFactorCodeAction::provider($user) === null ? 'none' : 'code';
    }

    private function user(): Authenticatable
    {
        $user = Auth::user();
        abort_if($user === null, 403);

        return $user;
    }
}
