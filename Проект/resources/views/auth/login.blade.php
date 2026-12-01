@extends('layout')

@section('title', 'Вход')

@section('content')
    <h1>Вход в систему</h1>

    <form method="post" action="{{ route('login') }}" class="form">
        @csrf

        <label>Логин, телефон или email:
            <input type="text" name="identifier" value="{{ old('identifier') }}" required autofocus>
        </label>

        <label>Пароль:
            <input type="password" name="password" required>
        </label>

        <label class="checkbox">
            <input type="checkbox" name="remember" value="1"> Запомнить меня
        </label>

        <button type="submit" class="btn-primary">Войти</button>
    </form>

    @if (Route::has('password.request'))
        <p class="hint">
            <a href="{{ route('password.request') }}">Забыли пароль?</a>
        </p>
    @endif

    <div class="hint-box">
        <p><strong>Тестовые аккаунты</strong> (пароль <code>password</code>):</p>
        <ul>
            <li>администратор — <code>isivanov</code></li>
            <li>менеджер — <code>papetrov</code></li>
            <li>пользователь — <code>asidorova</code></li>
        </ul>
        <p>Войти можно также по email (например, <code>isivanov@chudoobuv.ru</code>) или телефону.</p>
    </div>
@endsection
