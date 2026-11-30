<?php

namespace Tests\Feature;

use App\Models\Room;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Tests\TestCase;

class ReservationAvailabilityHardenTest extends TestCase
{
    use DatabaseMigrations;

    private function seedRooms()
    {
        $rooms = [];
        for ($i = 1; $i <= 7; $i++) {
            $rooms[] = [
                'tipe_kamar' => 'Serenity Room',
                'nomor_kamar' => 'Serenity Room ' . $i,
                'status' => 'active',
                'keterangan' => 'Private Serenity treatment room',
            ];
        }
        for ($i = 1; $i <= 6; $i++) {
            $rooms[] = [
                'tipe_kamar' => 'Harmony Room',
                'nomor_kamar' => 'Harmony Room ' . $i,
                'status' => 'active',
                'keterangan' => 'Private Harmony treatment room',
            ];
        }
        foreach ($rooms as $room) {
            Room::create($room);
        }
    }

    private function seedTreatments()
    {
        $treatments = [
            ['nama_treatment' => 'Serenity Head & Shoulder Escape', 'durasi' => 60, 'harga' => '300000'],
            ['nama_treatment' => 'Foot Harmony Reflexology', 'durasi' => 60, 'harga' => '260000'],
            ['nama_treatment' => 'Lavender Dream Hand Ritual', 'durasi' => 60, 'harga' => '260000'],
            ['nama_treatment' => 'Golden Jasmine Relaxation', 'durasi' => 40, 'harga' => '330000'],
            ['nama_treatment' => 'Warm Candle Therapy', 'durasi' => 60, 'harga' => '420000'],
            ['nama_treatment' => 'Refreshing Herbal Compress', 'durasi' => 60, 'harga' => '380000'],
            ['nama_treatment' => 'Volcanic Hot Stone Escape', 'durasi' => 60, 'harga' => '480000'],
            ['nama_treatment' => 'Royal Bamboo Harmony Massage', 'durasi' => 75, 'harga' => '550000'],
            ['nama_treatment' => 'Diamond Glow Facial', 'durasi' => 80, 'harga' => '650000'],
            ['nama_treatment' => 'Ultimate Collagen Lift Therapy', 'durasi' => 80, 'harga' => '720000'],
            ['nama_treatment' => 'Platinum Youth Infusion', 'durasi' => 60, 'harga' => '780000'],
            ['nama_treatment' => 'Royal Coconut Body Polish', 'durasi' => 60, 'harga' => '490000'],
            ['nama_treatment' => 'Tropical Sea Salt Body Scrub', 'durasi' => 60, 'harga' => '520000'],
            ['nama_treatment' => 'Golden Clay Purifying Body Mask', 'durasi' => 75, 'harga' => '620000'],
            ['nama_treatment' => 'Royal Milk Body Wrap Ceremony', 'durasi' => 150, 'harga' => '1250000'],
            ['nama_treatment' => 'Sakura Head Spa Ritual', 'durasi' => 150, 'harga' => '1650000'],
            ['nama_treatment' => 'Ginseng Scalp Rejuvenation', 'durasi' => 150, 'harga' => '1750000'],
            ['nama_treatment' => 'Royal Harmony Massage', 'durasi' => 150, 'harga' => '1850000'],
        ];
        foreach ($treatments as $t) {
            \App\Models\Treatment::create([
                'nama_treatment' => $t['nama_treatment'],
                'kategori' => 'Spa Treatment',
                'deskripsi' => $t['nama_treatment'],
                'durasi' => $t['durasi'],
                'harga' => $t['harga'],
                'foto' => 'serenity head&shoulder.jpg',
                'status' => 'active',
            ]);
        }
    }

    private function createCustomer($email)
    {
        return User::create([
            'nama' => 'Customer A',
            'email' => $email,
            'password' => bcrypt('password123'),
            'no_telepon' => '0811111111',
            'role' => 'customer',
        ]);
    }

    public function test_same_room_same_time_is_blocked_for_other_customers()
    {
        $this->seedRooms();
        $this->seedTreatments();

        $first = $this->createCustomer('first@test.com');
        $second = $this->createCustomer('second@test.com');

        $this->actingAs($first);
        $this->post('/customer/reservation', [
            'treatment_ids' => [1],
            'tanggal' => '2026-12-12',
            'jam_mulai' => '12:00',
            'room_id' => 2,
            'additional_minutes' => 0,
            'nama_pelanggan' => 'Pelanggan Pertama',
            'no_telepon' => '0811111111',
            'email_pelanggan' => 'first@test.com',
            'alamat' => 'Alamat Pertama',
            'catatan' => null,
        ]);

        $this->dumpBookedCount(2);

        $this->actingAs($second);
        $response = $this->get('/reservation/available-schedules?tanggal=2026-12-12&durasi=60');

        $slots = $response->json();
        $slot = $this->findSlot($slots, '12:00', '13:00');
        $this->assertNotNull($slot, 'Slot 12:00-13:00 should still be listed globally.');

        $room2 = $this->findRoom($slot['rooms'], 2);
        $this->assertFalse(
            $room2['available'],
            'Serenity Room 2 should be UNAVAILABLE to the 2nd customer at 12:00-13:00.'
        );
    }

