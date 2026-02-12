<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MedicineBatch extends Model
{
    protected $table = 'medicine_batches';

    protected $fillable = [
        'Medicine_name',
        'Category',
        'Batch_number',
        'Expiry_date',
        'Purchase_price',
        'Selling_price',
        'Gst_percentage',
        'Quantity_received',
        'Status',
    ];
}
