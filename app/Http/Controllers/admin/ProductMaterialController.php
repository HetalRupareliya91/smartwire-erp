<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProductMaterialController extends Controller
{
    // Show product material page
    public function index()
    {
        return view('product_material.index');
    }
}

