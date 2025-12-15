<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SurgeController extends Controller
{
    public function index()
    {
        return view('surge.all_surge');
    }
}
