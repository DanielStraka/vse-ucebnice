<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Hash;

class UzivateleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->vlastniAdministrator();

        User::create([
            'name' => 'Administrátor',
            'email' => 'admin@example.com',
            'password' => Hash::make('Admin.Test2026'),
            'email_verified_at' => now(),
            'role' => 'administrator',
        ]);

        User::create([
            'name' => 'Jana Nováková',
            'email' => 'jana.novakova@example.com',
            'password' => Hash::make('Student.Test2026'),
            'email_verified_at' => now(),
            'telefon' => '+420123456789',
            'zobrazit_telefon' => true,
        ]);

        User::create([
            'name' => 'Petr Svoboda',
            'email' => 'petr.svoboda@example.com',
            'password' => Hash::make('Student.Test2026'),
            'email_verified_at' => now(),
            'telefon' => '+420123456780',
            'zobrazit_telefon' => false,
        ]);

        User::create([
            'name' => 'Kuba',
            'email' => 'kuba@example.com',
            'password' => Hash::make('Student.Test2026'),
            'email_verified_at' => now(),
        ]);
    }

    private function vlastniAdministrator(): void
    {
        $email = Config::string('seeder.admin.email');
        $heslo = Config::string('seeder.admin.password');

        if ($email === '' || $heslo === '') {
            $this->command->warn('Vlastní administrátorský účet se nevytvořil, v .env chybí SEED_ADMIN_EMAIL nebo SEED_ADMIN_PASSWORD.');

            return;
        }

        User::create([
            'name' => Config::string('seeder.admin.name'),
            'email' => $email,
            'password' => Hash::make($heslo),
            'email_verified_at' => now(),
            'role' => 'administrator',
        ]);
    }
}
