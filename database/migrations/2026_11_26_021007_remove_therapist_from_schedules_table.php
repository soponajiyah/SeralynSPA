<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('schedules')) {
            return;
        }

        // Periksa apakah kolom therapist_id masih tersedia.
        if (Schema::hasColumn('schedules', 'therapist_id')) {

            // Periksa apakah foreign key benar-benar ada.
            $foreignKey = DB::selectOne("
                SELECT CONSTRAINT_NAME
                FROM information_schema.KEY_COLUMN_USAGE
                WHERE TABLE_SCHEMA = DATABASE()
                AND TABLE_NAME = 'schedules'
                AND COLUMN_NAME = 'therapist_id'
                AND REFERENCED_TABLE_NAME IS NOT NULL
                LIMIT 1
            ");

            // Hapus foreign key hanya jika ditemukan.
            if ($foreignKey) {
                Schema::table('schedules', function (Blueprint $table) use ($foreignKey) {
                    $table->dropForeign($foreignKey->CONSTRAINT_NAME);
                });
            }

            // Hapus kolom therapist_id.
            Schema::table('schedules', function (Blueprint $table) {
                $table->dropColumn('therapist_id');
            });
        }
    }

    public function down(): void
    {
        if (
            Schema::hasTable('schedules') &&
            Schema::hasTable('therapists') &&
            !Schema::hasColumn('schedules', 'therapist_id')
        ) {
            Schema::table('schedules', function (Blueprint $table) {
                $table->unsignedInteger('therapist_id')->nullable();

                $table->foreign('therapist_id')
                    ->references('therapist_id')
                    ->on('therapists')
                    ->nullOnDelete();
            });
        }
    }
};
