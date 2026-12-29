<?php

declare(strict_types=1);

use Modules\User\Tests\TestCase;

/*
 * Vetrina D1 (#1298 round5, story 6225): `/{lingua}` senza contenuto CMS
 * `home` rendeva solo header/nav (nessun h1, axe page-has-heading-one).
 * Ora mostra la vetrina del tema; con contenuto CMS resta il marketing.
 */
uses(TestCase::class);

test('FO: home senza contenuto CMS mostra vetrina con h1 e main', function (): void {
    $response = $this->get('/it');

    $response->assertOk();
    $html = (string) $response->getContent();
    expect(substr_count($html, '<h1'))->toBe(1)
        ->and($html)->toContain('<main');
});
