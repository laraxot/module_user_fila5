<?php

declare(strict_types=1);

use Illuminate\Database\Schema\Blueprint;
use Modules\Xot\Database\Migrations\XotBaseMigration;

return new class extends XotBaseMigration
{
    public function up(): void
    {
        $this->tableUpdate(static function (Blueprint $table): void {
            if (! $this->hasColumn('app_authentication_secret')) {
                $table->text('app_authentication_secret')->nullable();
            }

            if (! $this->hasColumn('app_authentication_recovery_codes')) {
                $table->text('app_authentication_recovery_codes')->nullable();
            }
        });
    }
};
