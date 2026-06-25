<?php

namespace App\Http\Controllers;

use App\Models\Achievement;
use App\Models\TrainingLog;
use App\Models\UserAchievement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserAchievementController extends Controller
{
    /**
     * Проверить и выдать достижения пользователю
     * Вызывайте этот метод после важных действий (завершение тренировки и т.д.)
     * 
     * @param int|null $userId ID пользователя (если null — берётся текущий авторизованный)
     * @return array Массив только что разблокированных достижений
     */
    public function checkAndUnlock($userId = null)
    {
        $userId = $userId ?? Auth::id();
        
        if (!$userId) {
            return [];
        }

        $achievements = Achievement::all();
        $unlockedIds = UserAchievement::where('user_id', $userId)->pluck('achievement_id');
        $newlyUnlocked = [];

        foreach ($achievements as $achievement) {
            if ($unlockedIds->contains($achievement->id)) {
                continue;
            }

            if ($this->evaluateCondition($userId, $achievement)) {
                UserAchievement::create([
                    'user_id' => $userId,
                    'achievement_id' => $achievement->id,
                    'unlocked_at' => now(),
                ]);
                $newlyUnlocked[] = $achievement;
            }
        }

        return $newlyUnlocked;
    }

    /**
     * Получить список достижений пользователя с флагом разблокировки
     * 
     * @param int|null $userId ID пользователя (если null — берётся текущий авторизованный)
     * @return \Illuminate\Support\Collection
     */
    public function getUserAchievements($userId = null)
    {
        $userId = $userId ?? Auth::id();
        
        if (!$userId) {
            return collect();
        }

        $this->checkAndUnlock($userId);

        return Achievement::select('achievements.*', 'user_achievements.unlocked_at')
            ->leftJoin('user_achievements', function($join) use ($userId) {
                $join->on('achievements.id', '=', 'user_achievements.achievement_id')
                     ->where('user_achievements.user_id', '=', $userId);
            })
            ->orderByRaw('user_achievements.unlocked_at IS NULL, user_achievements.unlocked_at DESC')
            ->get()
            ->map(function($item) {
                $item->unlocked = !is_null($item->unlocked_at);
                return $item;
            });
    }


    private function evaluateCondition(int $userId, Achievement $achievement): bool
    {
        return match ($achievement->condition_type) {
            
            // всего завершённых тренировок
            'completed_workouts' => TrainingLog::where('user_id', $userId)
                ->where('status', 'completed')
                ->count() >= $achievement->count,

            // серия дней подряд
            'streak_days' => $this->calculateStreak($userId) >= $achievement->count,

            // тренировки до 9 утра
            'early_morning' => TrainingLog::where('user_id', $userId)
                ->where('status', 'completed')
                ->whereTime('started_at', '<', '09:00:00')
                ->count() >= $achievement->count,

            // yникальные программы тренировок
            'unique_programs' => TrainingLog::where('user_id', $userId)
                ->where('status', 'completed')
                ->distinct('workout_id')
                ->count('workout_id') >= $achievement->count,

            // По умолчанию — не разблокировано
            default => false,
        };
    }

    private function calculateStreak(int $userId): int
    {
        $dates = TrainingLog::where('user_id', $userId)
            ->where('status', 'completed')
            ->orderByDesc('scheduled_date')
            ->pluck('scheduled_date')
            ->map->startOfDay();

        if ($dates->isEmpty()) return 0;

        $streak = 1;
        $today = now()->startOfDay();
        
        $expected = $dates->first()->eq($today) 
            ? $today->subDay() 
            : $today;

        foreach ($dates->skip(1) as $date) {
            if ($date->eq($expected)) {
                $streak++;
                $expected = $expected->subDay();
            } else {
                break; 
            }
        }

        return $streak;
    }


    public function apiGetAchievements()
    {
        $achievements = $this->getUserAchievements();
        return response()->json($achievements);
    }


    public function apiCheck(Request $request)
    {
        $userId = $request->get('user_id') ?? Auth::id();
        $unlocked = $this->checkAndUnlock($userId);
        
        return response()->json([
            'success' => true,
            'unlocked_count' => count($unlocked),
            'unlocked' => $unlocked,
        ]);
    }
}