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
            'password' => 'admin123', 'address' => 'AP Group HQ, Jakarta', 'role' => 'admin',
        ]);
        User::create([
            'username' => 'member', 'name' => 'Demo Member', 'email' => 'member@tokapedia.com',
            'password' => 'member123', 'address' => 'Jl. Kebon Jeruk No. 1, Jakarta', 'role' => 'member',
        ]);

        $catalog = [
            'Electronics' => [['Mechanical Keyboard', 750000], ['Wireless Mouse', 250000], ['Desk Lamp', 200000], ['Bluetooth Speaker', 500000]],
            'Clothing' => [['Casual Jacket', 350000], ['Cotton T-Shirt', 120000], ['Canvas Sneakers', 400000]],
            'Books' => [['Laravel Handbook', 150000], ['PHP for Beginners', 120000]],
            'Home & Garden' => [['Ceramic Plant Pot', 85000], ['Scented Candle', 60000]],
            'Toys' => [['Plush Bunny', 95000], ['Building Blocks Set', 220000]],
        ];

        foreach ($catalog as $categoryName => $products) {
            $category = Category::create(['name' => $categoryName]);
            foreach ($products as [$name, $price]) {
                Product::create([
                    'category_id' => $category->id,
                    'name' => $name,
                    'description' => "{$name} from TokAPedia's {$categoryName} collection.",
                    'price' => $price,
                    'stock' => rand(10, 60),
                ]);
            }
        }
    }
}
