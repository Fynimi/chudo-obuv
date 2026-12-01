@extends('layout')

@section('title', 'Заказы')

@section('content')
    <h1>Заказы</h1>

    <p><a href="{{ route('catalog.index') }}" class="btn-primary">Новый заказ</a></p>

    @if ($orders->isEmpty())
        <p>Заказов пока нет.</p>
    @else
        <table class="table">
            <thead>
                <tr>
                    <th>№</th>
                    <th>Дата</th>
                    <th>Клиент</th>
                    <th>Позиций</th>
                    <th>Сумма</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($orders as $order)
                    <tr>
                        <td>{{ $order->number }}</td>
                        <td>{{ $order->ordered_at->format('d.m.Y') }}</td>
                        <td>{{ $order->customerName() }}</td>
                        <td>{{ $order->items_count }}</td>
                        <td>{{ number_format($order->total, 0, ',', ' ') }} ₽</td>
                        <td class="actions">
                            <a href="{{ route('orders.show', $order) }}">Просмотр</a>
                            @if (auth()->user()->isAdmin())
                                <a href="{{ route('orders.edit', $order) }}">Редактировать</a>
                            @endif
                            <form method="post" action="{{ route('orders.destroy', $order) }}"
                                onsubmit="return confirm('Удалить заказ?');">
                                @csrf
                                <button type="submit" class="link-btn danger">Удалить</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="pager">
            @if ($orders->previousPageUrl())
                <a href="{{ $orders->previousPageUrl() }}">← Назад</a>
            @endif
            <span>Страница {{ $orders->currentPage() }} из {{ $orders->lastPage() }}</span>
            @if ($orders->nextPageUrl())
                <a href="{{ $orders->nextPageUrl() }}">Вперёд →</a>
            @endif
        </div>
    @endif
@endsection
