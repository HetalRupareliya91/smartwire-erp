<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ConnectivityController extends Controller
{
    public function index(){
        return view('connectivity.all_connectivity');
    }
}

