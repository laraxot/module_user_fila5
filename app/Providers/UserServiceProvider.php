<?php

declare(strict_types=1);
/**
 * ----.
 */

namespace Modules\User\Providers;

use Illuminate\Auth\AuthManager;
use Illuminate\Auth\EloquentUserProvider;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\Hashing\Hasher;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Schedule;
use Illuminate\Validation\Rules\Password;
use Modules\Notify\Emails\SpatieEmail;
use Modules\User\Actions\Auth\BuildActiveUserProviderAction;
use Modules\User\Actions\Auth\BuildApiLoginLimitAction;
use Modules\User\Actions\Auth\BuildPasswordResetUrlAction;
use Modules\User\Actions\Auth\EnsureResetPasswordMailTemplateAction;
use Modules\User\Actions\Auth\GetNotifiableEmailAction;
use Modules\User\Datas\PasswordData;
use Modules\User\Models\BaseUser;
use Modules\User\Models\Policies\UserPolicy;
use Modules\Xot\Contracts\UserContract;
use Modules\Xot\Providers\XotBaseServiceProvider;
use Webmozart\Assert\Assert;

class UserServiceProvider extends XotBaseServiceProvider
{
    public string $name = 'User';

    protected string $module_dir = __DIR__;

    protected string $module_ns = __NAMESPACE__;

    #[\Override]
    public function boot(): void
    {
        parent::boot();
        $this->registerLivewireAuthWidgets();
        $this->registerApiLoginRateLimiter();
        $this->registerPasswordRules();
        $this->registerPulse();
        $this->registerMailsNotification();
        $this->registerPolicies();
        $this->registerRetentionSchedules();
    }

    #[\Override]
    public function register(): void
    {
        parent::register();
        $this->registerActiveUserProvider();
        // $this->registerTeamModelBindings();
    }

    /**
     * Retention log accessi e activity log (module_quaeris_fila5#165, REQ-27).
     *
     * `AuthenticationLog::prunable()` usa `user.retention.authentication_log_days` (default 365).
     * Senza schedule le righe restavano per sempre.
     */
    protected function registerRetentionSchedules(): void
    {
        Schedule::command('model:prune', [
            '--model' => [
                \Modules\User\Models\AuthenticationLog::class,
            ],
        ])
            ->daily()
            ->withoutOverlapping()
            ->appendOutputTo(storage_path('logs/model-prune.log'));

        // Spatie activitylog: solo se il comando è registrato nel progetto.
        Schedule::command('activitylog:clean')
            ->daily()
            ->withoutOverlapping()
            ->appendOutputTo(storage_path('logs/activitylog-clean.log'));
    }

    public function registerMailsNotification(): void
    {
        // Vendor contract: toMailUsing callback receives mixed $notifiable.
        ResetPassword::toMailUsing(function (mixed $notifiable, string $token): SpatieEmail {
            Assert::isInstanceOf($notifiable, Model::class);
            app(EnsureResetPasswordMailTemplateAction::class)->execute();
            $email = new SpatieEmail($notifiable, EnsureResetPasswordMailTemplateAction::SLUG);
            $emailAddress = app(GetNotifiableEmailAction::class)->execute($notifiable);
            $email->mergeData([
                'token' => $token,
                'reset_password_url' => app(BuildPasswordResetUrlAction::class)->execute($token, $emailAddress),
            ]);

            if ($emailAddress === null) {
                Log::error('SpatieEmail: Destinatario email non trovato', [
                    'notifiable_class' => $notifiable::class,
                    'notifiable_id' => $notifiable->id ?? 'unknown',
                ]);

                return $email;
            }

            $email->to($emailAddress);

            return $email;
        });

        VerifyEmail::toMailUsing(function (mixed $notifiable, string $url): SpatieEmail {
            Assert::isInstanceOf($notifiable, Model::class);
            $email = new SpatieEmail($notifiable, 'verify-email');
            $email->mergeData([
                'verification_url' => $url,
            ]);

            $emailAddress = app(GetNotifiableEmailAction::class)->execute($notifiable);

            if ($emailAddress !== null) {
                $email->to($emailAddress);
            }

            return $email;
        });
    }

    public function registerPulse(): void
    {
        $this->app->booted(static function (): void {
            Gate::define('viewPulse', static fn (?UserContract $user = null): bool => $user instanceof UserContract && $user->hasRole('super-admin'));
        });
    }

    public function registerPasswordRules(): void
    {
        Password::defaults(function (): Password {
            $pwd = PasswordData::make();

            return $pwd->getPasswordRule();
        });
    }

    protected function registerActiveUserProvider(): void
    {
        $install = static function (AuthManager $auth): void {
            $auth->provider('eloquent', static function (Application $app, array $config): EloquentUserProvider {
                $model = $config['model'] ?? null;
                Assert::stringNotEmpty($model, 'auth.providers.*.model must be a class name.');
                $hasher = $app->make('hash');
                Assert::isInstanceOf($hasher, Hasher::class);

                return app(BuildActiveUserProviderAction::class)->execute($hasher, $model);
            });
            $auth->forgetGuards();
        };

        if ($this->app->resolved('auth')) {
            $auth = $this->app->make('auth');
            Assert::isInstanceOf($auth, AuthManager::class);
            $install($auth);

            return;
        }

        $this->app->afterResolving('auth', static function (mixed $auth) use ($install): void {
            if ($auth instanceof AuthManager) {
                $install($auth);
            }
        });
    }

    protected function registerApiLoginRateLimiter(): void
    {
        RateLimiter::for('user-login', static fn (Request $request): Limit => app(BuildApiLoginLimitAction::class)->execute($request));
    }

    protected function registerLivewireAuthWidgets(): void
    {
        // Livewire v4 auto-discovers components
    }

    protected function registerPolicies(): void
    {
        Gate::policy(BaseUser::class, UserPolicy::class);
    }
}
