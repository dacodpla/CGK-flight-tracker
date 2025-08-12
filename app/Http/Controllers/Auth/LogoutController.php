<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LogoutController extends Controller
{
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Use a hard path so it never depends on a named route
        return redirect('/login');
        // If you prefer named routes and will keep them consistent, you can use:
        // return redirect()->route('login');
    }
}
