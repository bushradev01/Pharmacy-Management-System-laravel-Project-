<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Manager extends Model
{
    protected $table = 'manager';

    protected $fillable = [
    'Full_name',
    'License_number',
    'Address',
    'Phone_number',
    'Role',
    'Password',
    'Email',
    'Username',
    'Cnic',
];
}

