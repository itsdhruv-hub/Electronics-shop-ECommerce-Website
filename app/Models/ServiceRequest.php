<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceRequest extends Model
{
    protected $fillable = ['request_id', 'name', 'phone', 'address', 'issue', 'date', 'available', 'status'];
}
