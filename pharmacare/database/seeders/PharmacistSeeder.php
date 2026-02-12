<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pharmacist;

class PharmacistSeeder extends Seeder
{
    public function run(): void
    {
        $path = storage_path('app/pharmacists.csv');

        $file = fopen($path, 'r');

        // Skip header row
        fgetcsv($file);

        while (($row = fgetcsv($file)) !== false) {
            Pharmacist::create([
                'Full_name'       => $row[0],
                'License_number'  => $row[1],
                'Gender'          => $row[2],
                'Cnic'            => $row[3],
                'Phone_number'    => $row[4],
                'Email'           => $row[5],
                'Address'         => $row[6],
            ]);
        }

        fclose($file);
    }
}
