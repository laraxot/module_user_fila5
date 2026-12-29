<?php

declare(strict_types=1);

use Illuminate\Database\Schema\Blueprint;
use Modules\User\Models\TenantUser;
use Modules\Xot\Database\Migrations\XotBaseMigration;

/**
 * Aggiunge `tenant_user.role`, interrogata da colonna e filtro di
 * TenantUsersTable ma mai creata (nella create era commentata): su DB
 * migrato da zero l'apertura dell'elenco fallisce con colonna assente
 * (story 6261, rosso PanelTablesRunQueriesTest).
 *
 * Solo aggiunta nullable con guardia hasColumn: dati esistenti intatti.
 */
return new class extends XotBaseMigration
{
    protected ?string $model_class = TenantUser::class;

    public function up(): void
    {
        $this->tableUpdate(function (Blueprint $table): void {
            if (! $this->hasColumn('role')) {
                $table->string('role')->nullable();
            }
        });
    }
};
