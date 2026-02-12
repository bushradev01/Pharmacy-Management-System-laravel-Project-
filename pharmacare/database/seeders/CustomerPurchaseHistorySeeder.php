<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\CustomerPurchaseHistory;
use Carbon\Carbon;

class CustomerPurchaseHistorySeeder extends Seeder
{
    public function run(): void
    {
        $path = storage_path('app/customers_purchase_history.csv');
        $file = fopen($path, 'r');

        // Read header
        $headers = fgetcsv($file);
        $headers = array_map('trim', $headers);

        while (($row = fgetcsv($file)) !== false) {
            $data = array_combine($headers, $row);

            CustomerPurchaseHistory::create([
                'Customer_name'       => $data['Customer_name'],
                'Phone_number'        => $data['Phone_number'],
                'CNIC'                => $data['CNIC'],
                'Payment_method'      => $data['Payment_method'],
                'Medicine_bought'     => $data['Medicine_bought'],
                'Quantity_bought'     => $data['Quantity_bought'],
                'Unit_price'          => $data['Unit_price'],
                'Net_amount'          => $data['Net_amount'],
                'GST_percentage'      => $data['GST_percentage'],
                'GST_amount'          => $data['GST_amount'],
                'Total_amount_paid'   => $data['Total_amount_paid'],
                'Purchase_date'       => Carbon::parse($data['Purchase_date'])->format('Y-m-d'),
            ]);
        }

        fclose($file);
    }
}
