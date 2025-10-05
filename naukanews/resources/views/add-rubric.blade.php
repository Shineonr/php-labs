
@extends('layouts.app')
@section('nav-header')
    <div class="twelve columns header_nav">
        <div class="row">
            <ul id="menu-header" class="nav-bar horizontal">
                <li><a href="{{ route('mainpage') }}">Главная</a></li>
                @foreach($rubrics as $rubrika)
                    <li>
                        <a href="{{ route('rubrika', ['rubrika_name' => $rubrika]) }}">
                            {{ $rubrika }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>  
    </div>
@endsection

@section('header')
    <h1 class="headerreg">Добавить рубрику</h1>
@endsection

@section('content')
    <form method="POST" action="{{ route('store.rubric') }}">
        @csrf
        <label for="name">Название рубрики</label>
        <input type="text" name="name" id="name" value="{{ old('name') }}">
        @error('name')
            <div class="error-message">{{ $message }}</div>
        @enderror

        <button type="submit">Добавить рубрику</button>
    </form>
@endsection
