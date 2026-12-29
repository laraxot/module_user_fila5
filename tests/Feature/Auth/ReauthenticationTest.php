<?php

declare(strict_types=1);

use Filament\Actions\Action;
use Filament\Facades\Filament;
use Filament\Panel;
use Illuminate\Auth\Events\Login;
use Illuminate\Contracts\Session\Session;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Livewire\Livewire;
use Modules\Quaeris\Actions\Export\RefuseExportByRoleMatrixAction;
use Modules\Quaeris\Filament\Resources\CustomerUserResource\Pages\ListCustomerUsers;
use Modules\Setting\Filament\Pages\BackupMysql;
use Modules\User\Actions\Auth\EnsureRecentIdentityConfirmationAction;
use Modules\User\Actions\Auth\RecordIdentityConfirmationAction;
use Modules\User\Database\Factories\UserFactory;
use Modules\User\Filament\Actions\ChangePasswordAction;
use Modules\User\Filament\Pages\Auth\ConfirmIdentity;
use Modules\User\Filament\Resources\PermissionResource\Tables\PermissionsTable;
use Modules\User\Filament\Resources\RoleResource\Pages\CreateRole;
use Modules\User\Filament\Resources\RoleResource\Pages\EditRole;
use Modules\User\Filament\Resources\RoleResource\RelationManagers\UsersRelationManager;
use Modules\User\Filament\Resources\UserResource\Pages\CreateUser;
use Modules\User\Filament\Resources\UserResource\Pages\EditUser;
use Modules\User\Filament\Resources\UserResource\RelationManagers\RolesRelationManager;
use Modules\User\Filament\Widgets\Profile\SuperAdminWidget;
use Modules\User\Models\BaseUser;
use Modules\User\Models\Role;
use Modules\User\Tests\TestCase;
use Modules\Xot\Actions\Panel\ApplyMultiFactorAuthenticationToPanelAction;
use Modules\Xot\Enums\MultiFactorAuthenticationModeEnum;
use PragmaRX\Google2FA\Google2FA;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Webmozart\Assert\Assert;

uses(TestCase::class);

/*
 * Discussione 605: chi esporta dati o cambia ruoli si autentica di nuovo se l'ultima volta e' passata da un quarto
 * d'ora. Password, oppure codice del secondo fattore per chi entra con SPID, CIE o accesso unico e non ne ha una.
 */
beforeEach(function (): void {
    config(['user.reauthentication.enabled' => true, 'user.reauthentication.valid_minutes' => 15]);
    // Come una pagina aperta nel browser: con una sessione.
    $request = Request::create('/admin/users');
    $request->setLaravelSession(app(Session::class));
    app()->instance('request', $request);
    Filament::setCurrentPanel(reauthenticationPanel());
});

function reauthenticationPanel(): Panel
{
    $panel = Filament::getPanel('admin');
    Assert::isInstanceOf($panel, Panel::class);

    return $panel;
}

function reauthenticationUser(?string $password = 'Attuale-Sintetica-1!'): BaseUser
{
    $user = UserFactory::new()->createOne(['email_verified_at' => now(), 'password' => $password]);
    $user->assignRole(Role::firstOrCreate(['name' => Role::SUPER_ADMIN, 'guard_name' => 'web']));
    test()->actingAs($user);

    return $user;
}

function reauthenticationTarget(): ?string
{
    try {
        app(EnsureRecentIdentityConfirmationAction::class)->execute();
    } catch (HttpResponseException $exception) {
        return (string) $exception->getResponse()->headers->get('Location');
    }

    return null;
}

test('senza una conferma recente si va alla pagina di conferma', function (): void {
    reauthenticationUser();

    expect(reauthenticationTarget())->toContain('confirm-identity');
});

test('la conferma vale per i minuti configurati, poi va rifatta', function (): void {
    $user = reauthenticationUser();
    app(RecordIdentityConfirmationAction::class)->execute($user);

    $this->travel(14)->minutes();
    expect(reauthenticationTarget())->toBeNull();

    $this->travel(2)->minutes();
    expect(reauthenticationTarget())->toContain('confirm-identity');
});

test('la conferma di un altro utente sullo stesso browser non vale', function (): void {
    app(RecordIdentityConfirmationAction::class)->execute(reauthenticationUser());
    reauthenticationUser();

    expect(reauthenticationTarget())->toContain('confirm-identity');
});

