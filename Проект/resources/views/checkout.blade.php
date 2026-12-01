@extends('layout')

@section('title', 'Оформление заказа')

@section('content')
    <h1>Оформление заказа</h1>

    <table class="table">
        <thead>
            <tr>
                <th>Товар</th>
                <th>Размер</th>
                <th>Кол-во</th>
                <th>Цена</th>
                <th>Сумма</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($items as $item)
                <tr>
                    <td>{{ $item['product']->name }}</td>
                    <td>{{ $item['size']->label() }}</td>
                    <td>{{ $item['qty'] }}</td>
                    <td>{{ number_format($item['product']->price, 0, ',', ' ') }} ₽</td>
                    <td>{{ number_format($item['line'], 0, ',', ' ') }} ₽</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <p class="total">Итого: {{ number_format($total, 0, ',', ' ') }} ₽</p>

    <form method="post" action="{{ route('checkout.store') }}" class="form">
        @csrf

        @if (auth()->user()->isStaff())
            <p class="muted">Вы оформляете заказ для клиента. Укажите ФИО получателя.</p>

            <label>Фамилия:
                <input type="text" name="last_name" value="{{ old('last_name') }}" required>
            </label>

            <label>Имя:
                <input type="text" name="first_name" value="{{ old('first_name') }}" required>
            </label>

            <label>Отчество:
                <input type="text" name="middle_name" value="{{ old('middle_name') }}">
            </label>
        @else
            <p><strong>Получатель:</strong> {{ auth()->user()->fullName() }}</p>
        @endif

        <button type="submit" class="btn-primary">Подтвердить заказ</button>
        <a href="{{ route('cart.index') }}" class="btn-secondary">Назад в корзину</a>
    </form>
@endsection
