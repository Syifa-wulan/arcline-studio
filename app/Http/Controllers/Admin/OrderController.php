<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with('customer','details.product')
                    ->latest()
                    ->get();

        return view('admin.orders.index', compact('orders'));
    }

    public function update(Request $r, int $id)
    {
        Order::findOrFail($id)->update([
            'status' => $r->status
        ]);

        return back();
    }

    public function destroy(int $id)
    {
        Order::destroy($id);

        return back();
    }
}