@extends('layouts.newapp') 

@section('title', 'Регистрация')

@section('content')
<div class="row">
    <div class="row--small">
        <form method="POST" action="{{ route('register') }}" enctype="multipart/form-data">
            @csrf

            <h2>Форма регистрации</h2>

            <div class="form-group">
                <label for="name">Имя</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus placeholder="Введите ваше имя">
                @error('name')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required placeholder="example@mail.com">
                @error('email')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="phone">Телефон</label>
                <input id="phone" type="text" name="phone" value="{{ old('phone') }}" required placeholder="+7XXXXXXXXXX">
                @error('phone')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="role">Роль</label>
                <select name="role" id="role" required>
                    <option value="visitor" {{ old('role') === 'visitor' ? 'selected' : '' }}>Посетитель</option>
                    <option value="master" {{ old('role') === 'master' ? 'selected' : '' }}>Мастер</option>
                </select>
                @error('role')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="photo">Фото</label>
                <input id="photo" type="file" name="photo">
                @error('photo')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="password">Пароль</label>
                <input id="password" type="password" name="password" required placeholder="Введите пароль">
                @error('password')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="password_confirmation">Подтвердите пароль</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required placeholder="Повторите пароль">
                @error('password_confirmation')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <button type="submit" class="btn">Зарегистрироваться</button>
            </div>

            <div class="form-group">
                <a href="{{ route('login') }}">Уже зарегистрированы?</a>
            </div>
        </form>
    </div>
</div>
@endsection
