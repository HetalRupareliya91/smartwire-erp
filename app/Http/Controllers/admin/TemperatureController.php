<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class TemperatureController extends Controller
{
    public function index()
    {
        return view('temperature.all_temperature');
    }
}
