<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AmpController extends Controller
{
    public function index(){
        return view('amp.all_amp');
    }
}

