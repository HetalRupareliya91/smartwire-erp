<?php

// namespace App\Http\Controllers;
namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function product_list(Request $request)
    {
        $user       = auth()->user();
        $userRole   = $user->role ?? '';
        $userId     = $user->id ?? null;
        $BranchId   = $user->branch_id ?? null;
        $subAdminId = session('selectedSubAdminId');
        if ($userRole === 'sub-admin') {
            // Sub-admin sees only their brands and categories
            $brands     = Brand::where('isDeleted', 0)->where('branch_id', $userId)->get();
            $categories = Category::where('isDeleted', 0)->where('branch_id', $userId)->get();
        } elseif ($userRole === 'admin' && $subAdminId) {
            $brands     = Brand::where('isDeleted', 0)->where('branch_id', $subAdminId)->get();
            $categories = Category::where('isDeleted', 0)->where('branch_id', $subAdminId)->get();
        } elseif (strtolower($userRole) === 'staff') {
            $brands     = Brand::where('isDeleted', 0)->where('branch_id', $BranchId)->get();
            $categories = Category::where('isDeleted', 0)->where('branch_id', $BranchId)->get();
        } else {
            $brands     = Brand::where('isDeleted', 0)->where('branch_id', $userId)->get();
            $categories = Category::where('isDeleted', 0)->where('branch_id', $userId)->get();
        }

        return view('product/productlist', compact('categories', 'brands'));
    }

    public function add_product(Request $request)
    {
        $user       = auth()->user();
        $userRole   = $user->role ?? '';
        $userId     = $user->id ?? null;
        $BranchId   = $user->branch_id ?? null;
       
        $subAdminId = session('selectedSubAdminId');
        if ($userRole === 'sub-admin' && $userId) {
            // Sub-admin sees only their brands and categories
            $brands     = Brand::where('isDeleted', 0)->where('branch_id', $userId)->get();
            $categories = Category::where('isDeleted', 0)->where('branch_id', $userId)->get();
        } elseif ($userRole === 'admin' && $subAdminId) {
            $brands     = Brand::where('isDeleted', 0)->where('branch_id', $subAdminId)->get();
            $categories = Category::where('isDeleted', 0)->where('branch_id', $subAdminId)->get();
        } elseif (strtolower($userRole) === 'staff') {
            $brands     = Brand::where('isDeleted', 0)->where('branch_id', $BranchId)->get();
            $categories = Category::where('isDeleted', 0)->where('branch_id', $BranchId)->get();
        } else {
            $brands     = Brand::where('isDeleted', 0)->where('branch_id', $userId)->get();
            $categories = Category::where('isDeleted', 0)->where('branch_id', $userId)->get();

        }
        //  dd($BranchId);
        // dd($categories);

        return view('product/addproduct', compact('categories', 'brands'));
    }

    public function edit_product($id)
    {
        $product    = Product::with(['category', 'brand'])->find($id);
        $user       = auth()->user();
        $userRole   = $user->role ?? '';
        $userId     = $user->id ?? null;
        $subAdminId = session('selectedSubAdminId');
        // if (!$product) {
        //     // Redirect to the view page if product doesn't exist
        //     return redirect()->route('product.list')->with('error', 'Product not found.');
        // }

        if ($userRole === 'sub-admin') {
            // Sub-admin sees only their brands and categories
            $brands     = Brand::where('isDeleted', 0)->where('branch_id', $userId)->get();
            $categories = Category::where('isDeleted', 0)->where('branch_id', $userId)->get();
        } elseif ($userRole === 'admin' && $subAdminId) {
            $brands     = Brand::where('isDeleted', 0)->where('branch_id', $subAdminId)->get();
            $categories = Category::where('isDeleted', 0)->where('branch_id', $subAdminId)->get();
        } else {
            // Admin sees all
            $brands     = Brand::where('isDeleted', 0)->where('branch_id', $userId)->get();
            $categories = Category::where('isDeleted', 0)->where('branch_id', $userId)->get();
        }

        return view('product/editproduct', compact('product', 'categories', 'brands'));
    }
    public function product_detail($id)
    {
        $view_id = $id;
        // dd($view_id);
        $product = Product::with(['category', 'brand'])->find($view_id);

        return view('product/product-details', compact('view_id'));
    }
    public function product_import(Request $request)
    {
        return view('product/importproduct');
    }
    public function product_view($id)
    {
        $product = Product::with(['category', 'brand'])->find($id);

        if (! $product) {
            return redirect()->route('product.list')->with('error', 'Product not found.');
        }

        // Send both $product and $view_id to the view
        return view('product/product_view', [
            'product' => $product,
            'view_id' => $id,
        ]);
    }
}
