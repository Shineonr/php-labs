@extends('layouts.newapp')

@section('title', 'Добавить мастер-класс')

@section('content')
<div class="row">
    <div class="row--small">
        <form method="POST" action="{{ route('masterclass.store') }}">
            @csrf
            <h2>Форма добавления мастер-класса</h2>

            <div class="form-group">
                <label for="workshop_type_id">Вид творчества</label>
                <select name="workshop_type_id" id="workshop_type_id" required>
                    @foreach($masterclassTypes as $type)
                        <option value="{{ $type->id }}">{{ $type->name }}</option>
                    @endforeach
                </select>
                @error('workshop_type_id')
                    <div class="text-red">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="title">Название мастер-класса</label>
                <input type="text" name="title" id="title" value="{{ old('title') }}" required maxlength="255">
                @error('title')
                    <div class="text-red">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="description">Описание мастер-класса</label>
                <textarea name="description" id="description" required>{{ old('description') }}</textarea>
                @error('description')
                    <div class="text-red">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="date">Дата</label>
                <input type="date" name="date" id="date" value="{{ old('date') }}" required>
                @error('date')
                    <div class="text-red">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="time_slot">Время</label>
                <select name="time_slot" id="time_slot" required>
                    <option value="">-- Выберите время --</option>
                    <option value="9-11" {{ old('time_slot') == '9-11' ? 'selected' : '' }}>9-11</option>
                    <option value="11-13" {{ old('time_slot') == '11-13' ? 'selected' : '' }}>11-13</option>
                    <option value="13-15" {{ old('time_slot') == '13-15' ? 'selected' : '' }}>13-15</option>
                    <option value="15-17" {{ old('time_slot') == '15-17' ? 'selected' : '' }}>15-17</option>
                </select>
                @error('time_slot')
                    <div class="text-red">{{ $message }}</div>
                @enderror
            </div>


            <div class="form-group">
                <label for="max_participants">Количество человек в группе</label>
                <input type="number" name="max_participants" id="max_participants" value="{{ old('max_participants') }}" required min="1">
                @error('max_participants')
                    <div class="text-red">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="price">Стоимость (₽)</label>
                <input type="number" name="price" id="price" value="{{ old('price') }}" required min="0">
                @error('price')
                    <div class="text-red">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <button class="btn" type="submit">Отправить</button>
            </div>
        </form>
    </div>
</div>

<script>
document.getElementById('date').addEventListener('change', function() {
    const date = this.value;
    const timeSelect = document.getElementById('time_slot');

    if (!date) {
        for(let i=1; i < timeSelect.options.length; i++) {
            timeSelect.options[i].disabled = false;
        }
        return;
    }

    fetch(`/get/timeslots?date=${date}`)
        .then(response => response.json())
        .then(data => {
            for(let i=1; i < timeSelect.options.length; i++) {
                timeSelect.options[i].disabled = false;
            }

            data.occupied.forEach(slot => {
                for(let i=1; i < timeSelect.options.length; i++) {
                    if(timeSelect.options[i].value === slot) {
                        timeSelect.options[i].disabled = true;
                    }
                }
            });
        })
        .catch(() => {
            alert('Ошибка при загрузке времени');
        });
});
</script>
@endsection
