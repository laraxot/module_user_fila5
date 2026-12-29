<?php

declare(strict_types=1);

namespace Modules\User\Filament\Clusters;

use Modules\User\Enums\UserNavigationGroup;
use Modules\Xot\Filament\Clusters\XotBaseCluster;

/**
 * Cluster Appearance per raggruppare pagine di personalizzazione aspetto.
 *
 * ⚠️ IMPORTANTE: Estende XotBaseCluster, MAI Filament\Clusters\Cluster direttamente!
 *
 * @see XotBaseCluster
 */
class Appearance extends XotBaseCluster
{
    /**
     * RITIRATO (#1315 lotto B): tutte le sue pagine hanno il salvataggio non
     * implementato, quindi il cluster non compare nel menu e non si apre.
     */
    public static function canAccess(): bool
    {
        return false;
    }

    public static function shouldRegisterNavigation(): bool
    {
        return false;
    }
    /**
     * @see Modules/User/docs/admin-panel-navigation.md
     */
    public static function getNavigationGroup(): UserNavigationGroup
    {
        return UserNavigationGroup::Settings;
    }
}
