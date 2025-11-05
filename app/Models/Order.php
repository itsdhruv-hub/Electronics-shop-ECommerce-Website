<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = ['order_id', 'date', 'total', 'status', 'customer', 'payment_method', 'customer_name', 'customer_phone', 'customer_address'];
}
