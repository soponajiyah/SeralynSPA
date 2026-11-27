<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('schedules', function (Blueprint $table) {
            $table->dropForeign(['therapist_id']);
            $table->dropColumn('therapist_id');
        });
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