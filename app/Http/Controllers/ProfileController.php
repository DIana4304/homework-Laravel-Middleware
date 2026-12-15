<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfileController extends Controller
{
    /**
     * Показывает данные авторизованного пользователя.
     * Маршрут защищён middleware 'auth'.
     */
    public function show(Request $request)
    {
        $user = $request->user();

        return view('profile', ['user' => $user]);
    }
}
