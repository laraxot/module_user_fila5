<?php

declare(strict_types=1);

namespace Modules\User\Actions\Passport;

use Filament\Notifications\Notification;
use Laravel\Passport\Client;
use Modules\Xot\Actions\Cast\SafeStringCastAction;
use Spatie\QueueableAction\QueueableAction;

/**
 * Mostra identificativo e segreto di un client appena creato.
 *
 * È l'unico momento in cui il segreto si può leggere: in tabella resta solo la sua impronta.
 */
class SendClientCredentialsNotificationAction
{
    use QueueableAction;

    public function execute(Client $client): void
    {
        Notification::make()
            ->title(__('user::oauth_client.messages.credentials.title'))
            ->body(implode('<br>', [
                'Client ID: '.e(SafeStringCastAction::cast($client->getKey())),
                'Client Secret: '.e(SafeStringCastAction::cast($client->plainSecret)),
                e(SafeStringCastAction::cast(__('user::oauth_client.messages.credentials.once'))),
            ]))
            ->success()
            ->persistent()
            ->send();
    }
}
