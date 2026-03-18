@extends('layouts.app')

@section('title', 'Проблемы города')

@section('content')
    <section class="hero">
        <div class="wrap hero__grid">
            <div class="hero__content">
                <span class="eyebrow">Городской портал</span>
                <h1>Сообщайте о проблемах в городе и следите за их решением.</h1>
                <p>
                    Портал помогает отправлять заявки на ремонт дорог, детских площадок, зданий и другие городские проблемы.
                    Интерфейс сделан под мобильные устройства и быстрые сценарии отправки.
                </p>
                <div class="hero__actions">
                    @auth
                        <a class="button button--primary" href="{{ route('applications.create') }}">Создать заявку</a>
                        <a class="button button--ghost" href="{{ route('applications.index') }}">Мои заявки</a>
                    @else
                        <a class="button button--primary" href="{{ route('register') }}">Создать аккаунт</a>
                        <a class="button button--ghost" href="{{ route('login') }}">Войти</a>
                    @endauth
                </div>
            </div>

            <div class="hero__panel">
                <div class="stat-card" data-stats-root data-stats-url="{{ route('stats') }}">
                    <div>
                        <span>Пользователей</span>
                        <strong data-stat-value="users">{{ $stats['users'] }}</strong>
                    </div>
                    <div>
                        <span>Решённых заявок</span>
                        <strong data-stat-value="resolved">{{ $stats['resolved'] }}</strong>
                    </div>
                    <p>Значения обновляются автоматически каждые 5 секунд.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="wrap">
            <div class="section-heading">
                <div>
                    <span class="eyebrow">Как это работает</span>
                    <h2>Что умеет портал</h2>
                </div>
            </div>

            <div class="feature-grid">
                <article class="feature-card">
                    <h3>Гости</h3>
                    <p>Просматривают решённые проблемы, регистрируются и входят в личный кабинет.</p>
                </article>
                <article class="feature-card">
                    <h3>Пользователи</h3>
                    <p>Создают заявки, прикладывают фото, смотрят историю своих обращений и удаляют их.</p>
                </article>
                <article class="feature-card">
                    <h3>Администратор</h3>
                    <p>Меняет статусы заявок, подтверждает решение и управляет категориями обращений.</p>
                </article>
            </div>
        </div>
    </section>

    <section class="section section--muted">
        <div class="wrap">
            <div class="section-heading">
                <div>
                    <span class="eyebrow">Последние результаты</span>
                    <h2>4 последних решённых проблемы</h2>
                </div>
            </div>

            <div class="problem-grid">
                @forelse($latestResolved as $application)
                    <article class="problem-card">
                        <div class="compare-card" data-compare>
                            <img src="{{ $application->photo_before ? asset('storage/' . $application->photo_before) : asset('images/placeholder-problem.svg') }}" alt="До решения проблемы">
                            <div class="compare-card__after" style="clip-path: inset(0 0 0 50%);">
                                <img src="{{ ($application->photo_after || $application->photo_before) ? asset('storage/' . ($application->photo_after ?: $application->photo_before)) : asset('images/placeholder-problem.svg') }}" alt="После решения проблемы">
                            </div>
                            <div class="compare-card__handle" style="left: 50%;"></div>
                            <input class="compare-card__range" type="range" min="0" max="100" value="50" aria-label="Сравнить фото до и после">
                        </div>

                        <div class="problem-card__body">
                            <div class="problem-card__meta">
                                <span>{{ optional($application->resolved_at)->format('d.m.Y H:i') }}</span>
                                <span>{{ $application->category->name }}</span>
                            </div>
                            <h3>{{ $application->title }}</h3>
                            <p>{{ $application->description }}</p>
                        </div>
                    </article>
                @empty
                    <article class="empty-state">
                        <h3>Пока нет решённых заявок</h3>
                        <p>После обновления статусов администратором здесь появятся последние успешно закрытые проблемы.</p>
                    </article>
                @endforelse
            </div>
        </div>
    </section>
@endsection
