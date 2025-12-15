<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PowerConnectorController extends Controller
{
    public function index()
    {
        return view('power_connector.all_power_connector');
    }
}
