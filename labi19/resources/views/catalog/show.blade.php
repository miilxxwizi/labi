@extends('layouts.app')

@section('content')
    <h1>{{ $animal['nickname'] }}</h1>

    <dl class="row">
        <dt class="col-sm-3">Код</dt> <dd class="col-sm-9">{{ $animal['code'] }}</dd>
        <dt class="col-sm-3">Вид</dt> <dd class="col-sm-9">{{ $animal['species'] }}</dd>
        <dt class="col-sm-3">Вольер</dt> <dd class="col-sm-9">{{ $animal['enclosure'] }}</dd>
        <dt class="col-sm-3">Год рождения</dt> <dd class="col-sm-9">{{ $animal['birth_year'] }}</dd>
        <dt class="col-sm-3">Корм в день</dt>
        <dd class="col-sm-9">{{ number_format($animal['daily_food_kg'], 2, ',', ' ') }} кг</dd>
        <dt class="col-sm-3">Красная книга</dt> <dd class="col-sm-9">{{ $animal['is_endangered'] ? 'Да' : 'Нет' }}</dd>
    </dl>

    <a href="{{ route('catalog.index') }}">&larr; К каталогу</a>
@endsection
