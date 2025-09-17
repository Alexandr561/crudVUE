<?php

namespace App\Http\Controllers;

use App\Http\Requests\Person\StoreRequest;
use App\Http\Requests\Person\UpdateRequest;
use App\Models\Person;
use Illuminate\Http\Request;

class PersonsController extends Controller
{
    public function index()
    {
        $persons = Person::all();
        return inertia('Person/Main', [
            'persons' => $persons
        ]);

    }

    public function store(StoreRequest $request) {
        $data = $request->validated();
        // Сохраняем в базу данных
        $person = Person::create($data);

        // Возвращаем созданную запись (опционально)
        return response()->json([
            'message' => 'Person created successfully',
            'data' => $person
        ], 201); // 201 статус для "Created"
    }


    public function update(UpdateRequest $request, Person $person) {
        $data = $request->validated();
        // Сохраняем в базу данных
        $person->update($data);
        return response()->json([
            'message' => 'Person updated successfully',
            'data' => $person->fresh() // fresh() чтобы получить актуальные данные из БД
        ], 200);
    }
}
