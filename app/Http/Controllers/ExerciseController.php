<?php

namespace App\Http\Controllers;

use App\Models\Exercise;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ExerciseController extends Controller
{

    public function index()
    {
        $exercises = Exercise::query()
            ->when(
                request('search'),
                fn($q, $search) =>
                $q->where('name', 'LIKE', "%{$search}%")
            )
            ->when(
                request('muscle_group'),
                fn($q, $group) =>
                $q->where('muscle_group', $group)
            )
            ->when(
                request('difficulty'),
                fn($q, $diff) =>
                $q->where('difficulty', $diff)
            )
            ->latest()
            ->paginate(20);

        return view('pages.admin-exercises', compact('exercises'));
    }

    public function create()
    {
        $data = [
            'muscle_groups' => [
                'chest' => 'Грудь',
                'back' => 'Спина',
                'legs' => 'Ноги',
                'shoulders' => 'Плечи',
                'arms' => 'Руки',
                'core' => 'Пресс',
                'full_body' => 'Всё тело',
                'cardio' => 'Кардио',
            ],
            'equipment' => [
                'none' => 'Без оборудования',
                'dumbbells' => 'Гантели',
                'barbell' => 'Штанга',
                'kettlebell' => 'Гиря',
                'resistance_band' => 'Резинка',
                'pull_up_bar' => 'Турник',
                'bench' => 'Скамья',
                'machine' => 'Тренажёр',
                'bodyweight' => 'Собственный вес',
            ],
            'difficulty' => ['beginner', 'intermediate', 'advanced'],
            'type' => ['reps' => 'Повторения', 'time' => 'Время'],
        ];

        return view('pages.create-exercise', $data);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:exercises,name',
            'muscle_group' => 'required|string|max:50',
            'equipment' => 'nullable|string|max:50',
            'difficulty' => 'required|in:beginner,intermediate,advanced',
            'description' => 'required|string|max:1000',
            'recomendations' => 'nullable|string|max:500',
            'type' => 'required|in:reps,time',
            'default_value' => 'required|integer|min:1|max:300',
            'rest_time' => 'required|integer|min:1|max:600',
            'media' => 'required|url|max:255',
        ], [
            'name.required' => 'Название упражнения обязательно',
            'name.unique' => 'Упражнение с таким названием уже существует',
            'default_value.required' => 'Поле обязательное для заполнения',
            'default_value.integer' => 'Значение по умолчанию должно быть числом',
            'muscle_group.required' => 'Выбор группы мышц обязательный',
            'difficulty.required' => 'Выбор сложности обязательный',
            'description.required' => 'Описание обязательное для заполнения',
            'rest_time.min' => 'Значение должно быть больше 1',
            'media.url' => 'Введите корректную ссылку (начинается с http:// или https://)',
            'media.required' => 'Обязательно нужно добавить ссылку на медиафайл',
            'media.max' => 'Слишком длинная ссылка',
        ]);

        $exercise = Exercise::create($validated);

        return redirect('/admin-exercises');
    }


    public function show(Exercise $exercise)
    {
        return view('pages.exercises-show', compact('exercise'));
    }

    public function edit($id)
    {
        $data = [
            'muscle_groups' => [
                'chest' => 'Грудь',
                'back' => 'Спина',
                'legs' => 'Ноги',
                'shoulders' => 'Плечи',
                'arms' => 'Руки',
                'core' => 'Пресс',
                'full_body' => 'Всё тело',
                'cardio' => 'Кардио',
            ],
            'equipment' => [
                'none' => 'Без оборудования',
                'dumbbells' => 'Гантели',
                'barbell' => 'Штанга',
                'kettlebell' => 'Гиря',
                'resistance_band' => 'Резинка',
                'pull_up_bar' => 'Турник',
                'bench' => 'Скамья',
                'machine' => 'Тренажёр',
                'bodyweight' => 'Собственный вес',
            ],
            'difficulty' => ['beginner', 'intermediate', 'advanced'],
            'type' => ['reps' => 'Повторения', 'time' => 'Время'],
        ];
        $exercise = Exercise::findOrFail($id);

        return view('pages.edit-exercise', $data, compact('exercise'));
    }


    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:exercises,name,' . $id,
            'muscle_group' => 'required|string|max:50',
            'equipment' => 'nullable|string|max:50',
            'difficulty' => 'required|in:beginner,intermediate,advanced',
            'description' => 'required|string|max:1000',
            'recomendations' => 'nullable|string|max:500',
            'type' => 'required|in:reps,time',
            'default_value' => 'required|integer|min:1|max:300',
            'rest_time' => 'required|integer|min:0|max:600',
            'media' => 'required|url|max:255', 
        ], [
            'name.required' => 'Название упражнения обязательно',
            'name.unique' => 'Упражнение с таким названием уже существует',
            'default_value.required' => 'Поле обязательное для заполнения',
            'default_value.integer' => 'Значение по умолчанию должно быть числом',
            'muscle_group.required' => 'Выбор группы мышц обязательный',
            'difficulty.required' => 'Выбор сложности обязательный',
            'description.required' => 'Описание обязательное для заполнения',
            'rest_time.min' => 'Значение должно быть больше 1',
            'media.url' => 'Введите корректную ссылку (начинается с http:// или https://)',
            'media.required' => 'Обязательно нужно добавить ссылку на медиафайл',
            'media.max' => 'Слишком длинная ссылка',
        ]);

        $exercise = Exercise::findOrFail($id);
        $exercise->update($validated);
        return redirect('/admin-exercises');
    }

    public function destroy($id)
    {
        $exercise=Exercise::findOrFail($id);
        $exercise->delete();
        return redirect('/admin-exercises');
    }
}