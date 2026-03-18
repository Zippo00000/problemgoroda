@extends('layouts.app')

@section('title', 'Админ-панель')

@section('content')
    <section class="page-head">
        <div class="wrap page-head__inner">
            <div>
                <span class="eyebrow">Администратор</span>
                <h1>Панель управления</h1>
                <p>Меняйте статусы новых заявок, удаляйте обращения и управляйте категориями.</p>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="wrap admin-grid">
            <div class="admin-panel">
                <h2>Категории</h2>

                <form class="portal-form portal-form--inline" action="{{ route('admin.categories.store') }}" method="POST">
                    @csrf
                    <input type="text" name="name" placeholder="Новая категория" required>
                    <button class="button button--primary" type="submit">Добавить</button>
                </form>

                <div class="stack">
                    @foreach($categories as $category)
                        <article class="admin-category">
                            <div>
                                <strong>{{ $category->name }}</strong>
                                <span>{{ $category->applications_count }} заявок</span>
                            </div>
                            <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" onsubmit="return confirm('Удалить категорию и все связанные заявки?');">
                                @csrf
                                @method('DELETE')
                                <button class="button button--danger" type="submit">Удалить</button>
                            </form>
                        </article>
                    @endforeach
                </div>
            </div>

            <div class="admin-panel">
                <h2>Заявки</h2>

                <div class="stack">
                    @foreach($applications as $application)
                        <article class="admin-ticket">
                            <div class="admin-ticket__head">
                                <div>
                                    <h3>{{ $application->title }}</h3>
                                    <p>{{ $application->user->fio }} · {{ $application->category->name }}</p>
                                </div>
                                <span class="status-badge status-badge--{{ $application->status === 'Решена' ? 'success' : ($application->status === 'Отклонена' ? 'danger' : 'neutral') }}">
                                    {{ $application->status }}
                                </span>
                            </div>

                            <p>{{ $application->description }}</p>

                            <div class="admin-ticket__photos">
                                <img src="{{ $application->photo_before ? asset('storage/' . $application->photo_before) : asset('images/placeholder-problem.svg') }}" alt="Фото до">
                                @if($application->photo_after)
                                    <img src="{{ asset('storage/' . $application->photo_after) }}" alt="Фото после">
                                @endif
                            </div>

                            @if($application->status === 'Новая')
                                <form class="portal-form admin-ticket__form" action="{{ route('admin.applications.update', $application) }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" required>
                                        <option value="Решена">Решена</option>
                                        <option value="Отклонена">Отклонена</option>
                                    </select>
                                    <input type="file" name="photo_after" accept=".jpg,.jpeg,.png,.bmp">
                                    <button class="button button--primary" type="submit">Сохранить статус</button>
                                </form>
                            @endif

                            <form action="{{ route('applications.destroy', $application) }}" method="POST" onsubmit="return confirm('Удалить эту заявку?');">
                                @csrf
                                @method('DELETE')
                                <button class="button button--danger" type="submit">Удалить заявку</button>
                            </form>
                        </article>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
@endsection
