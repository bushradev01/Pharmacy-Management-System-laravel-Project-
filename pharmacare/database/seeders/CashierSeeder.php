<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Cashier;

class CashierSeeder extends Seeder
{
    public function run(): void
    {
        $path = storage_path('app/cashiers.csv');

        $file = fopen($path, 'r');

        // Skip header
        fgetcsv($file);

        while (($row = fgetcsv($file)) !== false) {
            Cashier::create([
                'Full_name'    => $row[0],
                'Cnic'         => $row[1],
                'Phone_number' => $row[2],
                'Address'      => $row[3],
                'Email'        => $row[4],
                'Role'         => $row[5],
                'Password'     => $row[6], // plain password (learning purpose)
            ]);
        }

        fclose($file);
    }
}
