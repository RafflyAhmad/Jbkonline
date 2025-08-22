<?php


namespace Database\Seeders;

use App\Models\User;
use App\Models\Role;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Role::updateOrCreate(['name' => 'user'], []);
        Role::updateOrCreate(['name' => 'admin'], []);
        // Pastikan user zidan123@gmail.com ada dan role admin
        User::updateOrCreate(
            ['email' => 'zidan123@gmail.com'],
            [
                'name' => 'Zidan',
                'password' => bcrypt('password'),
                'role_id' => 2
            ]
        );
        // Removed misplaced curly brace
        // Seeder user
        User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'password' => bcrypt('password'),
                'role_id' => 2
            ]
        );
        User::updateOrCreate(
            ['email' => 'user@example.com'],
            [
                'name' => 'User',
                'password' => bcrypt('password'),
                'role_id' => 1
            ]
        );

        // Seeder role
        $this->call(RoleSeeder::class);

        // Seeder kategori tanpa duplikat
        $mobil = \App\Models\Category::updateOrCreate(['name' => 'Mobil']);
        $motor = \App\Models\Category::updateOrCreate(['name' => 'Motor']);
        $sepeda = \App\Models\Category::updateOrCreate(['name' => 'Sepeda']);

        // Seeder produk tanpa duplikat
        \App\Models\Product::updateOrCreate(
            ['name' => 'Toyota Avanza'],
            [
                'category_id' => $mobil->id,
                'price' => 200000000,
                'foto' => null,
                'fotos' => json_encode([]),
                'deskripsi' => 'Mobil keluarga irit dan nyaman',
                'transmisi' => 'Manual',
                'odo' => 50000,
            ]
        );
        \App\Models\Product::updateOrCreate(
            ['name' => 'Honda Vario'],
            [
                'category_id' => $motor->id,
                'price' => 18000000,
                'foto' => null,
                'fotos' => json_encode([]),
                'deskripsi' => 'Motor matic irit dan lincah',
                'transmisi' => 'Automatic',
                'odo' => 12000,
            ]
        );
        \App\Models\Product::updateOrCreate(
            ['name' => 'Polygon Xtrada'],
            [
                'category_id' => $sepeda->id,
                'price' => 7000000,
                'foto' => null,
                'fotos' => json_encode([]),
                'deskripsi' => 'Sepeda gunung tangguh',
                'transmisi' => null,
                'odo' => null,
            ]
        );
    }
}
