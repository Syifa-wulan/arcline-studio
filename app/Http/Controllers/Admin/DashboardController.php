<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\Customer;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'totalOrder' => Order::count(),
            'totalProduct' => Product::count(),
            'totalCustomer' => Customer::count(),
            'pending' => Order::where('status','pending')->count(),
        ]);
    }
}