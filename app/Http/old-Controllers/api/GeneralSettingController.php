<?php

namespace App\Http\Controllers\api;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\UserDetail;
use App\Models\Product;
use App\Models\Setting;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class GeneralSettingController extends Controller
{
    
    public function show()
    {
        $settings = Setting::first(); // Fetch first settings entry
        return response()->json(['settings' => $settings]);
    }

    public function update(Request $request)
    {
        $request->validate([
            'shop_name' => 'required|string',
            'gst_num' => 'nullable',
            'email' => 'required|email',
            'phone' => 'required',
            'address' => 'required|string',
            'currency_symbol' => 'required|string',
            'currency_position' => 'required|string',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,webp',
            'favicon' => 'nullable|image|mimes:jpeg,png,jpg,webp',
        ]);

        $settings = Setting::first();
        if (!$settings) {
            $settings = new Setting();
        }
        $settings->gst_num = $request->gst_num;
        $settings->name = $request->shop_name;
        $settings->email = $request->email;
        $settings->phone = $request->phone;
        $settings->address = $request->address;
        $settings->currency_position = $request->currency_position;
        $settings->currency_symbol = $request->currency_symbol;

        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('logos', 'public');
            $settings->logo = $logoPath;
        }

        if ($request->hasFile('favicon')) {
            $faviconPath = $request->file('favicon')->store('favicons', 'public');
            $settings->favicon = $faviconPath;
        }

        $settings->save();

        return response()->json(['message' => 'Settings updated successfully']);
    }

}