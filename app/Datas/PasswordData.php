<?php

declare(strict_types=1);
/**
 * Classe per la gestione delle configurazioni delle password.
 */

namespace Modules\User\Datas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TextInput as FormsTextInput;
use Illuminate\Validation\Rules\Password;
use Modules\Tenant\Actions\Config\GetTenantConfigArrayAction;
use Modules\User\Traits\PasswordValidationRules;
use Spatie\LaravelData\Data;

/**
 * Classe per la gestione dei dati relativi alle password.
 */
class PasswordData extends Data
{
    use PasswordValidationRules;

    private static ?self $instance = null;

    public function __construct(
        public int $otp_expiration_minutes = 5,
        public int $otp_length = 6,
        public int $expires_in = 60,
        public int $min = 8,
        public bool $mixedCase = true,
        public bool $letters = true,
        public bool $numbers = true,
        public bool $symbols = true,
        public bool $uncompromised = true,
        public int $compromisedThreshold = 0,
        public ?string $failMessage = null,
        private ?string $field_name = null,
    ) {}

    /**
     * Crea un'istanza della classe PasswordData.
     */
    public static function make(): self
    {
        if (! self::$instance) {
            $data = app(GetTenantConfigArrayAction::class)->execute('password');
            self::$instance = self::from($data);
        }

        return self::$instance;
    }

    /**
     * Get the password validation rule.
     */
    public function getPasswordRule(): Password
    {
        $pwd = Password::min($this->min);

        if ($this->mixedCase) {
            $pwd = $pwd->mixedCase();
        }
        if ($this->letters) {
            $pwd = $pwd->letters();
        }
        if ($this->numbers) {
            $pwd = $pwd->numbers();
        }
        if ($this->symbols) {
            $pwd = $pwd->symbols();
        }
        if ($this->uncompromised) {
            $pwd = $pwd->uncompromised($this->compromisedThreshold);
        }

        return $pwd;
    }

    /**
     * Get the validation messages.
     *
     * @return array<string, string>
     */
    public function getValidationMessages(): array
    {
        return [
            'required' => __('user::validation.required'),
            'same' => __('user::validation.same'),
        ];
    }

    /**
     * Regole della password in una frase, nella lingua corrente (`user::password-data.requirements`).
     * Con `mixedCase` la richiesta di "una lettera" e' gia' detta e non si ripete.
     */
    public function getHelperText(): string
    {
        $characters = array_keys(array_filter([
            'mixed_case' => $this->mixedCase,
            'letters' => $this->letters && ! $this->mixedCase,
            'numbers' => $this->numbers,
            'symbols' => $this->symbols,
        ]));

        $text = (string) __('user::password-data.requirements.min', ['min' => $this->min]);

        if ($characters !== []) {
            $list = array_map(
                static fn (string $key): string => (string) __('user::password-data.requirements.'.$key),
                $characters,
            );
            $text .= (string) __('user::password-data.requirements.with', ['list' => implode(', ', $list)]);
        }

        $text .= '.';

        if ($this->uncompromised) {
            $text .= ' '.__('user::password-data.requirements.uncompromised');
        }

        return $text;
    }

    /**
     * Set the field name.
     */
    public function setFieldName(string $field_name): self
    {
        $this->field_name = $field_name;

        return $this;
    }

    /**
     * Get the password form component.
     */
    public function getPasswordFormComponent(string $field_name): FormsTextInput
    {
        // La regola sta sul componente, non solo nell'helper text: prima la aggiungeva a mano
        // solo EditProfile, e le azioni di cambio password che usano questo componente
        // accettavano qualunque password, policy dichiarata compresa (#76).
        return FormsTextInput::make($field_name)
            ->password()
            ->required()
            ->rule($this->getPasswordRule())
            ->validationMessages($this->getValidationMessages())
            ->helperText($this->getHelperText());
    }

    /**
     * Get the password confirmation form component.
     */
    public function getPasswordConfirmationFormComponent(): FormsTextInput
    {
        if ($this->field_name === null) {
            throw new \RuntimeException('Il nome del campo password non è stato impostato. Utilizzare setFieldName() prima di chiamare questo metodo.');
        }

        return FormsTextInput::make('password_confirmation')
            ->password()
            ->required()
            ->same($this->field_name)
            ->validationMessages($this->getValidationMessages());
    }

    /**
     * Get both password form components.
     *
     * @return array<TextInput>
     */
    public function getPasswordFormComponents(string $field_name): array
    {
        if (empty($field_name)) {
            throw new \InvalidArgumentException('Il nome del campo password non può essere vuoto');
        }

        $this->setFieldName($field_name);

        return [
            $this->getPasswordFormComponent($field_name),
            $this->getPasswordConfirmationFormComponent(),
        ];
    }

    /**
     * @return array<string, FormsTextInput>
     */
    public function getFormSchema(): array
    {
        return [
            'password' => FormsTextInput::make('password')
                ->password()
                ->required()
                ->rule($this->getPasswordRule())
                ->minLength($this->min)
                ->maxLength(255),
            'password_confirmation' => FormsTextInput::make('password_confirmation')
                ->password()
                ->required()
                ->minLength($this->min)
                ->maxLength(255),
        ];
    }
}
