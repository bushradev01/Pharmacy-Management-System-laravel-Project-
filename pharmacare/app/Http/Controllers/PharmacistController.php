<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PharmacistController extends Controller
{
    // Dummy pharmacists data (only these 3 can login)
    private $pharmacists = [
        [
            'full_name' => 'Ayesha Khan',
            'email' => 'ayesha.khan@gmail.com',
            'cnic' => '35201-4567891-2'
        ],
        [
            'full_name' => 'Muhammad Usman',
            'email' => 'usman.pharma@gmail.com',
            'cnic' => '61101-1234567-3'
        ],
        [
            'full_name' => 'Ali Hassan',
            'email' => 'alihassan@yahoo.com',
            'cnic' => '42101-7654321-9'
        ]
    ];

    // Show pharmacist login page
    public function showLogin()
    {
        // If already logged in, redirect to dashboard
        if(session()->has('user_name')) {
            return redirect()->route('pharmacist.dashboard');
        }
        return view('pharmacistlogin');
    }

    // Handle login
    public function login(Request $request)
    {
        // Validate input
        $request->validate([
            'full_name' => 'required|string|max:100',
            'email' => 'required|email|max:100',
            'cnic' => ['required', 'regex:/^\d{5}-\d{7}-\d{1}$/']
        ], [
            'cnic.regex' => 'CNIC must be in the format 12345-1234567-1'
        ]);

        // Check if the user exists in the allowed pharmacists
        $user = collect($this->pharmacists)->first(function ($p) use ($request) {
            return $p['full_name'] === $request->full_name
                && $p['email'] === $request->email
                && $p['cnic'] === $request->cnic;
        });

        if ($user) {
            // Set session for 30 minutes
            session([
                'user_name' => $user['full_name'],
                'login_time' => now()
            ]);
            config(['session.lifetime' => 30]);

            return redirect()->route('pharmacist.dashboard');
        }

        return back()->withInput()->with('error', 'Invalid credentials! Only authorized pharmacists can login.');
    }

    // Pharmacist dashboard
    public function dashboard()
    {
        if (!session()->has('user_name')) {
            return redirect()->route('pharmacist.login')->with('error', 'Please login first.');
        }

        // Fetch data from database
        $categories = DB::table('categories')->get();
        $medicineBatches = DB::table('medicine_batches')->get();

        return view('pharmacistdashboard', compact('categories', 'medicineBatches'));
    }

    // Logout
    public function logout()
    {
        session()->flush();
        return redirect()->route('pharmacist.login');
    }
}
