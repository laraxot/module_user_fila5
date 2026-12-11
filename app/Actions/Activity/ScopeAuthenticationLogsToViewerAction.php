<?php

declare(strict_types=1);

namespace Modules\User\Actions\Activity;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Modules\User\Models\AuthenticationLog;
use Modules\Xot\Contracts\UserContract;
use Spatie\QueueableAction\QueueableAction;

/**
 * Limits authentication logs to the current user and users sharing one of
 * the current user's tenants. Super-admin keeps the existing global view.
 *
 * @phpstan-return Builder<AuthenticationLog>
 */
final class ScopeAuthenticationLogsToViewerAction
{
    use QueueableAction;

    /**
     * @phpstan-return Builder<AuthenticationLog>
     */
    public function execute(?UserContract $viewer = null): Builder
    {
        $viewer ??= Auth::user();
        $query = AuthenticationLog::query();

        if (! $viewer instanceof UserContract) {
            return $query->whereRaw('1 = 0');
        }

        if ($viewer->hasRole('super-admin')) {
            return $query;
        }

        $viewerIdentifier = $viewer->getAuthIdentifier();
        if (! is_int($viewerIdentifier) && ! is_string($viewerIdentifier)) {
            return $query->whereRaw('1 = 0');
        }

        $userIds = [(string) $viewerIdentifier];

        foreach ($viewer->tenants()->with('users')->get() as $tenant) {
            $tenantUsers = $tenant->getRelationValue('users');
            if (! is_iterable($tenantUsers)) {
                continue;
            }

            foreach ($tenantUsers as $tenantUser) {
                if ($tenantUser instanceof UserContract) {
                    $userId = $tenantUser->getAuthIdentifier();
                    if (is_int($userId) || is_string($userId)) {
                        $userIds[] = (string) $userId;
                    }
                }
            }
        }

        return $query
            ->where('authenticatable_type', $viewer->getMorphClass())
            ->whereIn('authenticatable_id', array_values(array_unique($userIds)));
    }

    /**
     * Apply the viewer scope to a resource query whose model type is intentionally broad,
     * as required by Filament's base resource contract.
     *
     * @param  Builder<Model>  $query
     * @return Builder<Model>
     */
    public function executeForResource(?UserContract $viewer, Builder $query): Builder
    {
        $viewer ??= Auth::user();

        if (! $viewer instanceof UserContract) {
            return $query->whereRaw('1 = 0');
        }

        if ($viewer->hasRole('super-admin')) {
            return $query;
        }

        $viewerIdentifier = $viewer->getAuthIdentifier();
        if (! is_int($viewerIdentifier) && ! is_string($viewerIdentifier)) {
            return $query->whereRaw('1 = 0');
        }

        $userIds = [(string) $viewerIdentifier];
        foreach ($viewer->tenants()->with('users')->get() as $tenant) {
            $tenantUsers = $tenant->getRelationValue('users');
            if (! is_iterable($tenantUsers)) {
                continue;
            }

            foreach ($tenantUsers as $tenantUser) {
                if (! $tenantUser instanceof UserContract) {
                    continue;
                }

                $userId = $tenantUser->getAuthIdentifier();
                if (is_int($userId) || is_string($userId)) {
                    $userIds[] = (string) $userId;
                }
            }
        }

        return $query
            ->where('authenticatable_type', $viewer->getMorphClass())
            ->whereIn('authenticatable_id', array_values(array_unique($userIds)));
    }
}
