<?php

namespace App\Http\Controllers;

use App\Models\TrainingLog;
use App\Models\User;
use App\Models\Workout;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RegLogController extends Controller
{
    public function registerPage(Request $request)
    {
        return view('pages.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|between:2,60',
            'surname' => 'required|between:2,60',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|between:6,30|confirmed',
            'agreement' => 'accepted',
        ], [
            'required' => 'Обязательное поле для заполнения',
            'between' => 'Поле должно быть от :min до :max символов',
            'email' => 'Неверный формат почты',
            'unique' => 'Значение поля должно быть уникальным',
            'confirmed' => 'Пароли не совпадают',
            'agreement.accepted' => 'Необходимо согласиться с условиями использования',
        ]);

        unset($data['agreement']);
        User::create($data);

        if (Auth::attempt($request->only(['email', 'password']))) {
            return redirect('/profile');
        }
        return redirect()->back()->withErrors([
            'email' => 'Неверный email или пароль',
        ])->withInput();
    }

    public function loginPage(Request $request)
    {
        return view('pages.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
            'password' => 'required|between:6,30',
        ], [
            'required' => 'Обязательное поле для заполнения',
            'between' => 'Поле должно быть от :min до :max символов',
            'email' => 'Неверный формат почты',
            'exists' => 'Значение поля должно быть существующим',
        ]);

        if (Auth::attempt($request->only(['email', 'password']))) {
            if (auth()->user()->role === 'admin') {
                return redirect('/admin');
            }

            return redirect('/profile');
        }
        return redirect()->back()->withErrors([
            'email' => 'Неверный email или пароль',
        ])->withInput();
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}
