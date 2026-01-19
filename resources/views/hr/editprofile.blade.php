<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit HR Profile</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&family=Poppins:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #2c3e50;
            --secondary: #3498db;
            --accent: #e74c3c;
            --light: #ecf0f1;
            --dark: #2c3e50;
            --success: #2ecc71;
            --text: #34495e;
            --card-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f5f7fa;
            color: var(--text);
            line-height: 1.6;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        
        header {
            background: linear-gradient(120deg, var(--primary), var(--secondary));
            color: white;
            padding: 25px 0;
            border-radius: 0 0 10px 10px;
            box-shadow: var(--card-shadow);
            margin-bottom: 30px;
        }
        
        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .logo {
            font-family: 'Montserrat', sans-serif;
            font-weight: 700;
            font-size: 28px;
        }
        
        .logo span {
            color: var(--accent);
        }
        
        nav ul {
            display: flex;
            list-style: none;
        }
        
        nav ul li {
            margin-left: 25px;
        }
        
        nav ul li a {
            color: white;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        nav ul li a:hover {
            color: var(--accent);
        }
        
        .page-title {
            font-family: 'Montserrat', sans-serif;
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 30px;
            color: var(--dark);
            display: flex;
            align-items: center;
        }
        
        .page-title i {
            margin-right: 10px;
            color: var(--secondary);
        }
        
        .edit-profile-container {
            display: grid;
            grid-template-columns: 1fr 2fr;
            gap: 25px;
            margin-bottom: 30px;
        }
        
        .card {
            background: white;
            border-radius: 12px;
            box-shadow: var(--card-shadow);
            padding: 25px;
            transition: transform 0.3s ease;
        }
        
        .card:hover {
            transform: translateY(-5px);
        }
        
        .profile-card {
            text-align: center;
        }
        
        .profile-img-container {
            position: relative;
            width: 150px;
            height: 150px;
            margin: 0 auto 20px;
        }
        
        .profile-img {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            object-fit: cover;
            border: 5px solid var(--light);
            box-shadow: var(--card-shadow);
        }
        
        .change-img-btn {
            position: absolute;
            bottom: 5px;
            right: 5px;
            width: 40px;
            height: 40px;
            background: var(--secondary);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            border: 3px solid white;
            transition: all 0.3s ease;
        }
        
        .change-img-btn:hover {
            background: var(--primary);
        }
        
        .profile-name {
            font-family: 'Montserrat', sans-serif;
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 5px;
            color: var(--dark);
        }
        
        .profile-title {
            color: var(--secondary);
            font-weight: 500;
            margin-bottom: 15px;
        }
        
        .profile-department {
            background: var(--light);
            padding: 8px 15px;
            border-radius: 20px;
            display: inline-block;
            margin-bottom: 20px;
            font-weight: 500;
        }
        
        .social-links {
            display: flex;
            justify-content: center;
            margin-top: 20px;
            gap: 15px;
        }
        
        .social-icon {
            width: 40px;
            height: 40px;
            background: var(--light);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--secondary);
            text-decoration: none;
            transition: all 0.3s ease;
        }
        
        .social-icon:hover {
            background: var(--secondary);
            color: white;
        }
        
        .section-title {
            font-family: 'Montserrat', sans-serif;
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 20px;
            color: var(--dark);
            padding-bottom: 10px;
            border-bottom: 2px solid var(--light);
            display: flex;
            align-items: center;
        }
        
        .section-title i {
            margin-right: 10px;
            color: var(--secondary);
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-label {
            display: block;
            font-weight: 600;
            margin-bottom: 8px;
            color: var(--dark);
        }
        
        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid var(--light);
            border-radius: 8px;
            font-family: 'Poppins', sans-serif;
            font-size: 16px;
            transition: all 0.3s ease;
        }
        
        .form-control:focus {
            border-color: var(--secondary);
            outline: none;
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.2);
        }
        
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        
        .action-buttons {
            display: flex;
            gap: 15px;
            margin-top: 25px;
        }
        
        .btn {
            padding: 12px 25px;
            border-radius: 6px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            border: none;
            font-family: 'Poppins', sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .btn i {
            margin-right: 8px;
        }
        
        .btn-primary {
            background: var(--secondary);
            color: white;
        }
        
        .btn-primary:hover {
            background: #2980b9;
        }
        
        .btn-outline {
            background: transparent;
            border: 2px solid var(--secondary);
            color: var(--secondary);
        }
        
        .btn-outline:hover {
            background: var(--secondary);
            color: white;
        }
        
        .btn-danger {
            background: var(--accent);
            color: white;
        }
        
        .btn-danger:hover {
            background: #c0392b;
        }
        
        footer {
            text-align: center;
            padding: 20px;
            margin-top: 40px;
            background: var(--dark);
            color: white;
            border-radius: 10px 10px 0 0;
        }
        
        @media (max-width: 900px) {
            .edit-profile-container {
                grid-template-columns: 1fr;
            }
            
            .form-row {
                grid-template-columns: 1fr;
            }
        }
        
        @media (max-width: 600px) {
            .header-content {
                flex-direction: column;
                text-align: center;
            }
            
            nav ul {
                margin-top: 20px;
                justify-content: center;
            }
            
            nav ul li {
                margin: 0 10px;
            }
            
            .action-buttons {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="container header-content">
            <div class="logo">HR<span>Portal</span></div>
            <nav>
                <ul>
                    <li><a href="{{ route('hr.dashboard') }}"><i class="fas fa-home"></i> Dashboard</a></li>
                    <li><a href="#"><i class="fas fa-users"></i> Employees</a></li>
                    <li><a href="{{ route('hr.profile')}}"><i class="fas fa-user-circle"></i> Profile</a></li>
                    <li><a href="#"><i class="fas fa-cog"></i> Settings</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <div class="container">
        <h1 class="page-title"><i class="fas fa-user-edit"></i> Edit Your Profile</h1>
        
        <div class="edit-profile-container">
            <div class="card profile-card">
                <div class="profile-img-container">
                    <img src="{{ asset('storage/' . $hr->profile_image) }}" alt="Profile Image" class="profile-img">
                    <div class="change-img-btn">
                        <i class="fas fa-camera"></i>
                    </div>
                </div>
                <h1 class="profile-name">{{ $hr->name }}</h1>
                <p class="profile-title">Senior HR Manager</p>
                <div class="profile-department">Human Resources</div>
                
                <div class="social-links">
                    <a href="#" class="social-icon">
                        <i class="fab fa-linkedin-in"></i>
                    </a>
                    <a href="#" class="social-icon">
                        <i class="fas fa-globe"></i>
                    </a>
                    <a href="#" class="social-icon">
                        <i class="fab fa-twitter"></i>
                    </a>
                </div>
            </div>
            
            <div class="card">
                <h2 class="section-title"><i class="fas fa-user-circle"></i> Personal Information</h2>
                
                <form id="profileForm" action="{{ route('hr.updateProfile') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="form-row">
                        <div class="form-group">
                            <label for="name" class="form-label">Full Name</label>
                            <input type="text" id="name" class="form-control" name="name" value="{{ old('name', $hr->name) }}">
                        </div>
                        
                        <div class="form-group">
                            <label for="email" class="form-label">Email Address</label>
                            <input type="email" id="email" class="form-control" name="email" value="{{ old('email', $hr->email) }}">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="mobile" class="form-label">Mobile Number</label>
                            <input type="tel" id="mobile" class="form-control" name="mobile" value="{{ old('mobile', $hr->mobile) }}">
                        </div>
                        
                        <div class="form-group">
                            <label for="department" class="form-label">Department</label>
                            <select id="department" class="form-control" name="department">
                                <option value="hr" {{ $hr->department == 'hr' ? 'selected' : '' }}>Human Resources</option>
                                <option value="finance" {{ $hr->department == 'finance' ? 'selected' : '' }}>Finance</option>
                                <option value="it" {{ $hr->department == 'it' ? 'selected' : '' }}>Information Technology</option>
                                <option value="marketing" {{ $hr->department == 'marketing' ? 'selected' : '' }}>Marketing</option>
                                <option value="operations" {{ $hr->department == 'operations' ? 'selected' : '' }}>Operations</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="profile_image" class="form-label">Profile Image</label>
                        <input type="file" id="profile_image" class="form-control" name="profile_image">
                    </div>
                    
                    <div class="form-group">
                        <label for="address" class="form-label">Address</label>
                        <input type="text" id="address" class="form-control" name="address" value="{{ old('address', $hr->address) }}">
                    </div>
                    
                    <h2 class="section-title" style="margin-top: 30px;"><i class="fas fa-link"></i> Social Links</h2>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="linkedin" class="form-label">LinkedIn URL</label>
                            <input type="url" id="linkedin" class="form-control" name="linkedin_url" value="{{ old('linkedin_url', $hr->linkedin_url) }}">
                        </div>
                        
                        <div class="form-group">
                            <label for="website" class="form-label">Website URL</label>
                            <input type="url" id="website" class="form-control" name="website" value="{{ old('website', $hr->website) }}">
                        </div>
                    </div>
                    
                    <h2 class="section-title" style="margin-top: 30px;"><i class="fas fa-lock"></i> Security</h2>
                    
                    {{-- <div class="form-row">
                        <div class="form-group">
                            <label for="password" class="form-label">New Password</label>
                            <input type="password" id="password" class="form-control" name="password" placeholder="Enter new password">
                        </div>
                        
                        <div class="form-group">
                            <label for="confirmPassword" class="form-label">Confirm Password</label>
                            <input type="password" id="confirmPassword" class="form-control" name="password_confirmation" placeholder="Confirm new password">
                        </div>
                    </div> --}}
                    
                    <div class="action-buttons">
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Save Changes</button>
                        <button type="button" class="btn btn-outline"><i class="fas fa-times"></i> Cancel</button>
                        <button type="button" class="btn btn-danger"><i class="fas fa-trash-alt"></i> Delete Account</button>
                    </div>
                </form>

            </div>
        </div>
    </div>

    <footer>
        <div class="container">
            <p>© 2023 HRPortal - Human Resources Management System</p>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function() {            
            // Change profile image functionality
            const changeImgBtn = document.querySelector('.change-img-btn');
            
            changeImgBtn.addEventListener('click', function() {
                alert('In a real application, this would open a file dialog to upload a new profile image.');
            });
            
            // Button hover effects
            const buttons = document.querySelectorAll('.btn');
            
            buttons.forEach(button => {
                button.addEventListener('mouseenter', function() {
                    this.style.transform = 'scale(1.05)';
                });
                
                button.addEventListener('mouseleave', function() {
                    this.style.transform = 'scale(1)';
                });
            });
        });
    </script>
</body>
</html>