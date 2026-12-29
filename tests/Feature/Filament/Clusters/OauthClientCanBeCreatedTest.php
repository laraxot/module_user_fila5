<?php

declare(strict_types=1);

use Filament\Facades\Filament;
use Filament\Notifications\Notification;
use Filament\Notifications\NotificationMailbox;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Illuminate\Testing\TestResponse;
use Laravel\Passport\Passport;
use Livewire\Livewire;
use Modules\User\Actions\Passport\CreateGenericClientAction;
use Modules\User\Database\Factories\UserFactory;
use Modules\User\Filament\Clusters\Passport\Resources\OauthClientResource\Pages\CreateOauthClient;
use Modules\User\Filament\Clusters\Passport\Resources\OauthClientResource\Pages\EditOauthClient;
use Modules\User\Filament\Clusters\Passport\Resources\OauthClientResource\Pages\ListOauthClients;
use Modules\User\Filament\Resources\UserResource\Pages\EditUser;
use Modules\User\Filament\Resources\UserResource\RelationManagers\ClientsRelationManager;
use Modules\User\Models\OauthClient;
use Modules\User\Models\Role;
use Modules\User\Tests\TestCase;

use function Pest\Laravel\postJson;
use function Safe\json_encode;
use function Safe\preg_match;

uses(TestCase::class);

beforeEach(function (): void {
    Gate::before(static fn (): bool => true);
    Filament::setCurrentPanel(Filament::getPanel('user::admin'));
    $viewer = UserFactory::new()->createOne();
    $viewer->assignRole(Role::findOrCreate('super-admin', 'web'));
    $this->actingAs($viewer);
});

/** Il segreto si legge solo nell'avviso: in tabella c'e' la sua impronta. */
function secretShownForClient(OauthClient $client): string
{
    $mailbox = app(NotificationMailbox::class);
    $mailbox->flush();
    $body = json_encode($mailbox->pull(), JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES);
    expect($body)->toContain((string) $client->id);
    expect(preg_match('/Client Secret: ([A-Za-z0-9]{40})/', $body, $found))->toBe(1);

    return $found[1] ?? '';
}

/** @return TestResponse<Response> */
function requestClientCredentialsToken(OauthClient $client, string $secret): TestResponse
{
    usePassportTestKeys();

    return postJson('/oauth/token', [
        'grant_type' => 'client_credentials',
        'client_id' => (string) $client->id,
        'client_secret' => $secret,
    ]);
}

/*
 * La pagina in radice controllava il nome nella tabella `clients`, che non esiste: salvare dava errore 500.
 * Poi il client si salvava, ma senza tipo di autorizzazione e senza segreto: nessuno poteva usarlo.
 */
it('dalla scheda crea credenziali con proprietario che ottengono davvero un token', function (string $page): void {
    $owner = UserFactory::new()->createOne();

    Livewire::test($page)
        ->assertFormFieldHidden('redirect_uris')
        ->fillForm(['name' => 'Client di prova', 'user_id' => $owner->id])
        ->call('create')
        ->assertHasNoFormErrors();

    $client = OauthClient::query()->where('name', 'Client di prova')->sole();
    expect($client->grant_types)->toBe(['client_credentials'])
        ->and((string) $client->user_id)->toBe((string) $owner->id)
        ->and((string) $client->owner_id)->toBe((string) $owner->id)
        ->and($client->owner?->is($owner))->toBeTrue();

    requestClientCredentialsToken($client, secretShownForClient($client))->assertOk()->assertJsonStructure(['access_token']);
})->with([
    'gruppo Passport' => CreateOauthClient::class,
]);

