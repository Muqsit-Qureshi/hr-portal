<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nettech - HR Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- Add jQuery -->
    <!-- Add CSRF token meta tag -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <style>
        :root {
            --primary: #2c3e50;
            --secondary: #3498db;
            --accent: #e74c3c;
            --light: #f8f9fa;
            --dark: #2c3e50;
            --success: #27ae60;
            --warning: #f39c12;
            --info: #17a2b8;
            --gray: #95a5a6;
            --light-gray: #e9ecef;
            --shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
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
            display: flex;
            min-height: 100vh;
            font-size: 0.95rem;
            line-height: 1.6;
        }

        /* Sidebar Styles */
        .sidebar {
            width: 260px;
            background: var(--primary);
            color: white;
            padding: 20px 0;
            height: 100vh;
            position: fixed;
            transition: var(--transition);
            box-shadow: var(--shadow);
            overflow-y: auto;
            z-index: 1000;
        }

        .logo {
            text-align: center;
            padding: 20px 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            position: relative;
        }

        .logo h2 {
            font-size: 1.5rem;
            color: white;
            font-weight: 600;
        }

        .logo span {
            color: var(--secondary);
        }

        .notification-icon {
            position: absolute;
            right: 20px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            font-size: 1.3rem;
            color: #fff;
        }

        .notification-icon:hover {
            color: var(--secondary);
        }

        .notification-badge {
            position: absolute;
            top: -5px;
            right: -8px;
            background: var(--accent);
            color: white;
            font-size: 0.7rem;
            padding: 2px 6px;
            border-radius: 50%;
        }

        .tab-content {
            display: none;
            padding: 20px;
            background: var(--light);
            border-radius: 8px;
            margin-top: 10px;
        }

        .tab-content.active {
            display: block;
        }

        .nav-links {
            margin-top: 30px;
            list-style: none;
        }

        .nav-links li {
            padding: 14px 0;
            padding-left: 30px;
            transition: var(--transition);
            position: relative;
        }

        .nav-links li:hover {
            background: rgba(255, 255, 255, 0.08);
            border-left: 4px solid var(--secondary);
            padding-left: 26px;
            cursor: pointer;
        }

        .nav-links li.active {
            background: rgba(255, 255, 255, 0.1);
            border-left: 4px solid var(--secondary);
            padding-left: 26px;
        }

        .nav-links i {
            margin-right: 12px;
            font-size: 1.1rem;
            width: 24px;
            text-align: center;
        }

        /* Notification Modal */
        .notification-modal {
            display: none;
            position: fixed;
            z-index: 1050;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
        }

        .notification-content {
            background-color: #fff;
            margin: 5% auto;
            border-radius: 10px;
            width: 450px;
            max-height: 80vh;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        .notification-header {
            padding: 15px 20px;
            background: var(--primary);
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .notification-header h3 {
            margin: 0;
            font-size: 1.2rem;
        }

        .close-notification {
            color: white;
            font-size: 1.5rem;
            cursor: pointer;
        }

        .notification-body {
            padding: 0;
            max-height: 60vh;
            overflow-y: auto;
        }

        .notification-item {
            padding: 15px 20px;
            border-bottom: 1px solid #eee;
            display: flex;
            align-items: flex-start;
        }

        .notification-item:last-child {
            border-bottom: none;
        }

        .notification-item.unread {
            background-color: #f8f9fa;
        }

        .notification-icon-wrapper {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: rgba(52, 152, 219, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            color: var(--secondary);
            font-size: 1.2rem;
        }

        .notification-details {
            flex: 1;
        }

        .notification-details p {
            margin: 0;
            line-height: 1.4;
        }

        .notification-time {
            font-size: 0.75rem;
            color: var(--gray);
            margin-top: 5px;
        }

        .notification-actions {
            padding: 15px 20px;
            border-top: 1px solid #eee;
            display: flex;
            justify-content: space-between;
        }

        .notification-avatar {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            overflow: hidden;
            margin-right: 15px;
            flex-shrink: 0;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.15);
        }

        .notification-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* Main Content */
        .main-content {
            flex: 1;
            margin-left: 260px;
            padding: 25px;
        }

        /* Header */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 18px 30px;
            background: white;
            border-radius: 10px;
            box-shadow: var(--shadow);
            margin-bottom: 25px;
        }

        .search-box {
            display: flex;
            align-items: center;
            background: var(--light);
            padding: 10px 18px;
            border-radius: 50px;
            width: 320px;
            transition: var(--transition);
        }

        .search-box:focus-within {
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.2);
        }

        .search-box input {
            border: none;
            outline: none;
            background: transparent;
            margin-left: 10px;
            width: 100%;
        }

        .user-profile {
            position: relative;
            display: inline-block;
            cursor: pointer;
        }

        .profile-toggle {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .user-profile img {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid var(--light);
        }

        .profile-info h4 {
            font-size: 1rem;
            margin-bottom: 2px;
        }

        .profile-info p {
            color: var(--gray);
            font-size: 0.85rem;
        }

        /* Dropdown */
        .dropdown-menu {
            display: none;
            position: absolute;
            top: 100%;
            right: 0;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            padding: 8px 0;
            margin-top: 8px;
            min-width: 180px;
            z-index: 100;
            border: none;
        }

        .dropdown-item {
            display: flex;
            align-items: center;
            padding: 10px 15px;
            text-decoration: none;
            color: #495057;
            font-size: 0.9rem;
            transition: background 0.2s ease;
        }

        .dropdown-item:hover {
            background: #f8f9fa;
            color: var(--secondary);
        }

        .dropdown-item.text-danger:hover {
            background: #ffeaea;
            color: #dc3545;
        }

        /* Hover support */
        .user-profile:hover .dropdown-menu {
            display: block;
        }

        /* Dashboard Widgets */
        .dashboard-widgets {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
            margin-bottom: 25px;
        }

        .widget {
            background: white;
            border-radius: 10px;
            padding: 22px;
            box-shadow: var(--shadow);
            transition: var(--transition);
        }

        .widget:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
        }

        .stat-widget {
            display: flex;
            align-items: center;
        }

        .icon-wrapper {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 18px;
            font-size: 1.6rem;
        }

        .applications .icon-wrapper {
            background: rgba(39, 174, 96, 0.15);
            color: var(--success);
        }

        .internships .icon-wrapper {
            background: rgba(52, 152, 219, 0.15);
            color: var(--secondary);
        }

        .shortlisted .icon-wrapper {
            background: rgba(243, 156, 18, 0.15);
            color: var(--warning);
        }

        .stat-info h3 {
            font-size: 1.9rem;
            margin-bottom: 5px;
            font-weight: 600;
        }

        .stat-info p {
            color: var(--gray);
            font-size: 0.9rem;
        }

        /* Content Sections */
        .content-section {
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
            margin-bottom: 22px;
            padding-bottom: 15px;
            border-bottom: 1px solid var(--light-gray);
        }

        .section-header h2 {
            font-size: 1.35rem;
            color: var(--dark);
            font-weight: 600;
        }

        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 500;
            transition: var(--transition);
            font-size: 0.9rem;
        }

        .btn-primary {
            background: var(--secondary);
            color: white;
        }

        .btn-primary:hover {
            background: #2980b9;
            transform: translateY(-2px);
        }

        /* Internship List */
        .internship-list {
            width: 100%;
            border-collapse: collapse;
        }

        .internship-list th,
        .internship-list td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid var(--light-gray);
        }

        .internship-list th {
            color: var(--gray);
            font-weight: 600;
            font-size: 0.9rem;
            background: var(--light);
        }

        .internship-list tr:hover {
            background: #f9f9f9;
        }

        .status {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            display: inline-block;
        }

        .status.active {
            background: rgba(39, 174, 96, 0.15);
            color: var(--success);
        }

        .status.closed {
            background: rgba(231, 76, 60, 0.15);
            color: var(--accent);
        }

        .action-icons i {
            margin-right: 12px;
            cursor: pointer;
            color: var(--gray);
            transition: var(--transition);
        }

        .action-icons i:hover {
            color: var(--secondary);
            transform: scale(1.1);
        }

        /* Recent Applicants */
        .applicant-card {
            display: flex;
            align-items: center;
            padding: 15px 0;
            border-bottom: 1px solid var(--light-gray);
            transition: var(--transition);
        }

        .applicant-card:hover {
            background: #f9f9f9;
        }

        .applicant-card:last-child {
            border-bottom: none;
        }

        .applicant-img {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            object-fit: cover;
            margin-right: 15px;
            border: 2px solid white;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .applicant-info h4 {
            margin-bottom: 5px;
            font-weight: 600;
        }

        .applicant-info p {
            color: var(--gray);
            font-size: 0.85rem;
        }

        /* Pagination */
        .pagination {
            display: flex;
            justify-content: center;
            margin-top: 25px;
        }

        .pagination .page-item {
            margin: 0 5px;
        }

        .pagination .page-link {
            padding: 8px 15px;
            border-radius: 6px;
            border: 1px solid #ddd;
            color: var(--secondary);
            text-decoration: none;
            font-size: 0.9rem;
        }

        .pagination .page-item.active .page-link {
            background: var(--secondary);
            color: white;
            border-color: var(--secondary);
        }

        /* Chart containers */
        .chart-container {
            position: relative;
            height: 320px;
            margin-bottom: 30px;
        }

        /* Table container with scroll */
        .table-container {
            max-height: 400px;
            overflow-y: auto;
            border-radius: 8px;
            border: 1px solid var(--light-gray);
        }

        /* Footer */
        .footer {
            text-align: center;
            padding: 20px;
            color: var(--gray);
            font-size: 0.85rem;
            margin-top: 30px;
        }

        /* Responsive Design */
        @media (max-width: 992px) {
            .sidebar {
                width: 80px;
            }

            .sidebar .logo h2 {
                font-size: 1rem;
            }

            .nav-links li span {
                display: none;
            }

            .nav-links li {
                text-align: center;
                padding-left: 0;
            }

            .nav-links li i {
                margin-right: 0;
                font-size: 1.4rem;
            }

            .main-content {
                margin-left: 80px;
            }

            .notification-badge {
                top: 5px;
                right: 5px;
            }
        }

        @media (max-width: 768px) {
            .dashboard-widgets {
                grid-template-columns: 1fr;
            }

            .search-box {
                width: 100%;
                max-width: 280px;
            }

            .header {
                flex-direction: column;
                gap: 15px;
                padding: 15px;
            }

            .user-profile {
                width: 100%;
                justify-content: center;
            }

            .main-content {
                padding: 15px;
            }

            .content-section {
                padding: 20px;
            }
        }
    </style>
</head>

<body>
    <!-- Sidebar -->
    <div class="sidebar">
        {{-- <div class="logo">
            <h2>Nettech<span>India</span></h2>
        </div> --}}
        <div class="logo">
            <h2>Nettech<span>India</span></h2>
            <div class="notification-icon" id="notificationBell">
                <i class="fas fa-bell"></i>
                <span class="notification-badge">5</span>
            </div>
        </div>
        <!-- Notification Modal -->


        <!-- Notification Modal -->
        <div id="notificationModal" class="notification-modal">
            <div class="notification-content">
                <div class="notification-header">
                    <h3>Notifications</h3>
                    <span class="close-notification">&times;</span>
                </div>
                <div class="notification-body">
                    @forelse($notifications as $notification)
                        @php
                            $studentName = $notification->data['student_name'] ?? 'Unknown';
                            $internship = $notification->data['internship_title'] ?? 'Internship';
                            $imagePath = $notification->data['student_image'] ?? null;

                            $type = $notification->type ?? '';
                        @endphp

                        <div class="notification-item {{ $notification->read_at ? '' : 'unread' }}">
                            {{-- User Image --}}
                            <div class="notification-avatar">
                                @if ($imagePath)
                                    <img src="{{ $imagePath ? asset('storage/' . $imagePath) : 'https://via.placeholder.com/40' }}"
                                        alt="{{ $studentName }}" class="applicant-img me-2"
                                        style="width: 40px; height: 40px;">
                                @else
                                    <img src="{{ asset('default-avatar.png') }}" alt="Default Avatar" />
                                @endif
                            </div>

                            <div class="notification-details">
                                <p>
                                    @if (str_contains($type, 'NewApplication'))
                                        <strong class="text-primary">{{ $studentName }} applied for</strong>
                                        <strong class="text-dark">{{ $internship }}</strong>
                                    @elseif(str_contains($type, 'Interview'))
                                        Interview with <strong class="text-success">{{ $studentName }}</strong> is
                                        scheduled
                                    @elseif(str_contains($type, 'Shortlisted'))
                                        <strong class="text-warning">{{ $studentName }}</strong> shortlisted for
                                        <strong class="text-dark">{{ $internship }}</strong>
                                    @elseif(str_contains($type, 'Rejected'))
                                        <strong class="text-danger">{{ $studentName }}</strong> was rejected for
                                        <strong class="text-dark">{{ $internship }}</strong>
                                    @else
                                        <strong>{{ $studentName }}</strong> update on
                                        <strong>{{ $internship }}</strong>
                                    @endif
                                </p>
                                <div class="notification-time text-muted">
                                    {{ $notification->created_at->diffForHumans() }}
                                </div>
                            </div>
                        </div>

                    @empty
                        <div class="notification-item text-center text-muted py-3">
                            No notifications yet
                        </div>
                    @endforelse
                </div>

                <div class="notification-actions">
                    <button class="btn btn-sm btn-outline-secondary">Mark All as Read</button>
                    <button class="btn btn-sm btn-primary">View All Notifications</button>
                </div>
            </div>
        </div>

        <ul class="nav-links">
            <li class="tab-link active" data-target="dashboard">
                <i class="fas fa-home"></i>
                <span>Dashboard</span>
            </li>
            <li class="tab-link" data-target="internships">
                <i class="fas fa-briefcase"></i>
                <span>Internships</span>
            </li>
            <li class="tab-link" data-target="applicants">
                <i class="fas fa-users"></i>
                <span>Applicants</span>
            </li>
            <li class="tab-link" data-target="interviews">
                <i class="fas fa-calendar-alt"></i>
                <span>Interviews</span>
            </li>
            <li class="tab-link" data-target="analytics">
                <i class="fas fa-chart-bar"></i>
                <span>Analytics</span>
            </li>



            <li class="tab-link" data-target="settings">
                <i class="fas fa-cog"></i>
                <span>Settings</span>
            </li>
            <li>
                <form action="{{ route('hr.logout') }}" method="POST" style="display: inline;">
                    @csrf
                    <button type="submit" class="btn btn-link p-0 m-0" style="color:inherit;">
                        <i class="fas fa-sign-out-alt"></i>
                        <span>Logout</span>
                    </button>
                </form>
            </li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Header -->
        <div class="header">
            <div class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" placeholder="Search applications, internships...">
            </div>
            <div class="user-profile">
                <div class="profile-toggle">
                    <img src="{{ asset('storage/' . $hr->profile_image) }}" alt="User Profile">
                    <div class="profile-info">
                        <h4>{{ $hr->name }}</h4>
                        <p>{{ $hr->department }}</p>
                    </div>
                </div>

                <!-- Dropdown -->
                <div class="dropdown-menu">
                    <a href="{{ route('hr.profile') }}" class="dropdown-item">
                        <i class="fas fa-user-circle me-2"></i> Profile
                    </a>
                    <a href="#" class="dropdown-item">
                        <i class="fas fa-cog me-2"></i> Settings
                    </a>
                    <div class="dropdown-divider"></div>
                    <form action="{{ route('hr.logout') }}" method="POST" class="m-0">
                        @csrf
                        <button type="submit" class="dropdown-item text-danger w-100 text-start">
                            <i class="fas fa-sign-out-alt me-2"></i> Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Dashboard Section -->
        <div id="dashboard" class="tab-content active">
            <div class="dashboard-widgets">
                <div class="widget stat-widget applications">
                    <div class="icon-wrapper">
                        <i class="fas fa-file-alt"></i>
                    </div>
                    <div class="stat-info">
                        <h3>{{ $todayapplication ?? 0 }}</h3>
                        <p>New Applications</p>
                    </div>
                </div>
                <div class="widget stat-widget internships">
                    <div class="icon-wrapper">
                        <i class="fas fa-briefcase"></i>
                    </div>
                    <div class="stat-info">
                        <h3>{{ $internships->count() }}</h3>
                        <p>Active Internships</p>
                    </div>
                </div>
                <div class="widget stat-widget shortlisted">
                    <div class="icon-wrapper">
                        <i class="fas fa-star"></i>
                    </div>
                    <div class="stat-info">
                        <h3>{{ $Shortlisted ?? 0 }}</h3>
                        <p>Shortlisted</p>
                    </div>
                </div>
            </div>

            <!-- Active Internships Section -->
            <div class="content-section">
                <div class="section-header">
                    <h2>Active Internship Postings</h2>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#internshipModal">
                        <i class="fas fa-plus"></i> Post New Internship
                    </button>
                </div>

                <div class="table-container">
                    <table class="internship-list">
                        <thead>
                            <tr>
                                <th>Position</th>
                                <th>Duration</th>
                                <th>Location</th>
                                <th>Applications</th>
                                <th>Status</th>
                                <th>Posted Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($internships as $internship)
                                <tr>
                                    <td>{{ $internship->title }}</td>
                                    <td>{{ $internship->duration }}</td>
                                    <td>{{ $internship->location }}</td>
                                    <td>{{ $internship->applications_count ?? 0 }}</td>

                                    <td>
                                        @if ($internship->status == 1)
                                            <span class="status active">Active</span>
                                        @else
                                            <span class="status closed">Closed</span>
                                        @endif
                                    </td>

                                    <td>{{ \Carbon\Carbon::parse($internship->created_at)->format('M d, Y') }}</td>

                                    <td class="action-icons">
                                        <i class="fas fa-edit" data-bs-toggle="modal"
                                            data-bs-target="#editInternshipModal"
                                            data-id="{{ $internship->id }}"></i>
                                        <i class="fas fa-eye" data-bs-toggle="modal"
                                            data-bs-target="#viewInternshipModal"
                                            data-id="{{ $internship->id }}"></i>
                                        <i class="fas fa-trash"
                                            onclick="deleteInternship({{ $internship->id }})"></i>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="pagination">
                    <ul class="pagination">
                        <li class="page-item disabled"><a class="page-link" href="#">Previous</a></li>
                        <li class="page-item active"><a class="page-link" href="#">1</a></li>
                        <li class="page-item"><a class="page-link" href="#">2</a></li>
                        <li class="page-item"><a class="page-link" href="#">3</a></li>
                        <li class="page-item"><a class="page-link" href="#">Next</a></li>
                    </ul>
                </div>
            </div>

            <!-- Recent Applicants Section -->
            <div class="content-section">
                <div class="section-header">
                    <h2>Recent Applicants</h2>
                    <button class="btn btn-primary">View All</button>
                </div>
                <div class="applicants-list">
                    @forelse($recentApplicants as $applicant)
                        <div class="applicant-card">
                            <img src="{{ $applicant->student->profile_image
                                ? asset('storage/' . $applicant->student->profile_image)
                                : 'https://via.placeholder.com/50' }}"
                                alt="Applicant" class="applicant-img">

                            <div class="applicant-info">
                                <h4>{{ $applicant->student->name }}</h4>
                                <p>
                                    Applied for {{ $applicant->internship->title }} •
                                    {{ $applicant->created_at->diffForHumans() }}
                                </p>
                            </div>
                            <div class="ms-auto">
                                <span
                                    class="status {{ $applicant->status == 'pending' ? 'active' : ($applicant->status == 'rejected' ? 'closed' : 'active') }}">
                                    {{ ucfirst($applicant->status) }}
                                </span>
                            </div>
                        </div>
                    @empty
                        <p class="text-center py-3">No recent applicants yet.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Internships Section -->
        <div id="internships" class="tab-content">
            <div class="content-section">
                <div class="section-header">
                    <h2>All Internships</h2>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#internshipModal">
                        <i class="fas fa-plus"></i> Post New Internship
                    </button>
                </div>

                <div class="table-container">
                    <table class="internship-list">
                        <thead>
                            <tr>
                                <th>Position</th>
                                <th>Duration</th>
                                <th>Location</th>
                                <th>Stipend</th>
                                <th>Applications</th>
                                <th>Status</th>
                                <th>Posted Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($internships as $internship)
                                <tr>
                                    <td>{{ $internship->title }}</td>
                                    <td>{{ $internship->duration }}</td>
                                    <td>{{ $internship->location }}</td>
                                    <td>{{ $internship->stipend }}</td>
                                    <td>{{ $internship->applications_count ?? 0 }}</td>
                                    <td>
                                        @if ($internship->status == 1)
                                            <span class="status active">Active</span>
                                        @else
                                            <span class="status closed">Closed</span>
                                        @endif
                                    </td>
                                    <td>{{ \Carbon\Carbon::parse($internship->created_at)->format('M d, Y') }}</td>
                                    <td class="action-icons">
                                        <i class="fas fa-edit" data-bs-toggle="modal"
                                            data-bs-target="#editInternshipModal"
                                            data-id="{{ $internship->id }}"></i>
                                        <i class="fas fa-eye" data-bs-toggle="modal"
                                            data-bs-target="#viewInternshipModal"
                                            data-id="{{ $internship->id }}"></i>
                                        <i class="fas fa-trash"
                                            onclick="deleteInternship({{ $internship->id }})"></i>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="pagination">
                    <ul class="pagination">
                        <li class="page-item disabled"><a class="page-link" href="#">Previous</a></li>
                        <li class="page-item active"><a class="page-link" href="#">1</a></li>
                        <li class="page-item"><a class="page-link" href="#">2</a></li>
                        <li class="page-item"><a class="page-link" href="#">3</a></li>
                        <li class="page-item"><a class="page-link" href="#">Next</a></li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Applicants Section -->
        <div id="applicants" class="tab-content">
            <div class="content-section">
                <div class="section-header">
                    <h2>All Applicants</h2>
                    <div class="filter-options">
                        <select class="form-select me-2" style="width: auto;">
                            <option>All Status</option>
                            <option>Pending</option>
                            <option>Shortlisted</option>
                            <option>Rejected</option>
                        </select>
                        <select class="form-select" style="width: auto;">
                            <option>All Internships</option>
                            @foreach ($internships as $internship)
                                <option value="{{ $internship->id }}">{{ $internship->title }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="table-container">
                    <table class="internship-list">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Applied For</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Applied Date</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($recentApplicants as $applicant)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <img src="{{ $applicant->student->profile_image
                                                ? asset('storage/' . $applicant->student->profile_image)
                                                : 'https://via.placeholder.com/40' }}"
                                                alt="Applicant" class="applicant-img me-2"
                                                style="width: 40px; height: 40px;">
                                            {{ $applicant->student->name }}
                                        </div>
                                    </td>
                                    <td>{{ $applicant->internship->title }}</td>
                                    <td>{{ $applicant->student->email }}</td>
                                    <td>{{ $applicant->student->mobile ?? 'N/A' }}</td>
                                    <td>{{ \Carbon\Carbon::parse($applicant->created_at)->format('M d, Y') }}</td>
                                    <td>
                                        <span
                                            class="status {{ $applicant->status == 'pending' ? 'active' : ($applicant->status == 'rejected' ? 'closed' : 'active') }}">
                                            {{ ucfirst($applicant->status) }}
                                        </span>
                                    </td>
                                    <td class="action-icons">
                                        <i class="fas fa-eye text-primary view-applicant"
                                            data-id="{{ $applicant->id }}"></i>
                                        <i class="fas fa-edit text-warning edit-status"
                                            data-id="{{ $applicant->id }}"></i>
                                        <i class="fas fa-download text-success download-resume"
                                            data-id="{{ $applicant->id }}"></i>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- View Applicant Modal -->
                <div class="modal fade" id="viewApplicantModal" tabindex="-1">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Applicant Details</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body" id="applicantDetails">
                                <!-- AJAX content will load here -->
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Edit Status Modal -->
                <div class="modal fade" id="editStatusModal" tabindex="-1">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Update Status</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <form id="statusForm">
                                    <input type="hidden" name="id" id="appId">
                                    <select name="status" id="statusSelect" class="form-control">
                                        <option value="pending">Pending</option>
                                        <option value="shortlisted">Shortlisted</option>
                                        <option value="selected">Selected</option>
                                        <option value="rejected">Rejected</option>
                                    </select>
                                </form>
                            </div>
                            <div class="modal-footer">
                                <button class="btn btn-primary" id="saveStatusBtn">Save</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Pagination -->
                <div class="pagination">
                    <ul class="pagination">
                        <li class="page-item disabled"><a class="page-link" href="#">Previous</a></li>
                        <li class="page-item active"><a class="page-link" href="#">1</a></li>
                        <li class="page-item"><a class="page-link" href="#">2</a></li>
                        <li class="page-item"><a class="page-link" href="#">3</a></li>
                        <li class="page-item"><a class="page-link" href="#">Next</a></li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Analytics Section -->
        <div id="analytics" class="tab-content">
            <div class="dashboard-widgets">
                <div class="widget stat-widget applications">
                    <div class="icon-wrapper">
                        <i class="fas fa-file-alt"></i>
                    </div>
                    <div class="stat-info">
                        <h3>{{ $applicationsCount ?? 0 }}</h3>
                        <p>Total Applications</p>
                    </div>
                </div>
                <div class="widget stat-widget internships">
                    <div class="icon-wrapper">
                        <i class="fas fa-briefcase"></i>
                    </div>
                    <div class="stat-info">
                        <h3>{{ $internships->count() }}</h3>
                        <p>Active Internships</p>
                    </div>
                </div>
                <div class="widget stat-widget shortlisted">
                    <div class="icon-wrapper">
                        <i class="fas fa-star"></i>
                    </div>
                    <div class="stat-info">
                        <h3>{{ $shortlistedCount ?? 0 }}</h3>
                        <p>Shortlisted</p>
                    </div>
                </div>
                <div class="widget stat-widget" style="background: rgba(231, 76, 60, 0.1); color: #e74c3c;">
                    <div class="icon-wrapper" style="background: rgba(231, 76, 60, 0.2); color: #e74c3c;">
                        <i class="fas fa-times-circle"></i>
                    </div>
                    <div class="stat-info">
                        <h3>{{ $rejectedCount ?? 0 }}</h3>
                        <p>Rejected</p>
                    </div>
                </div>
            </div>

            <div class="content-section">
                <div class="section-header">
                    <h2>Applications Overview</h2>
                </div>
                <div class="chart-container">
                    <canvas id="applicationsChart"></canvas>
                </div>
            </div>

            <div class="content-section">
                <div class="section-header">
                    <h2>Internship Performance</h2>
                </div>
                <div class="chart-container">
                    <canvas id="internshipPerformanceChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p>© 2023 Nettech HR Dashboard. All rights reserved.</p>
        </div>
    </div>

    <!-- Internship Modal -->
    <div class="modal fade" id="internshipModal" tabindex="-1" aria-labelledby="internshipModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content shadow-lg rounded-3">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="internshipModalLabel">
                        <i class="fas fa-briefcase"></i> Post New Internship
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>

                <form action="{{ route('internships.store') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Title</label>
                            <input type="text" name="title" class="form-control"
                                placeholder="Enter internship title" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea name="description" class="form-control" rows="4" placeholder="Describe the internship" required></textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Duration</label>
                                <input type="text" name="duration" class="form-control"
                                    placeholder="e.g. 3 months" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Location</label>
                                <input type="text" name="location" class="form-control"
                                    placeholder="e.g. Mumbai / Remote" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Stipend</label>
                                <input type="text" name="stipend" class="form-control"
                                    placeholder="e.g. ₹5000 /month or Unpaid" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Application Deadline</label>
                                <input type="date" name="deadline" class="form-control" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Skills Required</label>
                            <input type="text" name="skills_required" class="form-control"
                                placeholder="e.g. PHP, Laravel, Communication" required>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-paper-plane"></i> Submit
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            // Setup CSRF for AJAX
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            // 🔹 View Applicant
          $(document).on('click', '.view-applicant', function () {
    let id = $(this).data('id');
    console.log("👀 View clicked, ID:", id);

    $.get(`/hr/applications/${id}`, function (data) {
        let applicant = data.applicant;
        let student = applicant.student;
        let internship = applicant.internship;

        let html = `
            <div class="row">
              <div class="col-md-4 text-center">
                <img src="/storage/${student.profile_image}" class="img-thumbnail rounded-circle mb-2" width="120">
                <h5>${student.name}</h5>
                <p>${student.email} <br>${student.mobile}</p>
              </div>
              <div class="col-md-8">
                <h6><strong>Internship:</strong> ${internship.title}</h6>
                <p><strong>Skills:</strong> ${student.skills}</p>
                <p><strong>Qualification:</strong> ${student.qualification} (${student.passing_year})</p>
                <p><strong>College:</strong> ${student.college_name}</p>
                <p><strong>Status:</strong> ${applicant.status}</p>
              </div>
            </div>
        `;
        $("#applicantDetails").html(html);
        $("#viewApplicantModal").modal('show');
    }).fail(function (xhr) {
        console.error("❌ Error:", xhr.responseText);
        alert("Error loading applicant details.");
    });
});


            // 🔹 Edit Status
            $(document).on('click', '.edit-status', function() {
                let id = $(this).data('id');
                console.log("✏️ Edit clicked, ID:", id);
                $("#appId").val(id);
                $("#editStatusModal").modal('show');
            });

            // Save status
            $(document).on('click', '#saveStatusBtn', function(e) {
                e.preventDefault();
                let id = $("#appId").val();
                let status = $("#statusSelect").val();
                console.log("💾 Saving status:", id, status);

                $.post(`/hr/applications/${id}/status`, {
                    status: status
                }, function(res) {
                    console.log("✅ Status updated:", res);
                    alert(res.message);
                    $("#editStatusModal").modal('hide');
                    location.reload();
                }).fail(function(xhr) {
                    console.error("❌ Error saving:", xhr.responseText);
                });
            });

            // 🔹 Download Resume
            $(document).on('click', '.download-resume', function() {
                let id = $(this).data('id');
                console.log("⬇️ Download clicked, ID:", id);
                window.location.href = `/hr/applications/${id}/resume`;
            });
        });
    </script>


    <script>
        // Tab switching functionality
        document.addEventListener("DOMContentLoaded", function() {
            const tabs = document.querySelectorAll(".tab-link");
            const contents = document.querySelectorAll(".tab-content");

            tabs.forEach(tab => {
                tab.addEventListener("click", function() {
                    // remove active from all
                    tabs.forEach(t => t.classList.remove("active"));
                    contents.forEach(c => c.classList.remove("active"));

                    // add active to clicked tab + target content
                    this.classList.add("active");
                    document.getElementById(this.dataset.target).classList.add("active");
                });
            });

            // Initialize charts
            initCharts();

            // Notification mark as read functionality

        });

        // Notification functionality
        document.addEventListener("DOMContentLoaded", function() {
            const notificationBell = document.getElementById("notificationBell");
            const notificationModal = document.getElementById("notificationModal");
            const closeNotification = document.querySelector(".close-notification");

            notificationBell.addEventListener("click", function() {
                notificationModal.style.display = "block";
            });

            closeNotification.addEventListener("click", function() {
                notificationModal.style.display = "none";
            });

            window.addEventListener("click", function(event) {
                if (event.target == notificationModal) {
                    notificationModal.style.display = "none";
                }
            });

            // Mark notifications as read when clicked
            const notificationItems = document.querySelectorAll(".notification-item.unread");
            notificationItems.forEach(item => {
                item.addEventListener("click", function() {
                    this.classList.remove("unread");
                    updateNotificationCount();
                });
            });

            // Mark all as read button
            const markAllReadBtn = document.querySelector(".notification-actions .btn-outline-secondary");
            markAllReadBtn.addEventListener("click", function() {
                document.querySelectorAll(".notification-item.unread").forEach(item => {
                    item.classList.remove("unread");
                });
                updateNotificationCount();
            });
        });

        function updateNotificationCount() {
            const unreadCount = document.querySelectorAll(".notification-item.unread").length;
            const badge = document.querySelector(".notification-badge");

            if (unreadCount > 0) {
                badge.textContent = unreadCount;
            } else {
                badge.style.display = "none";
            }
        }

        // Profile dropdown functionality
        document.addEventListener("DOMContentLoaded", function() {
            const profileToggle = document.querySelector(".profile-toggle");
            const dropdown = document.querySelector(".dropdown-menu");

            if (profileToggle && dropdown) {
                profileToggle.addEventListener("click", function(e) {
                    e.stopPropagation(); // prevent closing immediately
                    dropdown.style.display =
                        dropdown.style.display === "block" ? "none" : "block";
                });

                // Close dropdown if clicked outside
                document.addEventListener("click", function(e) {
                    if (!profileToggle.contains(e.target)) {
                        dropdown.style.display = "none";
                    }
                });
            }
        });

        // Initialize charts
        function initCharts() {
            // Applications Overview Chart
            const applicationsCtx = document.getElementById('applicationsChart').getContext('2d');
            const applicationsChart = new Chart(applicationsCtx, {
                type: 'bar',
                data: {
                    labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                    datasets: [{
                        label: 'Applications',
                        data: [12, 19, 15, 17, 22, 25, 18, 16, 21, 23, 26, 30],
                        backgroundColor: 'rgba(52, 152, 219, 0.5)',
                        borderColor: 'rgba(52, 152, 219, 1)',
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });

            // Internship Performance Chart
            const performanceCtx = document.getElementById('internshipPerformanceChart').getContext('2d');
            const performanceChart = new Chart(performanceCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Web Development', 'Data Science', 'Graphic Design', 'Marketing', 'Content Writing'],
                    datasets: [{
                        data: [30, 15, 20, 25, 10],
                        backgroundColor: [
                            'rgba(52, 152, 219, 0.7)',
                            'rgba(46, 204, 113, 0.7)',
                            'rgba(155, 89, 182, 0.7)',
                            'rgba(241, 196, 15, 0.7)',
                            'rgba(230, 126, 34, 0.7)'
                        ],
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false
                }
            });
        }

        // Placeholder functions for actions


        document.getElementById("openNotifications").onclick = function() {
            document.getElementById("notificationModal").style.display = "block";
        };
        document.getElementById("closeNotifications").onclick = function() {
            document.getElementById("notificationModal").style.display = "none";
        };
        window.onclick = function(event) {
            if (event.target == document.getElementById("notificationModal")) {
                document.getElementById("notificationModal").style.display = "none";
            }
        };
    </script>

</body>

</html>
