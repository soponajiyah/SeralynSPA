<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoomSeeder extends Seeder
{
    public function run(): void
    {
        $rooms = [];

        for ($i = 1; $i <= 7; $i++) {
            $rooms[] = [
                'tipe_kamar' => 'Serenity Room',
                'nomor_kamar' => 'Serenity Room ' . $i,
                'status' => 'available',
                'biaya_tambahan' => 0,
                'keterangan' => 'Private Serenity treatment room',
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        for ($i = 1; $i <= 5; $i++) {
            $rooms[] = [
                'tipe_kamar' => 'Harmony Room',
                'nomor_kamar' => 'Harmony Room ' . $i,
                'status' => 'available',
                'biaya_tambahan' => 20000,
                'keterangan' => 'Private Harmony treatment room',
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        foreach ($rooms as $room) {
            DB::table('rooms')->updateOrInsert(
                ['nomor_kamar' => $room['nomor_kamar']],
                $room
            );
        }
    }
}