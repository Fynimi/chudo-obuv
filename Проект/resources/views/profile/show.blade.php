@extends('layout')

@section('title', 'Профиль')

@section('content')
    <h1>Профиль</h1>
    <p><strong>{{ $user->fullName() }}</strong> — роль: {{ $user->role->name }}</p>

    <p class="muted">
        Товары для заказа добавляются в корзину:
        <a href="{{ route('cart.index') }}">перейти в корзину ({{ count(session('cart', [])) }})</a>.
    </p>

    <h2>Личные данные</h2>

    <form method="post" action="{{ route('profile.update') }}" class="form">
        @csrf

        <label>Фамилия:
            <input type="text" name="last_name" value="{{ old('last_name', $user->last_name) }}" required>
        </label>

        <label>Имя:
            <input type="text" name="first_name" value="{{ old('first_name', $user->first_name) }}" required>
        </label>

        <label>Отчество:
            <input type="text" name="middle_name" value="{{ old('middle_name', $user->middle_name) }}">
        </label>

        <label>Логин:
            <input type="text" value="{{ $user->login }}" disabled>
        </label>

        <label>Телефон:
            <input type="text" name="phone" value="{{ old('phone', $user->phone) }}">
        </label>

        <label>Email:
            <input type="email" name="email" value="{{ old('email', $user->email) }}">
        </label>

        <button type="submit" class="btn-primary">Сохранить данные</button>
    </form>

    <h2>Смена пароля</h2>

    <form method="post" action="{{ route('profile.password') }}" class="form">
        @csrf

        <label>Текущий пароль:
            <input type="password" name="current_password" required>
        </label>

        <label>Новый пароль:
            <input type="password" name="password" required>
        </label>

        <label>Повтор нового пароля:
            <input type="password" name="password_confirmation" required>
        </label>

        <button type="submit" class="btn-primary">Сменить пароль</button>
    </form>

    <h2>История заказов</h2>

    @if ($orders->isEmpty())
        <p>Заказов пока нет.</p>
    @else
        <table class="table">
            <thead>
                <tr>
                    <th>№</th>
                    <th>Дата</th>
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
                        <td>{{ $order->items_count }}</td>
                        <td>{{ number_format($order->total, 0, ',', ' ') }} ₽</td>
                        <td>
                            @if (Route::has('orders.show'))
                                <a href="{{ route('orders.show', $order) }}">Подробнее</a>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
@endsection
