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
<h1 class='headerreg'>Зарегистрироваться</h1>
@endsection
@section('content')
    

    <form method="POST" action="{{ route('register') }}">
        @csrf
        <input name="name" placeholder="Имя" value="{{ old('name') }}" required>
        @error('name')
            <div class="error-message">{{ $message }}</div>
        @enderror

        <input name="email" placeholder="Email" type="email" value="{{ old('email') }}" required>
        @error('email')
            <div class="error-message">{{ $message }}</div>
        @enderror

        <input type="password" name="password" placeholder="Пароль" required>
        @error('password')
            <div class="error-message">{{ $message }}</div>
        @enderror

        <input type="password" name="password_confirmation" placeholder="Подтвердите пароль" required>

        <select name="role" required>
            <option value="user">Пользователь</option>
            <option value="admin">Администратор</option>
        </select>

        <button type="submit">Зарегистрироваться</button>
    </form>
@endsection
