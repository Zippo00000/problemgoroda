@extends('layouts.app')

@section('title', 'Мои заявки')

@section('content')
    <section class="page-head">
        <div class="wrap page-head__inner">
            <div>
                <span class="eyebrow">Личный кабинет</span>
                <h1>Мои заявки</h1>
                <p>Здесь отображаются все ваши обращения в порядке от новых к старым.</p>
            </div>
            <a class="button button--primary" href="{{ route('applications.create') }}">Новая заявка</a>
        </div>
    </section>

    <section class="section">
        <div class="wrap stack">
            @forelse($applications as $application)
                <article class="ticket-card">
                    <div class="ticket-card__media">
                        <img src="{{ $application->photo_before ? asset('storage/' . $application->photo_before) : asset('images/placeholder-problem.svg') }}" alt="{{ $application->title }}">
                    </div>

                    <div class="ticket-card__content">
                        <div class="ticket-card__meta">
                            <span>{{ $application->created_at->format('d.m.Y H:i') }}</span>
                            <span>{{ $application->category->name }}</span>
                            <span class="status-badge status-badge--{{ $application->status === 'Решена' ? 'success' : ($application->status === 'Отклонена' ? 'danger' : 'neutral') }}">
                                {{ $application->status }}
                            </span>
                        </div>

                        <h2>{{ $application->title }}</h2>
                        <p>{{ $application->description }}</p>

                        @if($application->photo_after)
                            <div class="ticket-card__result">
                                <span>Фото после решения</span>
                                <img src="{{ asset('storage/' . $application->photo_after) }}" alt="Результат решения">
                            </div>
                        @endif
                    </div>

                    <div class="ticket-card__actions">
                        <form action="{{ route('applications.destroy', $application) }}" method="POST" onsubmit="return confirm('Удалить заявку?');">
                            @csrf
                            @method('DELETE')
                            <button class="button button--danger" type="submit">Удалить</button>
                        </form>
                    </div>
                </article>
            @empty
                <article class="empty-state">
                    <h2>Заявок пока нет</h2>
                    <p>Создайте первое обращение и приложите фото проблемы.</p>
                    <a class="button button--primary" href="{{ route('applications.create') }}">Создать заявку</a>
                </article>
            @endforelse
        </div>
    </section>
@endsection
