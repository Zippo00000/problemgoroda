@extends('layouts.app')

@section('title', 'Вход')

@section('content')
    <section class="auth-section">
        <div class="wrap auth-wrap">
            <div class="auth-card">
                <span class="eyebrow">Авторизация</span>
                <h1>Вход в личный кабинет</h1>
                <p>Используйте логин и пароль. При неверной паре логин-пароль Laravel покажет сообщение об ошибке.</p>

                <form class="portal-form" action="{{ route('login') }}" method="POST">
                    @csrf

                    <label class="field">
                        <span>Логин</span>
                        <input type="text" name="login" value="{{ old('login') }}" required autofocus>
                    </label>

                    <label class="field">
                        <span>Пароль</span>
                        <input type="password" name="password" required>
                    </label>

                    <button class="button button--primary button--wide" type="submit">Войти</button>
                </form>
            </div>
        </div>
    </section>
@endsection
