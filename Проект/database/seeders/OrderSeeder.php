<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\Product;
use App\Models\Size;
use App\Models\User;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::pluck('id', 'login');
        $orders = json_decode(file_get_contents(__DIR__.'/data/orders.json'), true);

        foreach ($orders as $data) {
            $order = Order::updateOrCreate(
                ['number' => $data['number']],
                [
                    'ordered_at' => $data['date'],
                    'user_id' => $data['user_login'] ? ($users[$data['user_login']] ?? null) : null,
                    'last_name' => $data['last_name'],
                    'first_name' => $data['first_name'],
                    'middle_name' => $data['middle_name'],
                    'total' => 0,
                ]
            );

            $order->items()->delete();
            $total = 0;

            foreach ($data['items'] as $item) {
                $product = Product::where('name', $item['product'])
                    ->where('manufacturer', $item['manufacturer'])
                    ->firstOrFail();
                $size = Size::where('value', $item['size'])->firstOrFail();
                $lineTotal = $item['quantity'] * $item['price'];

                $order->items()->create([
                    'product_id' => $product->id,
                    'size_id' => $size->id,
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['price'],
                    'line_total' => $lineTotal,
                ]);

                $total += $lineTotal;
            }

            $order->update(['total' => $total]);
        }
    }
}
