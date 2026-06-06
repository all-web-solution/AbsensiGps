<?php

namespace Database\Seeders;

use App\Models\Shift;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema; // Wajib di-import

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        User::truncate();
        Shift::truncate();
        Schema::enableForeignKeyConstraints();

        // 1. Buat Contoh Master Shift Kerja Terlebih dahulu
        $shiftId = Shift::insertGetId([
            'name' => 'Shift Pagi Regular',
            'time_in' => '08:00:00',
            'time_out' => '17:00:00',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 2. Daftarkan akun Admin dan Karyawan dengan shift_id yang valid
        User::insert([
            [
                'id' => 1,
                'nik' => '99999',
                'name' => 'Nana Admin HRD',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'shift_id' => $shiftId,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 2,
                'nik' => '12345',
                'name' => 'Eka Karyawan Lapangan',
                'password' => Hash::make('user123'),
                'role' => 'karyawan',
                'shift_id' => $shiftId,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);
    }
}
