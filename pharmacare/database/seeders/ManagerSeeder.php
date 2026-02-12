<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Manager;

class ManagerSeeder extends Seeder
{
    public function run(): void
    {
        $path = storage_path('app/manager.csv');
        $file = fopen($path, 'r');

        // Read header
        $headers = fgetcsv($file);

        // Normalize headers
        $headers = array_map(function ($header) {
            return strtolower(str_replace(' ', '_', trim($header)));
        }, $headers);

        while (($row = fgetcsv($file)) !== false) {
            $data = array_combine($headers, $row);

            Manager::create([
                'Full_name'       => $data['full_name'],
                'License_number'  => $data['license_number'],
                'Address'         => $data['address'],
                'Phone_number'    => $data['phone_number'],
                'Role'            => $data['role'],
                'Password'        => $data['password'],
                'Email'           => $data['email'],
                'Username'        => $data['username'],
                'Cnic'            => $data['cnic'],
            ]);
        }

        fclose($file);
    }
}

