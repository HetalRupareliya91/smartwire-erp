<?php

namespace App\Http\Controllers\admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Category;
use App\Models\TaxRate;
use App\Models\Setting;
use App\Models\LabourItem;

class QuotationController extends Controller
{
    public function quotation_list(Request $request)
    {
        return view('quotation/quotationList');
    }
    public function add_quotation(Request $request)
    {
        $user = auth()->user();
        $userRole = $user->role ?? '';
        $role = $userRole; // For blade template
        $userId = $user->id ?? null;
        $branchId = $user->branch_id ?? null;
        $subAdminId = session('selectedSubAdminId');

        // 🔹 Decide which branch_id to use
        if ($userRole === 'sub-admin' && $userId) {
            $branchIdToUse = $userId;
        } elseif ($userRole === 'admin' && !empty($subAdminId)) {
            $branchIdToUse = $subAdminId;
        } elseif ($userRole === 'staff' && $branchId) {
            $branchIdToUse = $branchId;
        } else {
            $branchIdToUse = $userId;
        }

        // 🔹 Get settings
        $setting = Setting::where('branch_id', $branchIdToUse)->first();
        $currency_symbol = $setting->currency_symbol ?? '₹';
        $currency_position = $setting->currency_position ?? 'left';

        // 🔹 Common queries
        $categories = Category::where('isDeleted', 0)
            ->where('branch_id', $branchIdToUse)
            ->get();

        // 🔹 Labour items
        $labourItems = LabourItem::where('isDeleted', false)
            ->get();

        $taxRates = TaxRate::where('status', 'active')->where('isDeleted', 0)
            ->where('branch_id', $branchIdToUse)
            ->where('isDeleted', 0)
            ->get();

        // 🔹 Customers: filter by created_by if staff
        $customersQuery = User::where('role', 'customer')
            ->where('branch_id', $branchIdToUse)
            ->where('isDeleted', 0);

        if (strtolower($userRole) === 'staff') {
            $customersQuery->where('branch_id', $branchIdToUse);
        }

        $customers = $customersQuery->get();

        // 🔹 Vendors only for Staff or default case
        $vendors = collect(); // empty collection if not needed
        if ($userRole === 'staff' || $userRole === 'admin' || $userRole === 'sub-admin') {
            $vendors = User::where('role', 'vendor')
                ->where('branch_id', $branchIdToUse)
                ->where('isDeleted', 0)
                ->get();
        }

        $materials = \App\Models\ProductMaterial::where('isDeleted', 0)->where('branch_id', $branchIdToUse)->get();
        $modules = \App\Models\ProductModule::where('isDeleted', 0)->where('branch_id', $branchIdToUse)->get();
        $connectivities = \App\Models\Connectivity::where('isDeleted', 0)->get();

        return view('quotation/addquotation', compact(
            'categories',
            'taxRates',
            'customers',
            'vendors',
            'labourItems',
            'connectivities',
            'currency_symbol',
            'currency_position',
            'setting',
            'role',
            'materials',
            'modules'
        ));
    }
    public function edit_quotation(Request $request)
    {
        return view('quotation/editquotation');
    }
}
