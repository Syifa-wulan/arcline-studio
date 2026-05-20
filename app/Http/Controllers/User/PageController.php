<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Portfolio;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class PageController extends Controller
{
    public function home()
    {
        $products = Product::latest()->take(3)->get();
        return view('user.home', compact('products'));
    }

    public function about()
    {
        return view('user.about');
    }

    public function services()
    {
        $products = Product::all();
        return view('user.services', compact('products'));
    }

    public function portfolio()
    {
        $portfolios = Portfolio::latest()->get();

        $statusSummary = [
            'pending' => 0,
            'process' => 0,
            'completed' => 0,
            'total' => 0,
        ];

        $recentOrders = collect();
        $user = Auth::user();

        if ($user) {
            $customer = Customer::where('email', $user->email)->first();

            if ($customer) {
                $recentOrders = Order::where('customer_id', $customer->id)
                    ->latest()
                    ->take(3)
                    ->get();

                $summaryRow = Order::where('customer_id', $customer->id)
                    ->selectRaw("SUM(status = 'pending') as pending, SUM(status = 'process') as process, SUM(status = 'completed') as completed, COUNT(*) as total")
                    ->first();

                if ($summaryRow) {
                    $statusSummary = [
                        'pending' => (int) $summaryRow->pending,
                        'process' => (int) $summaryRow->process,
                        'completed' => (int) $summaryRow->completed,
                        'total' => (int) $summaryRow->total,
                    ];
                }
            }
        }

        return view('user.portfolio', compact('portfolios', 'statusSummary', 'recentOrders'));
    }
}