@extends('layouts.newapp')

@section('title', 'Редактировать мастер-класс')

@section('content')
<div class="row">
    <div class="row--small">
        <form method="POST" action="{{ route('masterclass.update', $masterclass->id) }}">
            @csrf
            @method('PUT')

            <h2>Редактирование мастер-класса</h2>

            <div class="form-group">
                <label for="description">Описание</label>
                <textarea name="description" id="description" required>{{ old('description', $masterclass->description) }}</textarea>
                @error('description')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="price">Стоимость (руб.)</label>
                <input type="number" name="price" id="price" value="{{ old('price', $masterclass->price) }}" required min="0">
                @error('price')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <button class="btn" type="submit">Сохранить</button>
            </div>
        </form>
    </div>
</div>
@endsection
