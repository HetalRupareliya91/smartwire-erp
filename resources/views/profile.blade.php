@extends('layout.app')

@section('title', 'Profile')

@section('content')
    <style>
        @media screen and (max-width: 768px) {
            .form-group {
                margin-bottom: 15px !important
            }

            .profile-set {
                margin-bottom: 0 !important;
            }
        }
    </style>
    <div class="content">
        @php
            $user = auth()->user();
            $userPlan = $user->plan_id ? \App\Models\Plan::find($user->plan_id) : null;
            $planDaysRemaining = 0;
            $planName = '';
            $planExpireDate = '';
            
            if ($userPlan && $userPlan->end_date) {
                $endDate = \Carbon\Carbon::parse($userPlan->end_date)->startOfDay();
                $now = \Carbon\Carbon::now()->startOfDay();
                $planDaysRemaining = $now->diffInDays($endDate, false); 
                
                $planName = $userPlan->name ?? 'Unknown';
                $planExpireDate = $endDate->format('d-m-Y');
            }
        @endphp
        <div class="page-header d-flex justify-content-between align-items-center">
            <div class="page-title">
                <h4>Profile</h4>
                <h6>User Profile</h6>
            </div>
            
            <div class="d-flex align-items-center gap-3">
                @if($userPlan)
                <a href="{{ route('plans.myplan') }}" class="text-decoration-none">
                    <div class="border rounded px-3 py-2 d-flex align-items-center bg-white shadow-sm" style="border-color: #f1f1f1 !important; transition: all 0.2s ease;">
                        <div class="me-3 d-flex align-items-center justify-content-center" style="color: #f39c12; font-size: 18px; width: 36px; height: 36px; background-color: #fdf5e0; border-radius: 50%;">
                            <i class="fas fa-crown"></i>
                        </div>
                        <div class="me-3">
                            <div style="font-weight: 700; color: #333; font-size: 14px; line-height: 1.2;">{{ $planName }}</div>
                            <div style="font-size: 11px; color: #777;">Expires: {{ $planExpireDate }}</div>
                        </div>
                        @if($planDaysRemaining <= 30)
                        <span class="badge" style="background-color: #f39c12; color: #fff; font-size: 10px; padding: 4px 8px;">Expiring Soon</span>
                        @endif
                    </div>
                </a>
                @endif
                <a href="javascript:history.back()" class="btn d-flex align-items-center" style="background-color: #2f198a; color: white; font-weight: 500; height: 42px; border-radius: 6px;">
                    <i class="fas fa-arrow-left me-2"></i> Back
                </a>
            </div>
        </div>
        <form id="updateProfileForm" enctype="multipart/form-data">
            @csrf
            <div class="card">
                <div class="card-body">
                    <div class="profile-set">
                        <div class="profile-head"></div>
                        <div class="profile-top">
                            <div class="profile-content">
                                <div class="profile-contentimg">
                                    @if (isset($user->profile_image))
                                        <img src="{{ env('ImagePath') . 'storage/' . $user->profile_image }}" alt="img"
                                            id="blah">
                                    @else
                                        <img src="{{ env('ImagePath') . 'admin/assets/img/customer/customer5.jpg' }}"
                                            alt="img" id="blah">
                                    @endif

                                    <div class="profileupload">
                                        <input type="file" name="profile_image" id="imgInp">
                                        <a href="javascript:void(0);">
                                            <img src="{{ env('ImagePath') . 'admin/assets/img/icons/edit-set.svg' }}"
                                                alt="img">
                                        </a>
                                    </div>
                                </div>
                                <div class="profile-contentname">
                                    <h2>{{ $user->name }}</h2>
                                    <h4>Update Your Photo and Personal Details.</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-6 col-sm-12">
                            <div class="form-group">
                                <label>Name</label>
                                <input type="text" name="name" placeholder="William" value="{{ $user->name }}">
                            </div>
                        </div>

                        <div class="col-lg-6 col-sm-12">
                            <div class="form-group">
                                <label>Email</label>
                                <input type="text" name="email" placeholder="william@example.com"
                                    value="{{ $user->email }}">
                            </div>
                        </div>

                        <div class="col-lg-6 col-sm-12">
                            <div class="form-group">
                                <label>Phone</label>
                                <input type="text" name="phone" placeholder="+1452 876 5432"
                                    value="{{ $user->phone }}">
                            </div>
                        </div>

                        <div class="col-lg-6 col-sm-12">
                            <div class="form-group">
                                <label>Password</label>
                                <div class="pass-group">
                                    <input type="password" name="password" class="pass-input" id="password"
                                        placeholder="********">
                                    <span class="fas toggle-password fa-eye-slash"></span>
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-submit me-2">Submit</button>
                            <!-- <button type="reset" class="btn btn-cancel">Cancel</button> -->
                        </div>
                    </div>
                </div>
            </div>
        </form>

    </div>
@endsection
@push('js')
    <script>
        $(document).ready(function() {
            var authToken = localStorage.getItem("authToken");
            $("#updateProfileForm").submit(function(e) {
                e.preventDefault();

                var formData = new FormData(this);


                $.ajax({
                    url: "/api/updateProfile",
                    type: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    headers: {
                        "Authorization": "Bearer " + authToken,
                    },
                    // success: function (response) {
                    //     if (response.status) {
                    //         window.location.reload();
                    //     } else {
                    //         alert("Failed to update profile!");
                    //     }
                    // },
                    // error: function (xhr) {
                    //     console.log(xhr.responseJSON);
                    //     alert("Error updating profile!");
                    // }
                    success: function(response) {
                        if (response.status) {
                            Swal.fire({
                                icon: "success",
                                title: "Profile Updated!",
                                text: response.message,
                                showConfirmButton: false,
                                timer: 2000
                            }).then(() => {
                                window.location.reload();
                            });
                        } else {
                            Swal.fire({
                                icon: "error",
                                title: "Update Failed",
                                text: "Failed to update profile.",
                            });
                        }
                    },
                    error: function(xhr) {
                        console.log(xhr.responseJSON);
                        let errorMessage = "Error updating profile!";

                        if (xhr.responseJSON && xhr.responseJSON.errors) {
                            let errors = xhr.responseJSON.errors;
                            errorMessage = Object.values(errors).flat().join("\n");
                        }

                        Swal.fire({
                            icon: "error",
                            title: "Validation Error",
                            text: errorMessage,
                        });
                    }
                });
            });
        });
    </script>
@endpush
