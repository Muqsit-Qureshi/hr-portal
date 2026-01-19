<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nettech Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --student-primary: #4a6cf7;
            --student-secondary: #6f42c1;
            --hr-primary: #0dcaf0;
            --hr-secondary: #20c997;
            --dark-bg: #1e2a4a;
            --light-bg: #f8f9fc;
            --card-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .portal-container {
            width: 100%;
            max-width: 1100px;
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: var(--card-shadow);
            display: flex;
            flex-direction: column;
        }

        @media (min-width: 992px) {
            .portal-container {
                flex-direction: row;
                min-height: 650px;
            }
        }

        .welcome-section {
            background: linear-gradient(135deg, var(--dark-bg) 0%, #2c3e50 100%);
            color: white;
            padding: 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            text-align: center;
        }

        @media (min-width: 992px) {
            .welcome-section {
                width: 40%;
            }
        }

        .welcome-content {
            max-width: 400px;
            margin: 0 auto;
        }

        .logo {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .welcome-image {
            margin: 30px 0;
            max-width: 100%;
            height: auto;
        }

        .form-section {
            padding: 40px;
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .form-container {
            max-width: 450px;
            margin: 0 auto;
            width: 100%;
        }

        .portal-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .portal-icon {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            font-size: 32px;
        }

        .student-icon {
            background: rgba(74, 108, 247, 0.1);
            color: var(--student-primary);
        }

        .hr-icon {
            background: rgba(13, 202, 240, 0.1);
            color: var(--hr-primary);
        }

        .portal-title {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .portal-subtitle {
            color: #6c757d;
            font-size: 16px;
        }

        .form-floating {
            margin-bottom: 20px;
        }

        .form-floating>label {
            padding-left: 45px;
        }

        .input-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #6c757d;
            z-index: 5;
        }

        .form-control {
            padding-left: 45px;
            height: 55px;
            border-radius: 10px;
            border: 1px solid #e2e8f0;
            transition: all 0.3s;
        }

        .form-control:focus {
            box-shadow: 0 0 0 3px rgba(74, 108, 247, 0.15);
            border-color: var(--student-primary);
        }

        .password-toggle {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #6c757d;
        }

        .btn {
            height: 55px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 16px;
            transition: all 0.3s;
        }

        .btn-student {
            background: linear-gradient(135deg, var(--student-primary) 0%, var(--student-secondary) 100%);
            border: none;
            color: white;
        }

        .btn-hr {
            background: linear-gradient(135deg, var(--hr-primary) 0%, var(--hr-secondary) 100%);
            border: none;
            color: white;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .form-footer {
            text-align: center;
            margin-top: 20px;
        }

        .toggle-link {
            color: var(--student-primary);
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s;
        }

        .hr-mode .toggle-link {
            color: var(--hr-primary);
        }

        .toggle-link:hover {
            text-decoration: underline;
        }

        .role-switch {
            display: flex;
            align-items: center;
            justify-content: center;
            margin-top: 20px;
            gap: 10px;
            padding: 12px;
            background-color: #f8f9fa;
            border-radius: 10px;
        }

        .role-text {
            color: #6c757d;
            font-size: 14px;
        }

        .switch {
            position: relative;
            display: inline-block;
            width: 50px;
            height: 24px;
        }

        .switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }

        .slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: var(--student-primary);
            transition: .4s;
            border-radius: 34px;
        }

        .slider:before {
            position: absolute;
            content: "";
            height: 16px;
            width: 16px;
            left: 4px;
            bottom: 4px;
            background-color: white;
            transition: .4s;
            border-radius: 50%;
        }

        input:checked+.slider {
            background-color: var(--hr-primary);
        }

        input:checked+.slider:before {
            transform: translateX(26px);
        }

        .form-divider {
            display: flex;
            align-items: center;
            margin: 25px 0;
            color: #6c757d;
        }

        .form-divider::before,
        .form-divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: #e2e8f0;
        }

        .form-divider span {
            padding: 0 15px;
            font-size: 14px;
        }

        /* Animation for form switching */
        .form-content {
            transition: opacity 0.3s ease;
        }

        .fade-out {
            opacity: 0;
        }

        .fade-in {
            opacity: 1;
        }
    </style>
</head>
@if ($errors->any())
    <div class="alert alert-danger mt-3">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<body>
    <div class="portal-container">
        <!-- Welcome Section -->
        <div class="welcome-section">
            <div class="welcome-content">
                <div class="logo">
                    <i class="fas fa-graduation-cap"></i>
                    <span>Nettech</span>
                </div>
                <h2>Welcome to Nettech Placement Portal</h2>
                <p>Access your educational resources, connect with peers, and manage your academic journey all in one
                    place.</p>
                <img src="{{ asset('storage/images/nettechlogo.png') }}" alt="Education Illustration"
                    class="welcome-image">
                <p class="mt-3">Select your role and sign in to access your personalized dashboard.</p>
            </div>
        </div>

        <!-- Form Section -->
        <div class="form-section">
            <div class="form-container">
                <!-- Student Login Form -->
                <div id="studentLoginForm" class="form-content">
                    <div class="portal-header">
                        <div class="portal-icon student-icon">
                            <i class="fas fa-graduation-cap"></i>
                        </div>
                        <h2 class="portal-title">Student Login</h2>
                        <p class="portal-subtitle">Sign in to access your student dashboard</p>
                    </div>
                    <form method="POST" action="{{ route('student.login') }}">
                          @csrf
                        <div class="form-floating">
                            <input type="email" class="form-control" id="studentEmail" name="email" placeholder="name@example.com"
                                required>
                            <label for="studentEmail">Email address</label>
                        </div>

                        <div class="form-floating">
                            <input type="password" class="form-control" id="studentPassword" name="password" placeholder="Password"
                                required>
                            <label for="studentPassword">Password</label>
                            <i class="fas fa-eye-slash password-toggle"
                                onclick="togglePassword('studentPassword', this)"></i>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div class="form-check">
                                {{-- <input class="form-check-input" type="checkbox" id="rememberStudent">
                            <label class="form-check-label" for="rememberStudent">Remember me</label> --}}
                            </div>
                            <a href="#" class="text-decoration-none">Forgot Password?</a>
                        </div>

                        <button class="btn btn-student w-100 mb-4">Login to Account</button>
                    </form>
                    <div class="form-footer">
                        <p class="role-text">Don't have an account? <span class="toggle-link"
                                onclick="showStudentSignup()">Sign Up</span></p>
                    </div>

                    <div class="form-divider"><span>or</span></div>

                    <div class="role-switch">
                        <span class="role-text">Student</span>
                        <label class="switch">
                            <input type="checkbox" id="roleSwitch" onchange="toggleRole()">
                            <span class="slider"></span>
                        </label>
                        <span class="role-text">HR</span>
                    </div>
                </div>

                <!-- Student Signup Form -->
                <div id="studentSignupForm" class="form-content d-none">
                    <div class="portal-header">
                        <div class="portal-icon student-icon">
                            <i class="fas fa-user-graduate"></i>
                        </div>
                        <h2 class="portal-title">Student Registration</h2>
                        <p class="portal-subtitle">Create your student account</p>
                    </div>
                    <form method="POST" action="{{ route('student.register') }}">
                        @csrf
                        <div class="form-floating">
                            <input type="text" class="form-control" id="studentname" name="name"
                                placeholder="User Name" required>
                            <label for="studentname">User Name</label>
                        </div>

                        <div class="form-floating">
                            <input type="email" class="form-control" id="studentSignupEmail" name="email"
                                placeholder="name@example.com" required>
                            <label for="studentSignupEmail">Email address</label>
                        </div>

                        <div class="form-floating">
                            <input type="tel" class="form-control" id="studentSignupMobile" name="mobile"
                                placeholder="Mobile Number" required>
                            <label for="studentSignupMobile">Mobile Number</label>
                        </div>

                        <div class="form-floating">
                            <input type="password" class="form-control" id="studentSignupPassword" name="password"
                                placeholder="Password" required>
                            <label for="studentSignupPassword">Password</label>
                            <i class="fas fa-eye-slash password-toggle"
                                onclick="togglePassword('studentSignupPassword', this)"></i>
                        </div>

                        <div class="form-check mb-4">
                            <input class="form-check-input" type="checkbox" id="termsStudent" required>
                            <label class="form-check-label" for="termsStudent">I agree to the <a href="#"
                                    class="text-decoration-none">Terms & Conditions</a></label>
                        </div>

                        <button class="btn btn-student w-100 mb-4">Create Account</button>
                    </form>

                    <div class="form-footer">
                        <p class="role-text">Already have an account? <span class="toggle-link"
                                onclick="showStudentLogin()">Sign In</span></p>
                    </div>

                    <div class="form-divider"><span>or</span></div>

                    <div class="role-switch">
                        <span class="role-text">Student</span>
                        <label class="switch">
                            <input type="checkbox" id="roleSwitchSignup" onchange="toggleRole()">
                            <span class="slider"></span>
                        </label>
                        <span class="role-text">HR</span>
                    </div>
                </div>

                <!-- HR Login Form -->
                <div id="hrLoginForm" class="form-content d-none">
                    <div class="portal-header">
                        <div class="portal-icon hr-icon">
                            <i class="fas fa-briefcase"></i>
                        </div>
                        <h2 class="portal-title">HR Login</h2>
                        <p class="portal-subtitle">Sign in to access your HR dashboard</p>
                    </div>
                    <form method="POST" action="{{ route('hr.login') }}">
                        @csrf
                        <div class="form-floating">

                            <input type="email" class="form-control" name="email" id="hrEmail"
                                placeholder="name@example.com" required>
                            <label for="hrEmail">Email address</label>
                        </div>

                        <div class="form-floating">

                            <input type="password" class="form-control" name="password" id="hrPassword"
                                placeholder="Password" required>
                            <label for="hrPassword">Password</label>
                            <i class="fas fa-eye-slash password-toggle"
                                onclick="togglePassword('hrPassword', this)"></i>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div class="form-check">
                                {{-- <input class="form-check-input" type="checkbox" id="rememberHr">
                                <label class="form-check-label" for="rememberHr">Remember me</label> --}}
                            </div>
                            <a href="#" class="text-decoration-none">Forgot Password?</a>
                        </div>

                        <button class="btn btn-hr w-100 mb-4">Login to Account</button>
                    </form>
                    <div class="form-footer">
                        <p class="role-text">Don't have an account? <span class="toggle-link"
                                onclick="showHrSignup()">Sign Up</span></p>
                    </div>

                    <div class="form-divider"><span>or</span></div>

                    <div class="role-switch">
                        <span class="role-text">HR</span>
                        <label class="switch">
                            <input type="checkbox" id="roleSwitchHr" onchange="toggleRole()" checked>
                            <span class="slider"></span>
                        </label>
                        <span class="role-text">Student</span>
                    </div>
                </div>

                <!-- HR Signup Form -->

                <div id="hrSignupForm" class="form-content d-none">
                    <div class="portal-header">
                        <div class="portal-icon hr-icon">
                            <i class="fas fa-user-tie"></i>
                        </div>
                        <h2 class="portal-title">HR Registration</h2>
                        <p class="portal-subtitle">Create your HR account</p>
                    </div>
                    <form method="POST" action="{{ route('hr.register') }}">
                        @csrf
                        <div class="form-floating">
                            <input type="text" class="form-control" id="hrname" name="name"
                                placeholder="User Name" required>
                            <label for="hrname">User Name</label>
                        </div>

                        <div class="form-floating">
                            <input type="email" class="form-control" id="hrSignupEmail" name="email"
                                placeholder="name@example.com" required>
                            <label for="hrSignupEmail">Email address</label>
                        </div>

                        <div class="form-floating">
                            <input type="tel" class="form-control" id="hrSignupMobile" name="mobile"
                                placeholder="Mobile Number" required>
                            <label for="hrSignupMobile">Mobile Number</label>
                        </div>

                        <div class="form-floating">
                            <input type="password" class="form-control" id="hrSignupPassword" name="password"
                                placeholder="Password" required>
                            <label for="hrSignupPassword">Password</label>
                            <i class="fas fa-eye-slash password-toggle"
                                onclick="togglePassword('hrSignupPassword', this)"></i>
                        </div>

                        <div class="form-check mb-4">
                            <input class="form-check-input" type="checkbox" id="termsHr" required>
                            <label class="form-check-label" for="termsHr">I agree to the <a href="#"
                                    class="text-decoration-none">Terms & Conditions</a></label>
                        </div>

                        <button type="submit" class="btn btn-hr w-100 mb-4">Create Account</button>
                    </form>
                    <div class="form-footer">
                        <p class="role-text">Already have an account? <span class="toggle-link"
                                onclick="showHrLogin()">Sign In</span></p>
                    </div>

                    <div class="form-divider"><span>or</span></div>

                    <div class="role-switch">
                        <span class="role-text">HR</span>
                        <label class="switch">
                            <input type="checkbox" id="roleSwitchHrSignup" onchange="toggleRole()" checked>
                            <span class="slider"></span>
                        </label>
                        <span class="role-text">Student</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Toggle password visibility
        function togglePassword(inputId, icon) {
            const passwordInput = document.getElementById(inputId);

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                icon.classList.replace('fa-eye-slash', 'fa-eye');
            } else {
                passwordInput.type = 'password';
                icon.classList.replace('fa-eye', 'fa-eye-slash');
            }
        }

        // Toggle between student and HR
        function toggleRole() {
            const studentLogin = document.getElementById('studentLoginForm');
            const studentSignup = document.getElementById('studentSignupForm');
            const hrLogin = document.getElementById('hrLoginForm');
            const hrSignup = document.getElementById('hrSignupForm');

            if (studentLogin.classList.contains('d-none') && studentSignup.classList.contains('d-none')) {
                // Currently showing HR, switch to Student
                if (!hrLogin.classList.contains('d-none')) {
                    hrLogin.classList.add('d-none');
                    studentLogin.classList.remove('d-none');
                } else {
                    hrSignup.classList.add('d-none');
                    studentSignup.classList.remove('d-none');
                }
            } else {
                // Currently showing Student, switch to HR
                if (!studentLogin.classList.contains('d-none')) {
                    studentLogin.classList.add('d-none');
                    hrLogin.classList.remove('d-none');
                } else {
                    studentSignup.classList.add('d-none');
                    hrSignup.classList.remove('d-none');
                }
            }
        }

        // Student form toggle functions
        function showStudentSignup() {
            document.getElementById('studentLoginForm').classList.add('d-none');
            document.getElementById('studentSignupForm').classList.remove('d-none');
        }

        function showStudentLogin() {
            document.getElementById('studentSignupForm').classList.add('d-none');
            document.getElementById('studentLoginForm').classList.remove('d-none');
        }

        // HR form toggle functions
        function showHrSignup() {
            document.getElementById('hrLoginForm').classList.add('d-none');
            document.getElementById('hrSignupForm').classList.remove('d-none');
        }

        function showHrLogin() {
            document.getElementById('hrSignupForm').classList.add('d-none');
            document.getElementById('hrLoginForm').classList.remove('d-none');
        }

        // Form submission handlers
        // document.querySelectorAll('form').forEach(form => {
        //     form.addEventListener('submit', function(e) {
        //         e.preventDefault();
        //         const formType = this.querySelector('.portal-title').textContent;
        //         alert(`${formType} functionality would be implemented here.`);
        //     });
        // });
    </script>
</body>

</html>
