<?php

declare(strict_types=1);

use Illuminate\Database\Schema\Blueprint;
use Modules\User\Models\User;
use Modules\Xot\Database\Migrations\XotBaseMigration;

/**
 * Colonne di Filament MFA (app authentication + recovery codes) sulla tabella utenti, in modo additivo e idempotente.
 *
 * `$model_class` e' esplicito perche' `XotBaseMigration::getModelClass()` deduce il modello solo da `create_*_table`;
 * la closure non e' `static` perche' usa `$this->hasColumn()`.
 *
 * @see Modules/User/docs/bmad/stories/0001-merge-laraxot-dev-tenant-scope-policy.story.md
 */
return new class extends XotBaseMigration
{
    protected ?string $model_class = User::class;

    public function up(): void
    {
        $this->tableUpdate(function (Blueprint $table): void {
            if (! $this->hasColumn('app_authentication_secret')) {
                $table->text('app_authentication_secret')->nullable();
            }

            if (! $this->hasColumn('app_authentication_recovery_codes')) {
                $table->text('app_authentication_recovery_codes')->nullable();
            }
        });
    }
};
