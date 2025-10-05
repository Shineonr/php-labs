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
    <div class="row">
    <h1><a href="{{ route('mainpage') }}">Новости науки</a></h1>
@endsection

@section('content')
<div class="section_main">
    <div class="row">
        <section class="eight columns">          

            @foreach ($statya as $item)
                <article class="blog_post">
                    <div class="three columns">
                        <a href="#" class="th">
                            <img src="{{ asset('images/' . $item->image) }}" alt="desc" />
                        </a>
                    </div>
                    <div class="nine columns">
                        <a href="{{ route('statya', ['statya_id' => $item->id]) }}">
                            <h4>{{ $item->title }}</h4>
                        </a>
                        <p>{{ Str::limit($item->content, 160) }}</p>
                    </div>
                </article>
            @endforeach

        </section>
    </div>
</div>
@endsection


@section('image-section')
    <div class="section_dark">
    <div class="row"> 
    
    <h2></h2>
    
        <div class="two columns">
        <img src="{{ asset('images/thumb1.jpg') }}" alt="desc" />
        </div>
        
        <div class="two columns">
        <img src="{{ asset('images/thumb2.jpg') }}" alt="desc" />
        </div>
        
        <div class="two columns">
        <img src="{{ asset('images/thumb3.jpg') }}" alt="desc" />
        </div>
        
        <div class="two columns">
        <img src="{{ asset('images/thumb4.jpg') }}" alt="desc" />
        </div>
        
        <div class="two columns">
        <img src="{{ asset('images/thumb5.jpg') }}" alt="desc" />
        </div>
        
        <div class="two columns">
        <img src="{{ asset('images/thumb6.jpg') }}" alt="desc" />
        </div>

    </div>
    </div>
@endsection

@section('footer')
    <div class="row">
        
        <div class="twelve columns footer">
            <a href="" class="lsf-icon" style="font-size:16px; margin-right:15px" title="twitter">Twitter</a> 
            <a href="" class="lsf-icon" style="font-size:16px; margin-right:15px" title="facebook">Facebook</a>
            <a href="" class="lsf-icon" style="font-size:16px; margin-right:15px" title="pinterest">Pinterest</a>
            <a href="" class="lsf-icon" style="font-size:16px" title="instagram">Instagram</a>
        </div>
        
    </div>
@endsection
