<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder {
    public function run(): void {
        User::updateOrCreate(
            ['username' => 'ADMIN MIS DARUSSALAM'],
            [
                'name' => 'Admin Utama MIS Darussalam',
                'email' => 'admin@misdarussalam.sch.id',
                'password' => Hash::make('Mis_darussalam26'),
            ]
        );
    }
}
