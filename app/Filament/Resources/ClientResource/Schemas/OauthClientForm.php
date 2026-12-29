<?php

declare(strict_types=1);

namespace Modules\User\Filament\Resources\ClientResource\Schemas;

use Modules\User\Filament\Clusters\Passport\Resources\OauthClientResource\Schemas\OauthClientForm as ClusterOauthClientForm;

/**
 * Gli stessi campi della risorsa nel gruppo Passport: si scrivono li', in un posto solo.
 *
 * La copia di prima controllava il nome nella tabella `clients`, che non esiste: creare o salvare un client dava errore 500.
 *
 * @see ClusterOauthClientForm
 */
class OauthClientForm extends ClusterOauthClientForm
{
    // ...
}
