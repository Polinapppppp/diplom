<?php

namespace App\Http\Controllers;

use App\Models\TrainingLog;
use App\Models\TrainingLogDetail;
use App\Models\Workout;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TrainingLogController extends Controller
{
    // добавление тренировки в календарь
    public function store(Request $request)
    {
        $validated = $request->validate([
            'workout_id' => 'required|exists:workouts,id',
            'scheduled_date' => 'required|date|after_or_equal:today',
        ], [
            'workout_id.required' => 'Выберите тренировку',
            'workout_id.exists' => 'Тренировка не найдена',
            'scheduled_date.required' => 'Укажите дату',
            'scheduled_date.after_or_equal' => 'Дата не может быть в прошлом',
        ]);

        $userId = Auth::id();

        $exists = TrainingLog::where('user_id', $userId)
            ->where('workout_id', $validated['workout_id'])
            ->whereDate('scheduled_date', $validated['scheduled_date'])
            ->where('status', '!=', 'draft')
            ->exists();

        if ($exists) {
            $error = 'Эта тренировка уже запланирована на выбранную дату';

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $error,
                    'errors' => ['scheduled_date' => [$error]]
                ], 422);
            }

            return back()->withErrors(['scheduled_date' => $error]);
        }

        $log = TrainingLog::create([
            'user_id' => $userId,
            'workout_id' => $validated['workout_id'],
            'scheduled_date' => $validated['scheduled_date'],
            'status' => 'planned',
            'current_exercise_index' => 0,
            'current_step_done' => false,
        ]);

        $workout = Workout::with('exercises')->findOrFail($validated['workout_id']);

        $details = [];
        foreach ($workout->exercises as $index => $exercise) {
            $details[$exercise->id] = [
                'exercise_order' => $index + 1,
                'is_completed' => false,
                'actual_value' => null,
                'sets_completed' => 0,

                'target_time' => $exercise->pivot->target_time,
                'target_reps' => $exercise->pivot->target_reps,
                'rest_time_sec' => $exercise->pivot->rest_time_sec ?? 30,
            ];
        }

        $log->exercises()->sync($details);

        $successMessage = '✅ Тренировка «' . $workout->title . '» добавлена в календарь на ' .
            \Carbon\Carbon::parse($validated['scheduled_date'])->format('d.m.Y');

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $successMessage,
                'log' => [
                    'id' => $log->id,
                    'workout_id' => $log->workout_id,
                    'scheduled_date' => $log->scheduled_date,
                    'status' => $log->status,
                    'workout_title' => $workout->title,
                ]
            ]);
        }

        return back()->with('success', $successMessage);
    }
    // начало тренировки
    public function start($id)
    {
        $log = TrainingLog::where('id', $id)
            ->where('user_id', Auth::id())
            ->where('status', 'planned')
            ->firstOrFail();

        $log->update([
            'status' => 'in_progress',
            'started_at' => now(),
        ]);

        return redirect()->route('workout.session', ['log' => $log->id]);
    }
    // завершение тренировки и проверка достижений
    public function complete($id)
    {
        $log = TrainingLog::where('id', $id)
            ->where('user_id', Auth::id())
            ->where('status', 'in_progress')
            ->firstOrFail();

        $log->update([
            'status' => 'completed',
            'finished_at' => now(),
        ]);

        $unlocked = app(\App\Http\Controllers\UserAchievementController::class)
            ->checkAndUnlock(Auth::id());

        $message = 'Тренировка завершена!';
        if ($unlocked && count($unlocked) > 0) {
            $message .= ' Получено достижений: ' . count($unlocked);
        }

        return redirect('/profile')->with('success', $message);
    }
    public function destroy($id)
    {
        $log = TrainingLog::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        if (in_array($log->status, ['in_progress', 'completed'])) {
            if (request()->ajax() || request()->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Нельзя удалить активную или завершённую тренировку'
                ], 422);
            }
            return back()->withErrors(['error' => 'Нельзя удалить активную или завершённую тренировку']);
        }

        $log->delete();

        if (request()->ajax() || request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => '🗑️ Тренировка удалена из календаря'
            ]);
        }

        return back()->with('success', '🗑️ Тренировка удалена из календаря');
    }
}