test('un accesso nuovo vale come conferma, il rientro con ricordami no', function (): void {
    $user = reauthenticationUser();
    event(new Login('web', $user, false));
    expect(reauthenticationTarget())->toBeNull();

    $guard = Auth::guard('web');
    (new ReflectionProperty($guard, 'viaRemember'))->setValue($guard, true);
    event(new Login('web', $user, true));
    expect(reauthenticationTarget())->toContain('confirm-identity');
});

test('senza utente o senza sessione (code, console, API) non si chiede nulla', function (): void {
    expect(reauthenticationTarget())->toBeNull();

    reauthenticationUser();
    app()->instance('request', Request::create('/api/x'));
    expect(reauthenticationTarget())->toBeNull();
});

test('se nessun pannello ha la pagina di conferma si nega', function (): void {
    $this->actingAs(new class extends BaseUser
    {
        public function canAccessPanel(Panel $panel): bool
        {
            return false;
        }
    });

    expect(fn () => app(EnsureRecentIdentityConfirmationAction::class)->execute())->toThrow(HttpException::class);
});

test('ogni esportazione di Quaeris chiede la conferma a chi ha il permesso', function (): void {
    reauthenticationUser();

    expect(fn () => app(RefuseExportByRoleMatrixAction::class)->execute())->toThrow(HttpResponseException::class);
});

test('la password giusta conferma, quella sbagliata no', function (): void {
    $user = reauthenticationUser();
    $page = Livewire::test(ConfirmIdentity::class);
    $page->assertSuccessful()
        ->set('data.password', 'sbagliata')
        ->call('confirm')
        ->assertHasErrors('data.password');
    expect(EnsureRecentIdentityConfirmationAction::isRecent($user))->toBeFalse();

    session()->put('url.intended', url('/admin/users'));
    $page->set('data.password', 'Attuale-Sintetica-1!');
    $page->call('confirm');
    $page->assertHasNoErrors();
    $page->assertRedirect(url('/admin/users'));
    expect(EnsureRecentIdentityConfirmationAction::isRecent($user))->toBeTrue();
});

test('chi non ha una password conferma con il codice, una volta sola', function (): void {
    $user = reauthenticationUser(null);
    app(ApplyMultiFactorAuthenticationToPanelAction::class)->execute(reauthenticationPanel(), MultiFactorAuthenticationModeEnum::Optional);
    // Segreto nuovo a ogni giro: i codici usati restano in cache fra un'esecuzione e l'altra.
    $secret = app(Google2FA::class)->generateSecretKey();
    $user->saveAppAuthenticationSecret($secret);
    $code = app(Google2FA::class)->getCurrentOtp($secret);

    Livewire::test(ConfirmIdentity::class)->set('data.code', $code)->call('confirm')->assertHasNoErrors();
    expect(EnsureRecentIdentityConfirmationAction::isRecent($user))->toBeTrue();

    RecordIdentityConfirmationAction::forget();
    Livewire::test(ConfirmIdentity::class)->set('data.code', $code)->call('confirm')->assertHasErrors('data.code');
    expect(EnsureRecentIdentityConfirmationAction::isRecent($user))->toBeFalse();
});

test('dopo cinque codici sbagliati anche quello giusto deve aspettare', function (): void {
    $user = reauthenticationUser(null);
    app(ApplyMultiFactorAuthenticationToPanelAction::class)->execute(reauthenticationPanel(), MultiFactorAuthenticationModeEnum::Optional);
    // Segreto nuovo a ogni giro: i codici usati restano in cache fra un'esecuzione e l'altra.
    $secret = app(Google2FA::class)->generateSecretKey();
    $user->saveAppAuthenticationSecret($secret);
    $page = Livewire::test(ConfirmIdentity::class);
    foreach (range(1, 5) as $_) {
        $page->set('data.code', '000000')->call('confirm')->assertHasErrors('data.code');
    }

    $page->set('data.code', app(Google2FA::class)->getCurrentOtp($secret))->call('confirm')->assertHasErrors('data.code');
    expect(EnsureRecentIdentityConfirmationAction::isRecent($user))->toBeFalse();
});

test('senza password e senza secondo fattore si puo\' solo rientrare', function (): void {
    $user = reauthenticationUser(null);

    Livewire::test(ConfirmIdentity::class)
        ->assertSee((string) __('user::confirm_identity.actions.login_again'))
        ->call('confirm')
        ->assertNoRedirect();
    expect(EnsureRecentIdentityConfirmationAction::isRecent($user))->toBeFalse();
});

