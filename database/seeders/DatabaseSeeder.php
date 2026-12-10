<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'username' => 'admin', 'name' => 'System Administrator', 'email' => 'admin@tokapedia.com',
            'password' => 'admin123', 'address' => '123 Main Street, New York, NY', 'role' => 'admin',
        ]);
        User::create([
            'username' => 'member', 'name' => 'Demo Member', 'email' => 'member@tokapedia.com',
            'password' => 'member123', 'address' => 'Jl. Kebon Jeruk No. 1, Jakarta', 'role' => 'member',
        ]);

        $categories = [];
        foreach (['Electronics', 'Clothing', 'Home & Garden', 'Books', 'Toys'] as $name) {
            $categories[$name] = Category::create(['name' => $name])->id;
        }

        $products = [
            ['Sanrio Speaker', 'Electronics', 500000, 47, 'speaker.jpg'],
            ['Mechanical Sanrio Gaming Keyboard', 'Electronics', 750000, 82, 'keyboard.png'],
            ['Sanrio Casual Jacket', 'Clothing', 350000, 22, 'jacket.jpg'],
            ['Modern Sanrio Minimalist Desk Lamp', 'Home & Garden', 200000, 44, 'lamp.jpg'],
            ['Kuromi Miniature', 'Books', 150000, 45, 'kuromi.jpg'],
        ];

        foreach ($products as [$name, $category, $price, $stock, $image]) {
            Product::create([
                'category_id' => $categories[$category],
                'name' => $name,
                'description' => "{$name} from TokAPedia's {$category} collection.",
                'price' => $price,
                'stock' => $stock,
                'image' => 'images/'.$image,
            ]);
        }
    }
}
