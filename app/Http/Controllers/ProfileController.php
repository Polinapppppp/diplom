<?php

namespace App\Http\Controllers;

use App\Models\Achievement;
use App\Models\TrainingLog;
use App\Models\UserMeasurement;
use App\Models\Workout;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Storage;

class ProfileController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        $achievements = $user->achievements()
            ->withTrashed()
            ->orderBy('user_achievements.unlocked_at', 'desc')
            ->get()
            ->map(function ($achievement) {
                return (object) [
                    'id' => $achievement->id,
                    'name' => $achievement->name,
                    'description' => $achievement->description,
                    'icon' => $achievement->icon,
                    'color' => $achievement->color,
                    'count' => $achievement->count,
                    'condition_type' => $achievement->condition_type,
                    'unlocked' => true,
                    'unlocked_at' => $achievement->pivot->unlocked_at,
                    'deleted_at' => $achievement->deleted_at,
                ];
            });


        $viewMonth = $request->get('month', now()->month);
        $viewYear = $request->get('year', now()->year);

        $startDate = Carbon::createFromDate($viewYear, $viewMonth, 1)->startOfMonth();
        $endDate = $startDate->copy()->endOfMonth();

        $calendarEvents = TrainingLog::where('user_id', $user->id)
            ->whereBetween('scheduled_date', [$startDate, $endDate])
            ->where('status', '!=', 'draft')
            ->select('id', 'scheduled_date', 'status', 'workout_id')
            ->get()
            ->mapWithKeys(fn($log) => [
                Carbon::parse($log->scheduled_date)->format('Y-m-d') => [
                    'log_id' => $log->id,
                    'status' => $log->status,
                    'workout_id' => $log->workout_id,
                ]
            ]);

        $todayWorkouts = TrainingLog::with(['workout' => fn($q) => $q->withTrashed()])
            ->where('user_id', $user->id)
            ->whereDate('scheduled_date', now()->toDateString())
            ->whereIn('status', ['planned', 'in_progress'])
            ->orderByRaw("FIELD(status, 'in_progress', 'planned')")
            ->get()
            ->filter(function ($log) {
                return ($log->workout !== null && !$log->workout->trashed())
                    || $log->status === 'completed';
            })
            ->values();

        $workouts = Workout::select('id', 'title')->get();

        $measurements = UserMeasurement::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        $chartData = $measurements->sortBy('recorded_at')->map(function ($m) {
            return [
                'date' => \Carbon\Carbon::parse($m->recorded_at)->format('d.m.Y'),
                'weight' => $m->weight,
                'chest' => $m->chest,
                'waist' => $m->waist,
                'hips' => $m->hips,
            ];
        })->values();
        return view('pages.profile', compact(
            'user',
            'achievements',
            'calendarEvents',
            'todayWorkouts',
            'workouts',
            'viewMonth',
            'viewYear',
            'measurements',
            'chartData'
        ));
    }


    public function storeMeasurement(Request $request)
    {
        $user = Auth::user();
        $today = now()->toDateString(); // '2026-05-14'

        $exists = UserMeasurement::where('user_id', $user->id)
            ->whereDate('recorded_at', $today)
            ->exists();

        if ($exists) {
            return redirect()->route('profile')
                ->withErrors(['recorded_at' => 'Вы уже записали замеры на сегодня. Следующая запись доступна завтра.'])
                ->withInput();
        }

        $validated = $request->validate([
            'weight' => 'required|numeric|min:20|max:300',
            'chest' => 'required|numeric|min:30|max:200',
            'waist' => 'required|numeric|min:30|max:200',
            'hips' => 'required|numeric|min:30|max:200',
        ], [
            'required' => 'Поле обязательно для заполнения',
            'numeric' => 'Значение поля должно быть числом',
            'min' => 'Значение не может быть меньше :min кг',
            'max' => 'Значение не может быть больше :max кг',
        ]);

        UserMeasurement::create([
            'user_id' => Auth::id(),
            'recorded_at' => now(),
            'weight' => $validated['weight'] ?? null,
            'chest' => $validated['chest'] ?? null,
            'waist' => $validated['waist'] ?? null,
            'hips' => $validated['hips'] ?? null,
        ]);

        Auth::user()->update([
            'weight' => $validated['weight'],
        ]);

        return redirect('/profile');
    }

    public function edit()
    {
        $user = Auth::user();
        return view('pages.edit-profile', compact('user'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $data = $request->validate([
            'name' => 'required|between:2,60',
            'surname' => 'required|between:2,60',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|between:6,30|confirmed',
            'age' => 'nullable|integer|between:16,100',
            'height' => 'nullable|integer|between:120,250',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'required' => 'Обязательное поле для заполнения',
            'between' => 'Поле должно быть от :min до :max символов',
            'integer' => 'Поле должно быть целым числом',
            'email' => 'Неверный формат почты',
            'unique' => 'Пользователь с таким email уже зарегистрирован',
            'confirmed' => 'Пароли не совпадают',
            'image.image' => 'Файл должен быть изображением',
            'image.mimes' => 'Допустимые форматы: jpg, jpeg, png, webp',
            'image.max' => 'Размер файла не должен превышать 2 МБ',
        ]);

        $user->name = $data['name'];
        $user->surname = $data['surname'];
        $user->email = $data['email'];
        $user->age = $data['age'];
        $user->height = $data['height'];

        if ($request->hasFile('image')) {
            if ($user->image && Storage::disk('public')->exists($user->image)) {
                Storage::disk('public')->delete($user->image);
            }

            $path = $request->file('image')->store('images', 'public');
            $user->image = $path;
        }

        if (!empty($data['password'])) {
            $user->password = Hash::make($data['password']);
        }

        $user->save();

        return redirect('/profile')->with('success', 'Профиль успешно обновлён!');
    }

}