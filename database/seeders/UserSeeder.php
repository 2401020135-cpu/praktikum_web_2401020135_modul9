<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin' => 'Admin Arsip', 'pembaca' => 'Dosen Pembaca'] as $role => $nama) {
            $user = User::firstOrNew(['email' => $role . '@example.test']);
            $user->name = $nama;
            $user->password = Hash::make('LatihanWeb123!'); // disimpan sebagai hash
            $user->role = $role;
            $user->save();
        }
    }
}