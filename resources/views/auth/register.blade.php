@extends('layouts.app')

@section('title', 'Регистрация')

@section('content')
    <section class="auth-section">
        <div class="wrap auth-wrap">
            <div class="auth-card">
                <span class="eyebrow">Регистрация</span>
                <h1>Создайте учётную запись</h1>
                <p>Все поля обязательны. Валидация работает прямо на странице без перезагрузки.</p>

                <form class="portal-form" action="{{ route('register') }}" method="POST" data-live-validate>
                    @csrf

                    <label class="field">
                        <span>ФИО</span>
                        <input type="text" name="fio" value="{{ old('fio') }}" data-rule="fio" placeholder="Иванов Иван Иванович" required>
                        <small>Только кириллица и ровно два пробела.</small>
                    </label>

                    <label class="field">
                        <span>Логин</span>
                        <input type="text" name="login" value="{{ old('login') }}" data-rule="login" placeholder="ivanov" required>
                    </label>

                    <label class="field">
                        <span>Email</span>
                        <input type="email" name="email" value="{{ old('email') }}" data-rule="email" placeholder="name@example.com" required>
                    </label>

                    <label class="field">
                        <span>Пароль</span>
                        <input type="password" name="password" data-rule="password" required>
                    </label>

                    <label class="field">
                        <span>Повтор пароля</span>
                        <input type="password" name="password_confirmation" data-rule="password_confirmation" required>
                    </label>

                    <label class="checkbox">
                        <input type="checkbox" name="consent" value="1" data-rule="consent" required>
                        <span>Согласен на обработку персональных данных</span>
                    </label>

                    <div class="live-errors" data-live-errors></div>

                    <button class="button button--primary button--wide" type="submit">Зарегистрироваться</button>
                </form>
            </div>
        </div>
    </section>
@endsection
