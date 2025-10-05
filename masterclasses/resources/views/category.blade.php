@extends('layouts.newapp')

@section('title', 'Категория')

@section('content')
<div class="main">
    <div class="row">
        <div class="hover"></div>
        <div class="title">{{ $masterclassType->name }}</div>
        <div class="row--small grid between">
            <div class="content">
                <img class='imgheader' src="{{ asset('img/'.$masterclassType->image) }}" alt="Элефант">
                <p>{{ $masterclassType->description }}</p>
            </div>

            <ul class="menu">
                <li><a href="{{ url('/') }}">Главная</a></li>
                @foreach($masterclassTypes as $category)
                    <li><a href="{{ route('masterclass.category', ['category' => $category->id]) }}">{{ $category->name }}</a></li>
                @endforeach
            </ul>
        </div>

        <div class="row shedule">
            <div class="row--small">
                <h2>Расписание</h2>
                <div class="drivers">
                    @foreach($masterclassInfo as $workshop)
                        <div class="driver grid">
                            <div class="driver-left grid">
                                <div class="driver-photo">
                                    <img src="{{ $workshop->master->photo ? asset('img/' . $workshop->master->photo) : asset('img/driver1.png') }}" alt="Преподаватель">
                                </div>
                                <div class="driver-text">
                                    <div class="driver-name">{{ $workshop->master->name }}</div>
                                    <div class='workshop-title'><a href="{{ route('masterclass.show', ['id' => $workshop->id]) }}" class='workshop-link'>
                                        {{ $workshop->title }}
                                    </a></div><br>
                                    <div class="driver-desc">
                                        {{ $workshop->description }}
                                    </div>
                                    <br>
                                    <div>Стоимость: {{ $workshop->price }}</div>
                                    <div>Количество мест: {{ $workshop->max_participants-$workshop->registrations->count() }}</div>
                                </div>
                            </div>
                            <div class="driver-right">
                                @auth
                                    @if(auth()->user()->role !== 'master')
                                        @php
                                            $isPast = \Carbon\Carbon::parse($workshop->date)->lt(\Carbon\Carbon::today());
                                            $isFull = $workshop->registrations->count() >= $workshop->max_participants;
                                            $alreadyRegistered = $workshop->registrations->contains(function ($registration) {
                                                return $registration->user_id === auth()->id();
                                            });
                                        @endphp

                                        @if(!$isPast && !$isFull && !$alreadyRegistered)
                                            <a href="{{ route('register.confirm', ['id' => $workshop->id]) }}" class="driver-btn">
                                                Записаться
                                            </a>
                                        @endif
                                    @endif
                                @endauth

                                <div class="driver-time">{{ $workshop->date }} {{ $workshop->time_slot }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>  
</div>
@endsection
