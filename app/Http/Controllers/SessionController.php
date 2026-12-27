<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class SessionController {
    public function login(Request $request) {
        $data=$request->validate(['email'=>'required|email','password'=>'required|string|max:255']);
        if (!Auth::attempt($data)) return back()->withErrors(['email'=>'Invalid email or password.'])->onlyInput('email');
        $request->session()->regenerate();
        return redirect()->intended(route('leads.index'));
    }
    public function logout(Request $request) {
        Auth::logout(); $request->session()->invalidate(); $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}
