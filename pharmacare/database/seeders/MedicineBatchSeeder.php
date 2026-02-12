<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\MedicineBatch;
use Carbon\Carbon;

class MedicineBatchSeeder extends Seeder
{
    public function run(): void
    {
        $path = storage_path('app/medicine_batches.csv');
        $file = fopen($path, 'r');

        // Read header row
        $headers = fgetcsv($file);
        $headers = array_map('trim', $headers);

        while (($row = fgetcsv($file)) !== false) {
            $data = array_combine($headers, $row);

            MedicineBatch::create([
                'Medicine_name'     => $data['Medicine_name'],
                'Category'          => $data['Category'],
                'Batch_number'      => $data['Batch_number'],
                'Expiry_date'       => Carbon::createFromFormat('m/d/Y', $data['Expiry_date'])->format('Y-m-d'),
                'Purchase_price'    => $data['Purchase_price'],
                'Selling_price'     => $data['Selling_price'],
                'Gst_percentage'    => $data['Gst_percentage'],
                'Quantity_received' => $data['Quantity_received'],
                'Status'            => $data['Status'],
            ]);
        }

        fclose($file);
    }
}
