@extends('layouts.newapp')

@section('title', 'Подтверждение записи')

@section('content')
<div class="confirmation-wrapper">
   <div class="confirmation-container">
    <h2>Подтверждение записи</h2>
    <p><strong>ФИО:</strong> {{ $user->name }}</p>
    <p><strong>Вид творчества:</strong> {{ $masterclass->type->name }}</p>
    <p><strong>Мастер:</strong> {{ $masterclass->master->name }}</p>
    <p><strong>Дата:</strong> {{ $masterclass->date }}</p>
    <p><strong>Время:</strong> {{ $masterclass->time_slot }}</p>
    <p><strong>Стоимость: </strong>{{ $masterclass->price }}</p>

    <form method="POST" action="{{ route('register.store', ['id' => $masterclass->id]) }}">
        @csrf
        <div class="button-row">
            <button type="submit" class="btn btn-primary">Подтвердить запись</button>
            <a href="{{ route('masterclass.category', ['category' => $masterclass->workshop_type_id]) }}" class="btn btn-secondary">Отмена</a>
        </div>
    </form>
</div>

</div>
@endsection
