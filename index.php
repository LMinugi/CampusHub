<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modern Login Page</title>

    <!-- Bootstrap 5 CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- FontAwesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Embedded CSS Styling -->
    <style>
        /* Smooth Gradient Background */
        body {
            background: linear-gradient(135deg, #e0eafc 0%, #cfdef3 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        /* Card Custom Adjustments */
        .login-card {
            border-radius: 16px;
            background-color: #ffffff;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .login-card:hover {
            transform: translateY(-5px);
        }

        /* Icon Box Styling */
        .login-icon {
            background-color: #f0f4f8;
            width: 60px;
            height: 60px;
            line-height: 60px;
            border-radius: 50%;
            display: inline-block;
        }

        /* Input field focus glow effects */
        .form-control:focus {
            box-shadow: none;
            border-color: #ced4da;
        }

        .input-group:focus-within .input-group-text,
        .input-group:focus-within .form-control {
            border-color: #86b7fe;
            background-color: #fff !important;
        }

        /* Button Hover Animation */
        .btn-primary {
            background-color: #3b82f6;
            border: none;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background-color: #1d4ed8;
            transform: scale(1.02);
        }
    </style>
</head>

<body class="d-flex align-items-center justify-content-center min-vh-100">

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5 col-lg-4">
                <div class="card login-card shadow-lg border-0 p-4">
                    <div class="card-body">

                        <!-- Logo / Title -->
                        <div class="text-center mb-4">
                            <div class="login-icon mb-2">
                                <i class="fa-solid fa-lock text-primary fa-2x"></i>
                            </div>
                            <h3 class="fw-bold text-dark">Signup</h3>
                            <p class="text-muted small">Please enter your details to sign in</p>
                        </div>

                        <!-- Login Form -->
                        <form id="loginForm" novalidate>

                           
                            <!-- first name -->
                            <div class="mb-3">
                                <label for="fname" class="form-label small fw-bold">First name</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0">
                                        <i class="fa-regular fa-envelope text-muted"></i>
                                    </span>
                                    <input type="input" class="form-control bg-light border-start-0" id="fname" placeholder="name@example.com" required>
                                    <div class="invalid-feedback">Please enter a First name.</div>
                                </div>
                            </div>

                            <!-- last name -->
                            <div class="mb-3">
                                <label for="lname" class="form-label small fw-bold">Password</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0">
                                        <i class="fa-solid fa-key text-muted"></i>
                                    </span>
                                    <input type="input" class="form-control bg-light border-start-0 border-end-0" id="password" placeholder="••••••••" required>
                                    <span class="input-group-text bg-light border-start-0" id="togglePassword" style="cursor: pointer;">
                                        <i class="fa-regular fa-eye text-muted"></i>
                                    </span>
                                    <div class="invalid-feedback">Password cannot be empty.</div>
                                </div>
                            </div>


                           
                            <!-- institute -->
                            <div class="mb-3">
                                <label for="email" class="form-label small fw-bold">Email Address</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0">
                                        <i class="fa-regular fa-envelope text-muted"></i>
                                    </span>
                                    <input type="email" class="form-control bg-light border-start-0" id="email" placeholder="name@example.com" required>
                                    <div class="invalid-feedback">Please enter a valid email.</div>
                                </div>
                            </div>

                            <!-- Password Input -->
                            <div class="mb-3">
                                <label for="password" class="form-label small fw-bold">Password</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0">
                                        <i class="fa-solid fa-key text-muted"></i>
                                    </span>
                                    <input type="password" class="form-control bg-light border-start-0 border-end-0" id="password" placeholder="••••••••" required>
                                    <span class="input-group-text bg-light border-start-0" id="togglePassword" style="cursor: pointer;">
                                        <i class="fa-regular fa-eye text-muted"></i>
                                    </span>
                                    <div class="invalid-feedback">Password cannot be empty.</div>
                                </div>
                            </div>


                            <!-- Submit Button -->
                            <button type="submit" class="btn btn-primary w-100 fw-bold py-2 shadow-sm" onclick="student_signup();">Sign In</button>
                        </form>

                        <!-- Footer Link -->
                        <div class="text-center mt-4">
                            <p class="text-muted small mb-0">Don't have an account? <a href="#" class="text-decoration-none fw-bold text-primary">Sign Up</a></p>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Embedded JavaScript Validation and Interactions -->
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const form = document.getElementById("loginForm");
            const passwordInput = document.getElementById("password");
            const togglePassword = document.getElementById("togglePassword");

            // 1. Bootstrap Validation Integration
            form.addEventListener("submit", function(event) {
                if (!form.checkValidity()) {
                    event.preventDefault();
                    event.stopPropagation();
                } else {
                    event.preventDefault(); // Pages reload eka nawattanna (Real app ekedi meka ain කරන්න)
                    alert("Form Validation Successful! Logging in...");
                }
                form.classList.add("was-validated");
            }, false);

            // 2. Hide / Show Password Toggle Function
            togglePassword.addEventListener("click", function() {
                const icon = this.querySelector("i");
                if (passwordInput.type === "password") {
                    passwordInput.type = "text";
                    icon.classList.remove("fa-regular", "fa-eye");
                    icon.classList.add("fa-solid", "fa-eye-slash");
                } else {
                    passwordInput.type = "password";
                    icon.classList.remove("fa-solid", "fa-eye-slash");
                    icon.classList.add("fa-regular", "fa-eye");
                }
            });
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js" integrity="sha384-G/EV+4j2dNv+tEPo3++6LCgdCROaejBqfUeNjuKAiuXbjrxilcCdDz6ZAVfHWe1Y" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</body>

</html>