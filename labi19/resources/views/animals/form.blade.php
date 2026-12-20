@extends('layouts.app')

@section('content')
    <h1>{{ $title }}</h1>

    <form method="POST" class="col-lg-8"
          action="{{ $animal->exists ? route('animals.update', $animal) : route('animals.store') }}">
        @csrf
        @if ($animal->exists) @method('PUT') @endif

        <label class="form-label">Вольер</label>
        <select name="enclosure_id" class="form-select mb-2 @error('enclosure_id') is-invalid @enderror">
            @foreach ($enclosures as $enclosure)
                <option value="{{ $enclosure->id }}" @selected(old('enclosure_id', $animal->enclosure_id) == $enclosure->id)>
                    {{ $enclosure->name }}
                </option>
            @endforeach
        </select>
        @error('enclosure_id') <div class="invalid-feedback">{{ $message }}</div> @enderror

        <label class="form-label">Кличка</label>
        <input name="nickname" value="{{ old('nickname', $animal->nickname) }}"
               class="form-control @error('nickname') is-invalid @enderror">
        @error('nickname') <div class="invalid-feedback">{{ $message }}</div> @enderror

        <label class="form-label mt-2">Вид</label>
        <input name="species" value="{{ old('species', $animal->species) }}"
               class="form-control @error('species') is-invalid @enderror">
        @error('species') <div class="invalid-feedback">{{ $message }}</div> @enderror

        <label class="form-label mt-2">Год рождения</label>
        <input type="number" name="birth_year" value="{{ old('birth_year', $animal->birth_year) }}"
               class="form-control @error('birth_year') is-invalid @enderror">
        @error('birth_year') <div class="invalid-feedback">{{ $message }}</div> @enderror

        <label class="form-label mt-2">Корм в день, кг</label>
        <input type="number" step="0.01" name="daily_food_kg" value="{{ old('daily_food_kg', $animal->daily_food_kg) }}"
               class="form-control @error('daily_food_kg') is-invalid @enderror">
        @error('daily_food_kg') <div class="invalid-feedback">{{ $message }}</div> @enderror

        <label class="form-label mt-2">Описание</label>
        <textarea name="description" rows="3"
                  class="form-control @error('description') is-invalid @enderror">{{ old('description', $animal->description) }}</textarea>
        @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror

        <div class="form-check my-2">
            <input type="checkbox" name="is_endangered" value="1" class="form-check-input" id="is_endangered"
                   @checked(old('is_endangered', $animal->is_endangered))>
            <label class="form-check-label" for="is_endangered">Красная книга</label>
        </div>

        <button class="btn btn-primary mt-3">Сохранить</button>
        <a href="{{ route('animals.index') }}" class="btn btn-link mt-3">Отмена</a>
    </form>
@endsection
