@extends('layouts.newapp')

@section('title', 'Личный кабинет')

@section('content')
<div class="row">
    <div class="hover"></div>
    <div class="title"></div>
    <div class="row--small grid between">
        <div class="content driver-page">
            <div class="driver-page-photo">
                <img src="{{ asset('img/' . $user->photo) }}">
            </div>  
            <div class="driver-page-name">{{ $user->name }}</div>

            <div class="driver-page-text">
                <div class="driver-page-my">{{ $title }}</div>
                <table class="driver-page-table">
                    <tbody>
                        @forelse($masterclasses as $workshop)
                            <tr>
                                <td>
                                    {{ \Carbon\Carbon::parse($workshop->date)->format('d.m') }} {{ $workshop->time_slot }}
                                </td>
                                <td>
                                    <a href="{{ route('masterclass.show', ['id' => $workshop->id]) }}" class="workshop-link">
                                        <b>{{ $workshop->title }}</b>
                                    </a>
                                    <a href="{{ route('masterclass.edit', $workshop->id) }}" class="edit-link">
                                        Редактировать
                                    </a>

                                    @forelse($workshop->registrations as $i => $registration)
                                        <p>
                                            {{ $i + 1 }}. {{ $registration->user->name ?? 'Неизвестно' }}<br> 
                                            Email: {{ $registration->user->email ?? '-' }}<br>
                                            Телефон: {{ $registration->user->phone ?? '-' }}
                                        </p>
                                    @empty
                                        <p>Нет записей на мастер-класс</p>
                                    @endforelse
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2">У вас пока нет мастер-классов.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="driver-page-btn-wrapper">
                <a href="{{ route('masterclass.add') }}" class="driver-page-btn btn">
                    Добавить мастер-класс
                </a>
            </div>
        </div>

        <ul class="menu">
            <li><a href="{{ url('/') }}">Главная</a></li>
            <li><a href="{{ route('masterclass.cabinet') }}">Все мастер-классы</a></li>
            @foreach($masterclassTypes as $category)
                <li>
                    <a href="{{ route('masterclass.cabinet', ['category' => $category->id]) }}">
                        {{ $category->name }}
                    </a>
                </li>
            @endforeach
        </ul>

    </div>
</div>

<div class="row row--nogutter">
    <div class="line"></div>
</div>
@endsection
