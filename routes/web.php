<?php

use Illuminate\Support\Facades\Route;

// USER CONTROLLERS
use App\Http\Controllers\User\PageController;
use App\Http\Controllers\User\OrderController as UserOrderController;

// ADMIN CONTROLLERS
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\PortfolioController as AdminPortfolioController;

// MODELS
use App\Models\Order;
use App\Models\Product;
use App\Models\Customer;

/*
|--------------------------------------------------------------------------
| USER
|--------------------------------------------------------------------------
*/

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/services', [PageController::class, 'services'])->name('services');
Route::get('/portfolio', [PageController::class, 'portfolio'])->name('portfolio');

Route::middleware('auth')->group(function () {
    Route::get('/order', [UserOrderController::class, 'create'])->name('order.create');
    Route::post('/order', [UserOrderController::class, 'store'])->name('order.store');
});

/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        /*
        |--------------------------------------------------------------------------
        | DASHBOARD
        |--------------------------------------------------------------------------
        */

        Route::get('/', function () {

            $orders = Order::with([
                'customer',
                'details.product'
            ])->latest()->take(5)->get();

            return view('admin.dashboard', [

                // CARD DATA
                'totalOrder' => Order::count(),

                'totalProduct' => Product::count(),

                'totalCustomer' => Customer::count(),

                'pending' => Order::where('status', 'pending')->count(),

                'completed' => Order::where('status', 'completed')->count(),

                'totalRevenue' => Order::sum('total'),

                // TABLE DATA
                'orders' => $orders,

            ]);

        })->name('dashboard');

        /*
        |--------------------------------------------------------------------------
        | PRODUCT
        |--------------------------------------------------------------------------
        */

        Route::resource('products', ProductController::class);

        /*
        |--------------------------------------------------------------------------
        | ORDER
        |--------------------------------------------------------------------------
        */

        Route::get('orders', [AdminOrderController::class, 'index'])
            ->name('orders.index');

        Route::put('orders/{id}', [AdminOrderController::class, 'update'])
            ->name('orders.update');

        Route::delete('orders/{id}', [AdminOrderController::class, 'destroy'])
            ->name('orders.destroy');

        /*
        |--------------------------------------------------------------------------
        | CUSTOMER
        |--------------------------------------------------------------------------
        */

        Route::get('customers', [CustomerController::class, 'index'])
            ->name('customers.index');

        /*
        |--------------------------------------------------------------------------
        | PORTFOLIO
        |--------------------------------------------------------------------------
        */

        Route::resource('portfolios', AdminPortfolioController::class);

        /*
        |--------------------------------------------------------------------------
        | PROFILE
        |--------------------------------------------------------------------------
        */
        Route::get('profile', [\App\Http\Controllers\Admin\ProfileController::class, 'edit'])
            ->name('profile.edit');
        Route::put('profile', [\App\Http\Controllers\Admin\ProfileController::class, 'update'])
            ->name('profile.update');

});

/*
|--------------------------------------------------------------------------
| DASHBOARD REDIRECT
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', function () {
    if (Illuminate\Support\Facades\Auth::user()->role === 'admin') {
        return redirect('/admin');
    }
    return redirect('/portfolio');
})->middleware(['auth'])->name('dashboard');

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/

require __DIR__.'/auth.php';