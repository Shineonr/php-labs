@extends('layouts.app')

@section('nav-header')
    <div class="twelve columns header_nav">
        <div class="row">
            <ul id="menu-header" class="nav-bar horizontal">
                <li><a href="{{ route('mainpage') }}">Главная</a></li>
                @foreach($rubrics as $rubrikas)
                    <li>
                        <a href="{{ route('rubrika', ['rubrika_name' => $rubrikas]) }}">
                            {{ $rubrikas }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>  
    </div>
@endsection


@section('header')
    <div class="row">
        <h1><a href="{{ route('mainpage') }}">Новости науки</a></h1>
    </div>
@endsection

@section('content')
<div class="section_main">
    <div class="row">
        <section class="eight columns">
            <h3>{{ $rubrika_name }}</h3>
            
            @if($rubrika->isEmpty())
                <p>Пока нет статей в этой рубрике.</p>
            @else
                @foreach($rubrika as $statya)
                    <article class="blog_post">
                        <div class="three columns">
                            <a href="#" class="th">
                                <img src="{{ asset('images/' . $statya->image) }}" alt="desc" />
                            </a>
                        </div>
                        <div class="nine columns">
                            <a href="{{ route('statya',['statya_id'=>$statya->id]) }}"><h4>{{ $statya->title }}</h4></a>
                            <p>{{ Str::limit($statya->content, 160) }}</p> 
                            @if(auth()->check() && auth()->user()->role === 'admin')
                                <form action="{{ route('delete.statya', $statya->id) }}" method="POST" class="delete-form" onsubmit="return confirm('Удалить статью {{ $statya->title }}?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="delete-button">Удалить</button>
                                </form>
                            @endif
                        </div>
                    </article>
                @endforeach
            @endif


        </section>

        <section class="four columns">
            <H3>&nbsp;</H3>
            @if(auth()->check() && auth()->user()->role === 'admin')
                <div class="panel">
                    <h3>Админ-панель</h3>
                    <ul class="accordion">
                        <li class="active">
                            <div class="title">
                                <a href="{{ route('add.statya') }}"><h5>Добавить статью</h5></a>
                            </div>
                        </li>
                        <li class="active">
                            <div class="title">
                                <a href="{{ route('add.rubric') }}"><h5>Добавить рубрику</h5></a>
                            </div>
                        </li>
                    </ul>
                </div>
            @endif
        </section>
    </div>
</div>
@endsection

@section('image-section')
    <div class="section_dark">
        <div class="row"> 
            <div class="two columns"><img src="{{ asset('images/thumb1.jpg') }}" alt="desc" /></div>
            <div class="two columns"><img src="{{ asset('images/thumb2.jpg') }}" alt="desc" /></div>
            <div class="two columns"><img src="{{ asset('images/thumb3.jpg') }}" alt="desc" /></div>
            <div class="two columns"><img src="{{ asset('images/thumb4.jpg') }}" alt="desc" /></div>
            <div class="two columns"><img src="{{ asset('images/thumb5.jpg') }}" alt="desc" /></div>
            <div class="two columns"><img src="{{ asset('images/thumb6.jpg') }}" alt="desc" /></div>
        </div>
    </div>
@endsection

@section('footer')
    <div class="row">
        <div class="twelve columns footer">
            <a href="#" class="lsf-icon" style="font-size:16px; margin-right:15px" title="twitter">Twitter</a> 
            <a href="#" class="lsf-icon" style="font-size:16px; margin-right:15px" title="facebook">Facebook</a>
            <a href="#" class="lsf-icon" style="font-size:16px; margin-right:15px" title="pinterest">Pinterest</a>
            <a href="#" class="lsf-icon" style="font-size:16px" title="instagram">Instagram</a>
        </div>
    </div>
@endsection
