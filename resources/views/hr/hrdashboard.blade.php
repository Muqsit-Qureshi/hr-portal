<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HR Career Portal | Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
        }

        :root {
            --primary: #4361ee;
            --secondary: #3a0ca3;
            --accent: #4cc9f0;
            --light: #f8f9fa;
            --dark: #212529;
            --success: #4bb543;
            --card-shadow: 0 10px 20px rgba(0,0,0,0.05);
            --hover-shadow: 0 15px 30px rgba(0,0,0,0.1);
        }

        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #e4edf5 100%);
            color: var(--dark);
            min-height: 100vh;
            padding: 20px;
            overflow-x: hidden;
        }

        .dashboard-container {
            max-width: 1400px;
            margin: 0 auto;
            position: relative;
            z-index: 1;
        }

        /* Header Styles */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
            padding: 20px 0;
        }

        .logo-area {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .logo {
            width: 50px;
            height: 50px;
            background: var(--primary);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 24px;
            font-weight: bold;
        }

        .logo-text h1 {
            font-size: 28px;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 4px;
        }

        .logo-text p {
            color: #6c757d;
            font-size: 14px;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
            background: white;
            padding: 10px 20px;
            border-radius: 50px;
            box-shadow: var(--card-shadow);
        }

        .user-avatar {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 18px;
        }

        .user-details h3 {
            font-size: 16px;
            font-weight: 600;
        }

        .user-details p {
            font-size: 13px;
            color: #6c757d;
        }

        /* Dashboard Stats */
        .dashboard-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }

        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 16px;
            box-shadow: var(--card-shadow);
            display: flex;
            align-items: center;
            gap: 20px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--hover-shadow);
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            color: white;
        }

        .stat-1 .stat-icon { background: linear-gradient(135deg, #4361ee, #3a0ca3); }
        .stat-2 .stat-icon { background: linear-gradient(135deg, #f72585, #b5179e); }
        .stat-3 .stat-icon { background: linear-gradient(135deg, #4cc9f0, #4895ef); }
        .stat-4 .stat-icon { background: linear-gradient(135deg, #7209b7, #560bad); }

        .stat-info h3 {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .stat-info p {
            font-size: 14px;
            color: #6c757d;
        }

        /* Categories Grid */
        .section-title {
            font-size: 24px;
            font-weight: 600;
            margin-bottom: 25px;
            color: var(--dark);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .section-title i {
            color: var(--primary);
        }

        .categories-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 30px;
        }

        .category-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: var(--card-shadow);
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
            height: 100%;
            position: relative;
            z-index: 2;
        }

        .category-card:hover {
            transform: translateY(-10px);
            box-shadow: var(--hover-shadow);
        }

        .card-header {
            padding: 25px 25px 15px;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .card-icon {
            width: 60px;
            height: 60px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
            color: white;
            flex-shrink: 0;
        }

        .software-dev .card-icon { background: linear-gradient(135deg, #4361ee, #3a0ca3); }
        .cad .card-icon { background: linear-gradient(135deg, #f72585, #b5179e); }
        .graphic-design .card-icon { background: linear-gradient(135deg, #4cc9f0, #4895ef); }
        .ui-ux .card-icon { background: linear-gradient(135deg, #7209b7, #560bad); }
        .others .card-icon { background: linear-gradient(135deg, #f77f00, #d62828); }

        .card-title-area h3 {
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 5px;
        }

        .card-title-area p {
            font-size: 14px;
            color: #6c757d;
        }

        .card-body {
            padding: 0 25px 20px;
            flex-grow: 1;
        }

        .card-description {
            color: #495057;
            line-height: 1.6;
            margin-bottom: 20px;
        }

        .card-stats {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
            padding: 15px 0;
            border-top: 1px solid #e9ecef;
            border-bottom: 1px solid #e9ecef;
        }

        .stat {
            text-align: center;
        }

        .stat-value {
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .software-dev .stat-value { color: #4361ee; }
        .cad .stat-value { color: #f72585; }
        .graphic-design .stat-value { color: #4cc9f0; }
        .ui-ux .stat-value { color: #7209b7; }
        .others .stat-value { color: #f77f00; }

        .stat-label {
            font-size: 13px;
            color: #6c757d;
        }

        .card-footer {
            padding: 0 25px 25px;
        }

        .view-btn {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 12px;
            font-weight: 600;
            font-size: 15px;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .software-dev .view-btn {
            background: linear-gradient(135deg, #4361ee, #3a0ca3);
            color: white;
        }

        .cad .view-btn {
            background: linear-gradient(135deg, #f72585, #b5179e);
            color: white;
        }

        .graphic-design .view-btn {
            background: linear-gradient(135deg, #4cc9f0, #4895ef);
            color: white;
        }

        .ui-ux .view-btn {
            background: linear-gradient(135deg, #7209b7, #560bad);
            color: white;
        }

        .others .view-btn {
            background: linear-gradient(135deg, #f77f00, #d62828);
            color: white;
        }

        .view-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        /* Black Hole Loading Animation */
        .black-hole-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.95);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.5s ease, visibility 0.5s ease;
        }

        .black-hole-overlay.active {
            opacity: 1;
            visibility: visible;
        }

        .black-hole {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            position: relative;
            transform-style: preserve-3d;
            animation: blackHoleSpin 2s linear infinite;
        }

        .black-hole::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 120%;
            height: 120%;
            border-radius: 50%;
            background: radial-gradient(circle, transparent 30%, #000 70%);
            transform: translate(-50%, -50%);
            z-index: 1;
        }

        .black-hole::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 80%;
            height: 80%;
            border-radius: 50%;
            background: radial-gradient(circle, #000 30%, transparent 70%);
            transform: translate(-50%, -50%);
            z-index: 2;
        }

        .black-hole-ring {
            position: absolute;
            width: 200%;
            height: 200%;
            border-radius: 50%;
            border: 2px solid transparent;
            border-top: 2px solid #4cc9f0;
            border-bottom: 2px solid #4361ee;
            top: -50%;
            left: -50%;
            animation: ringRotate 1.5s linear infinite;
        }

        .black-hole-ring:nth-child(2) {
            width: 180%;
            height: 180%;
            top: -40%;
            left: -40%;
            border-top: 2px solid #f72585;
            border-bottom: 2px solid #7209b7;
            animation: ringRotate 1.2s linear infinite reverse;
        }

        .black-hole-ring:nth-child(3) {
            width: 160%;
            height: 160%;
            top: -30%;
            left: -30%;
            border-top: 2px solid #f77f00;
            border-bottom: 2px solid #4bb543;
            animation: ringRotate 1s linear infinite;
        }

        .black-hole-text {
            position: absolute;
            bottom: 30%;
            color: white;
            font-size: 18px;
            font-weight: 600;
            text-align: center;
            width: 100%;
            opacity: 0.8;
            letter-spacing: 2px;
        }

        @keyframes blackHoleSpin {
            0% { transform: rotateY(0deg) rotateX(0deg); }
            50% { transform: rotateY(180deg) rotateX(10deg); }
            100% { transform: rotateY(360deg) rotateX(0deg); }
        }

        @keyframes ringRotate {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        /* Content Shrinking Effect */
        .content-shrink {
            animation: shrinkContent 1.5s forwards;
        }

        @keyframes shrinkContent {
            0% { 
                transform: scale(1);
                opacity: 1;
            }
            50% { 
                transform: scale(0.8);
                opacity: 0.8;
            }
            100% { 
                transform: scale(0);
                opacity: 0;
            }
        }

        /* Responsive Design */
        @media (max-width: 1200px) {
            .categories-grid {
                grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            }
        }

        @media (max-width: 768px) {
            .header {
                flex-direction: column;
                align-items: flex-start;
                gap: 20px;
            }
            
            .user-info {
                align-self: stretch;
                justify-content: center;
            }
            
            .dashboard-stats {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .categories-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 480px) {
            .dashboard-stats {
                grid-template-columns: 1fr;
            }
            
            .stat-card {
                flex-direction: column;
                text-align: center;
            }
            
            .card-header {
                flex-direction: column;
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <!-- Black Hole Loading Overlay -->
    <div class="black-hole-overlay" id="blackHoleOverlay">
        <div class="black-hole">
            <div class="black-hole-ring"></div>
            <div class="black-hole-ring"></div>
            <div class="black-hole-ring"></div>
        </div>
        <div class="black-hole-text">ENTERING THE DOMAIN...</div>
    </div>

    <div class="dashboard-container" id="dashboardContainer">
        <!-- Header Section -->
        <div class="header">
            <div class="logo-area">
                <div class="logo">
                    <i class="fas fa-briefcase"></i>
                </div>
                <div class="logo-text">
                    <h1>Career Portal</h1>
                    <p>HR Applicant Management System</p>
                </div>
            </div>
            <div class="user-info">
                <div class="user-avatar">
                    <i class="fas fa-user"></i>
                </div>
                <div class="user-details">
                    <h3>Sarah Johnson</h3>
                    <p>HR Manager</p>
                </div>
                <div class="notification-icon">
                    <i class="fas fa-bell"></i>
                </div>
            </div>
        </div>

        <!-- Dashboard Stats -->
        <div class="dashboard-stats">
            <div class="stat-card stat-1">
                <div class="stat-icon">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-info">
                    <h3>103</h3>
                    <p>Total Applicants</p>
                </div>
            </div>
            <div class="stat-card stat-2">
                <div class="stat-icon">
                    <i class="fas fa-file-alt"></i>
                </div>
                <div class="stat-info">
                    <h3>42</h3>
                    <p>New Applications</p>
                </div>
            </div>
            <div class="stat-card stat-3">
                <div class="stat-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="stat-info">
                    <h3>28</h3>
                    <p>Interviews Scheduled</p>
                </div>
            </div>
            <div class="stat-card stat-4">
                <div class="stat-icon">
                    <i class="fas fa-chart-line"></i>
                </div>
                <div class="stat-info">
                    <h3>5</h3>
                    <p>Positions Open</p>
                </div>
            </div>
        </div>

        <!-- Career Categories Section -->
        <h2 class="section-title">
            <i class="fas fa-layer-group"></i>
            Career Categories
        </h2>

        <div class="categories-grid">
            <!-- Software Development Card -->
            <div class="category-card software-dev">
                <div class="card-header">
                    <div class="card-icon">
                        <i class="fas fa-laptop-code"></i>
                    </div>
                    <div class="card-title-area">
                        <h3>Software Development</h3>
                        <p>Programming & Engineering</p>
                    </div>
                </div>
                <div class="card-body">
                    <p class="card-description">Candidates specializing in programming, software engineering, and development roles across various technologies.</p>
                    <div class="card-stats">
                        <div class="stat">
                            <div class="stat-value">24</div>
                            <div class="stat-label">Applicants</div>
                        </div>
                        <div class="stat">
                            <div class="stat-value">18</div>
                            <div class="stat-label">New</div>
                        </div>
                        <div class="stat">
                            <div class="stat-value">6</div>
                            <div class="stat-label">In Review</div>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <button class="view-btn">
                        <i class="fas fa-eye"></i>
                        View Applicants
                    </button>
                </div>
            </div>

            <!-- CAD Card -->
            <div class="category-card cad">
                <div class="card-header">
                    <div class="card-icon">
                        <i class="fas fa-cube"></i>
                    </div>
                    <div class="card-title-area">
                        <h3>CAD</h3>
                        <p>Design & Drafting</p>
                    </div>
                </div>
                <div class="card-body">
                    <p class="card-description">Technical designers and drafters with expertise in CAD software for engineering and architectural projects.</p>
                    <div class="card-stats">
                        <div class="stat">
                            <div class="stat-value">12</div>
                            <div class="stat-label">Applicants</div>
                        </div>
                        <div class="stat">
                            <div class="stat-value">8</div>
                            <div class="stat-label">New</div>
                        </div>
                        <div class="stat">
                            <div class="stat-value">4</div>
                            <div class="stat-label">In Review</div>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <button class="view-btn">
                        <i class="fas fa-eye"></i>
                        View Applicants
                    </button>
                </div>
            </div>

            <!-- Graphic Design Card -->
            <div class="category-card graphic-design">
                <div class="card-header">
                    <div class="card-icon">
                        <i class="fas fa-paint-brush"></i>
                    </div>
                    <div class="card-title-area">
                        <h3>Graphic Design</h3>
                        <p>Visual & Creative</p>
                    </div>
                </div>
                <div class="card-body">
                    <p class="card-description">Creative professionals specializing in visual design, branding, illustration, and multimedia projects.</p>
                    <div class="card-stats">
                        <div class="stat">
                            <div class="stat-value">19</div>
                            <div class="stat-label">Applicants</div>
                        </div>
                        <div class="stat">
                            <div class="stat-value">14</div>
                            <div class="stat-label">New</div>
                        </div>
                        <div class="stat">
                            <div class="stat-value">5</div>
                            <div class="stat-label">In Review</div>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <button class="view-btn">
                        <i class="fas fa-eye"></i>
                        View Applicants
                    </button>
                </div>
            </div>

            <!-- UI/UX Card -->
            <div class="category-card ui-ux">
                <div class="card-header">
                    <div class="card-icon">
                        <i class="fas fa-object-group"></i>
                    </div>
                    <div class="card-title-area">
                        <h3>UI/UX</h3>
                        <p>User Experience & Interface</p>
                    </div>
                </div>
                <div class="card-body">
                    <p class="card-description">Specialists in user experience research, interface design, usability testing, and interactive prototyping.</p>
                    <div class="card-stats">
                        <div class="stat">
                            <div class="stat-value">16</div>
                            <div class="stat-label">Applicants</div>
                        </div>
                        <div class="stat">
                            <div class="stat-value">10</div>
                            <div class="stat-label">New</div>
                        </div>
                        <div class="stat">
                            <div class="stat-value">6</div>
                            <div class="stat-label">In Review</div>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <button class="view-btn">
                        <i class="fas fa-eye"></i>
                        View Applicants
                    </button>
                </div>
            </div>

            <!-- Others Card -->
            <div class="category-card others">
                <div class="card-header">
                    <div class="card-icon">
                        <i class="fas fa-briefcase"></i>
                    </div>
                    <div class="card-title-area">
                        <h3>Others (General)</h3>
                        <p>Various Professional Fields</p>
                    </div>
                </div>
                <div class="card-body">
                    <p class="card-description">Candidates from various other professional fields including marketing, administration, and support roles.</p>
                    <div class="card-stats">
                        <div class="stat">
                            <div class="stat-value">32</div>
                            <div class="stat-label">Applicants</div>
                        </div>
                        <div class="stat">
                            <div class="stat-value">25</div>
                            <div class="stat-label">New</div>
                        </div>
                        <div class="stat">
                            <div class="stat-value">7</div>
                            <div class="stat-label">In Review</div>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <button class="view-btn">
                        <i class="fas fa-eye"></i>
                        View Applicants
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Add interactivity to the buttons
        document.querySelectorAll('.view-btn').forEach(button => {
            button.addEventListener('click', function() {
                const category = this.closest('.category-card').querySelector('h3').textContent;
                
                // Get the overlay and dashboard container
                const overlay = document.getElementById('blackHoleOverlay');
                const dashboardContainer = document.getElementById('dashboardContainer');
                
                // Add the shrinking animation to the dashboard
                dashboardContainer.classList.add('content-shrink');
                
                // Show the black hole overlay after a short delay
                setTimeout(() => {
                    overlay.classList.add('active');
                }, 500);
                
                // After animation completes, navigate to the category page
                // In a real application, this would navigate to the applicant list
                setTimeout(() => {
                    alert(`Opening applicant list for: ${category}`);
                    
                    // Reset the animations
                    overlay.classList.remove('active');
                    dashboardContainer.classList.remove('content-shrink');
                }, 3000);
            });
        });
    </script>
</body>
</html>