<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Detail_order;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | SHOW ORDER PAGE
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        $products = Product::all();
        $user = Auth::user();
        $customerOrders = collect();

        if ($user) {
            $customer = Customer::where('email', $user->email)->first();

            if ($customer) {
                $customerOrders = Order::where('customer_id', $customer->id)
                    ->latest()
                    ->take(5)
                    ->get();
            }
        }

        return view('user.order', compact('products', 'user', 'customerOrders'));
    }


    /*
    |--------------------------------------------------------------------------
    | STORE ORDER
    |--------------------------------------------------------------------------
    */

    public function store(Request $r)
    {
        $r->validate([
            'name'       => 'required|string|max:255',
            'phone'      => 'required|string|max:50',
            'product_id' => 'required',
            'notes'      => 'required|string'
        ]);

        $user = Auth::user();
        $email = $user->email;
        $name = $r->name ?: $user->name;

        /*
        |--------------------------------------------------------------------------
        | CUSTOMER
        |--------------------------------------------------------------------------
        */
        $customer = Customer::firstOrCreate(
            [
                'email' => $email
            ],
            [
                'name'    => $name,
                'phone'   => $r->phone,
                'address' => '-'
            ]
        );

        $customer->update([
            'name'  => $name,
            'phone' => $r->phone,
        ]);

        /*
        |--------------------------------------------------------------------------
        | PRODUCT
        |--------------------------------------------------------------------------
        */
        $product = Product::findOrFail($r->product_id);
        $qty = 1; // Simplified: always 1
        $subtotal = $product->price * $qty;

        /*
        |--------------------------------------------------------------------------
        | ORDER
        |--------------------------------------------------------------------------
        */
        $order = Order::create([
            'customer_id' => $customer->id,
            'order_date'  => now(),
            'total'       => $subtotal,
            'status'      => 'pending',
            'notes'       => $r->notes
        ]);

        /*
        |--------------------------------------------------------------------------
        | DETAIL ORDER
        |--------------------------------------------------------------------------
        */
        Detail_order::create([
            'order_id'  => $order->id,
            'product_id'=> $product->id,
            'qty'       => $qty,
            'price'     => $product->price,
            'subtotal'  => $subtotal
        ]);

        /*
        |--------------------------------------------------------------------------
        | REDIRECT WITH GEN Z CHILL MESSAGE
        |--------------------------------------------------------------------------
        */
        return back()->with(
            'success',
            'Pemesanan berhasil dikirim. Tim kami akan segera menghubungi Anda melalui WhatsApp dan alamat Email untuk konfirmasi detail proyek dan instruksi selanjutnya.'
        );
    }
}