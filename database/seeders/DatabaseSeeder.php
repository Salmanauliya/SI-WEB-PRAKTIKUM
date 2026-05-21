<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::firstOrCreate([
            'email' => 'admin@gmail.com',
        ], [
            'name' => 'Administrator',
            'password' => Hash::make('Admin1234'),
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);

        User::firstOrCreate([
            'email' => 'user@example.com',
        ], [
            'name' => 'Regular User',
            'password' => Hash::make('User123!'),
            'role' => 'user',
            'email_verified_at' => now(),
        ]);

        $categories = ['JDM', 'Muscle', 'Classic'];
        foreach ($categories as $name) {
            Category::firstOrCreate(['name' => $name]);
        }

        $brands = ['Hot Wheels', 'Mattel', 'Collectors'];
        foreach ($brands as $name) {
            Brand::firstOrCreate(['name' => $name]);
        }

        if (Product::count() === 0) {
            $defaultProducts = [
                ['title' => 'Nisan Silvia S13', 'price' => 65000, 'stock' => 5, 'category' => 'JDM', 'brand' => 'Hot Wheels', 'image' => 'assets/1.png'],
                ['title' => '1970 Road Runner', 'price' => 85000, 'stock' => 3, 'category' => 'Muscle', 'brand' => 'Hot Wheels', 'image' => 'assets/2.png'],
                ['title' => '1970 Monte Carlo', 'price' => 55000, 'stock' => 8, 'category' => 'Classic', 'brand' => 'Mattel', 'image' => 'assets/3.png'],
                ['title' => 'Nisan Silvia S15', 'price' => 75000, 'stock' => 2, 'category' => 'JDM', 'brand' => 'Hot Wheels', 'image' => 'assets/4.png'],
                ['title' => 'Nisan 350Z Custom', 'price' => 70000, 'stock' => 4, 'category' => 'JDM', 'brand' => 'Collectors', 'image' => 'assets/5.png'],
            ];

            foreach ($defaultProducts as $item) {
                $category = Category::firstWhere('name', $item['category']);
                $brand = Brand::firstWhere('name', $item['brand']);

                Product::create([
                    'title' => $item['title'],
                    'price' => $item['price'],
                    'stock' => $item['stock'],
                    'image' => $item['image'],
                    'category_id' => $category->id,
                    'brand_id' => $brand->id,
                ]);
            }
        }
    }
}
