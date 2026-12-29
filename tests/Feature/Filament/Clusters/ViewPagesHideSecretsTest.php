<?php

declare(strict_types=1);

use Filament\Facades\Filament;
use Filament\Infolists\Components\Entry;
use Filament\Resources\Pages\ListRecords;
use Filament\Resources\Pages\ViewRecord;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Gate;
use Livewire\Livewire;
use Modules\User\Database\Factories\OauthAccessTokenFactory;
use Modules\User\Database\Factories\OauthAuthCodeFactory;
use Modules\User\Database\Factories\OauthClientFactory;
use Modules\User\Database\Factories\OauthDeviceCodeFactory;
use Modules\User\Database\Factories\OauthPersonalAccessClientFactory;
use Modules\User\Database\Factories\OauthRefreshTokenFactory;
use Modules\User\Database\Factories\SocialiteUserFactory;
use Modules\User\Database\Factories\SsoProviderFactory;
use Modules\User\Database\Factories\UserFactory;
use Modules\User\Filament\Clusters\Passport\Resources\OauthAccessTokenResource;
use Modules\User\Filament\Clusters\Passport\Resources\OauthAccessTokenResource\Pages\ListOauthAccessTokens;
use Modules\User\Filament\Clusters\Passport\Resources\OauthAccessTokenResource\Pages\ViewOauthAccessToken;
use Modules\User\Filament\Clusters\Passport\Resources\OauthAuthCodeResource;
use Modules\User\Filament\Clusters\Passport\Resources\OauthAuthCodeResource\Pages\ListOauthAuthCodes;
use Modules\User\Filament\Clusters\Passport\Resources\OauthAuthCodeResource\Pages\ViewOauthAuthCode;
use Modules\User\Filament\Clusters\Passport\Resources\OauthClientResource;
use Modules\User\Filament\Clusters\Passport\Resources\OauthClientResource\Pages\ListOauthClients;
use Modules\User\Filament\Clusters\Passport\Resources\OauthClientResource\Pages\ViewOauthClient;
use Modules\User\Filament\Clusters\Passport\Resources\OauthDeviceCodeResource;
use Modules\User\Filament\Clusters\Passport\Resources\OauthDeviceCodeResource\Pages\ListOauthDeviceCodes;
use Modules\User\Filament\Clusters\Passport\Resources\OauthDeviceCodeResource\Pages\ViewOauthDeviceCode;
use Modules\User\Filament\Clusters\Passport\Resources\OauthPersonalAccessClientResource;
use Modules\User\Filament\Clusters\Passport\Resources\OauthPersonalAccessClientResource\Pages\ListOauthPersonalAccessClients;
use Modules\User\Filament\Clusters\Passport\Resources\OauthPersonalAccessClientResource\Pages\ViewOauthPersonalAccessClient;
use Modules\User\Filament\Clusters\Passport\Resources\OauthRefreshTokenResource;
use Modules\User\Filament\Clusters\Passport\Resources\OauthRefreshTokenResource\Pages\ListOauthRefreshTokens;
use Modules\User\Filament\Clusters\Passport\Resources\OauthRefreshTokenResource\Pages\ViewOauthRefreshToken;
use Modules\User\Filament\Clusters\Socialite\Resources\SocialiteUserResource;
use Modules\User\Filament\Clusters\Socialite\Resources\SocialiteUserResource\Pages\ViewSocialiteUser;
use Modules\User\Filament\Clusters\Socialite\Resources\SocialProviderResource;
use Modules\User\Filament\Clusters\Socialite\Resources\SsoProviderResource;
use Modules\User\Filament\Clusters\Socialite\Resources\SsoProviderResource\Pages\ViewSsoProvider;
use Modules\User\Models\Role;
use Modules\User\Tests\TestCase;
use Modules\Xot\Filament\Resources\XotBaseResource;
use Webmozart\Assert\Assert;

uses(TestCase::class);

/*
 * Otto di queste schede rispondevano errore 500: la classe del dettaglio non estendeva la base. Le schede ripetono le colonne
 * della tabella; codici, token e segreti non si mostrano a chi le apre.
 */
