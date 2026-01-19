<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Profile Form | Nettech Placements</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        :root {
            --primary: #3498db;
            --secondary: #2c3e50;
            --accent: #e74c3c;
            --light: #ecf0f1;
            --dark: #2c3e50;
            --success: #2ecc71;
            --warning: #f39c12;
            --gray: #95a5a6;
            --shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            --transition: all 0.3s ease;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: #f5f7fa;
            color: #333;
            min-height: 100vh;
        }

        /* Header Styles */
        header {
            background: var(--secondary);
            color: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: var(--shadow);
        }

        .logo {
            display: flex;
            align-items: center;
        }

        .logo h1 {
            font-size: 1.8rem;
            margin-left: 10px;
        }

        .logo span {
            color: var(--primary);
        }

     .user-profile {
    position: relative;
    display: inline-block;
    cursor: pointer;
}

.profile-toggle {
    display: flex;
    align-items: center;
}

.user-profile img {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    object-fit: cover;
    margin-right: 10px;
}

.user-profile .info h4 {
    margin: 0;
    font-size: 13px;
    font-weight: 600;
    line-height: 1.2;
}

.user-profile .info p {
    margin: 0;
    font-size: 11px;
    color: #777;
    line-height: 1.2;
}

/* Dropdown */
.dropdown-menu {
    display: none;
    position: absolute;
    top: 100%;
    right: 0;
    background: #fff;
    border-radius: 8px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    padding: 6px 0;
    margin-top: 8px;
    min-width: 150px;
    z-index: 100;
}

.dropdown-item {
    display: flex;
    align-items: center;
    padding: 8px 12px;
    text-decoration: none;
    color: #333;
    font-size: 13px;
    transition: background 0.3s ease, color 0.3s ease;
}

.dropdown-item i {
    margin-right: 6px;
    font-size: 14px;
    color: var(--primary);
}

.dropdown-item:hover {
    background: #f5f5f5;
    color: #007bff;
}

.dropdown-item.text-danger:hover {
    background: #ffeaea;
    color: #dc3545;
}

/* Hover support */
.user-profile:hover .dropdown-menu {
    display: block;
}


        /* Main Content */
        .main-content {
            max-width: 1000px;
            margin: 30px auto;
            padding: 0 20px;
        }

        /* Dashboard Sections */
        .dashboard-section {
            background: white;
            border-radius: 10px;
            padding: 25px;
            box-shadow: var(--shadow);
            margin-bottom: 25px;
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 1px solid #eee;
        }

        .section-header h2 {
            font-size: 1.5rem;
            color: var(--dark);
        }

        /* Form Styles */
        .form-section {
            margin-bottom: 25px;
        }

        .section-title {
            font-size: 1.2rem;
            color: var(--primary);
            padding-bottom: 10px;
            margin-bottom: 20px;
            border-bottom: 2px solid var(--light);
            font-weight: 600;
        }

        .row {
            display: flex;
            flex-wrap: wrap;
            margin: 0 -10px;
        }

        .col {
            flex: 1;
            padding: 0 10px;
            min-width: 250px;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: var(--dark);
        }

        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 16px;
            transition: var(--transition);
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.2);
        }

        textarea.form-control {
            min-height: 100px;
            resize: vertical;
        }

        .input-icon {
            position: relative;
        }

        .input-icon i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--gray);
        }

        .input-icon .form-control {
            padding-left: 45px;
        }

        .btn {
            padding: 12px 25px;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
        }

        .btn:hover {
            background: #2980b9;
        }

        .btn-block {
            display: block;
            width: 100%;
        }

        .required::after {
            content: " *";
            color: var(--accent);
        }

        .upload-area {
            border: 2px dashed #ddd;
            border-radius: 6px;
            padding: 20px;
            text-align: center;
            transition: var(--transition);
            cursor: pointer;
        }

        .upload-area:hover {
            border-color: var(--primary);
        }

        .upload-icon {
            font-size: 40px;
            color: var(--primary);
            margin-bottom: 10px;
        }

        .form-note {
            font-size: 14px;
            color: var(--gray);
            margin-top: 5px;
        }

        select.form-control {
            appearance: none;
            background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 15px center;
            background-size: 16px;
        }

        /* Navigation */
        .profile-nav {
            display: flex;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: var(--shadow);
            margin-bottom: 25px;
        }

        .profile-nav .nav-item {
            padding: 12px 20px;
            text-decoration: none;
            color: #333;
            transition: 0.3s;
            border-bottom: 3px solid transparent;
            flex: 1;
            text-align: center;
        }

        .profile-nav .nav-item.active {
            font-weight: 600;
            color: var(--primary);
            border-bottom: 3px solid var(--primary);
            background: #f9f9f9;
        }

        .tab-content .tab-pane {
            display: none;
        }

        .tab-content .tab-pane.active {
            display: block;
        }

        .nav-item {
            flex: 1;
            text-align: center;
            padding: 15px;
            color: var(--dark);
            text-decoration: none;
            transition: var(--transition);
            border-bottom: 3px solid transparent;
        }

        .nav-item:hover {
            background: #f9f9f9;
        }

        .nav-item.active {
            border-bottom: 3px solid var(--primary);
            color: var(--primary);
            font-weight: 600;
        }

        /* Footer */
        footer {
            text-align: center;
            padding: 20px;
            color: var(--gray);
            font-size: 0.9rem;
            margin-top: 40px;
            border-top: 1px solid #eee;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            header {
                flex-direction: column;
                text-align: center;
                padding: 15px;
            }

            .user-profile {
                margin-top: 15px;
            }

            .col {
                flex: 100%;
            }

            .profile-nav {
                flex-direction: column;
            }
        }
    </style>
