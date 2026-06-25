<?php

namespace App\Http\Controllers;

use App\Models\TrainingLog;
use App\Models\TrainingLogDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WorkoutSessionController extends Controller
{
    public function show($logId)
    {
        $log = TrainingLog::with([
            'workout',
            'exercises' => fn($q) => $q->orderBy('pivot_exercise_order')
        ])->findOrFail($logId);

        if ($log->user_id !== Auth::id() || $log->status !== 'in_progress') {
            abort(403);
        }

        $currentIndex = $log->current_exercise_index;
        $currentExercise = $log->exercises[$currentIndex] ?? null;
        $currentDetail = $currentExercise?->pivot;
        $totalExercises = $log->exercises->count();
        $progress = $totalExercises > 0 ? round(($currentIndex / $totalExercises) * 100) : 0;

        return view('pages.workout-session', compact(
            'log', 'currentExercise', 'currentDetail',
            'currentIndex', 'totalExercises', 'progress'
        ));
    }

    public function next(Request $request, $logId)
    {
        $log = TrainingLog::findOrFail($logId);
        if ($log->user_id !== Auth::id() || $log->status !== 'in_progress') abort(403);

        $validated = $request->validate([
            'exercise_id' => 'required|exists:exercises,id',
            'actual_value' => 'nullable|integer|min:0',
        ]);

        TrainingLogDetail::where('log_id', $log->id)
            ->where('exercise_id', $validated['exercise_id'])
            ->update([
                'is_completed' => true,
                'actual_value' => $validated['actual_value'] ?? null,
                'updated_at' => now(),
            ]);

        $nextIndex = $log->current_exercise_index + 1;
        $totalExercises = $log->exercises()->count();

        if ($nextIndex >= $totalExercises) {
            $log->update(['status' => 'completed', 'finished_at' => now()]);
            app(\App\Http\Controllers\UserAchievementController::class)->checkAndUnlock(Auth::id());
            return redirect('/profile')->with('success', 'Тренировка завершена!');
        }

        $log->update(['current_exercise_index' => $nextIndex]);
        return redirect()->route('workout.session', ['log' => $log->id]);
    }

    public function skip(Request $request, $logId)
    {
        $log = TrainingLog::findOrFail($logId);
        if ($log->user_id !== Auth::id() || $log->status !== 'in_progress') abort(403);

        $currentExercise = $log->exercises[$log->current_exercise_index] ?? null;
        if ($currentExercise) {
            TrainingLogDetail::where('log_id', $log->id)
                ->where('exercise_id', $currentExercise->id)
                ->update([
                    'is_completed' => false, 
                    'actual_value' => null,
                    'updated_at' => now(),
                ]);
        }

        return $this->next($request, $logId);
    }
}