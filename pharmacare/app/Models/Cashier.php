<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cashier extends Model
{
    protected $table = 'cashier';

    protected $fillable = [
        'full_name',
        'cnic',
        'phone_number',
        'address',
        'email',
        'role',
        'password',
    ];
}

