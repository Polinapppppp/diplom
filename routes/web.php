<?php

use App\Http\Controllers\AchievementController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ExerciseController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RegLogController;
use App\Http\Controllers\TrainingLogController;
use App\Http\Controllers\UserAchievementController;
use App\Http\Controllers\WorkoutController;
use App\Http\Controllers\WorkoutSessionController;
use App\Http\Middleware\isAdmin;
use App\Models\TrainingLog;
use App\Models\Workout;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $user = Auth::user();
    $today = now()->toDateString();

    $userTodayLogs = $user ? TrainingLog::where('user_id', $user->id)
        ->whereDate('scheduled_date', $today)
        ->pluck('status', 'workout_id')
        ->toArray() : [];

    return view('welcome', [
        'latestWorkouts' => Workout::latest()->take(2)->get(),
        'totalWorkouts' => Workout::count(),
        'userTodayLogs' => $userTodayLogs,
    ]);
});

Route::get('/policy', function () {
    return view('pages/policy');
});
Route::get('/how-it-works', function () {
    return view('pages/how-it-works');
});

Route::get('/workouts', [WorkoutController::class, 'workouts'])->name('workouts.index');
Route::middleware('guest')->group(function () {
    Route::get('/register', [RegLogController::class, 'registerPage']);
    Route::post('/register', [RegLogController::class, 'register']);
    Route::get('/login', [RegLogController::class, 'loginPage']);
    Route::post('/login', [RegLogController::class, 'login'])->name('login');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [RegLogController::class, 'logout'])->name('logout');
    Route::get('/edit-profile', [ProfileController::class, 'edit']);
    Route::post('/edit-profile/update', [ProfileController::class, 'update']);
});
Route::middleware('auth')->post('/workouts/{id}/start-now', [WorkoutController::class, 'startNow'])
    ->name('workouts.start-now');
Route::middleware('auth')->get('/profile', [ProfileController::class, 'index'])->name('profile');
Route::middleware('auth')->post('/profile/measurements', [ProfileController::class, 'storeMeasurement']);
Route::middleware('auth')->get('/api/day-workouts', function (Request $request) {
    $date = $request->get('date', now()->toDateString());
    $user = Auth::user();

    $logs = TrainingLog::with([
        'workout' => fn($q) => $q->withTrashed()
    ])
        ->where('user_id', $user->id)
        ->whereDate('scheduled_date', $date)
        ->where('status', '!=', 'draft')
        ->orderByRaw("FIELD(status, 'in_progress', 'planned', 'completed', 'skipped')")
        ->get();

    $workouts = $logs->map(fn($log) => [
        'id' => $log->id,
        'status' => $log->status,
        'workout_title' => $log->workout?->title ?? 'Тренировка',
        'workout_deleted' => $log->workout?->trashed() ?? false,
    ]);

    return response()->json([
        'date' => $date,
        'workouts' => $workouts,
        'csrf' => csrf_token(),
    ]);
});
Route::middleware('auth')->prefix('api/achievements')->group(function () {
    Route::get('/', [UserAchievementController::class, 'apiGetAchievements'])->name('api.achievements.index');
    Route::post('/check', [UserAchievementController::class, 'apiCheck'])->name('api.achievements.check');
});
Route::middleware('auth')->prefix('training-logs')->name('training-logs.')->group(function () {
    Route::post('/', [TrainingLogController::class, 'store'])->name('store');
    Route::post('/{id}/start', [TrainingLogController::class, 'start'])->name('start');
    Route::post('/{id}/complete', [TrainingLogController::class, 'complete'])->name('complete');
    Route::post('/{id}/next', [TrainingLogController::class, 'nextExercise'])->name('next');
    Route::post('/{id}/skip', [TrainingLogController::class, 'skip'])->name('skip');
    Route::delete('/{id}', [TrainingLogController::class, 'destroy'])->name('destroy');
});
Route::middleware('auth')->get('/workout-session/{log}', [WorkoutSessionController::class, 'show'])->name('workout.session');
Route::middleware('auth')->post('/workout-session/{log}/next', [WorkoutSessionController::class, 'next'])->name('workout.next');
Route::middleware('auth')->post('/workout-session/{log}/skip', [WorkoutSessionController::class, 'skip'])->name('workout.skip');

Route::middleware(isAdmin::class)->group(function () {
    Route::get('/admin', [AdminController::class, 'index']);

    Route::get('/admin-exercises', [ExerciseController::class, 'index']);
    Route::get('/create-exercise', [ExerciseController::class, 'create']);
    Route::post('/create-exercise/store', [ExerciseController::class, 'store']);
    Route::get('/edit-exercise/{id}', [ExerciseController::class, 'edit']);
    Route::post('/edit-exercise/{id}/update', [ExerciseController::class, 'update']);
    Route::post('/admin-exercises/{id}/delete', [ExerciseController::class, 'destroy']);

    Route::get('/admin-workouts', [WorkoutController::class, 'index']);
    Route::get('/create-workout', [WorkoutController::class, 'create']);
    Route::post('/create-workout/store', [WorkoutController::class, 'store']);
    Route::get('/edit-workout/{id}', [WorkoutController::class, 'edit']);
    Route::post('/edit-workout/{id}/update', [WorkoutController::class, 'update']);
    Route::post('/admin-workouts/{id}/delete', [WorkoutController::class, 'destroy']);
    Route::post('/admin-workouts/{id}/restore', [WorkoutController::class, 'restore'])->name('admin.workouts.restore');

    Route::get('/admin-achievements', [AchievementController::class, 'index']);
    Route::get('/create-achievement', [AchievementController::class, 'create']);
    Route::post('/create-achievement', [AchievementController::class, 'store']);
    Route::get('/edit-achievement/{id}', [AchievementController::class, 'edit']);
    Route::post('/edit-achievement/{id}/update', [AchievementController::class, 'update']);
    Route::post('/edit-achievement/{id}/delete', [AchievementController::class, 'destroy']);
    Route::post('/admin-achievements/{id}/restore', [AchievementController::class, 'restore'])->name('admin.achievements.restore');
});
Route::get('/workout-single/{id}', [WorkoutController::class, 'show']);
