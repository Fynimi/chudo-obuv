@extends('layout')

@section('title', 'Редактирование заказа №'.$order->number)

@section('content')
    <h1>Редактирование заказа №{{ $order->number }}</h1>

    <form method="post" action="{{ route('orders.update', $order) }}" class="form">
        @csrf

        <label>Фамилия:
            <input type="text" name="last_name" value="{{ old('last_name', $order->last_name) }}" required>
        </label>

        <label>Имя:
            <input type="text" name="first_name" value="{{ old('first_name', $order->first_name) }}" required>
        </label>

        <label>Отчество:
            <input type="text" name="middle_name" value="{{ old('middle_name', $order->middle_name) }}">
        </label>

        <label>Дата заказа:
            <input type="date" name="ordered_at"
                value="{{ old('ordered_at', $order->ordered_at->format('Y-m-d')) }}" required>
        </label>

        <h2>Позиции заказа</h2>

        <table class="table">
            <thead>
                <tr>
                    <th>Товар</th>
                    <th>Размер</th>
                    <th>Кол-во</th>
                    <th>Цена за ед.</th>
                    <th>Сумма</th>
                    <th>Удалить</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($order->items as $index => $item)
                    <tr>
                        <td>
                            <input type="hidden" name="items[{{ $index }}][id]" value="{{ $item->id }}">
                            {{ $item->product->name }}
                        </td>
                        <td>{{ $item->size->label() }}</td>
                        <td>
                            <input type="number" name="items[{{ $index }}][quantity]"
                                value="{{ old('items.'.$index.'.quantity', $item->quantity) }}"
                                min="1" max="99" class="qty-input">
                        </td>
                        <td>
                            <input type="number" step="0.01" name="items[{{ $index }}][unit_price]"
                                value="{{ old('items.'.$index.'.unit_price', $item->unit_price) }}"
                                min="0" class="qty-input">
                        </td>
                        <td>{{ number_format($item->line_total, 0, ',', ' ') }} ₽</td>
                        <td>
                            <label class="checkbox">
                                <input type="checkbox" name="items[{{ $index }}][remove]" value="1"> убрать
                            </label>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <button type="submit" class="btn-primary">Сохранить заказ</button>
        <a href="{{ route('orders.show', $order) }}" class="btn-secondary">Отмена</a>
    </form>
@endsection
