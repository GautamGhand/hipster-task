<?php

namespace App\Http\Controllers\Customer\Auth;

use App\Events\SetCustomerOffline;
use App\Events\SetCustomerOnline;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;

class AuthController extends Controller
{
    public function index()
    {
        return view('customer.auth.login');
    }

    public function login(Request $request)
    {
        if (Auth::guard('customer')->attempt($request->only('email', 'password'))) {
            $customer = Auth::guard('customer')->user();
            broadcast(new SetCustomerOnline($customer))->toOthers();
            return Redirect::route('customer.dashboard');
        }

        return back()->withErrors(['email' => 'Invalid credentials']);
    }

    public function logout()
    {
        $customer = Auth::guard('customer')->user();
        if ($customer) {
            broadcast(new SetCustomerOffline($customer))->toOthers();
        }
        Auth::guard('customer')->logout();
        return redirect()->route('customer.login');
    }
}
