<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<title>@yield('title', 'ОчУмелые ручки')</title>
	<link rel="stylesheet" href="{{ asset('css/styles.css') }}">
	<link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
</head>
<body>
	<div class="header">
        <div class="row grid middle between">
            <div class="logo">
                <a href="{{ url('/') }}">
                    <img src="{{ asset('img/logo.png') }}" alt="Логотип">
                </a>
            </div>
            <div class="title">
                Клуб любителей творчества «ОчУмелые ручки»
            </div>
           <div class="auth-wrapper">
                @guest
                    <form action="{{ route('register') }}" method="GET">
                        <button type="submit" class="auth-button">Регистрация</button>
                    </form>
                    <form action="{{ route('login') }}" method="GET">
                        <button type="submit" class="auth-button">Вход</button>
                    </form>
                @endguest

                @auth
                    @if (auth()->user()->role === 'master')
                        <form action="{{ route('masterclass.cabinet') }}" method="GET">
                            <button type="submit" class="auth-button"><span class='homecab'>Личный кабинет</span></button>
                        </form>
                    @endif

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="auth-button">Выйти</button>
                    </form>
                @endauth
            </div>
        </div>
    </div>


	<div class="row row--nogutter">
		<div class="line"></div>
	</div>

	<div class="main">
		@yield('content')
	</div>
    <div class="row row--nogutter">
		<div class="line"></div>
	</div>
	<div class="footer">
		<div class="row">
			<div class="row--small grid between">
				<div class="address">Наш адрес: ВДНХ, 120в</div>
				<div class="tel">Тел: 89123456765</div>
				<div class="copy">&copy; 2017</div>
			</div>
		</div>
	</div>
</body>
</html>
@if (session('error'))
    <script>
        alert("{{ session('error') }}");
    </script>
@endif

@if (session('success'))
    <script>
        alert("{{ session('success') }}");
    </script>
@endif