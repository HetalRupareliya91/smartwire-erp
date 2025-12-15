<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class BodyColourController extends Controller
{
    public function index(){
        return view('body_colour.all_body_colour');
    }
}
