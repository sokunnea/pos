<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $fillable = [
        'name',
        'customer_id',
        'gender',
        'address',
        'phone_numer',
        'type'
    
    ];
}
