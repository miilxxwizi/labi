@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between mb-3">
        <h1>{{ $title }}</h1>
        <a href="{{ route('animals.create') }}" class="btn btn-success align-self-center">+ Добавить</a>
    </div>

    <form method="GET" class="row g-2 mb-3">
        <div class="col-auto">
            <input name="q" value="{{ request('q') }}" class="form-control" placeholder="Кличка...">
        </div>
        <div class="col-auto"><button class="btn btn-secondary">Найти</button></div>
    </form>

    <table class="table table-striped align-middle">
        <tr><th>#</th><th>Кличка</th><th>Вид</th><th>Вольер</th><th>Год</th><th>Корм, кг</th><th></th></tr>
        @forelse ($animals as $animal)
            <tr>
                <td>{{ $animal->id }}</td>
                <td>
                    {{ $animal->nickname }}
                    @if ($animal->is_endangered) <span class="badge bg-danger">Красная книга</span> @endif
                </td>
                <td>{{ $animal->species }}</td>
                <td>{{ $animal->enclosure->name }}</td>
                <td>{{ $animal->birth_year }}</td>
                <td>{{ $animal->daily_food_kg }}</td>
                <td class="text-end text-nowrap">
                    <a href="{{ route('animals.edit', $animal) }}" class="btn btn-sm btn-outline-primary">Изменить</a>
                    <form method="POST" action="{{ route('animals.destroy', $animal) }}" class="d-inline"
                          onsubmit="return confirm('Удалить запись?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger">Удалить</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="7" class="text-muted">Ничего не найдено.</td></tr>
        @endforelse
    </table>

    {{ $animals->links() }}
@endsection
