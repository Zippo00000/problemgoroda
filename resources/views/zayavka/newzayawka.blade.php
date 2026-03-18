@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Создание заявки</h2>
    <form action="{{ route('zayavka.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label for="title" class="form-label">Название</label>
            <input type="text" class="form-control" id="title" name="title" required>
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Описание</label>
            <textarea class="form-control" id="description" name="description" rows="3" required></textarea>
        </div>

        <div class="mb-3">
            <label for="category_id" class="form-label">Категория</label>
            <select class="form-select" id="category_id" name="category_id" required>
                <option value="">Выберите категорию</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="photo" class="form-label">Фото (jpg, jpeg, png, bmp, макс. 10Мб)</label>
            <input type="file" class="form-control" id="photo" name="photo" accept=".jpg,.jpeg,.png,.bmp" required>
        </div>

        <button type="submit" class="btn btn-primary">Добавить заявку</button>
    </form>
</div>
@endsection