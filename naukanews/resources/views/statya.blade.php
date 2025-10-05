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
        <h4>{{ $statya->rubrics }}</h4>
        <article>
            <div class="twelve columns">
                <h1>{{ $statya->title }}</h1>
                <p class="excerpt">{{ $statya->lid }}</p>    
            </div>
        </article>
    </div>
@endsection

@section('content')
<section class="section_light">
    <div class="row">
        <p>
            <img src="{{ asset('images/' . $statya->image) }}" alt="desc" width="400" align="left" hspace="30">
            {!! $statya->content !!}
        </p>
    </div>
</section>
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
