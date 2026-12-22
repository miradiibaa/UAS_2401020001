<?php

namespace Database\Seeders;

use App\Models\Permintaan;
use App\Models\Ruang;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $akun = [];
        foreach (['admin' => 'admin', 'pemohon_1' => 'pemohon', 'pemohon_2' => 'pemohon'] as $nama => $role) {
            $user = User::firstOrNew(['email' => "$nama@example.test"]);
            $user->name = $nama;
            $user->password = Hash::make('Password123!');
            $user->role = $role;
            $user->save();
            $akun[$nama] = $user;
        }

        $lab = Ruang::firstOrCreate(['kode' => 'RG01'], ['nama' => 'Lab Komputer']);
        $seminar = Ruang::firstOrCreate(['kode' => 'RG02'], ['nama' => 'Ruang Seminar']);

        Permintaan::firstOrCreate(['kode' => 'RS01'], [
            'user_id' => $akun['pemohon_1']->id, 'ruang_id' => $lab->id, 'catatan' => 'Praktikum tambahan',
        ]);
        Permintaan::firstOrCreate(['kode' => 'RS02'], [
            'user_id' => $akun['pemohon_2']->id, 'ruang_id' => $seminar->id, 'catatan' => 'Diskusi organisasi',
        ]);
    }
}
