<?php

namespace App\Http\Controllers\Admin\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\Request;

class DashboardController extends Controller
{

    public function index(){
        $customers = Customer::get();
        return view('admin.dashboard',[
            'customers'=> $customers
        ]);
    }
}
