<?php

declare(strict_types=1);

use Modules\User\Actions\Auth\ResetAppAuthenticationAction;
use Modules\User\Filament\Resources\UserResource\Pages\ListUsers;
use Modules\User\Models\Role;
use Modules\User\Models\User;
use Modules\User\Tests\TestCase;
use Spatie\Activitylog\Models\Activity;

use function Pest\Laravel\actingAs;
use function Pest\Livewire\livewire;

uses(TestCase::class);

/*
 * Discussioni #601 e #787: dal pannello il reset della 2FA chiede il riferimento della richiesta con la verifica
 * dell'identita', come il comando `user:reset-mfa --ticket`, e lo scrive nel registro attivita'.
 */

beforeEach(function (): void {
    config()->set('activitylog.enabled', true);
    $this->setupFilamentAdminPanel();
    $admin = User::factory()->createOne(['email' => 'admin-ticket.'.uniqid().'@example.com']);
    Role::firstOrCreate(['name' => 'super-admin', 'guard_name' => 'web']);
    $admin->assignRole('super-admin');
    actingAs($admin);
    $this->target = User::factory()->createOne(['email' => 'target-ticket.'.uniqid().'@example.com']);
    $this->target->saveAppAuthenticationSecret('JBSWY3DPEHPK3PXP');
});

test('senza riferimento, o con un\'email al suo posto, il reset non parte', function (mixed $ticket): void {
    livewire(ListUsers::class)
        ->callTableAction('reset_two_factor', $this->target, ['ticket' => $ticket])
        ->assertHasTableActionErrors(['ticket']);

    expect($this->target->refresh()->getAppAuthenticationSecret())->not->toBeNull();
})->with([null, '', 'mario@example.com', 'due parole']);

test('con il riferimento il reset avviene e il registro lo riporta', function (): void {
    livewire(ListUsers::class)
        ->callTableAction('reset_two_factor', $this->target, ['ticket' => 'RICH-2026/15'])
        ->assertHasNoTableActionErrors();

    $row = Activity::query()->where('description', ResetAppAuthenticationAction::LOG_EVENT)
        ->where('subject_id', $this->target->getKey())->latest('id')->first();
    expect($this->target->refresh()->getAppAuthenticationSecret())->toBeNull()
        ->and($row?->getAttribute('properties'))->toMatchArray(['channel' => 'panel', 'ticket' => 'RICH-2026/15']);
});