    public function test_same_room_at_different_time_still_available()
    {
        $this->seedRooms();
        $this->seedTreatments();

        $customer = $this->createCustomer('same@test.com');
        $this->actingAs($customer);

        $this->post('/customer/reservation', [
            'treatment_ids' => [1],
            'tanggal' => '2026-12-12',
            'jam_mulai' => '12:00',
            'room_id' => 2,
            'additional_minutes' => 0,
            'nama_pelanggan' => 'Pelanggan Sama',
            'no_telepon' => '0811111111',
            'email_pelanggan' => 'same@test.com',
            'alamat' => 'Alamat Sama',
            'catatan' => null,
        ]);

        $response = $this->get('/reservation/available-schedules?tanggal=2026-12-12&durasi=60');

        $slots = $response->json();
        $slot = $this->findSlot($slots, '13:00', '14:00');
        $this->assertNotNull($slot, 'Slot 13:00-14:00 should be listed.');

        $room2 = $this->findRoom($slot['rooms'], 2);
        $this->assertTrue(
            $room2['available'],
            'Serenity Room 2 should be AVAILABLE at 13:00-14:00 (different time).'
        );
    }

    public function test_other_room_at_same_time_still_available()
    {
        $this->seedRooms();
        $this->seedTreatments();

        $customer = $this->createCustomer('other@test.com');
        $this->actingAs($customer);

        $this->post('/customer/reservation', [
            'treatment_ids' => [1],
            'tanggal' => '2026-12-12',
            'jam_mulai' => '12:00',
            'room_id' => 2,
            'additional_minutes' => 0,
            'nama_pelanggan' => 'Pelanggan Sama',
            'no_telepon' => '0811111111',
            'email_pelanggan' => 'other@test.com',
            'alamat' => 'Alamat Sama',
            'catatan' => null,
        ]);

        $response = $this->get('/reservation/available-schedules?tanggal=2026-12-12&durasi=60');

        $slots = $response->json();
        $slot = $this->findSlot($slots, '12:00', '13:00');

        $room2 = $this->findRoom($slot['rooms'], 2);
        $this->assertFalse($room2['available'], 'Serenity Room 2 should be blocked at 12:00-13:00.');

        $room3 = $this->findRoom($slot['rooms'], 3);
        $this->assertTrue(
            $room3['available'],
            'Serenity Room 3 should remain AVAILABLE at 12:00-13:00.'
        );
    }

    public function test_long_duration_blocks_room_until_end_time()
    {
        $this->seedRooms();
        $this->seedTreatments();

        $customer = $this->createCustomer('durasi@test.com');
        $this->actingAs($customer);

        $this->post('/customer/reservation', [
            'treatment_ids' => [1],
            'tanggal' => '2026-12-12',
            'jam_mulai' => '18:00',
            'room_id' => 2,
            'additional_minutes' => 60,
            'nama_pelanggan' => 'Pelanggan Durasi',
            'no_telepon' => '0811111111',
            'email_pelanggan' => 'durasi@test.com',
            'alamat' => 'Alamat Durasi',
            'catatan' => null,
        ]);

        $response = $this->get('/reservation/available-schedules?tanggal=2026-12-12&durasi=120');

        $slots = $response->json();
        $slot = $this->findSlot($slots, '18:00', '20:00');

        $room2 = $this->findRoom($slot['rooms'], 2);
        $this->assertFalse(
            $room2['available'],
            'Serenity Room 2 should be UNAVAILABLE for a 120-minute booking starting 18:00.'
        );
    }

    private function findSlot($slots, string $start, string $end)
    {
        foreach ($slots as $slot) {
            if ($slot['jam_mulai'] === $start && $slot['jam_selesai'] === $end) {
                return $slot;
            }
        }
        return null;
    }

    private function findRoom($rooms, int $roomId)
    {
        foreach ($rooms as $room) {
            if ((int) $room['room_id'] === $roomId) {
                return $room;
            }
        }
        return null;
    }

    private function dumpBookedCount(int $roomId)
    {
        $count = \App\Models\Reservation::whereHas('schedule', function ($q) use ($roomId) {
            $q->where('room_id', $roomId);
        })->count();
        dump('ROOMS BOOKED FOR ROOM ' . $roomId . ' = ' . $count);
    }
}
