<?php

namespace App\Http\Controllers\Admin\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Auth\AuthRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;

class AuthController extends Controller
{
    public function index()
    {
        return view('admin.auth.login');
    }

    public function login(AuthRequest $request)
    {
        if (Auth::guard('admin')->attempt($request->only('email', 'password'))) {
            $admin = Auth::guard('admin')->user();
            $admin->update([
                'is_online' => true,
                'last_seen_at' => now(),
            ]);
            return Redirect::route('admin.dashboard');
        }

        return back()->withErrors(['email' => 'Invalid credentials']);
    }

    public function logout()
    {
        $admin = Auth::guard('admin')->user();

        if ($admin) {
            $admin->update([
                'is_online' => false,
                'last_seen_at' => now(),
            ]);
        }

        Auth::guard('admin')->logout();
        return redirect()->route('admin.login');
    }
}