it('con la pagina di consenso attiva crea un client per l\'accesso degli utenti', function (): void {
    Passport::authorizationView('user::prova');

    Livewire::test(CreateOauthClient::class)
        ->fillForm(['name' => 'Applicazione', 'redirect_uris' => ['non-un-indirizzo']])
        ->call('create')
        ->assertHasFormErrors()
        ->fillForm(['redirect_uris' => ['https://app.example.test/ritorno', 'https://app.example.test/altro']])
        ->call('create')
        ->assertHasNoFormErrors();

    $client = OauthClient::query()->where('name', 'Applicazione')->sole();
    expect($client->grant_types)->toBe(['authorization_code', 'refresh_token'])
        ->and($client->redirect_uris)->toBe(['https://app.example.test/ritorno', 'https://app.example.test/altro']);
});

it('rifiuta un provider di utenti che non esiste', function (): void {
    Livewire::test(CreateOauthClient::class)
        ->fillForm(['name' => 'Provider sbagliato', 'provider' => 'partner'])
        ->call('create')
        ->assertHasFormErrors(['provider']);
});

it('chi non e\' super-admin crea client solo per i propri utenti', function (): void {
    $viewer = UserFactory::new()->createOne();
    $stranger = UserFactory::new()->createOne();
    $this->actingAs($viewer);

    Livewire::test(CreateOauthClient::class)
        ->fillForm(['name' => 'Client ristretto'])
        ->call('create')
        ->assertHasFormErrors(['user_id'])
        ->fillForm(['user_id' => $stranger->id])
        ->call('create')
        ->assertHasFormErrors(['user_id'])
        ->fillForm(['user_id' => $viewer->id])
        ->call('create')
        ->assertHasNoFormErrors();

    expect((string) OauthClient::query()->where('name', 'Client ristretto')->sole()->owner_id)->toBe((string) $viewer->id);
});

it('dalla scheda utente crea credenziali intestate a quell\'utente', function (): void {
    $owner = UserFactory::new()->createOne();

    Livewire::test(ClientsRelationManager::class, ['ownerRecord' => $owner, 'pageClass' => EditUser::class])
        ->callTableAction('create', data: ['name' => 'Dalla scheda utente'])
        ->assertHasNoTableActionErrors();

    $client = OauthClient::query()->where('name', 'Dalla scheda utente')->sole();
    expect($client->owner?->is($owner))->toBeTrue();
    requestClientCredentialsToken($client, secretShownForClient($client))->assertOk();
});

it('cambiando o togliendo l\'utente il proprietario segue', function (): void {
    $first = UserFactory::new()->createOne();
    $second = UserFactory::new()->createOne();
    $client = app(CreateGenericClientAction::class)->execute('Client che passa di mano', '', false, false, $first);

    Livewire::test(EditOauthClient::class, ['record' => $client->id])->fillForm(['user_id' => $second->id])->call('save')->assertHasNoFormErrors();
    expect((string) $client->refresh()->owner_id)->toBe((string) $second->id);

    Livewire::test(EditOauthClient::class, ['record' => $client->id])->fillForm(['user_id' => null])->call('save')->assertHasNoFormErrors();
    expect($client->refresh()->owner_id)->toBeNull()->and($client->user_id)->toBeNull();
});

it('dal pulsante crea credenziali che ottengono davvero un token', function (): void {
    Livewire::test(ListOauthClients::class)
        ->callAction('create_client_credentials_client', ['name' => 'Integrazione'])
        ->assertHasNoActionErrors();

    $client = OauthClient::query()->where('name', 'Integrazione')->sole();
    $secret = secretShownForClient($client);

    requestClientCredentialsToken($client, $secret)->assertOk()->assertJsonStructure(['access_token']);
    requestClientCredentialsToken($client, 'segreto-sbagliato')->assertUnauthorized();
});

it('dal pulsante crea un client di accesso personale', function (): void {
    Livewire::test(ListOauthClients::class)
        ->callAction('create_personal_access_client', ['name' => 'Personale'])
        ->assertHasNoActionErrors()
        ->assertNotified(Notification::make()->success()->title(__('user::oauth_client.actions.create_personal.success')));

    expect(OauthClient::query()->where('name', 'Personale')->sole()->grant_types)->toBe(['personal_access']);
});

