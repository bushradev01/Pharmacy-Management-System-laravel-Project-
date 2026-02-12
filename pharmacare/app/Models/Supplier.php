<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    protected $table = 'suppliers';

    protected $fillable = [
        'Supplier_company_name',
        'Suplier_name',
        'Supplier_company_NTN',
        'Drug_license_number',
        'Phone_number',
        'Email',
        'Company_address',
    ];
}