it('costruisce la scheda di dettaglio senza mostrare segreti', function (string $resource, array $secrets): void {
    Assert::allString($secrets);
    Filament::setCurrentPanel(Filament::getPanel('user::admin'));
    Assert::subclassOf($resource, XotBaseResource::class);

    $shown = array_map(
        static fn (mixed $entry): ?string => $entry instanceof Entry ? $entry->getName() : null,
        $resource::infolist(Schema::make())->getComponents(withHidden: true),
    );

    expect($shown)->not->toBeEmpty()->not->toContain(null)
        ->and(array_intersect($secrets, $shown))->toBe([]);
})->with([
    'token di accesso' => [OauthAccessTokenResource::class, ['id']],
    'codici di autorizzazione' => [OauthAuthCodeResource::class, ['id']],
    'client' => [OauthClientResource::class, ['secret', 'plain_secret']],
    'codici dispositivo' => [OauthDeviceCodeResource::class, ['id', 'user_code']],
    'client personali' => [OauthPersonalAccessClientResource::class, ['secret']],
    'token di rinnovo' => [OauthRefreshTokenResource::class, ['id']],
    'fornitori social' => [SocialProviderResource::class, ['client_id', 'client_secret']],
    'utenti social' => [SocialiteUserResource::class, ['token', 'refresh_token']],
    'fornitori SSO' => [SsoProviderResource::class, ['client_id', 'client_secret']],
]);

it('apre la scheda di dettaglio con un record vero', function (string $page, Closure $record, array $secrets): void {
    Assert::allString($secrets);
    Assert::subclassOf($page, ViewRecord::class);
    Gate::before(static fn (): bool => true);
    Filament::setCurrentPanel(Filament::getPanel('user::admin'));
    // Ognuno apre solo i propri record: il super-admin li vede tutti.
    $viewer = UserFactory::new()->createOne();
    $viewer->assignRole(Role::findOrCreate('super-admin', 'web'));
    $this->actingAs($viewer);
    $model = $record();
    Assert::isInstanceOf($model, Model::class);

    $test = Livewire::test($page, ['record' => $model->getKey()])->assertOk();

    foreach ($secrets as $secret) {
        $test->assertDontSeeHtml($secret);
    }
})->with([
    'token di accesso' => [ViewOauthAccessToken::class, static fn (): Model => OauthAccessTokenFactory::new()->createOne(), []],
    'codici di autorizzazione' => [ViewOauthAuthCode::class, static fn (): Model => OauthAuthCodeFactory::new()->createOne(), []],
    'client' => [ViewOauthClient::class, static fn (): Model => OauthClientFactory::new()->createOne(['secret' => 'segreto-del-client']), ['segreto-del-client']],
    'codici dispositivo' => [ViewOauthDeviceCode::class, static fn (): Model => OauthDeviceCodeFactory::new()->createOne(['user_code' => 'ABCDWXYZ']), ['ABCDWXYZ']],
    'client personali' => [ViewOauthPersonalAccessClient::class, static fn (): Model => OauthPersonalAccessClientFactory::new()->createOne(), []],
    'token di rinnovo' => [ViewOauthRefreshToken::class, static fn (): Model => OauthRefreshTokenFactory::new()->createOne(), []],
    'utenti social' => [
        ViewSocialiteUser::class,
        static fn (): Model => SocialiteUserFactory::new()->createOne([
            'user_id' => UserFactory::new()->createOne()->getKey(),
            'provider' => 'google',
            'provider_id' => '1234567890',
            'token' => 'gettone-salvato',
        ]),
        ['gettone-salvato'],
    ],
    'fornitori SSO' => [ViewSsoProvider::class, static fn (): Model => SsoProviderFactory::new()->createOne(['client_secret' => 'segreto-sso']), ['segreto-sso']],
]);

/*
 * Con la tabella vuota si aprivano tutti: il precaricamento di una relazione che Passport non ha fallisce solo dal primo record.
 */
it('apre l\'elenco con almeno un record', function (string $page, Closure $record): void {
    Assert::subclassOf($page, ListRecords::class);
    Gate::before(static fn (): bool => true);
    Filament::setCurrentPanel(Filament::getPanel('user::admin'));
    $viewer = UserFactory::new()->createOne();
    $viewer->assignRole(Role::findOrCreate('super-admin', 'web'));
    $this->actingAs($viewer);
    $record();

    Livewire::test($page)->assertOk();
})->with([
    'token di accesso' => [ListOauthAccessTokens::class, static fn (): Model => OauthAccessTokenFactory::new()->createOne()],
    'codici di autorizzazione' => [ListOauthAuthCodes::class, static fn (): Model => OauthAuthCodeFactory::new()->createOne()],
    'client' => [ListOauthClients::class, static fn (): Model => OauthClientFactory::new()->createOne()],
    'codici dispositivo' => [ListOauthDeviceCodes::class, static fn (): Model => OauthDeviceCodeFactory::new()->createOne()],
    'client personali' => [ListOauthPersonalAccessClients::class, static fn (): Model => OauthPersonalAccessClientFactory::new()->createOne()],
    'token di rinnovo' => [ListOauthRefreshTokens::class, static fn (): Model => OauthRefreshTokenFactory::new()->createOne()],
]);
