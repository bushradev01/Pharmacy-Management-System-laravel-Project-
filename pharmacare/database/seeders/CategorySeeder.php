<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $path = storage_path('app/categories.csv');
        $file = fopen($path, 'r');

        // Read header
        $headers = fgetcsv($file);
        $headers = array_map('trim', $headers);

        while (($row = fgetcsv($file)) !== false) {
            $data = array_combine($headers, $row);

            Category::create([
                'Category'     => $data['Category'],
                'Name'         => $data['Name'],
                'Status'       => $data['Status'],
                'Description'  => $data['Description'],
            ]);
        }

        fclose($file);
    }
}
