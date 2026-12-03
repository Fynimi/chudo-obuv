@extends('layout')

@section('title', $product->name)

@section('content')
    <p><a href="{{ route('catalog.index') }}">← Вернуться в каталог</a></p>

    <div class="product-detail">
        <div class="product-detail-image">
            <img src="{{ asset('images/products/'.$product->image) }}" alt="{{ $product->name }}">
        </div>

        <div class="product-detail-info">
            <h1>{{ $product->name }}</h1>
            <p class="muted">{{ $product->category->name }} / {{ $product->subcategory->name }}</p>
            <p class="muted">Производство: {{ $product->manufacturer }}</p>
            <p><strong>Размерный ряд:</strong> {{ $product->sizeRange() ?? '—' }}</p>
            <p class="price">{{ number_format($product->price, 0, ',', ' ') }} ₽</p>

            @if ($product->isLowStock())
                <p class="low-note">Осталось мало — успейте заказать</p>
            @endif

            <p>{{ $product->description }}</p>
            <p><strong>Состав:</strong> {{ $product->composition }}</p>

            <h2>Доступные размеры</h2>
            <table class="table">
                <thead>
                    <tr>
                        <th>Размер</th>
                        <th>Доступно, шт.</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($product->availableStockItems() as $stock)
                        <tr>
                            <td>{{ $stock->size->label() }}</td>
                            <td>{{ $stock->quantity }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="2">Нет в наличии</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            @auth
                @if (Route::has('cart.add') && $product->availableStockItems()->isNotEmpty())
                    <form method="post" action="{{ route('cart.add', $product) }}" class="form add-to-cart">
                        @csrf
                        <label>Размер
                            <select name="size_id" required>
                                @foreach ($product->availableStockItems() as $stock)
                                    <option value="{{ $stock->size_id }}">
                                        {{ $stock->size->label() }} ({{ $stock->quantity }} шт.)
                                    </option>
                                @endforeach
                            </select>
                        </label>

                        <label>Количество
                            <input type="number" name="quantity" value="1" min="1" required>
                        </label>

                        <button type="submit" class="btn-primary">Добавить в корзину</button>
                    </form>
                @endif
            @else
                <p><a href="{{ route('login') }}">Войдите</a>, чтобы добавить товар в корзину и оформить заказ.</p>
            @endauth
        </div>
    </div>
@endsection
