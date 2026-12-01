<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\StockItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::withCount('items')
            ->orderByDesc('ordered_at')
            ->orderByDesc('number')
            ->paginate(20);

        return view('orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $user = auth()->user();

        if (! $user->isStaff() && $order->user_id !== $user->id) {
            abort(403);
        }

        $order->load(['items.product', 'items.size', 'user']);

        return view('orders.show', compact('order'));
    }

    public function edit(Order $order)
    {
        $order->load(['items.product', 'items.size']);

        return view('orders.edit', compact('order'));
    }

    public function update(Request $request, Order $order)
    {
        $data = $request->validate([
            'last_name' => ['required', 'string', 'max:100'],
            'first_name' => ['required', 'string', 'max:100'],
            'middle_name' => ['nullable', 'string', 'max:100'],
            'ordered_at' => ['required', 'date'],
            'items' => ['required', 'array'],
            'items.*.id' => ['required', 'integer'],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:99'],
            'items.*.unit_price' => ['required', 'numeric', 'min:0'],
            'items.*.remove' => ['nullable', 'boolean'],
        ]);

        try {
            DB::transaction(function () use ($order, $data) {
                $order->update([
                    'last_name' => $data['last_name'],
                    'first_name' => $data['first_name'],
                    'middle_name' => $data['middle_name'] ?? '',
                    'ordered_at' => $data['ordered_at'],
                ]);

                $total = 0;

                foreach ($data['items'] as $row) {
                    $item = $order->items()->findOrFail($row['id']);

                    if (! empty($row['remove'])) {
                        StockItem::where('product_id', $item->product_id)
                            ->where('size_id', $item->size_id)
                            ->increment('quantity', $item->quantity);
                        $item->delete();
                        continue;
                    }

                    $quantity = (int) $row['quantity'];
                    $unitPrice = (float) $row['unit_price'];
                    $delta = $quantity - $item->quantity;

                    $stock = StockItem::where('product_id', $item->product_id)
                        ->where('size_id', $item->size_id)
                        ->first();

                    if ($delta > 0) {
                        if (! $stock || $stock->quantity < $delta) {
                            throw new RuntimeException('Недостаточно товара: '.$item->product->name);
                        }
                        $stock->decrement('quantity', $delta);
                    } elseif ($delta < 0) {
                        StockItem::where('product_id', $item->product_id)
                            ->where('size_id', $item->size_id)
                            ->increment('quantity', -$delta);
                    }

                    $item->update([
                        'quantity' => $quantity,
                        'unit_price' => $unitPrice,
                        'line_total' => $quantity * $unitPrice,
                    ]);

                    $total += $quantity * $unitPrice;
                }

                $order->update(['total' => $total]);
            });
        } catch (RuntimeException $exception) {
            return back()->withInput()->with('error', $exception->getMessage());
        }

        return redirect()->route('orders.show', $order)->with('success', 'Заказ обновлён.');
    }

    public function destroy(Order $order)
    {
        DB::transaction(function () use ($order) {
            foreach ($order->items as $item) {
                StockItem::where('product_id', $item->product_id)
                    ->where('size_id', $item->size_id)
                    ->increment('quantity', $item->quantity);
            }

            $order->delete();
        });

        return redirect()->route('orders.index')->with('success', 'Заказ удалён, остатки возвращены.');
    }
}
