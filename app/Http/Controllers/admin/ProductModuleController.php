<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProductModuleController extends Controller
{
    // Show product module page
    public function index()
    {
        return view('product_module.index');
    }
}
