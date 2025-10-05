@extends('layouts.newapp')

@section('title', $masterclass->title)

@section('content')
<div class="main">
    <div class="row">
        <div class="hover"></div>
        <div class="title">{{ $masterclass->title }}</div>
        <div class="row--small grid between">
            <div class="content">
                <h2>Описание</h2>
                <p>{{ $masterclass->description }}</p>

                <h3>Вид творчества:</h3>
                <p>{{ $masterclass->type->name }}</p>

                <h3>Дата и время:</h3>
                <p>{{ \Carbon\Carbon::parse($masterclass->date)->format('d.m.Y') }} — 
                   {{ $masterclass->time_slot }} ({{ __('Сеанс') }})</p>

                <h3>Количество мест:</h3>
                <p>{{ $masterclass->max_participants-$masterclass->registrations->count() }}</p>

                <h3>Стоимость участия:</h3>
                <p>{{ $masterclass->price }} ₽</p>

                @if($masterclass->image)
                    <div class="onecoursediv">
                        <img src="{{ asset('storage/' . $masterclass->image) }}" alt="Изображение мастер-класса" style="max-width: 100%; height: auto;">
                    </div>
                @endif

                <div class="onecoursediv">
                    @auth
                        @if(auth()->user()->role !== 'master')
                            @php
                                $isPast = \Carbon\Carbon::parse($masterclass->date)->lt(\Carbon\Carbon::today());
                                $isFull = $masterclass->registrations->count() >= $masterclass->max_participants;
                                $alreadyRegistered = $masterclass->registrations->contains(function ($registration) {
                                    return $registration->user_id === auth()->id();
                                });
                            @endphp

                            @if(!$isPast && !$isFull && !$alreadyRegistered)
                                <a href="{{ route('register.confirm', ['id' => $masterclass->id]) }}" class="driver-btnnew">
                                    Записаться
                                </a>
                            @endif
                        @endif
                    @endauth
                </div>
            </div>

            <ul class="menu">
                <li><a href="{{ url('/') }}">Главная</a></li>
                @foreach($masterclassTypes as $category)
                    <li><a href="{{ route('masterclass.category', ['category' => $category->id]) }}">{{ $category->name }}</a></li>
                @endforeach
            </ul>
        </div>
    </div>  
</div>
@endsection