test('le pagine che cambiano i ruoli chiedono la conferma all\'apertura e al salvataggio', function (string $page): void {
    reauthenticationUser();
    Filament::setCurrentPanel(Filament::getPanel('user::admin'));

    // Il primo e' il gancio che Livewire chiama dopo mount(), il secondo precede il salvataggio.
    $component = new $page;
    foreach (['mountConfirmsIdentityOnRolePages', 'beforeValidate'] as $hook) {
        $method = new ReflectionMethod($component, $hook);
        expect(fn () => $method->invoke($component))->toThrow(HttpResponseException::class);
    }
})->with([
    CreateUser::class, EditUser::class, CreateRole::class, EditRole::class,
]);

test('un codice che inizia per zero e\' accettato', function (): void {
    $user = reauthenticationUser(null);
    app(ApplyMultiFactorAuthenticationToPanelAction::class)->execute(reauthenticationPanel(), MultiFactorAuthenticationModeEnum::Optional);
    $google = app(Google2FA::class);
    do {
        $secret = $google->generateSecretKey();
        $code = $google->getCurrentOtp($secret);
    } while (! str_starts_with($code, '0'));
    $user->saveAppAuthenticationSecret($secret);

    Livewire::test(ConfirmIdentity::class)->set('data.code', $code)->call('confirm')->assertHasNoErrors();
    expect(EnsureRecentIdentityConfirmationAction::isRecent($user))->toBeTrue();
});

test('una fetch riceve l\'indirizzo della conferma, non una pagina al posto dei dati', function (): void {
    reauthenticationUser();
    request()->headers->set('Accept', 'application/json');

    try {
        app(EnsureRecentIdentityConfirmationAction::class)->execute();
        $this->fail('La richiesta doveva fermarsi.');
    } catch (HttpResponseException $exception) {
        expect($exception->getResponse()->getStatusCode())->toBe(423)
            ->and((string) $exception->getResponse()->getContent())->toContain('confirm_url', 'confirm-identity');
    }
});

test('riaccendere il super-admin e cambiare password dalla tabella utenti chiedono la conferma', function (): void {
    reauthenticationUser();

    expect(fn () => (new SuperAdminWidget)->toggleSuperAdmin())->toThrow(HttpResponseException::class)
        ->and(fn () => ChangePasswordAction::make()->callBeforeFormFilled())->toThrow(HttpResponseException::class)
        ->and(fn () => ChangePasswordAction::make()->callBefore())->toThrow(HttpResponseException::class);
});

test('i ruoli di un permesso e il nuovo utente di un gestore chiedono la conferma', function (): void {
    reauthenticationUser();
    $headerActions = (new ReflectionMethod(ListCustomerUsers::class, 'getHeaderActions'))->invoke(new ListCustomerUsers);
    Assert::isArray($headerActions);
    $actions = [$headerActions['create_customer_user'] ?? null, (new PermissionsTable)->getTableBulkActions()['attach_role']];

    foreach ($actions as $action) {
        Assert::isInstanceOf($action, Action::class);
        expect(fn () => $action->callBeforeFormFilled())->toThrow(HttpResponseException::class)
            ->and(fn () => $action->callBefore())->toThrow(HttpResponseException::class);
    }
});

test('il dump del database e\' solo del super-admin, e solo dopo la conferma', function (): void {
    reauthenticationUser();
    expect(BackupMysql::canAccess())->toBeTrue()
        ->and(fn () => (new BackupMysql)->download('mysql'))->toThrow(HttpResponseException::class);

    $this->actingAs(UserFactory::new()->createOne());
    expect(BackupMysql::canAccess())->toBeFalse()
        ->and(fn () => (new BackupMysql)->download('mysql'))->toThrow(HttpException::class);
});

test('le azioni che collegano e scollegano ruoli chiedono la conferma, prima di aprirsi e prima di eseguire', function (): void {
    $user = reauthenticationUser();
    Filament::setCurrentPanel(Filament::getPanel('user::admin'));
    $managers = [
        [new RolesRelationManager, $user, EditUser::class],
        [new UsersRelationManager, Role::firstOrFail(), EditRole::class],
    ];

    foreach ($managers as [$manager, $owner, $page]) {
        $manager->ownerRecord = $owner;
        $manager->pageClass = $page;
        $actions = [...$manager->getTableHeaderActions(), ...$manager->getTableActions(), ...$manager->getTableBulkActions()];
        expect(array_keys($actions))->toContain('attach', 'detach', 'detach_bulk');
        foreach ($actions as $action) {
            expect(fn () => $action->callBeforeFormFilled())->toThrow(HttpResponseException::class)
                ->and(fn () => $action->callBefore())->toThrow(HttpResponseException::class);
        }
    }
});
