<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;

class ImportAdmins extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:import-admins {file}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Import admins from a CSV file';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $filePath = storage_path('app/' . $this->argument('file'));

        if (!file_exists($filePath)) {
            $this->error("CSV file not found at path: $filePath");
            return;
        }

        $file = fopen($filePath, 'r');

        // Skip header row
        $header = fgetcsv($file);

        while (($data = fgetcsv($file)) !== FALSE) {
            ImportAdmins::updateOrCreate(
                ['email' => $data[2] ?? ''], // Email must be unique
                [
                    'full_name' => $data[1] ?? null,
                    'license_number' => $data[2] ?? null,
                    'address' => $data[3] ?? null,
                    'phone_number' => $data[4] ?? null,
                    'role' => $data[5] ?? 'Admin',
                    'password' => Hash::make('defaultpassword')
                ]
            );
        }

        fclose($file);

        $this->info('Admins imported successfully.');
    }
}
