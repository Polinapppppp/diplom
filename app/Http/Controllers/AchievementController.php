<?php

namespace App\Http\Controllers;

use App\Models\Achievement;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AchievementController extends Controller
{
    /**
     * Список достижений (активные + удалённые по запросу)
     */
    public function index(Request $request)
    {
        if ($request->has('trashed')) {
            $achievements = Achievement::onlyTrashed()->latest()->paginate(20);
        } else {
            $achievements = Achievement::latest()->paginate(20);
        }

        return view('pages.admin-achievements', compact('achievements'));
    }


    public function create()
    {
        return view('pages.create-achievement');
    }

    private function generateBrightColor()
    {
        $r = dechex(rand(100, 255));
        $g = dechex(rand(100, 255));
        $b = dechex(rand(100, 255));

        return "#" . strtoupper($r . $g . $b);
    }


    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:achievements,name',
            'description' => 'required|string|max:500',
            'icon' => 'required|string|max:50',
            'count' => 'required|integer|min:1|max:1000',
            'condition_type' => 'required|in:completed_workouts,streak_days,early_morning,unique_programs',
            'color' => 'nullable|string|regex:/^#[0-9A-Fa-f]{6}$/',
        ], [
            'name.required' => 'Название достижения обязательно',
            'name.string' => 'Название должно быть текстом',
            'name.max' => 'Название не может быть длиннее 255 символов',
            'name.unique' => 'Достижение с таким названием уже существует',

            'description.required' => 'Описание достижения обязательно',
            'description.string' => 'Описание должно быть текстом',
            'description.max' => 'Описание не может быть длиннее 500 символов',

            'icon.required' => 'Иконка достижения обязательна',
            'icon.string' => 'Иконка должна быть текстом',
            'icon.max' => 'Иконка не может быть длиннее 50 символов',

            'count.required' => 'Укажите требуемое количество выполнений',
            'count.integer' => 'Количество должно быть целым числом',
            'count.min' => 'Минимальное значение: 1',
            'count.max' => 'Максимальное значение: 1000',

            'color.string' => 'Цвет должен быть текстом',
            'color.regex' => 'Неверный формат цвета. Используйте HEX-код (например, #FF5733)',
        ]);

        if (empty($validated['color']) || !preg_match('/^#[0-9A-Fa-f]{6}$/', $validated['color'])) {
            $validated['color'] = $this->generateBrightColor();
        }

        Achievement::create($validated);

        return redirect('/admin-achievements')->with('success', 'Достижение создано');
    }


    public function edit($id)
    {
        $achievement = Achievement::withTrashed()->findOrFail($id);
        return view('pages.edit-achievement', compact('achievement'));
    }


    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:achievements,name,' . $id,
            'description' => 'required|string|max:500',
            'icon' => 'required|string|max:50',
            'count' => 'required|integer|min:1|max:1000',
            'condition_type' => 'required|in:completed_workouts,streak_days,early_morning,unique_programs',
            'color' => 'nullable|string|regex:/^#[0-9A-Fa-f]{6}$/',
        ], [
            'name.required' => 'Название достижения обязательно',
            'name.string' => 'Название должно быть текстом',
            'name.max' => 'Название не может быть длиннее 255 символов',
            'name.unique' => 'Достижение с таким названием уже существует',

            'description.required' => 'Описание достижения обязательно',
            'description.string' => 'Описание должно быть текстом',
            'description.max' => 'Описание не может быть длиннее 500 символов',

            'icon.required' => 'Иконка достижения обязательна',
            'icon.string' => 'Иконка должна быть текстом',
            'icon.max' => 'Иконка не может быть длиннее 50 символов',

            'count.required' => 'Укажите требуемое количество выполнений',
            'count.integer' => 'Количество должно быть целым числом',
            'count.min' => 'Минимальное значение: 1',
            'count.max' => 'Максимальное значение: 1000',

            'color.string' => 'Цвет должен быть текстом',
            'color.regex' => 'Неверный формат цвета. Используйте HEX-код (например, #FF5733)',
        ]);

        if (empty($validated['color'])) {
            unset($validated['color']);
        }

        $achievement = Achievement::withTrashed()->findOrFail($id);
        $achievement->update($validated);

        return redirect('/admin-achievements')->with('success', 'Достижение обновлено');
    }

    public function destroy($id)
    {
        $achievement = Achievement::findOrFail($id);
        $achievement->delete();

        return redirect('/admin-achievements')->with('success', 'Достижение перемещено в корзину');
    }

    public function restore($id)
    {
        $achievement = Achievement::onlyTrashed()->findOrFail($id);
        $achievement->restore();

        return redirect('/admin-achievements')->with('success', 'Достижение восстановлено');
    }

}