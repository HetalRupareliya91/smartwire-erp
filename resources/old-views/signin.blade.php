<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    <meta name="description" content="POS - Bootstrap Admin Template">
    <meta name="keywords"
        content="admin, estimates, bootstrap, business, corporate, creative, invoice, html5, responsive, Projects">
    <meta name="author" content="Dreamguys - Bootstrap Admin Template">
    <meta name="robots" content="noindex, nofollow">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login</title>

    <link rel="shortcut icon" type="image/x-icon" href="https://fableadtechnolabs.com/favicon-192x192.webp">

    <link rel="stylesheet" href="{{ asset('admin/assets/css/bootstrap.min.css') }}">

    <link rel="stylesheet" href="admin/assets/plugins/fontawesome/css/fontawesome.min.css">
    <link rel="stylesheet" href="admin/assets/plugins/fontawesome/css/all.min.css">

    <link rel="stylesheet" href="admin/assets/css/style.css">
    <style>
        .logo-img {
            margin-left: 9rem;
        }
        @media screen and (max-width: 768px) {
            .login-wrapper .login-content {
                width: 90% !important;
            }
            .logo-img {
                margin-left: 0 !important;
            }
        }
    </style>
</head>
@php
use App\Models\Setting;
$settings = Setting::first();
@endphp

<body class="account-page">

    <div class="main-wrapper">
        <div class="account-content">
            <div class="login-wrapper">
                <div class="login-content">
                    <div class="login-userset">
                        <div class="login-logo">
                            <img src="{{ '/storage/'.$settings->logo ?? 'https://fableadtechnolabs.com/static/media/250x150%20(1).b3f5a4db48c7770366ef.webp'}}"
                                alt="img" class="logo-img">
                        </div>
                        <div class="login-userheading">
                            <h3>Sign In</h3>
                            <h4>Please login to your account</h4>
                        </div>
                        <form id="loginForm">
                            <div class="form-login">
                                <label>Email</label>
                                <div class="form-addons">
                                    <input type="text" id="email" placeholder="Enter your email address">
                                    <img src="admin/assets/img/icons/mail.svg" alt="img">
                                </div>
                                <small id="emailError" class="text-danger"></small>
                            </div>

                            <div class="form-login">
                                <label>Password</label>
                                <div class="pass-group">
                                    <input type="password" id="password" class="pass-input"
                                        placeholder="Enter your password">
                                    <span class="fas toggle-password fa-eye-slash"></span>
                                </div>
                                <small id="passwordError" class="text-danger"></small>
                            </div>

                            <div class="form-login">
                                <div class="alreadyuser">
                                    <!-- <h4><a href="forgetpassword.html" class="hover-a">Forgot Password?</a></h4> -->
                                </div>
                            </div>

                            <div class="form-login">
                                <button type="submit" class="btn btn-login">Sign In</button>
                            </div>

                            <div id="loginMessage" class="text-danger"></div>
                        </form>

                    </div>
                </div>
                <!-- <div class="login-img">
                    <img src="admin/assets/img/login.jpg" alt="img">
                </div> -->
            </div>
        </div>
    </div>
    <footer style="text-align: center; padding: 10px 0; background-color: #f4f4f4; height: 50px;">
        <h1 style="font-size: 14px; font-weight: 600;">© <?= date('Y') ?> Copyright - Fablead Developers Technolab</h1>
    </footer>

    <script src="admin/assets/js/jquery-3.6.0.min.js"></script>

    <script src="admin/assets/js/feather.min.js"></script>

    <script src="admin/assets/js/bootstrap.bundle.min.js"></script>

    <script src="admin/assets/js/script.js"></script>

    <script>
        $(document).ready(function() {
            $("#loginForm").submit(function(e) {
                e.preventDefault(); // Prevent default form submission

                // Get input values
                let email = $("#email").val().trim();
                let password = $("#password").val().trim();

                // Reset error messages
                $("#emailError").text("");
                $("#passwordError").text("");
                $("#loginMessage").text("");

                // Basic validation
                if (email === "") {
                    $("#emailError").text("Email is required.");
                    return;
                }
                if (password === "") {
                    $("#passwordError").text("Password is required.");
                    return;
                }

                // Get submit button
                let $submitBtn = $("#loginForm button[type='submit']");
                let originalContent = $submitBtn.html();

                // Show spinner and disable button
                $submitBtn.html('<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Logging in...')
                    .prop("disabled", true);

                // AJAX request
                $.ajax({
                    url: "/", // Laravel API route
                    type: "POST",
                    data: {
                        email: email,
                        password: password,
                        _token: $('meta[name="csrf-token"]').attr('content'),
                    },
                    success: function(response) {
                        if (response.token) {
                            // Store token in local storage or cookies
                            localStorage.setItem("authToken", response.token);

                            // Redirect to dashboard
                            location.reload();
                            window.location.href = "/dashboard";
                        }
                    },
                    error: function(xhr) {
                        let errorMessage = "Invalid credentials. Please try again.";
                        if (xhr.responseJSON && xhr.responseJSON.error) {
                            errorMessage = xhr.responseJSON.error;
                        }
                        $("#loginMessage").text(errorMessage);
                    },
                    complete: function() {
                        // Reset button
                        $submitBtn.html(originalContent).prop("disabled", false);
                    }
                });
            });
        });
    </script>
</body>

</html>