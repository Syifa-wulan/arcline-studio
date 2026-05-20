<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Detail_order extends Model
{
    protected $fillable = [
        'order_id',
        'product_id',
        'price',
        'subtotal'
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
