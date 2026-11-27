<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('reservations')) {
            return;
        }

        $addNamaPelanggan = !Schema::hasColumn('reservations', 'nama_pelanggan');
        $addNoTelepon = !Schema::hasColumn('reservations', 'no_telepon');
        $addEmailPelanggan = !Schema::hasColumn('reservations', 'email_pelanggan');
        $addAlamat = !Schema::hasColumn('reservations', 'alamat');

        Schema::table('reservations', function (Blueprint $table) use (
            $addNamaPelanggan,
            $addNoTelepon,
            $addEmailPelanggan,
            $addAlamat
        ) {
            if ($addNamaPelanggan) {
                $table->string('nama_pelanggan', 200)->nullable();
            }

            if ($addNoTelepon) {
                $table->string('no_telepon', 20)->nullable();
            }

            if ($addEmailPelanggan) {
                $table->string('email_pelanggan', 100)->nullable();
            }

            if ($addAlamat) {
                $table->text('alamat')->nullable();
            }
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('reservations')) {
            return;
        }

        $columns = array_values(array_filter([
            Schema::hasColumn('reservations', 'nama_pelanggan') ? 'nama_pelanggan' : null,
            Schema::hasColumn('reservations', 'no_telepon') ? 'no_telepon' : null,
            Schema::hasColumn('reservations', 'email_pelanggan') ? 'email_pelanggan' : null,
            Schema::hasColumn('reservations', 'alamat') ? 'alamat' : null,
        ]));

        if ($columns !== []) {
            Schema::table('reservations', function (Blueprint $table) use ($columns) {
                $table->dropColumn($columns);
            });
        }
    }
};
