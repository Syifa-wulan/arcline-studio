<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Customer;
use App\Models\Detail_order;

class Order extends Model
{
    protected $fillable = [
        'customer_id',
        'order_date',
        'total',
        'status',
        'notes'
    ];

    public function details()
    {
        return $this->hasMany(Detail_order::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
}