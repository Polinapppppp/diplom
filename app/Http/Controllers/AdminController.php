<?php

namespace App\Http\Controllers;

use App\Models\Exercise;
use App\Models\Workout;
use App\Models\User;
use App\Models\TrainingLog;

class AdminController extends Controller
{
    public function index()
    {
        
        $stats = [
            'exercises' => Exercise::count(),
            'workouts' => Workout::count(),
            'users' => User::count(),
            'logs' => TrainingLog::where('status', 'completed')->count(),
        ];
        
        return view('pages.admin', compact('stats'));
    }
}