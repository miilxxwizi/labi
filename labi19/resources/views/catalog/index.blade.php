@extends('layouts.app')

@section('content')
    <h1>{{ $title }}</h1>

    <form method="GET" action="{{ route('catalog.index') }}" class="row g-2 mb-3">
        <div class="col-auto">
            <input type="text" name="q" value="{{ $search }}" class="form-control" placeholder="Кличка...">
        </div>
        <div class="col-auto">
            <select name="sort" class="form-select">
                <option value="nickname" @selected($sort === 'nickname')>По кличке</option>
                <option value="birth_year" @selected($sort === 'birth_year')>По году рождения</option>
                <option value="daily_food_kg" @selected($sort === 'daily_food_kg')>По корму в день</option>
            </select>
        </div>
        <div class="col-auto"><button class="btn btn-secondary">Найти</button></div>
    </form>

    <table class="table">
        <tr><th>№</th><th>Кличка</th><th>Вольер</th><th>Вид</th><th>Год рождения</th><th></th></tr>
        @forelse ($animals as $animal)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td><a href="{{ route('catalog.show', ['id' => $animal['id']]) }}">{{ $animal['nickname'] }}</a></td>
                <td><a href="{{ route('catalog.enclosure', $animal['enclosure']) }}">{{ $animal['enclosure'] }}</a></td>
                <td>{{ $animal['species'] }}</td>
                <td>{{ $animal['birth_year'] }}</td>
                <td>@if ($animal['is_endangered']) <span class="badge bg-danger">Красная книга</span> @endif</td>
            </tr>
        @empty
            <tr><td colspan="6" class="text-muted">Ничего не найдено.</td></tr>
        @endforelse
    </table>
@endsection
