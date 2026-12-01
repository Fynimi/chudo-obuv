@extends('layout')

@section('title', 'Заказ №'.$order->number)

@section('content')
    <h1>Заказ №{{ $order->number }}</h1>

    <p>Дата заказа: {{ $order->ordered_at->format('d.m.Y') }}</p>
    <p>Клиент: {{ $order->customerName() }}</p>
    @if ($order->user)
        <p class="muted">Аккаунт: {{ $order->user->login }}</p>
    @endif

    <table class="table">
        <thead>
            <tr>
                <th>Товар</th>
                <th>Размер</th>
                <th>Кол-во</th>
                <th>Цена за ед.</th>
                <th>Сумма</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($order->items as $item)
                <tr>
                    <td>
                        {{ $item->product->name }}
                        <br>
                        <span class="muted">{{ $item->product->manufacturer }}</span>
                    </td>
                    <td>{{ $item->size->label() }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>{{ number_format($item->unit_price, 0, ',', ' ') }} ₽</td>
                    <td>{{ number_format($item->line_total, 0, ',', ' ') }} ₽</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <p class="total">Итого: {{ number_format($order->total, 0, ',', ' ') }} ₽</p>

    <div class="actions">
        <a href="{{ auth()->user()->isStaff() ? route('orders.index') : route('profile.show') }}" class="btn-secondary">
            Назад
        </a>

        @if (auth()->user()->isAdmin())
            <a href="{{ route('orders.edit', $order) }}" class="btn-primary">Редактировать</a>
        @endif

        @if (auth()->user()->isStaff())
            <form method="post" action="{{ route('orders.destroy', $order) }}"
                onsubmit="return confirm('Удалить заказ?');">
                @csrf
                <button type="submit" class="link-btn danger">Удалить</button>
            </form>
        @endif
    </div>
@endsection
