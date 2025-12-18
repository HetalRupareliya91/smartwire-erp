<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ReflectorColorController extends Controller
{
    public function index(){
        return view('reflector-color.all_reflector_color');
    }
}

