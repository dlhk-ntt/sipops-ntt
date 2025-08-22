<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\UserLog;
use Illuminate\Contracts\Session\Session;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function index() {
        return view('auth.login', [
            'page_title' => trans('Masuk'),
            'simple_footer' => true,
        ]);
    }

    public function authenticate(Request $request) {
        $credentials = $request->validate([
            'username' => 'required|max:255',
            'password' => 'required',
        ]);
        $attempt = Auth::attempt($credentials);
        if ($attempt) {
            $request->session()->regenerate();
            $request->session()->forget('url.intended');
            UserLog::create(["user_id" => Auth::user()->id]);
            return redirect()->intended('/');
        }
        return back()->with('loginError', trans('Gagal masuk'));
    }

    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/')->with('logout', 'yes');
    }
}
