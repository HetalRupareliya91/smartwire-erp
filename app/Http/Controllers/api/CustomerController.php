<?php
namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User;
use App\Models\CustomInvoice;
use App\Models\UserDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class CustomerController extends Controller
{
    public function getAllCustomer(Request $request)
    {
        $user         = Auth::guard('api')->user();
        $userBranchId = $user->id ?? null;

        // if (!empty($request->selectedSubAdminId)) {
        //     $userBranchId = $request->selectedSubAdminId;
        // }

        if ($user->role === 'staff' && $user->branch_id) {
            $userBranchId = $user->branch_id;
        } elseif (! empty($request->selectedSubAdminId)) {
            $userBranchId = $request->selectedSubAdminId;
        } else {
            $userBranchId = $user->id;
        }
        // $customers = User::select('id', 'name', 'email', 'phone', 'profile_image', 'gst_number', 'pan_number')
        //     ->where('role', 'customer')
        //     ->where('branch_id', $userBranchId)
        //     ->where('isDeleted', 0)
        //     ->with('details:country,user_id,city')
        //     ->orderBy('id', 'desc')
        //     ->get()
        //     ->map(function ($customer) {
        $query = User::select('id', 'name', 'email', 'phone', 'profile_image', 'gst_number', 'pan_number')
            ->where('role', 'customer')
            ->where('isDeleted', 0)
            ->with('details:country,user_id,city');

        // 🔹 Apply condition based on role
        if ($user->role === 'staff') {
            // Staff sees only their created customers
            $query->where('created_by', $user->id);
        } else {
            // Admin/Sub-admin sees all customers for branch
            $query->where('branch_id', $userBranchId);
        }

        $customers = $query->orderBy('id', 'desc')
            ->get()
            ->map(function ($customer) {
                return [
                    'id'                => $customer->id,
                    'name'              => $customer->name,
                    'email'             => $customer->email,
                    'phone'             => $customer->phone,
                    'gst_number'        => $customer->gst_number,
                    'pan_number'        => $customer->pan_number,
                    'profile_image'     => $customer->profile_image,
                    'profile_image_url' => $customer->profile_image_url,
                    'country'           => $customer->details ? $customer->details->country : '',
                    'city'              => $customer->details ? $customer->details->city : '',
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
        $authUser = Auth::guard('api')->user();
        $userId   = $authUser->id;

        // 🔹 Decide branch ID properly
        if ($authUser->role == 'staff' && $authUser->branch_id) {
            $userBranchId = $authUser->branch_id; // staff uses their branch_id
        } elseif ($authUser->role == 'sub-admin') {
            $userBranchId = $authUser->id; // sub-admin uses own id
        } elseif ($authUser->role == 'admin' && ! empty($request->selectedSubAdminId)) {
            $userBranchId = (int) $request->selectedSubAdminId; // admin chooses sub-admin
        } else {
            $userBranchId = $authUser->id; // fallback to logged in user's id
        }

        $validator = Validator::make($request->all(), [
            'customer_name' => 'required|string|max:255',
            'email'         => 'nullable|email|unique:users,email',
            'phone'         => 'required|numeric|unique:users,phone',
            'gst_number'    => 'nullable|string|max:15',
            'pan_number'    => 'nullable|string|max:15',
            'country'       => 'nullable|string|max:100',
            'city'          => 'nullable|string|max:100',
            'address'       => 'nullable|string|max:500',
            'avatar'        => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'errors' => $validator->errors()], 422);
        }

        // ✅ Create user
        $customer             = new User();
        $customer->name       = $request->customer_name;
        $customer->email      = $request->email;
        $customer->phone      = $request->phone;
        $customer->gst_number = $request->gst_number;
        $customer->pan_number = $request->pan_number;

        if ($request->hasFile('avatar')) {
            $path                    = $request->file('avatar')->store('customer', 'public');
            $customer->profile_image = $path;
        }

        $customer->role       = 'customer';
        $customer->branch_id  = $userBranchId ?? $userId; // ✅ never null
        $customer->created_by = $authUser->id;
        $customer->status     = 1;
        $customer->save();

        // ✅ Save details
        $customerDetail          = new UserDetail();
        $customerDetail->user_id = $customer->id;
        $customerDetail->country = $request->country;
        $customerDetail->city    = $request->city;
        $customerDetail->address = $request->address;
        $customerDetail->save();

        return response()->json(['status' => true, 'message' => 'Customer created successfully!']);
    }

    public function deleteCustomer(Request $request, $id)
    {
        $customer = User::find($id);

        if (! $customer) {
            return response()->json(['status' => false, 'error' => 'Customer not found'], 404);
        }

        // ✅ Ensure only customers can be deleted
        if ($customer->role !== 'customer') {
            return response()->json([
                'status' => false,
                'error'  => 'Only customers can be deleted!',
            ], 403);
        }

        // ✅ Check if the customer has any orders
        $hasOrders = Order::where('user_id', $id)->exists();

        if ($hasOrders) {
            return response()->json([
                'status' => false,
                'error'  => 'This customer cannot be deleted because they have placed orders.',
            ], 400);
        }
        // ✅ Check if the customer is used in custom_invoice
        $usedInCustomInvoice = CustomInvoice::where('customer_id', $id)->exists();
        if ($usedInCustomInvoice) {
            return response()->json([
                'status' => false,
                'error'  => 'This customer cannot be deleted because they are linked to a custom invoice.',
            ], 400);
        }

        DB::beginTransaction();

        try {
            // Soft delete related user details
            UserDetail::where('user_id', $id)->update(['isDeleted' => 1]);

            // Soft delete the customer
            $customer->isDeleted = 1;
            $customer->save();

            DB::commit();

            return response()->json(['status' => true, 'message' => 'Customer deleted successfully!']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => false,
                'error'  => 'Error: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function getCustomer($id)
    {
        // Find customer and include details
        $customer = User::with('details')->find($id);

        if (! $customer) {
            return response()->json(['status' => false, 'error' => 'Customer not found'], 404);
        }

        return response()->json([
            'status'   => true,
            'customer' => $customer,
        ]);
    }

    public function updateCustomer(Request $request, $id)
    {
        // Validate input data
        $validator = Validator::make($request->all(), [
            'customer_name' => 'required|string|max:255',
            'email'         => "nullable|email|unique:users,email,$id",                        // Unique but ignores current user
            'phone'         => "required|numeric|digits_between:10,15|unique:users,phone,$id", // Unique & min 10, max 15 digits
            'gst_number'    => 'nullable|string|max:15',
            'pan_number'    => 'nullable|string|max:15',
            'country'       => 'nullable|string|max:100',
            'city'          => 'nullable|string|max:100',
            'address'       => 'nullable|string|max:500',
            'avatar'        => 'nullable|image|mimes:jpeg,png,webp,jpg,gif|max:2048', // Optional profile image
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'errors' => $validator->errors()], 422);
        }

        // Find the user
        $customer = User::find($id);
        if (! $customer) {
            return response()->json(['status' => false, 'error' => 'Customer not found'], 404);
        }

        // Update user details
        $customer->name       = $request->customer_name;
        $customer->email      = $request->email;
        $customer->phone      = $request->phone;
        $customer->gst_number = $request->gst_number;
        $customer->pan_number = $request->pan_number;

        // Handle profile image update
        if ($request->hasFile('avatar')) {
            $path                    = $request->file('avatar')->store('customer', 'public');
            $customer->profile_image = $path;
        }

        $customer->save();

        // Update related user details
        $customerDetail = UserDetail::where('user_id', $id)->first();
        if ($customerDetail) {
            $customerDetail->country = $request->country;
            $customerDetail->city    = $request->city;
            $customerDetail->address = $request->address;
            $customerDetail->save();
        }

        return response()->json(['status' => true, 'message' => 'Customer updated successfully!']);
    }
    public function getCustomerProfile($id)
    {
        $user = User::with('userDetail')->find($id);

        if (! $user) {
            return response()->json(['message' => 'User not found'], 404);
        }

        return response()->json([
            'name'          => $user->name,
            'email'         => $user->email,
            'phone'         => $user->phone,
            'gst_number'    => $user->gst_number,
            'pan_number'    => $user->pan_number,
            'role'          => $user->role,
            'profile_image' => $user->profile_image,
            'address'       => $user->userDetail->address ?? 'N/A',
            'city'          => $user->userDetail->city ?? 'N/A',
            'country'       => $user->userDetail->country ?? 'N/A',
        ]);
    }
}
