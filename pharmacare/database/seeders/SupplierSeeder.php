<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Supplier;

class SupplierSeeder extends Seeder
{
    public function run(): void
    {
        $path = storage_path('app/suppliers.csv');
        $file = fopen($path, 'r');

        $headers = fgetcsv($file);
        $headers = array_map('trim', $headers);

        while (($row = fgetcsv($file)) !== false) {
            $data = array_combine($headers, $row);

            Supplier::create([
                'Supplier_company_name' => $data['Supplier_company_name'],
                'Suplier_name'          => $data['Suplier_name'],
                'Supplier_company_NTN'  => $data['Supplier_company_NTN'],
                'Drug_license_number'   => $data['Drug_license_number'],
                'Phone_number'          => $data['Phone_number'],
                'Email'                 => $data['Email'],
                'Company_address'       => $data['Company_address'],
            ]);
        }

        fclose($file);
    }
}
