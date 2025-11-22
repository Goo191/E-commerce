<?php

namespace Database\Seeders;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Clear existing data (in correct order due to foreign keys)
        OrderItem::query()->delete();
        Order::query()->delete();
        Cart::query()->delete();
        Product::query()->delete();
        User::where('email', '!=', 'admin@example.com')->delete();

        // Create Users
        $users = [
            User::create([
                'name' => 'Ahmed Ali',
                'email' => 'ahmed@example.com',
                'password' => Hash::make('password123'),
            ]),
            User::create([
                'name' => 'Sara Mohamed',
                'email' => 'sara@example.com',
                'password' => Hash::make('password123'),
            ]),
            User::create([
                'name' => 'Mohamed Hassan',
                'email' => 'mohamed@example.com',
                'password' => Hash::make('password123'),
            ]),
            User::create([
                'name' => 'Fatima Ibrahim',
                'email' => 'fatima@example.com',
                'password' => Hash::make('password123'),
            ]),
            User::create([
                'name' => 'Omar Khaled',
                'email' => 'omar@example.com',
                'password' => Hash::make('password123'),
            ]),
        ];

        // Create Products
        $products = collect([
            Product::create([
                'name' => 'Laptop Dell XPS 15',
                'description' => 'High-performance laptop with 16GB RAM and 512GB SSD',
                'price' => 1299.99,
                'stock' => 15,
            ]),
            Product::create([
                'name' => 'iPhone 15 Pro',
                'description' => 'Latest iPhone with A17 Pro chip and 256GB storage',
                'price' => 999.99,
                'stock' => 25,
            ]),
            Product::create([
                'name' => 'Samsung Galaxy S24',
                'description' => 'Flagship Android phone with 128GB storage',
                'price' => 899.99,
                'stock' => 20,
            ]),
            Product::create([
                'name' => 'AirPods Pro',
                'description' => 'Wireless earbuds with noise cancellation',
                'price' => 249.99,
                'stock' => 50,
            ]),
            Product::create([
                'name' => 'MacBook Pro 14"',
                'description' => 'Apple MacBook Pro with M3 chip and 16GB RAM',
                'price' => 1999.99,
                'stock' => 10,
            ]),
            Product::create([
                'name' => 'iPad Air',
                'description' => '10.9-inch iPad with M1 chip',
                'price' => 599.99,
                'stock' => 30,
            ]),
            Product::create([
                'name' => 'Sony WH-1000XM5',
                'description' => 'Premium noise-cancelling headphones',
                'price' => 399.99,
                'stock' => 18,
            ]),
            Product::create([
                'name' => 'Logitech MX Master 3S',
                'description' => 'Wireless mouse for productivity',
                'price' => 99.99,
                'stock' => 40,
            ]),
        ]);

        // Create Orders for users
        $addresses = [
            '123 Main Street, Cairo, Egypt',
            '456 Park Avenue, Alexandria, Egypt',
            '789 Nile Road, Giza, Egypt',
            '321 Tahrir Square, Cairo, Egypt',
            '654 Corniche, Alexandria, Egypt',
        ];

        $phones = [
            '+20 100 123 4567',
            '+20 101 234 5678',
            '+20 102 345 6789',
            '+20 103 456 7890',
            '+20 104 567 8901',
        ];

        // Create orders for each user
        foreach ($users as $index => $user) {
            // Create 2-3 orders per user
            $numberOfOrders = rand(2, 3);
            
            for ($i = 0; $i < $numberOfOrders; $i++) {
                // Select random products for this order
                $selectedProducts = $products->random(rand(2, 4));
                $total = 0;
                $orderItems = [];

                foreach ($selectedProducts as $product) {
                    $quantity = rand(1, 3);
                    $subtotal = $product->price * $quantity;
                    $total += $subtotal;

                    // Decrease stock
                    $product->stock -= $quantity;
                    $product->save();

                    $orderItems[] = [
                        'product_id' => $product->id,
                        'quantity' => $quantity,
                        'price' => $product->price,
                        'subtotal' => $subtotal,
                    ];
                }

                // Create order
                $order = Order::create([
                    'user_id' => $user->id,
                    'address' => $addresses[$index % count($addresses)],
                    'phone' => $phones[$index % count($phones)],
                    'total' => $total,
                ]);

                // Create order items
                foreach ($orderItems as $item) {
                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $item['product_id'],
                        'quantity' => $item['quantity'],
                        'price' => $item['price'],
                        'subtotal' => $item['subtotal'],
                    ]);
                }
            }
        }

        $this->command->info('✅ Created ' . count($users) . ' users');
        $this->command->info('✅ Created ' . count($products) . ' products');
        $this->command->info('✅ Created ' . Order::count() . ' orders');
        $this->command->info('✅ Created ' . OrderItem::count() . ' order items');
    }
}
