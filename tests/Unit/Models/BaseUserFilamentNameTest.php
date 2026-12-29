<?php

declare(strict_types=1);

namespace Modules\User\Tests\Unit\Models;

use Modules\User\Tests\TestCase;
use Modules\User\Tests\Unit\Models\Fixtures\TestBaseUser;

uses(TestCase::class);

/**
 * BaseUser::getFilamentName(): `first_name`/`last_name` sono il nome anagrafico, `name` il nome
 * completo o un identificativo generato dall'email. Prima i tre campi si concatenavano e con tutti
 * e tre valorizzati il nome si ripeteva («Giulia Rossi Giulia Rossi»). Rif: laraxot/base_roosko_fila5#17.
 */
function filamentNameOf(?string $name, ?string $firstName, ?string $lastName, ?string $email = null): string
{
    $user = new TestBaseUser;
    $user->setRawAttributes(array_filter(
        ['name' => $name, 'first_name' => $firstName, 'last_name' => $lastName, 'email' => $email],
        static fn (?string $value): bool => $value !== null,
    ));

    return $user->getFilamentName();
}

it('shows the display name once', function (?string $name, ?string $firstName, ?string $lastName, ?string $email, string $expected): void {
    expect(filamentNameOf($name, $firstName, $lastName, $email))->toBe($expected);
})->with([
    'all three filled, same person' => ['Giulia Rossi', 'Giulia', 'Rossi', null, 'Giulia Rossi'],
    'name is a generated identifier' => ['giulia-1', 'Giulia', 'Rossi', null, 'Giulia Rossi'],
    'name holds only the first name (Socialite)' => ['Giulia', 'Giulia', 'Rossi', null, 'Giulia Rossi'],
    'name more complete than first name alone' => ['Giulia Rossi', 'Giulia', null, null, 'Giulia Rossi'],
    'identifier does not win over first name by substring' => ['giulia-1', 'Giulia', null, null, 'Giulia'],
    'only first and last name' => [null, 'Giulia', 'Rossi', null, 'Giulia Rossi'],
    'only last name' => [null, '', 'Rossi', null, 'Rossi'],
    'only name' => ['Giulia Rossi', null, null, null, 'Giulia Rossi'],
    'extra spaces collapsed' => ['  ', ' Giulia ', '  Rossi ', null, 'Giulia Rossi'],
    'case differences do not duplicate' => ['GIULIA ROSSI', 'Giulia', 'Rossi', null, 'GIULIA ROSSI'],
    'email when no name at all' => [null, null, null, 'giulia@example.test', 'giulia@example.test'],
    'fallback when nothing is set' => [null, null, null, null, 'User'],
]);

it('does not run the name accessor, which would generate and save an identifier', function (): void {
    $user = new TestBaseUser;
    $user->setRawAttributes(['id' => 7, 'first_name' => null, 'last_name' => null, 'email' => 'giulia@example.test']);

    expect($user->getFilamentName())->toBe('giulia@example.test')
        ->and($user->getAttributes())->not->toHaveKey('name');
});
