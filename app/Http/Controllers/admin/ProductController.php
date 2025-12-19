<?php

// namespace App\Http\Controllers;
namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\Shape;
use App\Models\Temparature;
use App\Models\Size;
use App\Models\Surge;
use App\Models\QuantityType;
use App\Models\PowerConnector;
use App\Models\BodyColor;
use App\Models\Watt;
use App\Models\ReflectorColor;
use App\Models\Load;
use App\Models\Voltage;
use App\Models\Lense;
use App\Models\Connectivity;
use App\Models\Amp;
use App\Models\ProductType;
use App\Models\Material;
use App\Models\Color;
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
        $branchId   = $user->branch_id ?? null;
        $subAdminId = session('selectedSubAdminId');

        // Decide owner id
        if ($userRole === 'sub-admin') {
            $ownerId = $userId;
        } elseif ($userRole === 'admin' && $subAdminId) {
            $ownerId = $subAdminId;
        } elseif ($userRole === 'staff') {
            $ownerId = $branchId;
        } else {
            $ownerId = $userId;
        }

        $brands     = Brand::where('isDeleted', 0)->where('branch_id', $ownerId)->get();
        $categories = Category::where('isDeleted', 0)->where('branch_id', $ownerId)->get();

        $shapes       = Shape::where('isDeleted', 0)->where('created_by', $ownerId)->get();
        $watts        = Watt::where('isDeleted', 0)->where('created_by', $ownerId)->get();
        $bodyColors   = BodyColor::where('isDeleted', 0)->where('created_by', $ownerId)->get();
        $powerConnect = PowerConnector::where('isDeleted', 0)->where('created_by', $ownerId)->get();
        $surges       = Surge::where('isDeleted', 0)->where('created_by', $ownerId)->get();
        $temps        = Temparature::where('isDeleted', 0)->where('created_by', $ownerId)->get();
        $sizes        = Size::where('isDeleted', 0)->where('created_by', $ownerId)->get();
        $quantityTypes = QuantityType::where('isDeleted', 0)->where('created_by', $ownerId)->get();
        $reflectorColors = ReflectorColor::where('isDeleted', 0)->where('created_by', $ownerId)->get();
        $loads        = Load::where('isDeleted', 0)->where('created_by', $ownerId)->get();
        $voltages     = Voltage::where('isDeleted', 0)->where('created_by', $ownerId)->get();
        $lenses       = Lense::where('isDeleted', 0)->where('created_by', $ownerId)->get();
        $connectivities = Connectivity::where('isDeleted', 0)->where('created_by', $ownerId)->get();
        $amps         = Amp::where('isDeleted', 0)->where('created_by', $ownerId)->get();

        // For sub-admin branch (second branch)
        $productTypes = ProductType::where('isDeleted', 0)->where('created_by', $ownerId)->get();
        $materials    = Material::where('isDeleted', 0)->where('created_by', $ownerId)->get();
        $colors       = Color::where('isDeleted', 0)->where('created_by', $ownerId)->get();
        $sizesSubadmin = Size::where('isDeleted', 0)->where('created_by', $ownerId)->get();

        return view('product.addproduct', compact(
            'brands',
            'categories',
            'shapes',
            'watts',
            'bodyColors',
            'powerConnect',
            'surges',
            'temps',
            'sizes',
            'quantityTypes',
            'reflectorColors',
            'loads',
            'voltages',
            'lenses',
            'connectivities',
            'amps',
            'productTypes',
            'materials',
            'colors',
            'sizesSubadmin'
        ));
    }

    public function edit_product($id)
    {
        $product    = Product::with(['category', 'brand'])->find($id);
        // $user       = auth()->user();
        // $userRole   = $user->role ?? '';
        // $userId     = $user->id ?? null;
        // $subAdminId = session('selectedSubAdminId');
        // // if (!$product) {
        // //     // Redirect to the view page if product doesn't exist
        // //     return redirect()->route('product.list')->with('error', 'Product not found.');
        // // }

        // if ($userRole === 'sub-admin') {
        //     // Sub-admin sees only their brands and categories
        //     $brands     = Brand::where('isDeleted', 0)->where('branch_id', $userId)->get();
        //     $categories = Category::where('isDeleted', 0)->where('branch_id', $userId)->get();
        // } elseif ($userRole === 'admin' && $subAdminId) {
        //     $brands     = Brand::where('isDeleted', 0)->where('branch_id', $subAdminId)->get();
        //     $categories = Category::where('isDeleted', 0)->where('branch_id', $subAdminId)->get();
        // } else {
        //     // Admin sees all
        //     $brands     = Brand::where('isDeleted', 0)->where('branch_id', $userId)->get();
        //     $categories = Category::where('isDeleted', 0)->where('branch_id', $userId)->get();
        // }

        $user       = auth()->user();
        $userRole   = $user->role ?? '';
        $userId     = $user->id ?? null;
        $branchId   = $user->branch_id ?? null;
        $subAdminId = session('selectedSubAdminId');

        // Decide owner id
        if ($userRole === 'sub-admin') {
            $ownerId = $userId;
        } elseif ($userRole === 'admin' && $subAdminId) {
            $ownerId = $subAdminId;
        } elseif ($userRole === 'staff') {
            $ownerId = $branchId;
        } else {
            $ownerId = $userId;
        }

        $brands     = Brand::where('isDeleted', 0)->where('branch_id', $ownerId)->get();
        $categories = Category::where('isDeleted', 0)->where('branch_id', $ownerId)->get();

        $shapes       = Shape::where('isDeleted', 0)->where('created_by', $ownerId)->get();
        $watts        = Watt::where('isDeleted', 0)->where('created_by', $ownerId)->get();
        $bodyColors   = BodyColor::where('isDeleted', 0)->where('created_by', $ownerId)->get();
        $powerConnect = PowerConnector::where('isDeleted', 0)->where('created_by', $ownerId)->get();
        $surges       = Surge::where('isDeleted', 0)->where('created_by', $ownerId)->get();
        $temps        = Temparature::where('isDeleted', 0)->where('created_by', $ownerId)->get();
        $sizes        = Size::where('isDeleted', 0)->where('created_by', $ownerId)->get();
        $quantityTypes = QuantityType::where('isDeleted', 0)->where('created_by', $ownerId)->get();
        $reflectorColors = ReflectorColor::where('isDeleted', 0)->where('created_by', $ownerId)->get();
        $loads        = Load::where('isDeleted', 0)->where('created_by', $ownerId)->get();
        $voltages     = Voltage::where('isDeleted', 0)->where('created_by', $ownerId)->get();
        $lenses       = Lense::where('isDeleted', 0)->where('created_by', $ownerId)->get();
        $connectivities = Connectivity::where('isDeleted', 0)->where('created_by', $ownerId)->get();
        $amps         = Amp::where('isDeleted', 0)->where('created_by', $ownerId)->get();

        // For sub-admin branch (second branch)
        $productTypes = ProductType::where('isDeleted', 0)->where('created_by', $ownerId)->get();
        $materials    = Material::where('isDeleted', 0)->where('created_by', $ownerId)->get();
        $colors       = Color::where('isDeleted', 0)->where('created_by', $ownerId)->get();
        $sizesSubadmin = Size::where('isDeleted', 0)->where('created_by', $ownerId)->get();

        return view('product.editproduct', compact(
            'brands',
            'categories',
            'shapes',
            'watts',
            'bodyColors',
            'powerConnect',
            'surges',
            'temps',
            'sizes',
            'quantityTypes',
            'reflectorColors',
            'loads',
            'voltages',
            'lenses',
            'connectivities',
            'amps',
            'productTypes',
            'materials',
            'colors',
            'sizesSubadmin',
            'product',
        ));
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
