<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CashierAuthController extends Controller
{
    // ================= LOGIN =================
    public function login(Request $request)
    {
        $request->validate([
            'fullname' => 'required',
            'password' => 'required'
        ]);

        $cashier = DB::table('cashier')
            ->where('Full_name', $request->fullname)
            ->where('Password', $request->password)
            ->where('Role', 'cashier')
            ->first();

        if (!$cashier) {
            return back()->with('error', 'Invalid cashier credentials');
        }

        session([
            'cashier_logged_in' => true,
            'cashier_id' => $cashier->id,
            'cashier_name' => $cashier->Full_name,
            'cashier_last_activity' => now()
        ]);

        return redirect()->route('cashier.dashboard');
    }

    // ================= DASHBOARD =================
    public function dashboard()
    {
        if (!session('cashier_logged_in')) {
            return redirect()->route('cashier.login');
        }

        // Auto logout if idle > 120 minutes
        if (now()->diffInMinutes(session('cashier_last_activity')) > 120) {
            session()->flush();
            return redirect()->route('cashier.login')
                ->with('error', 'Session expired. Please login again.');
        }

        session(['cashier_last_activity' => now()]);

        return view('cashierdashboard', [
            'customers' => DB::table('customers_purchase_history')->get(),
            'batches' => DB::table('medicine_batches')->get(),
            'categories' => DB::table('categories')->get()
        ]);
    }

    // ================= STORE CUSTOMER =================
    public function storeCustomer(Request $r)
    {
        $r->validate([
            'Customer_name' => 'required',
            'Phone_number' => 'required|max:15',
            'CNIC' => 'required|max:15',
            'Payment_method' => 'required',
            'Medicine_bought' => 'required',
            'Quantity_bought' => 'required|numeric',
            'Unit_price' => 'required|numeric',
            'GST_percentage' => 'required|numeric',
        ]);

        $net = $r->Quantity_bought * $r->Unit_price;
        $gst = ($net * $r->GST_percentage) / 100;
        $total = $net + $gst;

        DB::table('customers_purchase_history')->insert([
            'Customer_name' => $r->Customer_name,
            'Phone_number' => $r->Phone_number,
            'CNIC' => $r->CNIC,
            'Payment_method' => $r->Payment_method,
            'Medicine_bought' => $r->Medicine_bought,
            'Quantity_bought' => $r->Quantity_bought,
            'Unit_price' => $r->Unit_price,
            'Net_amount' => $net,
            'GST_percentage' => $r->GST_percentage,
            'GST_amount' => $gst,
            'Total_amount_paid' => $total,
            'Purchase_date' => now()->toDateString(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return back()->with('success', 'Customer added and bill generated successfully!');
    }

    // ================= STORE CATEGORY =================
    public function storeCategory(Request $r)
    {
        $r->validate([
            'Category' => 'required',
            'Name' => 'required',
            'Status' => 'required',
            'Description' => 'nullable'
        ]);

        DB::table('categories')->insert([
            'Category' => $r->Category,
            'Name' => $r->Name,
            'Status' => $r->Status,
            'Description' => $r->Description,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return back()->with('success', 'Category added successfully!');
    }

    // ================= STORE MEDICINE BATCH =================
    public function storeMedicineBatch(Request $r)
    {
        $r->validate([
            'Medicine_name' => 'required',
            'Category' => 'required',
            'Batch_number' => 'required',
            'Expiry_date' => 'required|date',
            'Purchase_price' => 'required|numeric',
            'Selling_price' => 'required|numeric',
            'Gst_percentage' => 'required|numeric',
            'Quantity_received' => 'required|numeric',
            'Status' => 'required'
        ]);

        DB::table('medicine_batches')->insert([
            'Medicine_name' => $r->Medicine_name,
            'Category' => $r->Category,
            'Batch_number' => $r->Batch_number,
            'Expiry_date' => $r->Expiry_date,
            'Purchase_price' => $r->Purchase_price,
            'Selling_price' => $r->Selling_price,
            'Gst_percentage' => $r->Gst_percentage,
            'Quantity_received' => $r->Quantity_received,
            'Status' => $r->Status,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return back()->with('success', 'Medicine batch added successfully!');
    }

    // ================= DELETE MEDICINE BATCH =================
    public function deleteMedicineBatch($id)
    {
        DB::table('medicine_batches')->where('id', $id)->delete();
        return back()->with('success', 'Medicine batch deleted successfully!');
    }

    // ================= LOGOUT =================
    public function logout()
    {
        session()->flush();
        return redirect()->route('cashier.login');
    }
}
