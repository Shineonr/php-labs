@extends('layouts.newapp')

@section('title', 'Главная страница')

@section('content')
<div class="main">
    <div class="row">
        <div class="hover"></div>
        <div class="title">Добро пожаловать на главную страницу</div>
        <div class="row--small grid between">
            <div class="content">
                <h2>О нас</h2>
                <p>Мы — команда энтузиастов, создающих уникальные мастер-классы для всех, кто хочет развивать свои творческие способности. Мы предлагаем курсы и занятия по различным видам творчества, включая архитектурное моделирование, живопись, скульптуру, рукоделие и многое другое. Наши программы направлены на развитие художественных навыков, креативности и саморазвития.</p>

                <p>Каждый из наших мастер-классов дает возможность углубиться в изучение определенной области, научиться новым техникам и методам, а также расширить кругозор в мире искусства. Мы убеждены, что творчество — это не только способ самовыражения, но и путь к личностному росту и гармонии.</p>

                <p>Мы гордимся тем, что наши занятия могут посещать как взрослые, так и дети. Наши преподаватели — профессионалы своего дела, которые передают не только теоретические знания, но и практические навыки, работая в дружелюбной и вдохновляющей атмосфере.</p>
            </div>

            <ul class="menu">
                <li><a href="{{ url('/') }}">Главная</a></li>
                @foreach($masterclassTypes as $category)
                    <li><a href="{{ route('masterclass.category', ['category' => $category->id]) }}">{{ $category->name }}</a></li>
                @endforeach
            </ul>
        </div>
        <div class='row shedule'>
            @auth
                    @if($registeredMasterclasses && $registeredMasterclasses->count())
                        <h3>Ваши записи на мастер-классы:</h3>
                        <ul>
                            @foreach($registeredMasterclasses as $masterclass)
                                <li>
                                    <strong>{{ $masterclass->title }}</strong> — {{ $masterclass->type->name }}<br>
                                    Мастер: {{ $masterclass->master->name }}<br>
                                    Дата: {{ $masterclass->date }}, Время: {{ $masterclass->time_slot }}
                                </li>
                                <br>
                            @endforeach
                        </ul>
                    @else
                        <p>У вас нет записей на мастер-классы.</p>
                    @endif
                @endauth
        </div>
    </div>  
</div>
@endsection
