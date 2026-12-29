<?php

declare(strict_types=1);

use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Notifications\Events\NotificationSending;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Queue;
use Livewire\Livewire;
use Modules\User\Actions\Auth\SendPasswordResetLinkAction;
use Modules\User\Database\Factories\UserFactory;
use Modules\User\Filament\Widgets\Auth\ForgotPasswordWidget;
use Modules\User\Tests\TestCase;
use Spatie\QueueableAction\ActionJob;

uses(TestCase::class);

/*
 * #1310: con l'invio dentro la richiesta la risposta durava di piu' per un indirizzo registrato. Ora la pagina mette in
 * coda la stessa richiesta per ogni indirizzo; token e mail nascono nel worker.
 */

function askPasswordLink(string $email): void
{
    $form = Livewire::test(ForgotPasswordWidget::class);
    $form->set('data.email', $email);
    $form->call('sendResetLink');
    $form->assertHasNoErrors();
    $form->assertSet('sent', true);
}

test('the page does the same work for a registered and an unknown address', function (): void {
    Queue::fake();
    Notification::fake();
    $user = UserFactory::new()->createOne();
    $unknown = 'sconosciuto-'.uniqid().'@example.test';
    app()->setLocale('en');

    askPasswordLink((string) $user->email);
    askPasswordLink($unknown);

    $parameters = [];
    foreach (Queue::pushed(ActionJob::class) as $job) {
        if ($job instanceof ActionJob && $job->displayName() === SendPasswordResetLinkAction::class) {
            $parameters[] = $job->parameters();
        }
    }
    expect($parameters)->toBe([[$user->email, 'en'], [$unknown, 'en']]);
    // Nemmeno il token nasce nella richiesta: cifrarlo e scriverlo e' il tempo che rivelava l'account.
    expect(Password::getRepository()->recentlyCreatedToken($user))->toBeFalse();
    Notification::assertNothingSent();
});

test('the worker sends a valid link in the language of the page and puts its own language back', function (): void {
    $user = UserFactory::new()->createOne();
    app()->setLocale('it');
    $sent = [];
    // `false` ferma la mail vera dopo aver letto lingua e token.
    Event::listen(NotificationSending::class, static function (NotificationSending $event) use (&$sent): bool {
        if ($event->notification instanceof ResetPassword) {
            $sent[] = [app()->getLocale(), $event->notification->token];
        }

        return false;
    });

    app(SendPasswordResetLinkAction::class)->execute((string) $user->email, 'de');

    expect($sent)->toHaveCount(1)
        ->and($sent[0][0])->toBe('de')
        ->and(Password::tokenExists($user, $sent[0][1]))->toBeTrue()
        ->and(app()->getLocale())->toBe('it');
});

test('an unknown address receives nothing', function (): void {
    Notification::fake();

    app(SendPasswordResetLinkAction::class)->execute('sconosciuto-'.uniqid().'@example.test', 'it');

    Notification::assertNothingSent();
});

test('a retry waits longer than the broker brake, or it would send nothing', function (): void {
    $action = app(SendPasswordResetLinkAction::class);
    $brake = config('auth.passwords.users.throttle');

    expect($action->tries)->toBe(3)
        // Le attese arrivano al job solo se nasce dall'oggetto, come fa `onQueue()`.
        ->and((new ActionJob($action, ['a@example.test', 'it']))->backoff())->toBe($action->backoff)
        ->and(min($action->backoff))->toBeGreaterThan(is_int($brake) ? $brake : 60);
});
