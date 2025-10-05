@extends('layouts.newapp')

@section('title', 'Вход')

@section('content')
<div class="row">
    <div class="row--small">

        @if (session('status'))
            <div class="success-message">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="register-form">
            @csrf
            <h2 class="form-title">Вход</h2>

            <div class="form-group">
                <label for="email" class="form-label">Электронная почта</label>
                <input id="email" type="email" name="email" class="form-input" value="{{ old('email') }}" required autofocus>
                @error('email')
                    <div class="text-red">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="password" class="form-label">Пароль</label>
                <input id="password" type="password" name="password" class="form-input" required>
                @error('password')
                    <div class="text-red">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group checkbox-group">
                <label for="remember">
                    <input type="checkbox" name="remember" id="remember">
                    Запомнить меня
                </label>
            </div>

            <div class="form-group">
                <button type="submit" class="form-button">Войти</button>
            </div>
        </form>
    </div>
</div>
@endsection
