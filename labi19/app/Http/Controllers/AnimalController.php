<?php

namespace App\Http\Controllers;

use App\Http\Requests\AnimalRequest;
use App\Models\Animal;
use App\Models\Enclosure;
use Illuminate\Http\Request;

class AnimalController extends Controller
{
    public function index(Request $request)
    {
        $query = Animal::with('enclosure');

        if ($search = $request->query('q')) {
            $query->where('nickname', 'like', "%{$search}%");
        }

        $query->orderBy('nickname');

        return view('animals.index', [
            'title' => 'Животные',
            'animals' => $query->paginate(4)->withQueryString(),
        ]);
    }

    public function create()
    {
        return view('animals.form', [
            'title' => 'Новое животное',
            'animal' => new Animal(),
            'enclosures' => Enclosure::orderBy('name')->get(),
        ]);
    }

    public function store(AnimalRequest $request)
    {
        $animal = Animal::create($request->validated());

        return redirect()->route('animals.index')->with('status', "Добавлено: {$animal->nickname} (id {$animal->id})");
    }

    public function edit(Animal $animal)
    {
        return view('animals.form', [
            'title' => 'Редактирование',
            'animal' => $animal,
            'enclosures' => Enclosure::orderBy('name')->get(),
        ]);
    }

    public function update(AnimalRequest $request, Animal $animal)
    {
        $animal->update($request->validated());

        return redirect()->route('animals.index')->with('status', 'Изменения сохранены.');
    }

    public function destroy(Animal $animal)
    {
        $animal->delete();

        return redirect()->route('animals.index')->with('status', "Удалено: {$animal->nickname}");
    }
}
