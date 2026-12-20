<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CatalogController extends Controller
{
    private function animals(): array
    {
        return [
            ['id' => 1, 'code' => 'TIG-101', 'nickname' => 'Амур', 'species' => 'Амурский тигр', 'enclosure' => 'Хищники',
                'birth_year' => 2015, 'daily_food_kg' => 9.50, 'is_endangered' => true],
            ['id' => 2, 'code' => 'LEO-102', 'nickname' => 'Симба', 'species' => 'Африканский лев', 'enclosure' => 'Хищники',
                'birth_year' => 2018, 'daily_food_kg' => 8.00, 'is_endangered' => false],
            ['id' => 3, 'code' => 'ELE-201', 'nickname' => 'Дамбо', 'species' => 'Индийский слон', 'enclosure' => 'Саванна',
                'birth_year' => 2010, 'daily_food_kg' => 150.00, 'is_endangered' => true],
            ['id' => 4, 'code' => 'ZEB-202', 'nickname' => 'Полоска', 'species' => 'Зебра Греви', 'enclosure' => 'Саванна',
                'birth_year' => 2020, 'daily_food_kg' => 12.30, 'is_endangered' => true],
            ['id' => 5, 'code' => 'PEN-301', 'nickname' => 'Пингвиша', 'species' => 'Императорский пингвин', 'enclosure' => 'Полярный',
                'birth_year' => 2021, 'daily_food_kg' => 2.40, 'is_endangered' => false],
            ['id' => 6, 'code' => 'BEA-302', 'nickname' => 'Умка', 'species' => 'Белый медведь', 'enclosure' => 'Полярный',
                'birth_year' => 2016, 'daily_food_kg' => 11.75, 'is_endangered' => true],
            ['id' => 7, 'code' => 'MON-401', 'nickname' => 'Чита', 'species' => 'Шимпанзе', 'enclosure' => 'Приматы',
                'birth_year' => 2019, 'daily_food_kg' => 3.20, 'is_endangered' => true],
        ];
    }

    public function index(Request $request)
    {
        $animals = collect($this->animals());

        $search = $request->query('q');
        if ($search) {
            $animals = $animals->filter(fn ($a) => mb_stripos($a['nickname'], $search) !== false);
        }

        $sort = $request->query('sort', 'nickname');
        if (in_array($sort, ['nickname', 'birth_year', 'daily_food_kg'])) {
            $animals = $animals->sortBy($sort);
        }

        return view('catalog.index', [
            'title' => 'Каталог животных',
            'animals' => $animals,
            'search' => $search,
            'sort' => $sort,
        ]);
    }

    public function show(int $id)
    {
        $animal = collect($this->animals())->firstWhere('id', $id);
        abort_if(! $animal, 404);

        return view('catalog.show', ['title' => $animal['nickname'], 'animal' => $animal]);
    }

    public function byCode(string $code)
    {
        $animal = collect($this->animals())->firstWhere('code', $code);
        abort_if(! $animal, 404);

        return view('catalog.show', ['title' => $animal['nickname'], 'animal' => $animal]);
    }

    public function byEnclosure(?string $enclosure = null)
    {
        $animals = collect($this->animals());

        if ($enclosure) {
            $animals = $animals->where('enclosure', $enclosure);
        }

        return view('catalog.index', [
            'title' => $enclosure ? "Вольер: {$enclosure}" : 'Все вольеры',
            'animals' => $animals,
            'search' => null,
            'sort' => 'nickname',
        ]);
    }
}
