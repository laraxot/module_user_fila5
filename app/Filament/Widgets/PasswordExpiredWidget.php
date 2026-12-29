<?php

declare(strict_types=1);

namespace Modules\User\Filament\Widgets;

use Filament\Actions\Action;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;
use Modules\User\Actions\Auth\ChangeOwnPasswordAction;
use Modules\User\Actions\Auth\ConfirmCurrentPasswordAction;
use Modules\User\Datas\PasswordData;
use Modules\User\Http\Livewire\Concerns\RequiresMultiFactorChallenge;
use Modules\User\Http\Response\PasswordResetResponse;
use Modules\User\Rules\CheckOtpExpiredRule;
use Modules\Xot\Contracts\UserContract;
use Modules\Xot\Filament\Widgets\XotBaseSchemaWidget;

/**
 * Widget for handling expired password reset.
 *
 * @property Schema $form
 * @property string|null $current_password
 * @property string|null $password
 * @property string|null $passwordConfirmation
 * @property array<string, mixed>|null $data
 */
class PasswordExpiredWidget extends XotBaseSchemaWidget
{
    use RequiresMultiFactorChallenge;

    public ?string $current_password = '';

    public ?string $password = '';

    public ?string $passwordConfirmation = '';

    /** @var array<string, mixed>|null */
    public ?array $data = [];

    protected static bool $shouldRegisterNavigation = false;

    /**
     * Get the form schema for password reset.
     *
     * @return array<int, Component>
     */
    public function getFormSchema(): array
    {
        $schema = [
            $this->getCurrentPasswordFormComponent(),
            ...PasswordData::make()->getPasswordFormComponents('password'),
        ];

        // Ensure list type for PHPStan Level 10
        /* @var array<int, Component> $schema */
        return array_values($schema);
    }

    /**
     * Get the reset password form action.
     */
    public function getResetPasswordFormAction(): Action
    {
        return Action::make('resetPassword')->submit('resetPassword');
    }

    /**
     * Check if the widget should display a logo.
     */
    public function hasLogo(): bool
    {
        return false;
    }

    /**
     * Stesse garanzie del profilo e del pannello: tentativi contati, password diversa dalla precedente, token e altre
     * sessioni chiusi. Prima si poteva provare la password attuale senza limite da una sessione lasciata aperta (#1310).
     */
    public function resetPassword(): ?PasswordResetResponse
    {
        $data = $this->form->getState();
        $user = Auth::user();
        abort_unless($user instanceof UserContract, 403);

        $currentPassword = is_string($data['current_password'] ?? null) ? $data['current_password'] : '';
        $newPassword = is_string($data['password'] ?? null) ? $data['password'] : '';

        app(ConfirmCurrentPasswordAction::class)->execute($user, $currentPassword, 'data.current_password');

        if (hash_equals($currentPassword, $newPassword)) {
            $this->addError('data.password', __('user::otp.notifications.same_password.body'));

            return null;
        }

        app(ChangeOwnPasswordAction::class)->execute($user, $newPassword);

        return new PasswordResetResponse;
    }

    protected function getCurrentPasswordFormComponent(): Component
    {
        $input = TextInput::make('current_password')
            ->password()
            ->revealable()
            ->required()
            ->validationAttribute(static::trans('fields.current_password.validation_attribute'));

        // Solo un codice temporaneo scade dopo pochi minuti: a chi ha una password scaduta la regola diceva sempre
        // «codice scaduto» e il cambio era impossibile.
        $user = Auth::user();
        if ($user instanceof UserContract && (bool) $user->getAttribute('is_otp')) {
            $input->rule(new CheckOtpExpiredRule($user));
        }

        return $input;
    }

    /**
     * Get the form actions.
     *
     * @return array<int, Action>
     */
    protected function getFormActions(): array
    {
        return [
            $this->getResetPasswordFormAction(),
        ];
    }
}
