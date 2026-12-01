@extends('layout')

@section('title', 'Корзина')

@section('content')
    <h1>Корзина</h1>

    @if (count($items) === 0)
        <p>Корзина пуста. <a href="{{ route('catalog.index') }}">Перейти в каталог</a>.</p>
    @else
        <form method="post" action="{{ route('cart.clear') }}" class="inline-form">
            @csrf
            <button type="submit" class="link-btn danger">Очистить корзину</button>
        </form>

        <table class="table">
            <thead>
                <tr>
                    <th>Товар</th>
                    <th>Размер</th>
                    <th>Цена</th>
                    <th>Количество</th>
                    <th>Сумма</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($items as $item)
                    <tr>
                        <td>
                            <a href="{{ route('catalog.show', $item['product']) }}">{{ $item['product']->name }}</a>
                            <br>
                            <span class="muted">{{ $item['product']->manufacturer }}</span>
                        </td>
                        <td>{{ $item['size']->label() }}</td>
                        <td>{{ number_format($item['product']->price, 0, ',', ' ') }} ₽</td>
                        <td>
                            <form method="post" action="{{ route('cart.update', $item['key']) }}" class="inline-form">
                                @csrf
                                <input type="number" name="quantity" value="{{ $item['qty'] }}" min="1"
                                    max="{{ $item['available'] }}" class="qty-input">
                                <button type="submit" class="link-btn">Обновить</button>
                            </form>
                            <span class="muted">доступно {{ $item['available'] }} шт.</span>
                        </td>
                        <td>{{ number_format($item['line'], 0, ',', ' ') }} ₽</td>
                        <td>
                            <form method="post" action="{{ route('cart.remove', $item['key']) }}">
                                @csrf
                                <button type="submit" class="link-btn danger">Удалить</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <p class="total">Итого: {{ number_format($total, 0, ',', ' ') }} ₽</p>

        <a href="{{ route('checkout') }}" class="btn-primary">Оформить заказ</a>
    @endif
@endsection
