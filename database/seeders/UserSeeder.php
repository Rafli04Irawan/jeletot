<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;


class UserSeeder extends Seeder
{
    public function run(): void
    {
        Role::firstOrCreate(['name' => 'Admin']);
        Role::firstOrCreate(['name' => 'Korwil']);
       

        
        // Admin
        $admin = User::firstOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('admin'),
                
            ]
        );
        $admin->assignRole('Super Admin');

        // Pimcab
        $pimcab = User::firstOrCreate(
            ['email' => 'korwil@gmail.com'],
            [
                'name' => 'Koordinator Wilayah 1',
                'password' => Hash::make('korwil'),
            ]
        );
        $pimcab->assignRole('Korwil');
    }
}
