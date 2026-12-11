<?php

declare(strict_types=1);

namespace Modules\User\Console\Commands;

use Filament\Auth\MultiFactor\App\Contracts\HasAppAuthentication;
use Filament\Auth\MultiFactor\App\Contracts\HasAppAuthenticationRecovery;
use Illuminate\Console\Command;
use Modules\User\Actions\Auth\ResetAppAuthenticationAction;
use Modules\Xot\Datas\XotData;

/**
 * `user:reset-mfa --email=...`: azzera il secondo fattore di un utente che ha perso il telefono
 * e i codici di recupero. Va lanciato solo dopo aver verificato l'identita' con un canale
 * diverso dall'email dell'account (Modules/Quaeris/docs/gara/gestione-account.md, #118).
 */
class ResetMultiFactorCommand extends Command
{
    protected $signature = 'user:reset-mfa {--email= : Email dell\'utente}';

    protected $description = 'Azzera il secondo fattore (app e codici di recupero) di un utente';

    public function handle(): int
    {
        $emailOption = $this->option('email');
        if (! is_string($emailOption)) {
            $this->error('Email non valida.');

            return self::FAILURE;
        }

        $email = mb_strtolower(trim($emailOption));
        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->error('Email non valida: '.$email);

            return self::FAILURE;
        }

        $user = XotData::make()->findUserByEmail($email);
        if (! $user instanceof HasAppAuthentication || ! $user instanceof HasAppAuthenticationRecovery) {
            $this->error('Utente non trovato: '.$email);

            return self::FAILURE;
        }

        app(ResetAppAuthenticationAction::class)->execute($user);

        $this->info('Secondo fattore azzerato: al prossimo accesso l\'utente lo configura di nuovo.');

        return self::SUCCESS;
    }
}
