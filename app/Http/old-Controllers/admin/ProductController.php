<?php

// namespace App\Http\Controllers;
namespace App\Http\Controllers\admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Product;

class ProductController extends Controller
{
    public function product_list(Request $request)
    {
        $brands = Brand::where('isDeleted', 0)->get();
        $categories = Category::where('isDeleted', 0)->get();

        return view('product/productlist', compact('categories', 'brands'));
    }

    public function add_product(Request $request)
    {
        $brands = Brand::where('isDeleted', 0)->get();
        $categories = Category::where('isDeleted', 0)->get();

        return view('product/addproduct', compact('categories', 'brands'));
    }

    public function edit_product($id)
    {
        $product = Product::with(['category', 'brand'])->find($id);

        if (!$product) {
            // Redirect to the view page if product doesn't exist
            return redirect()->route('product.list')->with('error', 'Product not found.');
        }

        $brands = Brand::where('isDeleted', 0)->get();
        $categories = Category::where('isDeleted', 0)->get();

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

        if (!$product) {
            return redirect()->route('product.list')->with('error', 'Product not found.');
        }

        // Send both $product and $view_id to the view
        return view('product/product_view', [
            'product' => $product,
            'view_id' => $id
        ]);
    }
}
