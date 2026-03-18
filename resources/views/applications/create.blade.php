@extends('layouts.app')

@section('title', 'Создать заявку')

@section('content')
    <section class="page-head">
        <div class="wrap page-head__inner">
            <div>
                <span class="eyebrow">Новая заявка</span>
                <h1>Сообщите о городской проблеме</h1>
                <p>Заполните все поля и добавьте фото. После отправки заявка автоматически получит статус «Новая».</p>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="wrap form-shell">
            <form class="portal-form" action="{{ route('applications.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <label class="field">
                    <span>Название</span>
                    <input type="text" name="title" value="{{ old('title') }}" placeholder="Например, Яма на улице Ленина" required>
                </label>

                <label class="field">
                    <span>Описание</span>
                    <textarea name="description" rows="5" placeholder="Опишите проблему подробнее" required>{{ old('description') }}</textarea>
                </label>

                <label class="field">
                    <span>Категория</span>
                    <select name="category_id" required>
                        <option value="">Выберите категорию</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </label>

                <label class="field">
                    <span>Фото проблемы</span>
                    <input type="file" name="photo_before" accept=".jpg,.jpeg,.png,.bmp" required>
                    <small>Поддерживаются форматы jpg, jpeg, png, bmp. Максимум 10 МБ.</small>
                </label>

                <button class="button button--primary button--wide" type="submit">Отправить заявку</button>
            </form>
        </div>
    </section>
@endsection
