@extends('layout')

@section('title', 'Восстановление пароля')

@section('content')
    <h1>Восстановление пароля</h1>

    @if (session('reset_link'))
        <div class="hint-box">
            <p>Демонстрационная ссылка для сброса пароля (в рабочем проекте отправляется на email):</p>
            <p><a href="{{ session('reset_link') }}">{{ session('reset_link') }}</a></p>
        </div>
    @endif

    <form method="post" action="{{ route('password.email') }}" class="form">
        @csrf

        <label>Email или логин:
            <input type="text" name="identifier" value="{{ old('identifier') }}" required>
        </label>

        <button type="submit" class="btn-primary">Сформировать ссылку</button>
    </form>

    <p class="hint"><a href="{{ route('login') }}">Вернуться ко входу</a></p>
@endsection