</head>

<body>
    <!-- Header -->
    <header>
        <div class="logo">
            <i class="fas fa-graduation-cap fa-2x"></i>
            <h1>Nettech<span>Placements</span></h1>
        </div>
       <div class="user-profile">
    <div class="profile-toggle">
        <img src="{{ asset('storage/' . $student->profile_image) }}" alt="User Profile">
        <div class="info">
            <h4>{{ $student->name }}</h4>
            <p>{{ $student->qualification}}</p>
        </div>
    </div>

    <!-- Dropdown -->
    <div class="dropdown-menu">
        <a href="{{ route('student.dashboard') }}" class="dropdown-item">
            <i class="fas fa-home me-2"></i> Dashboard
        </a>
        <a href="#settings" class="dropdown-item">
            <i class="fas fa-cog me-2"></i> Settings
        </a>
        <form action="{{ route('student.logout') }}" method="POST" class="m-0">
            @csrf
            <button type="submit" class="dropdown-item text-danger w-100 text-start">
                <i class="fas fa-sign-out-alt me-2"></i> Logout
            </button>
        </form>
    </div>
</div>

    </header>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Navigation -->
        <div class="profile-nav">
            <button href="#profile" data-tab="profile" class="nav-item active">Profile</button>
            <button href="#internships" data-tab="internships" class="nav-item">Internships</button>
            <button href="#applications" data-tab="applications" class="nav-item">Applications</button>
            <button href="#settings" data-tab="settings" class="nav-item">Settings</button>
        </div>
        <div class="tab-content">
            <!-- Profile Form Section -->
            <div id="profile" class="tab-pane">
                <div class="dashboard-section">
                    <div class="section-header">
                        <h2>Student Profile</h2>
                        <span>Complete your profile to increase internship opportunities</span>
                    </div>

                    <form id="studentForm" method="POST" action="{{ route('student.updateProfile') }}"
                        enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <!-- Personal Information Section -->
                        <div class="form-section">
                            <h3 class="section-title">Personal Information</h3>
                            <div class="row">
                                <div class="col">
                                    <div class="form-group">
                                        <label for="name" class="required">Full Name</label>
                                        <div class="input-icon">
                                            <i class="fas fa-user"></i>
                                            <input type="text" id="name" name="name" class="form-control"
                                                placeholder="Enter your full name" required
                                                value="{{ old('name', $student->name) }}">
                                        </div>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="form-group">
                                        <label for="email" class="required">Email Address</label>
                                        <div class="input-icon">
                                            <i class="fas fa-envelope"></i>
                                            <input type="email" id="email" name="email" class="form-control"
                                                placeholder="Enter your email" required
                                                value="{{ old('email', $student->email) }}">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col">
                                    <div class="form-group">
                                        <label for="mobile" class="required">Mobile Number</label>
                                        <div class="input-icon">
                                            <i class="fas fa-phone"></i>
                                            <input type="tel" id="mobile" name="mobile" class="form-control"
                                                placeholder="Enter your mobile number" required
                                                value="{{ old('mobile', $student->mobile) }}">
                                        </div>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="form-group">
                                        <label for="dob">Date of Birth</label>
                                        <div class="input-icon">
                                            <i class="fas fa-calendar"></i>
                                            <input type="date" id="dob" name="dob"
                                                value="{{ old('dob', $student->dob) }}" class="form-control">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col">
                                    <div class="form-group">
                                        <label for="gender">Gender</label>
                                        <select id="gender" name="gender" class="form-control">
                                            <option value="">Select Gender</option>
                                            <option value="male"
                                                {{ old('gender', $student->gender) == 'male' ? 'selected' : '' }}>Male
                                            </option>
                                            <option value="female"
                                                {{ old('gender', $student->gender) == 'female' ? 'selected' : '' }}>
                                                Female
                                            </option>
                                            <option value="other"
                                                {{ old('gender', $student->gender) == 'other' ? 'selected' : '' }}>
                                                Other
                                            </option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="form-group">
                                        <label for="address">Address</label>
                                        <div class="input-icon">
                                            <i class="fas fa-map-marker-alt"></i>
                                            <input type="text" id="address" name="address"
                                                value="{{ old('address', $student->address) }}"class="form-control"
                                                placeholder="Enter your address">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Educational Information Section -->
                        <div class="form-section">
                            <h3 class="section-title">Educational Information</h3>
                            <div class="row">
                                <div class="col">
                                    <div class="form-group">
                                        <label for="qualification">Highest Qualification</label>
                                        <select id="qualification" name="qualification" class="form-control">
                                            <option value="">Select Qualification</option>
                                            <option value="highschool"
                                                {{ old('qualification', $student->qualification) == 'highschool' ? 'selected' : '' }}>
                                                High School</option>
                                            <option value="diploma"
                                                {{ old('qualification', $student->qualification) == 'diploma' ? 'selected' : '' }}>
                                                Diploma</option>
                                            <option value="bachelor"
                                                {{ old('qualification', $student->qualification) == 'bachelor' ? 'selected' : '' }}>
                                                Bachelor's Degree</option>
                                            <option value="master"
                                                {{ old('qualification', $student->qualification) == 'master' ? 'selected' : '' }}>
                                                Master's Degree</option>
                                            <option value="phd"
                                                {{ old('qualification', $student->qualification) == 'phd' ? 'selected' : '' }}>
                                                PhD</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="form-group">
                                        <label for="passing_year">Passing Year</label>
                                        <input type="number" id="passing_year" name="passing_year"
                                            value="{{ old('passing_year', $student->passing_year) }}" min="1990"
                                            max="2030" class="form-control" placeholder="Enter passing year">
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col">
                                    <div class="form-group">
                                        <label for="college_name">College/University Name</label>
                                        <div class="input-icon">
                                            <i class="fas fa-university"></i>
                                            <input type="text" id="college_name" name="college_name"
                                                value="{{ old('college_name', $student->college_name) }}"
                                                class="form-control" placeholder="Enter college/university name">
                                        </div>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="form-group">
                                        <label for="skills">Skills</label>
                                        <div class="input-icon">
                                            <i class="fas fa-tools"></i>
                                            <input type="text" id="skills" name="skills"
                                                value="{{ old('skills', $student->skills) }}" class="form-control"
                                                placeholder="e.g. Java, Python, Web Design">
                                        </div>
                                        <p class="form-note">Separate skills with commas</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Professional Links Section -->
                        <div class="form-section">
                            <h3 class="section-title">Professional Links</h3>
                            <div class="row">
                                <div class="col">
                                    <div class="form-group">
                                        <label for="linkedin_url">LinkedIn Profile</label>
                                        <div class="input-icon">
                                            <i class="fab fa-linkedin"></i>
                                            <input type="url" id="linkedin_url" name="linkedin_url"
                                                value="{{ old('linkedin_url', $student->linkedin_url) }}"
                                                class="form-control"
                                                placeholder="https://linkedin.com/in/yourprofile">
                                        </div>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="form-group">
                                        <label for="website">Personal Website/Blog</label>
                                        <div class="input-icon">
                                            <i class="fas fa-globe"></i>
                                            <input type="url" id="website" name="website"
                                                value="{{ old('website', $student->website) }}" class="form-control"
                                                placeholder="https://yourwebsite.com">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Documents Section -->
                        <div class="form-section">
                            <h3 class="section-title">Documents</h3>
                            <div class="row">
                                <!-- Resume Upload -->
                                <div class="col">
                                    <div class="form-group">
                                        <label for="resume">Upload Resume</label>
                                        <div class="upload-area" id="resumeArea">
                                            <div class="upload-icon">
                                                <i class="fas fa-file-pdf"></i>
                                            </div>
                                            <p>Drag & drop your resume here or
                                                <span style="color: var(--primary); font-weight: 500;">browse</span>
                                            </p>
                                            <p class="form-note">Max file size: 5MB (PDF, DOC, DOCX)</p>
                                            <input type="file" id="resume" name="resume"
                                                accept=".pdf,.doc,.docx" style="display: none;">
                                        </div>

                                        {{-- Show uploaded resume --}}
                                        @if (!empty($student->resume))
                                            <div class="mt-3">
                                                @if (Str::endsWith($student->resume, '.pdf'))
                                                    <iframe src="{{ asset('storage/' . $student->resume) }}"
                                                        width="100%" height="300px"></iframe>
                                                @else
                                                    <a href="{{ asset('storage/' . $student->resume) }}"
                                                        target="_blank" class="btn btn-sm btn-primary">
                                                        Download Resume
                                                    </a>
                                                @endif
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                <!-- Profile Image Upload -->
                                <div class="col">
                                    <div class="form-group">
                                        <label for="profile_image">Profile Image</label>
                                        <div class="upload-area" id="imageArea">
                                            <div class="upload-icon">
                                                <i class="fas fa-image"></i>
                                            </div>
                                            <p>Drag & drop your photo here or
                                                <span style="color: var(--primary); font-weight: 500;">browse</span>
                                            </p>
                                            <p class="form-note">Max file size: 2MB (JPG, PNG)</p>
                                            <input type="file" id="profile_image" name="profile_image"
                                                accept=".jpg,.jpeg,.png" style="display: none;">
                                        </div>

                                        {{-- Show uploaded profile image --}}
                                        @if (!empty($student->profile_image))
                                            <div class="mt-3">
                                                <img src="{{ asset('storage/' . $student->profile_image) }}"
                                                    alt="Profile Image" style="max-width: 150px; border-radius: 8px;">
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>


                        <button type="submit" class="btn btn-block">Save Profile</button>
                    </form>
                </div>
            </div>
            <div id="internships" class="tab-pane">
                <h3>Internships</h3>
                <p>Available internships will appear here.</p>
            </div>
            <div id="applications" class="tab-pane">
                <h3>Applications</h3>
                <p>Your applied internships will show here.</p>
            </div>
            <div id="settings" class="tab-pane">
                <h3>Settings</h3>
                <p>Update your account settings here.</p>
            </div>

        </div>
    </div>

    <!-- Footer -->
    <footer>
        <p>© 2023 Nettech Placements Student Portal. All rights reserved.</p>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const fileInputs = document.querySelectorAll('input[type="file"]');
            const uploadAreas = document.querySelectorAll('.upload-area');


            uploadAreas.forEach((area, index) => {
                area.addEventListener('click', () => {
                    fileInputs[index].click();
                });
            });


            uploadAreas.forEach(area => {
                area.addEventListener('dragover', (e) => {
                    e.preventDefault();
                    area.style.borderColor = 'var(--primary)';
                    area.style.backgroundColor = 'rgba(52, 152, 219, 0.1)';
                });

                area.addEventListener('dragleave', () => {
                    area.style.borderColor = '#ddd';
                    area.style.backgroundColor = 'transparent';
                });

                area.addEventListener('drop', (e) => {
                    e.preventDefault();
                    area.style.borderColor = '#ddd';
                    area.style.backgroundColor = 'transparent';

                    if (e.dataTransfer.files.length) {
                        const fileInput = area.querySelector('input[type="file"]');
                        fileInput.files = e.dataTransfer.files;

                        // Update UI to show file was selected
                        area.querySelector('p').textContent =
                            `File selected: ${e.dataTransfer.files[0].name}`;
                    }
                });
            });
        });
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            @if (session('success'))
                Swal.fire({
                    icon: 'success',
                    title: 'Success',
                    text: "{{ session('success') }}",
                    timer: 2500,
                    showConfirmButton: false
                });
            @endif

            @if (session('error'))
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: "{{ session('error') }}",
                });
            @endif
        });
    </script>
    <script>
        document.querySelectorAll('.profile-nav .nav-item').forEach(item => {
            item.addEventListener('click', function(e) {
                // If it's dashboard, allow normal link navigation
                if (this.getAttribute('href').includes('student.dashboard')) {
                    return; // do nothing, let Laravel handle it
                }

                e.preventDefault();

                // Remove active class from all tabs
                document.querySelectorAll('.profile-nav .nav-item')
                    .forEach(link => link.classList.remove('active'));
                document.querySelectorAll('.tab-content .tab-pane')
                    .forEach(tab => tab.classList.remove('active'));

                // Add active class to clicked tab and related content
                this.classList.add('active');
                document.querySelector(this.getAttribute('href')).classList.add('active');
            });
        });

        // Show Profile tab by default
        document.querySelector('#profile').classList.add('active');
    </script>


</body>

</html>
