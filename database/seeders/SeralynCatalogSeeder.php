<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SeralynCatalogSeeder extends Seeder
{
    public function run(): void
    {
        /*
        |--------------------------------------------------------------------------
        | ROOMS
        |--------------------------------------------------------------------------
        */

        $rooms = [];

        for ($i = 1; $i <= 7; $i++) {
            $rooms[] = [
                'tipe_kamar' => 'Serenity Room',
                'nomor_kamar' => 'Serenity Room ' . $i,
                'status' => 'active',
                'keterangan' => 'Private Serenity treatment room',
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        for ($i = 1; $i <= 6; $i++) {
            $rooms[] = [
                'tipe_kamar' => 'Harmony Room',
                'nomor_kamar' => 'Harmony Room ' . $i,
                'status' => 'active',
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

        /*
        |--------------------------------------------------------------------------
        | TREATMENTS
        |--------------------------------------------------------------------------
        | Nama, durasi, dan harga diambil dari koleksi treatment
        | yang sudah ada pada halaman reservasi lama.
        */

        $treatments = [
            [
                'nama_treatment' => 'Serenity Head & Shoulder Escape',
                'durasi' => 60,
                'harga' => 300000,
                'foto' => 'serenity head&shoulder.jpg',
            ],
            [
                'nama_treatment' => 'Foot Harmony Reflexology',
                'durasi' => 60,
                'harga' => 260000,
                'foto' => 'foot harmony reflexology.jpg',
            ],
            [
                'nama_treatment' => 'Lavender Dream Hand Ritual',
                'durasi' => 60,
                'harga' => 260000,
                'foto' => 'Lavender Dream Hand Ritual.jpg',
            ],
            [
                'nama_treatment' => 'Golden Jasmine Relaxation',
                'durasi' => 40,
                'harga' => 330000,
                'foto' => 'Golden Jasmine Relaxation.jpg',
            ],
            [
                'nama_treatment' => 'Warm Candle Therapy',
                'durasi' => 60,
                'harga' => 420000,
                'foto' => 'warm candle.jpg',
            ],
            [
                'nama_treatment' => 'Refreshing Herbal Compress',
                'durasi' => 60,
                'harga' => 380000,
                'foto' => 'refreshing herbal compress.jpg',
            ],
            [
                'nama_treatment' => 'Volcanic Hot Stone Escape',
                'durasi' => 60,
                'harga' => 480000,
                'foto' => 'Volcanic Hot Stone Escape.jpg',
            ],
            [
                'nama_treatment' => 'Royal Bamboo Harmony Massage',
                'durasi' => 75,
                'harga' => 550000,
                'foto' => 'Royal Bamboo Harmony Massage.jpg',
            ],
            [
                'nama_treatment' => 'Diamond Glow Facial',
                'durasi' => 80,
                'harga' => 650000,
                'foto' => 'Diamond Glow Facial.jpg',
            ],
            [
                'nama_treatment' => 'Ultimate Collagen Lift Therapy',
                'durasi' => 80,
                'harga' => 720000,
                'foto' => 'Ultimate Collagen Lift Therapy.jpg',
            ],
            [
                'nama_treatment' => 'Platinum Youth Infusion',
                'durasi' => 60,
                'harga' => 780000,
                'foto' => 'Platinum Youth Infusion.jpg',
            ],
            [
                'nama_treatment' => 'Royal Coconut Body Polish',
                'durasi' => 60,
                'harga' => 490000,
                'foto' => 'Royal Coconut Body Polish.jpg',
            ],
            [
                'nama_treatment' => 'Tropical Sea Salt Body Scrub',
                'durasi' => 60,
                'harga' => 520000,
                'foto' => 'Tropical Sea Salt Body Scrub.jpg',
            ],
            [
                'nama_treatment' => 'Golden Clay Purifying Body Mask',
                'durasi' => 75,
                'harga' => 620000,
                'foto' => 'Golden Clay Purifying Body Mask.jpg',
            ],
            [
                'nama_treatment' => 'Royal Milk Body Wrap Ceremony',
                'durasi' => 150,
                'harga' => 1250000,
                'foto' => 'Royal Milk Body Wrap Ceremony.jpg',
            ],
            [
                'nama_treatment' => 'Sakura Head Spa Ritual',
                'durasi' => 150,
                'harga' => 1650000,
                'foto' => 'Japanese Sakura Healing Ritual.jpg',
            ],
            [
                'nama_treatment' => 'Ginseng Scalp Rejuvenation',
                'durasi' => 150,
                'harga' => 1750000,
                'foto' => 'Korean Ginseng Scalp Rejuvenation.jpg',
            ],
            [
                'nama_treatment' => 'Royal Harmony Massage',
                'durasi' => 150,
                'harga' => 1850000,
                'foto' => 'Thai Harmony Massage.jpg',
            ],
        ];

        foreach ($treatments as $treatment) {
            DB::table('treatments')->updateOrInsert(
                ['nama_treatment' => $treatment['nama_treatment']],
                [
                    'kategori' => 'Spa Treatment',
                    'deskripsi' => $treatment['nama_treatment'],
                    'durasi' => $treatment['durasi'],
                    'harga' => $treatment['harga'],
                    'foto' => $treatment['foto'],
                    'status' => 'active',
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );
        }
    }
}