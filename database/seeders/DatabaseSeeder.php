<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('password')
        ]);

        \App\Models\Menu::insert([
            ['name' => 'Bakso', 'description' => 'Indonesian meatball soup', 'price' => 8.50, 'category' => 'makanan', 'image' => '/images/bakso.png'],
            ['name' => 'Mie Goreng', 'description' => 'Indonesian fried noodles with chicken', 'price' => 8.50, 'category' => 'makanan', 'image' => '/images/mie_goreng.png'],
            ['name' => 'Es Teh', 'description' => 'Indonesian iced tea', 'price' => 2.50, 'category' => 'minuman', 'image' => '/images/es_teh.png'],
            ['name' => 'Es Jeruk', 'description' => 'Fresh orange juice', 'price' => 3.00, 'category' => 'minuman', 'image' => '/images/es_jeruk.png'],
            ['name' => 'Bakwan', 'description' => 'Indonesian vegetable fritters', 'price' => 3.00, 'category' => 'makanan', 'image' => '/images/nasi_goreng.png'],
            ['name' => 'Nasi Goreng', 'description' => 'Indonesian fried rice', 'price' => 8.50, 'category' => 'makanan', 'image' => '/images/nasi_goreng.png'],
        ]);
    }
}