it('crea un client con password solo se quel tipo di accesso e\' attivo', function (): void {
    $before = Passport::$passwordGrantEnabled;

    try {
        Passport::$passwordGrantEnabled = false;
        Livewire::test(ListOauthClients::class)->assertActionHidden('create_password_grant_client');

        Passport::$passwordGrantEnabled = true;
        Livewire::test(ListOauthClients::class)
            ->callAction('create_password_grant_client', ['name' => 'Con password', 'provider' => 'users'])
            ->assertHasNoActionErrors();
    } finally {
        Passport::$passwordGrantEnabled = $before;
    }

    expect(OauthClient::query()->where('name', 'Con password')->sole()->grant_types)->toBe(['password', 'refresh_token']);
});

it('nasconde i pulsanti a chi non e\' super-admin', function (): void {
    $this->actingAs(UserFactory::new()->createOne());

    Livewire::test(ListOauthClients::class)
        ->assertActionHidden('create_personal_access_client')
        ->assertActionHidden('create_password_grant_client')
        ->assertActionHidden('create_client_credentials_client');
});

/*
 * `grant_types` e' arrivata dopo ed e' obbligatoria: i client gia' presenti hanno un testo vuoto, e l'elenco dava errore 500.
 */
it('legge i client salvati prima che esistesse il tipo di autorizzazione', function (string $page): void {
    OauthClient::query()->insert([
        'id' => '0193f1de-0000-7000-8000-000000000001',
        'name' => 'Client di una volta',
        'secret' => 'impronta',
        'redirect' => 'https://vecchio.example.test/ritorno',
        'redirect_uris' => '',
        'grant_types' => '',
        'personal_access_client' => false,
        'password_client' => true,
        'revoked' => false,
    ]);

    Livewire::test($page)->assertOk()->assertSee('Client di una volta')->assertSee('https://vecchio.example.test/ritorno');

    $client = OauthClient::query()->findOrFail('0193f1de-0000-7000-8000-000000000001');
    expect($client->hasGrantType('password'))->toBeTrue()
        ->and($client->hasGrantType('personal_access'))->toBeFalse();
})->with([
    'gruppo Passport' => ListOauthClients::class,
]);

it('da\' il token a un client di una volta con segreto e senza proprietario', function (): void {
    OauthClient::query()->insert([
        'id' => '0193f1de-0000-7000-8000-000000000003',
        'name' => 'Client con segreto',
        'secret' => Hash::make('segreto-di-prova'),
        'redirect_uris' => '',
        'grant_types' => '',
        'revoked' => false,
    ]);
    $client = OauthClient::query()->findOrFail('0193f1de-0000-7000-8000-000000000003');

    requestClientCredentialsToken($client, 'segreto-di-prova')->assertOk();
});

it('modificando un client di una volta conserva l\'indirizzo di ritorno', function (): void {
    OauthClient::query()->insert([
        'id' => '0193f1de-0000-7000-8000-000000000002',
        'name' => 'Client da modificare',
        'secret' => 'impronta',
        'redirect' => 'https://vecchio.example.test/ritorno',
        'redirect_uris' => '',
        'grant_types' => '',
        'revoked' => false,
    ]);

    Livewire::test(EditOauthClient::class, ['record' => '0193f1de-0000-7000-8000-000000000002'])
        ->fillForm(['name' => 'Client modificato'])
        ->call('save')
        ->assertHasNoFormErrors();

    $client = OauthClient::query()->findOrFail('0193f1de-0000-7000-8000-000000000002');
    expect($client->name)->toBe('Client modificato')
        ->and($client->redirect_uris)->toBe(['https://vecchio.example.test/ritorno'])
        ->and($client->getRawOriginal('secret'))->toBe('impronta');
});
