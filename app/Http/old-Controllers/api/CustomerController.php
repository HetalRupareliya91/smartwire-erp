<?php

namespace App\Http\Controllers\api;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\UserDetail;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use App\Models\Order;

class CustomerController extends Controller
{
    public function getAllCustomer()
    {
        $customers = User::select('id', 'name', 'email', 'phone', 'profile_image')
            ->where('role', 'customer') // Only customers
            ->where('isDeleted', 0)     // Only active (not soft-deleted)
            ->with('details:country,user_id,city') // Load related details
            ->orderBy('id', 'desc')
            ->get()
            ->map(function ($customer) {
                return [
                    'id' => $customer->id,
                    'name' => $customer->name,
                    'email' => $customer->email,
                    'phone' => $customer->phone,
                    'profile_image' => $customer->profile_image,
                    'country' => $customer->details ? $customer->details->country : '',
                    'city' => $customer->details ? $customer->details->city : '',
                ];
            });

        return response()->json(['status' => true, 'data' => $customers]);
    }


    public function getCustomerById($id)
    {
        $customer = User::find($id); // Assuming you have a User model
        if ($customer) {
            return response()->json(['status' => true, 'customer' => $customer], 200);
        } else {
            return response()->json(['status' => false, 'error' => 'Customer not found'], 404);
        }
    }
    public function createCustomer(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'customer_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email', // Ensure checking in `users` table
            'phone' => 'required|numeric|unique:users,phone',
            'country' => 'required|string|max:100',
            'city' => 'required|string|max:100',
            'address' => 'required|string|max:500',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'errors' => $validator->errors()], 422);
        }

        // Create user
        $customer = new User();
        $customer->name = $request->customer_name;
        $customer->email = $request->email;
        $customer->phone = $request->phone;
        if ($request->hasFile('avatar')) {
            $path = $request->file('avatar')->store('customer', 'public');
            $customer->profile_image = $path;
        }
        $customer->role = 'customer';
        $customer->status = 1;
        $customer->save(); // Save user first to get its ID

        // Now create user details using the saved user's ID
        $customerDetail = new UserDetail();
        $customerDetail->user_id = $customer->id; // Use the newly created user's ID
        $customerDetail->country = $request->country;
        $customerDetail->city = $request->city;
        $customerDetail->address = $request->address;
        $customerDetail->save();

        return response()->json(['status' => true, 'message' => 'Customer created successfully!']);
    }

    public function deleteCustomer(Request $request, $id)
    {
        $customer = User::find($id);

        if (!$customer) {
            return response()->json(['status' => false, 'error' => 'Customer not found'], 404);
        }

        // Check if the customer has any orders
        $hasOrders = Order::where('user_id', $id)->exists();

        if ($hasOrders) {
            return response()->json(['status' => false, 'error' => 'This customer cannot be deleted because they have placed orders.'], 400);
        }

        DB::beginTransaction();

        try {
            // Delete related user details
            UserDetail::where('user_id', $id)->update(['isDeleted' => 1]);

            // Soft delete the customer
            $customer->isDeleted = 1;
            $customer->save();

            DB::commit();

            return response()->json(['status' => true, 'message' => 'Customer deleted successfully!']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['status' => false, 'error' => 'Error: ' . $e->getMessage()], 500);
        }
    }


    public function getCustomer($id)
    {
        // Find customer and include details
        $customer = User::with('details')->find($id);

        if (!$customer) {
            return response()->json(['status' => false, 'error' => 'Customer not found'], 404);
        }

        return response()->json([
            'status' => true,
            'customer' => $customer,
        ]);
    }

    public function updateCustomer(Request $request, $id)
    {
        // Validate input data
        $validator = Validator::make($request->all(), [
            'customer_name' => 'required|string|max:255',
            'email' => "required|email|unique:users,email,$id", // Unique but ignores current user
            'phone' => "required|numeric|digits_between:10,15|unique:users,phone,$id", // Unique & min 10, max 15 digits
            'country' => 'required|string|max:100',
            'city' => 'required|string|max:100',
            'address' => 'required|string|max:500',
            'avatar' => 'nullable|image|mimes:jpeg,png,webp,jpg,gif|max:2048', // Optional profile image
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'errors' => $validator->errors()], 422);
        }

        // Find the user
        $customer = User::find($id);
        if (!$customer) {
            return response()->json(['status' => false, 'error' => 'Customer not found'], 404);
        }

        // Update user details
        $customer->name = $request->customer_name;
        $customer->email = $request->email;
        $customer->phone = $request->phone;

        // Handle profile image update
        if ($request->hasFile('avatar')) {
            $path = $request->file('avatar')->store('customer', 'public');
            $customer->profile_image = $path;
        }

        $customer->save();

        // Update related user details
        $customerDetail = UserDetail::where('user_id', $id)->first();
        if ($customerDetail) {
            $customerDetail->country = $request->country;
            $customerDetail->city = $request->city;
            $customerDetail->address = $request->address;
            $customerDetail->save();
        }

        return response()->json(['status' => true, 'message' => 'Customer updated successfully!']);
    }
    public function getCustomerProfile($id)
    {
        $user = User::with('userDetail')->find($id);

        if (!$user) {
            return response()->json(['message' => 'User not found'], 404);
        }

        return response()->json([
            'name' => $user->name,
            'email' => $user->email,
            'phone' => $user->phone,
            'role' => $user->role,
            'profile_image' => $user->profile_image,
            'address' => $user->userDetail->address ?? 'N/A',
            'city' => $user->userDetail->city ?? 'N/A',
            'country' => $user->userDetail->country ?? 'N/A',
        ]);
    }
}
