<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['name', 'description', 'price'];

    public function detail_orders()
    {
        return $this->hasMany(Detail_order::class);
    }
}
