<?php

declare(strict_types=1);

use Illuminate\Database\Schema\Blueprint;
use Modules\User\Models\GuestAccessLink;
use Modules\Xot\Database\Migrations\XotBaseMigration;

/**
 * Migrazione unica di `guest_access_links`. Migrata da dade1987/gestionale_commesse (iTER7) con permesso dell'autore,
 * adattata ai confini Laraxot.
 *
 * Rigira con timestamp nuovo (prima 2026_12_23_120001) perche' `tenant_id` era intero mentre `tenants.id` e' una
 * stringa (base_quaeris_fila5#1313, stesso difetto della #1312).
 */
return new class extends XotBaseMigration
{
    protected ?string $model_class = GuestAccessLink::class;

    public function up(): void
    {
        $this->tableCreate(static function (Blueprint $table): void {
            $table->id();
            $table->string('tenant_id', 36)->nullable()->index();
            $table->unsignedBigInteger('customer_id')->index();
            $table->string('purpose', 64)->index();
            $table->string('subject_type')->nullable();
            $table->unsignedBigInteger('subject_id')->nullable()->index();
            $table->string('token_hash', 64)->unique();
            $table->timestamp('expires_at')->nullable();
            $table->timestamp('used_at')->nullable();
            $table->timestamp('revoked_at')->nullable();
        });

        $this->tableUpdate(function (Blueprint $table): void {
            if ($this->isIntegerColumn('tenant_id')) {
                $table->string('tenant_id', 36)->nullable()->change();
            }
            $this->updateTimestamps($table);
        });
    }

    /** Vuoto di proposito: quello ereditato eliminerebbe la tabella, che esisteva prima di questa versione della migrazione. */
    public function down(): void
    {
    }
};
