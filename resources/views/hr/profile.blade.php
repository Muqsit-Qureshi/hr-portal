<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HR Professional Profile</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link
        href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&family=Poppins:wght@300;400;500&display=swap"
        rel="stylesheet">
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

        .profile-container {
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

        .profile-img {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            border: 5px solid var(--light);
            margin: 0 auto 20px;
            box-shadow: var(--card-shadow);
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

        .contact-info {
            text-align: left;
            margin-top: 20px;
        }

        .contact-item {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
        }

        .contact-icon {
            width: 40px;
            height: 40px;
            background: var(--light);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            color: var(--secondary);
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
        }

        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .info-item {
            margin-bottom: 15px;
        }

        .info-label {
            font-weight: 600;
            color: var(--dark);
            margin-bottom: 5px;
        }

        .info-value {
            color: var(--text);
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

        footer {
            text-align: center;
            padding: 20px;
            margin-top: 40px;
            background: var(--dark);
            color: white;
            border-radius: 10px 10px 0 0;
        }

        @media (max-width: 900px) {
            .profile-container {
                grid-template-columns: 1fr;
            }

            .info-grid {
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
                    <li><a href="#"><i class="fas fa-user-circle"></i> Profile</a></li>
                    <li><a href="#"><i class="fas fa-cog"></i> Settings</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <div class="container">
        <div class="profile-container">
            <div class="card profile-card">
                <img src="{{ asset('storage/' . $hr->profile_image) }}" alt="Profile Image" class="profile-img">
                <h1 class="profile-name">{{ $hr->name }}</h1>
                <p class="profile-title">{{ $hr->department }}</p>
                <div class="profile-department">Human Resources</div>

                <div class="contact-info">
                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div>
                            <div class="info-label">Email</div>
                            <div class="info-value">{{ $hr->email }}</div>
                        </div>
                    </div>

                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fas fa-phone"></i>
                        </div>
                        <div>
                            <div class="info-label">Mobile</div>
                            <div class="info-value">{{ $hr->mobile }}</div>
                        </div>
                    </div>

                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div>
                            <div class="info-label">Address</div>
                            <div class="info-value">{{ $hr->address }}</div>
                        </div>
                    </div>
                </div>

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
                <h2 class="section-title">Professional Information</h2>

                <div class="info-grid">
                    <div class="info-item">
                        <div class="info-label">Employee ID</div>
                        <div class="info-value">{{ $hr->id }}</div>
                    </div>

                    <div class="info-item">
                        <div class="info-label">Department</div>
                        <div class="info-value">{{ $hr->department }}</div>
                    </div>

                    {{-- <div class="info-item">
                        <div class="info-label">Position</div>
                        <div class="info-value">Senior HR Manager</div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-label">Employment Type</div>
                        <div class="info-value">Full-time</div>
                    </div> --}}

                    <div class="info-item">
                        <div class="info-label">Date of Joining</div>
                        <div class="info-value">{{ $hr->created_at }}</div>
                    </div>

                    {{-- <div class="info-item">
                        <div class="info-label">Experience</div>
                        <div class="info-value">8 years</div>
                    </div> --}}
                </div>

                <h2 class="section-title" style="margin-top: 30px;">Contact Details</h2>

                <div class="info-grid">
                    <div class="info-item">
                        <div class="info-label">Email</div>
                        <div class="info-value">{{ $hr->email }}</div>
                    </div>

                    <div class="info-item">
                        <div class="info-label">Mobile</div>
                        <div class="info-value">{{ $hr->mobile }}</div>
                    </div>

                    <div class="info-item">
                        <div class="info-label">Work Phone</div>
                        <div class="info-value">{{ $hr->mobile }}</div>
                    </div>

                    <div class="info-item">
                        <div class="info-label">Address</div>
                        <div class="info-value">{{ $hr->address }}</div>
                    </div>
                </div>

                <h2 class="section-title" style="margin-top: 30px;">Links</h2>

                <div class="info-grid">
                    <div class="info-item">
                        <div class="info-label">LinkedIn</div>
                        <div class="info-value">{{ $hr->linkedin_url }}</div>
                    </div>

                    <div class="info-item">
                        <div class="info-label">Website</div>
                        <div class="info-value">{{ $hr->website }}</div>
                    </div>
                </div>

                <div class="action-buttons">
                    <button class="btn btn-primary"><i class="fas fa-download"></i> Download Profile</button>
                    {{-- <button class="btn btn-outline"><i class="fas fa-edit"></i> Edit Profile</button> --}}
                    <a href="{{ route('Edithr.profile') }}" class="btn btn-outline">
                        <i class="fas fa-edit"></i> Edit Profile
                    </a>
                </div>
            </div>
        </div>
    </div>

    <footer>
        <div class="container">
            <p>© 2023 HRPortal - Human Resources Management System</p>
        </div>
    </footer>

    <script>
        // Simple JavaScript for interactive elements
        document.addEventListener('DOMContentLoaded', function() {
            const buttons = document.querySelectorAll('.btn');

            buttons.forEach(button => {
                button.addEventListener('mouseenter', function() {
                    this.style.transform = 'scale(1.05)';
                });

                button.addEventListener('mouseleave', function() {
                    this.style.transform = 'scale(1)';
                });
            });

            // Simulate loading effect
            const cards = document.querySelectorAll('.card');
            cards.forEach((card, index) => {
                card.style.opacity = 0;
                card.style.transition = `opacity 0.5s ease ${index * 0.2}s`;

                setTimeout(() => {
                    card.style.opacity = 1;
                }, 100);
            });
        });
    </script>
</body>

</html>
