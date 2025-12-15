<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class WattController extends Controller
{
    public function index(){
        return view('watt.all_watt');
    }
}