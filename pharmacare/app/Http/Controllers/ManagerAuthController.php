<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ManagerAuthController extends Controller
{
    /**
     * Handle manager login
     */
    public function login(Request $request)
    {
        // Validate input
        $request->validate([
            'full_name' => 'required|string',
            'email'     => 'required|email',
            'password'  => 'required|string',
        ]);

        // Check manager credentials in the database
        $manager = DB::table('manager')
            ->where('Email', $request->email)
            ->where('Password', $request->password) // plain text for now
            ->first();

        if (!$manager) {
            return back()->with('error', 'Invalid manager credentials');
        }

        // Set session
        session([
            'manager_logged_in' => true,
            'manager_name'      => $manager->Full_name,
            'manager_id'        => $manager->id,
            'manager_role'      => $manager->Role,
        ]);

        // Redirect to manager dashboard
        return redirect()->route('manager.dashboard');
    }

    /**
     * Handle manager logout
     */
    public function logout()
    {
        session()->flush();
        return redirect()->route('manager.login')->with('success', 'Logged out successfully');
    }

    /**
     * Optional: Manager dashboard redirect
     */
    public function dashboard()
    {
        if (!session('manager_logged_in')) {
            return redirect()->route('manager.login');
        }

        // Redirect to manager.manage page with default type 'dashboard'
        return redirect()->route('manager.manage', 'dashboard');
    }
}
