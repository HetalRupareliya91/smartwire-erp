<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ShapeController extends Controller
{
    public function index(){
        return view('shape.all_shape');
    }
}
