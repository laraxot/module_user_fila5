<?php

declare(strict_types=1);

use Modules\User\Filament\Clusters\Passport;
use Modules\User\Filament\Clusters\Passport\Resources\OauthAccessTokenResource;
use Modules\User\Filament\Clusters\Passport\Resources\OauthClientResource;
use Modules\User\Filament\Clusters\Socialite;
use Modules\User\Filament\Clusters\Socialite\Resources\SocialiteUserResource;
use Modules\User\Filament\Clusters\Socialite\Resources\SocialProviderResource;
use Modules\User\Tests\TestCase;

uses(TestCase::class);

/*
 * #1315 lotto A: duplicati di navigazione User/Passport/Socialite ritirati
 * (stesso prototipo di SsoProviderResourceRetiredTest). La UI operativa sta
 * nei cluster Passport e Socialite; le copie in radice non si aprono piu'.
 * BaseUserResource/BaseProfileResource sono astratte: non sono duplicati.
 */
test('le Resource duplicate in radice sono ritirate: niente accesso, niente navigazione', function (): void {
    $retired = [
        'OauthAccessTokenResource',
        'OauthAuthCodeResource',
        'OauthClientResource',
        'OauthPersonalAccessClientResource',
        'OauthRefreshTokenResource',
        'ClientResource',
        'PersonalAccessTokenResource',
        'SocialProviderResource',
        'SocialiteUserResource',
    ];

    foreach ($retired as $name) {
        $resource = 'Modules\\User\\Filament\\Resources\\'.$name;
        expect((new ReflectionMethod($resource, 'canAccess'))->invoke(null))->toBeFalse($name)
            ->and((new ReflectionMethod($resource, 'shouldRegisterNavigation'))->invoke(null))->toBeFalse($name);
    }
});

test('le Resource dei cluster Passport e Socialite restano la UI operativa', function (): void {
    expect(OauthAccessTokenResource::getCluster())->toBe(Passport::class)
        ->and(OauthClientResource::getCluster())->toBe(Passport::class)
        ->and(SocialProviderResource::getCluster())->toBe(Socialite::class)
        ->and(SocialiteUserResource::getCluster())->toBe(Socialite::class);
});

test('ogni duplicato ritirato dichiara il cluster canonico che lo sostituisce', function (): void {
    // #1315 lotto icone/ritirate: cancellazione fisica NON sicura oggi.
    // Le 9 copie in radice sono superficie condivisa del modulo (ADR
    // Quaeris 0249: rimozione solo con prova multi-host e periodo di
    // grazia; il ritiro e' del 2026-12-25), hanno sottoclassi proprie
    // (Pages/Schemas/Tables, 64 file) e riferimenti esterni vivi nei
    // test di segregazione/scope (Issue16372ServicePanelSegregationTest,
    // UserGapAttackCoverageTest). Restano fuori navigazione con
    // canAccess() falso (403) finche' la grazia non scade e i
    // riferimenti non sono migrati ai cluster qui sotto.
    $canonical = [
        'OauthAccessTokenResource' => 'Modules\\User\\Filament\\Clusters\\Passport\\Resources\\OauthAccessTokenResource',
        'OauthAuthCodeResource' => 'Modules\\User\\Filament\\Clusters\\Passport\\Resources\\OauthAuthCodeResource',
        'OauthClientResource' => 'Modules\\User\\Filament\\Clusters\\Passport\\Resources\\OauthClientResource',
        'OauthPersonalAccessClientResource' => 'Modules\\User\\Filament\\Clusters\\Passport\\Resources\\OauthPersonalAccessClientResource',
        'OauthRefreshTokenResource' => 'Modules\\User\\Filament\\Clusters\\Passport\\Resources\\OauthRefreshTokenResource',
        'ClientResource' => 'Modules\\User\\Filament\\Clusters\\Passport\\Resources\\OauthClientResource',
        'PersonalAccessTokenResource' => 'Modules\\User\\Filament\\Clusters\\Passport\\Resources\\OauthAccessTokenResource',
        'SocialProviderResource' => 'Modules\\User\\Filament\\Clusters\\Socialite\\Resources\\SocialProviderResource',
        'SocialiteUserResource' => 'Modules\\User\\Filament\\Clusters\\Socialite\\Resources\\SocialiteUserResource',
    ];

    foreach ($canonical as $name => $clusterResource) {
        $retired = 'Modules\\User\\Filament\\Resources\\'.$name;
        expect(class_exists($clusterResource))->toBeTrue($clusterResource)
            ->and($clusterResource::getCluster())->not->toBeNull($clusterResource)
            ->and((new ReflectionClass($retired))->getDocComment())->toContain('@deprecated')
            ->and((new ReflectionClass($retired))->getDocComment())->toContain($clusterResource);
    }
});
