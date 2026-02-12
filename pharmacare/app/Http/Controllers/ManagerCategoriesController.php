<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ManagerCategoriesController extends Controller
{
    public function index($type)
    {
        return view('managerdashboard', [
            'page'       => $type,
            'categories' => DB::table('categories')->get(),
            'suppliers'  => DB::table('suppliers')->get(),
            'batches'    => DB::table('medicine_batches')->get(),
        ]);
    }

    /* ================= CATEGORY ================= */
    public function storeCategory(Request $request)
    {
        $request->validate([
            'Category'    => 'required',
            'Name'        => 'required',
            'Status'      => 'required',
            'Description' => 'required',
        ]);

        $category = DB::table('categories')
            ->where('Name', $request->Name)
            ->first();

        if ($category) {
            // 🔄 UPDATE
            DB::table('categories')
                ->where('Name', $request->Name)
                ->update([
                    'Category'    => $request->Category,
                    'Status'      => $request->Status,
                    'Description' => $request->Description,
                    'updated_at'  => now(),
                ]);

            return back()->with('success', 'Category updated successfully.');
        }

        // ➕ INSERT
        DB::table('categories')->insert([
            'Category'    => $request->Category,
            'Name'        => $request->Name,
            'Status'      => $request->Status,
            'Description' => $request->Description,
            'created_at'  => now(),
            'updated_at'  => now(),
        ]);

        return back()->with('success', 'Category was not found, so it has been created successfully.');
    }

    public function deleteCategory($name)
    {
        $deleted = DB::table('categories')->where('Name', $name)->delete();

        if (!$deleted) {
            return back()->with('error', 'No such category found.');
        }

        return back()->with('success', 'Category deleted successfully.');
    }

    /* ================= SUPPLIER ================= */
    public function storeSupplier(Request $request)
    {
        $request->validate([
            'Supplier_company_name' => 'required',
            'Suplier_name'          => 'required',
            'Supplier_company_NTN'  => 'required|size:9',
            'Phone_number'          => 'required|size:12',
            'Drug_license_number'   => ['required','size:12','regex:/^[0-9]{8}-[0-9]{3}$/']
        ]);

        $supplier = DB::table('suppliers')
            ->where('Suplier_name', $request->Suplier_name)
            ->first();

        if ($supplier) {
            // 🔄 UPDATE
            DB::table('suppliers')
                ->where('Suplier_name', $request->Suplier_name)
                ->update([
                    'Supplier_company_name' => $request->Supplier_company_name,
                    'Supplier_company_NTN'  => $request->Supplier_company_NTN,
                    'Phone_number'          => $request->Phone_number,
                    'Drug_license_number'   => $request->Drug_license_number,
                    'updated_at'            => now(),
                ]);

            return back()->with('success', 'Supplier updated successfully.');
        }

        // ➕ INSERT
        DB::table('suppliers')->insert([
            'Supplier_company_name' => $request->Supplier_company_name,
            'Suplier_name'          => $request->Suplier_name,
            'Supplier_company_NTN'  => $request->Supplier_company_NTN,
            'Phone_number'          => $request->Phone_number,
            'Drug_license_number'   => $request->Drug_license_number,
            'created_at'            => now(),
            'updated_at'            => now(),
        ]);

        return back()->with('success', 'Supplier was not found, so it has been created successfully.');
    }

    public function deleteSupplier($name)
    {
        $deleted = DB::table('suppliers')->where('Suplier_name', $name)->delete();

        if (!$deleted) {
            return back()->with('error', 'No such supplier found.');
        }

        return back()->with('success', 'Supplier deleted successfully.');
    }
}
