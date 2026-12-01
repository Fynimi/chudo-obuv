@extends('layout')

@section('title', 'Новый пароль')

@section('content')
    <h1>Новый пароль</h1>

    <form method="post" action="{{ route('password.update') }}" class="form">
        @csrf

        <input type="hidden" name="token" value="{{ $token }}">

        <label>Email:
            <input type="email" name="email" value="{{ old('email', $email) }}" required>
        </label>

        <label>Новый пароль:
            <input type="password" name="password" required>
        </label>

        <label>Повтор нового пароля:
            <input type="password" name="password_confirmation" required>
        </label>

        <button type="submit" class="btn-primary">Сохранить пароль</button>
    </form>

    <p class="hint"><a href="{{ route('login') }}">Вернуться ко входу</a></p>
@endsection
