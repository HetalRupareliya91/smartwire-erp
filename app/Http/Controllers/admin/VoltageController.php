<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class VoltageController extends Controller
{
    public function index(){
        return view('voltage.all_voltage');
    }
}

