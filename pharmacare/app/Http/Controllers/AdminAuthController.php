<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AdminAuthController extends Controller
{
    /* ================= LOGIN ================= */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $admin = DB::table('admin')
            ->where('Email', $request->email)
            ->where('Password', $request->password)
            ->first();

        if (!$admin) {
            return back()->with('error', 'Invalid credentials');
        }

        session([
            'admin_logged_in' => true,
            'admin_name' => $admin->Full_name
        ]);

        return redirect()->route('admindashboard');
    }

    /* ================= LOGOUT ================= */
    public function logout()
    {
        session()->flush();
        return redirect()->route('admin.login');
    }

    /* ================= DASHBOARD ================= */
    public function dashboard()
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        /* ========= DATE RANGE (LAST 2 MONTHS) ========= */
        $startDate = Carbon::now()->subMonths(1)->startOfMonth(); // December
        $endDate   = Carbon::now()->endOfMonth();                 // January

        /* ========= TOTAL SALES (ALL TIME) ========= */
        $totalSales = DB::table('customers_purchase_history')->count();

        /* ========= TOTAL REVENUE (DATE RANGE) ========= */
        $totalRevenue = DB::table('customers_purchase_history')
            ->whereBetween('Purchase_date', [$startDate, $endDate])
            ->sum('Total_amount_paid');

        /* ========= TOTAL PROFIT (DATE RANGE) ========= */
        $totalProfit = DB::table('customers_purchase_history')
            ->whereBetween('Purchase_date', [$startDate, $endDate])
            ->sum('Net_amount');

        /* ========= GRAPH DATA (DEC + JAN TOGETHER) ========= */
        $graphData = DB::table('customers_purchase_history')
            ->selectRaw('
                DATE(Purchase_date) as sale_date,
                COUNT(id) as total_sales,
                SUM(Net_amount) as total_profit
            ')
            ->whereBetween('Purchase_date', [$startDate, $endDate])
            ->groupBy('sale_date')
            ->orderBy('sale_date')
            ->get();

        /* ========= FORMAT FOR CHART ========= */
        $days = [];
        $sales = [];
        $profits = [];

        foreach ($graphData as $row) {
            $days[]    = Carbon::parse($row->sale_date)->format('d M');
            $sales[]  = (int) $row->total_sales;
            $profits[] = (float) $row->total_profit;
        }

        return view('admindashboard', compact(
            'totalSales',
            'totalRevenue',
            'totalProfit',
            'days',
            'sales',
            'profits'
        ));
    }

    /* ================= VIEW STAFF ================= */
    public function viewStaff($type)
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        $data = $this->dashboard()->getData();
        $data['type'] = $type;

        if ($type === 'manager') {
            $data['managers'] = DB::table('manager')->get();
        }

        if ($type === 'pharmacist') {
            $data['pharmacists'] = DB::table('pharmacist')->get();
        }

        if ($type === 'cashier') {
            $data['cashiers'] = DB::table('cashier')->get();
        }

        return view('admindashboard', (array) $data);
    }
}
