<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pharmacist extends Model
{
    protected $table = 'pharmacist';

    protected $fillable = [
        'Full_name',
        'License_number',
        'Gender',
        'Cnic',
        'Phone_number',
        'Email',
        'Address',
    ];
}
