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
    <h1 class="headerreg">Добавить статью</h1>
@endsection

@section('content')
    <form method="POST" action="{{ route('store.statya') }}" enctype="multipart/form-data">
        @csrf

        <label for="title">Заголовок статьи</label>
        <input type="text" name="title" id="title" placeholder="Введите заголовок" value="{{ old('title') }}">
        @error('title')
            <div class="error-message">{{ $message }}</div>
        @enderror

        <label for="lid">Лид статьи</label>
        <input type="text" name="lid" id="lid" placeholder="Введите лид" value="{{ old('lid') }}" >
        @error('lid')
            <div class="error-message">{{ $message }}</div>
        @enderror

        <label for="content">Контент статьи</label>
        <textarea name="content" id="content" placeholder="Введите текст статьи" rows="6">{{ old('content') }}</textarea>
        @error('content')
            <div class="error-message">{{ $message }}</div>
        @enderror

        <label for="rubrics">Выберите рубрику</label>
        <select name="rubrics" id="rubrics">
            <option value="">Выберите рубрику</option>
            @foreach ($rubrics as $rubric)
                <option value="{{ $rubric }}" {{ old('rubrics') == $rubric ? 'selected' : '' }}>
                    {{ $rubric }}
                </option>
            @endforeach
        </select>
        @error('rubrics')
            <div class="error-message">{{ $message }}</div>
        @enderror

        <label for="photo">Изображение статьи</label>
        <input type="file" name="photo" id="photo" accept="image/*">
        @error('photo')
            <div class="error-message">{{ $message }}</div>
        @enderror

        <button type="submit">Добавить статью</button>
    </form>
@endsection
