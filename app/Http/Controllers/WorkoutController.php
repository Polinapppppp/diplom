<?php

namespace App\Http\Controllers;

use App\Models\Exercise;
use App\Models\TrainingLog;
use App\Models\Workout;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class WorkoutController extends Controller
{
    public function workouts() 
    {
        $today = now()->toDateString();
        $userTodayLogs = [];

        if (Auth::check()) {
            $userTodayLogs = TrainingLog::where('user_id', Auth::id())
                ->whereDate('scheduled_date', $today)
                ->pluck('status', 'workout_id')
                ->toArray();
        }

        $workouts = Workout::withCount('exercises')
            ->latest()
            ->paginate(10);

        return view('pages.workouts', compact('workouts', 'userTodayLogs'));
    }
    public function index(Request $request)
{
    if ($request->has('trashed')) {
        $workouts = Workout::onlyTrashed()
            ->withCount('exercises')
            ->latest()
            ->paginate(15)
            ->appends(['trashed' => 1]);  // ← ДОБАВИТЬ ЭТУ СТРОКУ
    } else {
        $workouts = Workout::withCount('exercises')
            ->latest()
            ->paginate(15);
    }

    return view('pages.admin-workouts', compact('workouts'));
}
    public function show($id)
    {
        $workout = Workout::with([
            'exercises' => function ($query) {
                $query->withPivot('target_time', 'target_reps', 'rest_time_sec', 'sort_order')
                    ->orderBy('pivot_sort_order');
            }
        ])->findOrFail($id);
        $userTodayLog = null;
        if (Auth::check()) {
            $log = TrainingLog::where('user_id', Auth::id())
                ->where('workout_id', $workout->id)
                ->whereDate('scheduled_date', now()->toDateString())
                ->first();

            if ($log) {
                $userTodayLog = [
                    'id' => $log->id,
                    'status' => $log->status,
                ];
            }
        }
        return view('pages.workout-single', compact('workout', 'userTodayLog'));
    }


    public function create()
    {
        $exercises = Exercise::select('id', 'name', 'type')->get();
        return view('pages.create-workout', compact('exercises'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
            'title' => 'required|string|max:255|unique:workouts,title',
            'description' => 'required|string|max:1000',
            'estimated_duration' => 'nullable|integer|min:1|max:60',
            'exercises' => 'required|array|min:1',
            'exercises.*.exercise_id' => 'required|exists:exercises,id',
            'exercises.*.target_value' => 'required|integer|min:1|max:300',
            'exercises.*.rest_time_sec' => 'required|integer|min:1|max:600',
        ], [
            'image.image' => 'Загрузите изображение (JPG, PNG, WEBP)',
            'image.max' => 'Размер изображения не должен превышать 2 МБ',
            'image.mimes' => 'Допустимые форматы: jpeg, png, jpg, webp',
            'image.required' => 'Обложка тренировки обязательна',

            'title.required' => 'Название обязательно для заполнения',
            'title.max' => 'Название слишком длинное',
            'title.unique' => 'Название уже существует',

            'description.required' => 'Описание тренировки обязательно',
            'description.max' => 'Описание слишком длинное',

            'estimated_duration.integer' => 'Длительность должна быть числом',
            'estimated_duration.min' => 'Длительность должна быть не менее 1 минуты',
            'estimated_duration.max' => 'Длительность должна быть не более 60 минут',

            'exercises.required' => 'Добавьте хотя бы одно упражнение',
            'exercises.array' => 'Неверный формат данных упражнений',
            'exercises.min' => 'Тренировка должна содержать минимум 1 упражнение',

            'exercises.*.exercise_id.required' => 'Выберите упражнение из списка',
            'exercises.*.exercise_id.exists' => 'Выбранное упражнение не найдено в базе',

            'exercises.*.target_value.required' => 'Укажите целевое значение (повторы или время)',
            'exercises.*.target_value.integer' => 'Значение должно быть числом',
            'exercises.*.target_value.min' => 'Значение должно быть не менее 1',
            'exercises.*.target_value.max' => 'Значение не может превышать 300',

            'exercises.*.rest_time_sec.required' => 'Укажите время отдыха',
            'exercises.*.rest_time_sec.integer' => 'Время отдыха должно быть числом',
            'exercises.*.rest_time_sec.min' => 'Время отдыха не может быть отрицательным',
            'exercises.*.rest_time_sec.max' => 'Время отдыха не может превышать 600 секунд (10 мин)',
        ]);

        $imagePath = null;
        if ($request->file('image')) {
            $dir = 'workouts/';
            $filename = uniqid() . '.' . $request->file('image')->extension();
            Storage::disk('public')->putFileAs($dir, $request->file('image'), $filename);
            $imagePath = $dir . $filename;
        }

        $workout = Workout::create([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'estimated_duration' => $validated['estimated_duration'] ?? null,
            'image' => $imagePath,
        ]);

        $attachData = [];
        foreach ($validated['exercises'] as $index => $ex) {
            $exercise = Exercise::find($ex['exercise_id']);
            $attachData[$ex['exercise_id']] = [
                'sort_order' => $index + 1,
                'target_reps' => $exercise->type === 'reps' ? $ex['target_value'] : null,
                'target_time' => $exercise->type === 'time' ? $ex['target_value'] : null,
                'rest_time_sec' => $ex['rest_time_sec'],
            ];
        }

        $workout->exercises()->sync($attachData);

        return redirect('/admin-workouts')->with('success', 'Тренировка создана');
    }

    public function edit($id)
    {
        $workout = Workout::with('exercises')->findOrFail($id);
        $exercises = Exercise::select('id', 'name', 'type')->get();
        return view('pages.edit-workout', compact('workout', 'exercises'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'title' => 'required|string|max:255|unique:workouts,title,' . $id,
            'description' => 'required|string|max:1000',
            'estimated_duration' => 'nullable|integer|min:1|max:60',
            'exercises' => 'required|array|min:1',
            'exercises.*.exercise_id' => 'required|exists:exercises,id',
            'exercises.*.target_value' => 'required|integer|min:1|max:300',
            'exercises.*.rest_time_sec' => 'required|integer|min:1|max:600',
        ], [
            'image.image' => 'Загрузите изображение (JPG, PNG, WEBP)',
            'image.max' => 'Размер изображения не должен превышать 2 МБ',
            'image.mimes' => 'Допустимые форматы: jpeg, png, jpg, webp',

            'title.required' => 'Название обязательно для заполнения',
            'title.max' => 'Название слишком длинное',
            'title.unique' => 'Название уже существует',

            'description.required' => 'Описание тренировки обязательно',
            'description.max' => 'Описание слишком длинное',

            'estimated_duration.integer' => 'Длительность должна быть числом',
            'estimated_duration.min' => 'Длительность должна быть не менее 1 минуты',
            'estimated_duration.max' => 'Длительность должна быть не более 60 минут',

            'exercises.required' => 'Добавьте хотя бы одно упражнение',
            'exercises.array' => 'Неверный формат данных упражнений',
            'exercises.min' => 'Тренировка должна содержать минимум 1 упражнение',

            'exercises.*.exercise_id.required' => 'Выберите упражнение из списка',
            'exercises.*.exercise_id.exists' => 'Выбранное упражнение не найдено в базе',

            'exercises.*.target_value.required' => 'Укажите целевое значение (повторы или время)',
            'exercises.*.target_value.integer' => 'Значение должно быть числом',
            'exercises.*.target_value.min' => 'Значение должно быть не менее 1',
            'exercises.*.target_value.max' => 'Значение не может превышать 300',

            'exercises.*.rest_time_sec.required' => 'Укажите время отдыха',
            'exercises.*.rest_time_sec.integer' => 'Время отдыха должно быть числом',
            'exercises.*.rest_time_sec.min' => 'Время отдыха не может быть отрицательным',
            'exercises.*.rest_time_sec.max' => 'Время отдыха не может превышать 600 секунд (10 мин)',
        ]);

        $workout = Workout::findOrFail($id);

        if ($request->file('image')) {
            if ($workout->image && Storage::disk('public')->exists($workout->image)) {
                Storage::disk('public')->delete($workout->image);
            }
            $dir = 'workouts/';
            $filename = uniqid() . '.' . $request->file('image')->extension();
            Storage::disk('public')->putFileAs($dir, $request->file('image'), $filename);
            $validated['image'] = $dir . $filename;
        } else {
            unset($validated['image']);
        }

        $workout->update([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'estimated_duration' => $validated['estimated_duration'] ?? null,
            'image' => $validated['image'] ?? $workout->image,
        ]);

        $attachData = [];
        foreach ($validated['exercises'] as $index => $ex) {
            $exercise = Exercise::find($ex['exercise_id']);
            $attachData[$ex['exercise_id']] = [
                'sort_order' => $index + 1,
                'target_reps' => $exercise->type === 'reps' ? $ex['target_value'] : null,
                'target_time' => $exercise->type === 'time' ? $ex['target_value'] : null,
                'rest_time_sec' => $ex['rest_time_sec'],
            ];
        }

        $workout->exercises()->sync($attachData);

        return redirect('/admin-workouts')->with('success', 'Тренировка обновлена');
    }

    public function destroy($id)
    {
        $workout = Workout::findOrFail($id);

        if ($workout->image && Storage::disk('public')->exists($workout->image)) {
            Storage::disk('public')->delete($workout->image);
        }
        $workout->delete();

        return redirect('/admin-workouts')->with('success', 'Тренировка скрыта из каталога');
    }

    public function restore($id)
    {
        $workout = Workout::withTrashed()->findOrFail($id);
        $workout->restore();
        return back()->with('success', 'Тренировка восстановлена');
    }

    public function startNow($id)
    {
        $workout = Workout::with('exercises')->findOrFail($id);
        $userId = Auth::id();
        $today = now()->toDateString();

        $existingLog = TrainingLog::where('user_id', $userId)
            ->where('workout_id', $workout->id)
            ->whereDate('scheduled_date', $today)
            ->whereIn('status', ['planned', 'in_progress'])
            ->first();

        if ($existingLog) {
            if ($existingLog->status === 'planned') {
                $existingLog->update([
                    'status' => 'in_progress',
                    'started_at' => now(),
                ]);
            }
            return redirect()->route('workout.session', ['log' => $existingLog->id]);
        }

        $log = TrainingLog::create([
            'user_id' => $userId,
            'workout_id' => $workout->id,
            'scheduled_date' => $today,
            'status' => 'in_progress',
            'started_at' => now(),
            'current_exercise_index' => 0,
            'current_step_done' => false,
        ]);

        $attachData = [];
        foreach ($workout->exercises as $index => $exercise) {
            $attachData[$exercise->id] = [
                'exercise_order' => $index + 1,
                'is_completed' => false,
                'actual_value' => null,
                'sets_completed' => 0,
                'target_reps' => $exercise->pivot->target_reps,
                'target_time' => $exercise->pivot->target_time,
                'rest_time_sec' => $exercise->pivot->rest_time_sec ?? 30,
            ];
        }
        $log->exercises()->sync($attachData);

        return redirect()->route('workout.session', ['log' => $log->id]);
    }
}