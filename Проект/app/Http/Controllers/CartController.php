<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\Size;
use App\Models\StockItem;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class CartController extends Controller
{
    public function index()
    {
        [$items, $total] = $this->buildItems();

        return view('cart.index', compact('items', 'total'));
    }

    public function add(Request $request, Product $product)
    {
        $data = $request->validate([
            'size_id' => ['required', 'integer', 'exists:sizes,id'],
            'quantity' => ['required', 'integer', 'min:1', 'max:99'],
        ]);

        $stock = StockItem::where('product_id', $product->id)
            ->where('size_id', $data['size_id'])
            ->first();

        if (! $stock || $stock->quantity < 1) {
            return back()->with('error', 'Этого размера нет в наличии.');
        }

        $key = $product->id.'-'.$data['size_id'];
        $cart = $this->cart();
        $newQuantity = ($cart[$key] ?? 0) + $data['quantity'];

        if ($newQuantity > $stock->quantity) {
            return back()->with('error', 'Недостаточно товара: доступно '.$stock->quantity.' шт.');
        }

        $cart[$key] = $newQuantity;
        $this->putCart($cart);

        return back()->with('success', 'Товар добавлен в корзину.');
    }

    public function update(Request $request, string $key)
    {
        $data = $request->validate([
            'quantity' => ['required', 'integer', 'min:0', 'max:99'],
        ]);

        $cart = $this->cart();
        if (! isset($cart[$key])) {
            return back()->with('error', 'Товар не найден в корзине.');
        }

        if ((int) $data['quantity'] === 0) {
            unset($cart[$key]);
        } else {
            [$productId, $sizeId] = $this->parseKey($key);
            $stock = StockItem::where('product_id', $productId)->where('size_id', $sizeId)->first();
            $available = $stock?->quantity ?? 0;

            if ((int) $data['quantity'] > $available) {
                return back()->with('error', 'Доступно только '.$available.' шт.');
            }

            $cart[$key] = (int) $data['quantity'];
        }

        $this->putCart($cart);

        return back()->with('success', 'Корзина обновлена.');
    }

    public function remove(string $key)
    {
        $cart = $this->cart();
        unset($cart[$key]);
        $this->putCart($cart);

        return back()->with('success', 'Товар удалён из корзины.');
    }

    public function clear()
    {
        session()->forget('cart');

        return back()->with('success', 'Корзина очищена.');
    }

    public function checkout()
    {
        [$items, $total] = $this->buildItems();

        if (count($items) === 0) {
            return redirect()->route('cart.index')->with('error', 'Корзина пуста.');
        }

        return view('checkout', compact('items', 'total'));
    }

    public function placeOrder(Request $request)
    {
        [$items, $total] = $this->buildItems();

        if (count($items) === 0) {
            return redirect()->route('cart.index')->with('error', 'Корзина пуста.');
        }

        $user = $request->user();

        if ($user->isStaff()) {
            $data = $request->validate([
                'last_name' => ['required', 'string', 'max:100'],
                'first_name' => ['required', 'string', 'max:100'],
                'middle_name' => ['nullable', 'string', 'max:100'],
            ]);
        } else {
            $data = [
                'last_name' => $user->last_name,
                'first_name' => $user->first_name,
                'middle_name' => $user->middle_name,
            ];
        }

        try {
            $order = DB::transaction(function () use ($items, $total, $user, $data) {
                $number = (int) Order::max('number') + 1;

                $order = Order::create([
                    'number' => $number,
                    'ordered_at' => now()->toDateString(),
                    'user_id' => $user->isStaff() ? $this->matchUser($data) : $user->id,
                    'last_name' => $data['last_name'],
                    'first_name' => $data['first_name'],
                    'middle_name' => $data['middle_name'] ?? '',
                    'total' => $total,
                ]);

                foreach ($items as $item) {
                    $stock = StockItem::where('product_id', $item['product']->id)
                        ->where('size_id', $item['size']->id)
                        ->lockForUpdate()
                        ->first();

                    if (! $stock || $stock->quantity < $item['qty']) {
                        throw new RuntimeException('Недостаточно товара: '.$item['product']->name);
                    }

                    $order->items()->create([
                        'product_id' => $item['product']->id,
                        'size_id' => $item['size']->id,
                        'quantity' => $item['qty'],
                        'unit_price' => $item['product']->price,
                        'line_total' => $item['qty'] * $item['product']->price,
                    ]);

                    $stock->decrement('quantity', $item['qty']);
                }

                return $order;
            });
        } catch (RuntimeException $exception) {
            return back()->with('error', $exception->getMessage());
        }

        session()->forget('cart');

        return redirect()->route('catalog.index')
            ->with('success', 'Заказ №'.$order->number.' оформлен.');
    }

    private function cart(): array
    {
        return session('cart', []);
    }

    private function putCart(array $cart): void
    {
        session(['cart' => $cart]);
    }

    private function parseKey(string $key): array
    {
        return array_map('intval', explode('-', $key, 2));
    }

    private function buildItems(): array
    {
        $cart = $this->cart();
        $items = [];
        $total = 0;

        foreach ($cart as $key => $quantity) {
            [$productId, $sizeId] = $this->parseKey((string) $key);

            $product = Product::find($productId);
            $size = Size::find($sizeId);

            if (! $product || ! $size) {
                unset($cart[$key]);
                continue;
            }

            $stock = StockItem::where('product_id', $productId)->where('size_id', $sizeId)->first();
            $available = $stock?->quantity ?? 0;
            $quantity = min((int) $quantity, $available);

            if ($quantity < 1) {
                unset($cart[$key]);
                continue;
            }

            $line = $quantity * $product->price;
            $items[] = [
                'key' => $key,
                'product' => $product,
                'size' => $size,
                'qty' => $quantity,
                'available' => $available,
                'line' => $line,
            ];
            $total += $line;
        }

        $this->putCart($cart);

        return [$items, $total];
    }

    private function matchUser(array $data): ?int
    {
        return User::where('last_name', $data['last_name'])
            ->where('first_name', $data['first_name'])
            ->where('middle_name', $data['middle_name'] ?? '')
            ->value('id');
    }
}
