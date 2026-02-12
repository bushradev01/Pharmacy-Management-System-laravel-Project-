<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerPurchaseHistory extends Model
{
    protected $table = 'customers_purchase_history';

    protected $fillable = [
        'Customer_name',
        'Phone_number',
        'CNIC',
        'Payment_method',
        'Medicine_bought',
        'Quantity_bought',
        'Unit_price',
        'Net_amount',
        'GST_percentage',
        'GST_amount',
        'Total_amount_paid',
        'Purchase_date',
    ];
}
