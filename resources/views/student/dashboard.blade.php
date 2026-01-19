<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Internship Portal</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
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
            display: flex;
            align-items: center;
            position: relative;
            cursor: pointer;
        }

        .user-profile img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
            margin-right: 10px;
        }

        /* Dropdown container */
        .dropdown-menu {
            display: none;
            position: absolute;
            top: 100%;
            right: 0;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            padding: 8px 0;
            margin-top: 8px;
            min-width: 160px;
            z-index: 100;
        }

        /* Show on hover */
        .user-profile:hover .dropdown-menu {
            display: block;
        }

        /* Show on click (with JS adding .show) */
        .user-profile.active .dropdown-menu {
            display: block;
        }

        /* Dropdown items */
        .dropdown-item {
            display: flex;
            align-items: center;
            padding: 8px 15px;
            text-decoration: none;
            color: #333;
            font-size: 14px;
            transition: background 0.3s ease, color 0.3s ease;
        }

        .dropdown-item i {
            font-size: 16px;
        }

        /* Hover effect */
        .dropdown-item:hover {
            background: #f5f5f5;
            color: #007bff;
        }

        /* Logout in red */
        .dropdown-item.text-danger:hover {
            background: #ffeaea;
            color: #dc3545;
        }

        /* Show dropdown on hover */
        .user-profile:hover .dropdown-menu {
            display: block;
        }



        /* Main Content */
        .main-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        /* Welcome Banner */
        .welcome-banner {
            background: linear-gradient(120deg, var(--primary), var(--secondary));
            color: white;
            border-radius: 10px;
            padding: 30px;
            margin-bottom: 20px;
            box-shadow: var(--shadow);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .welcome-text h2 {
            font-size: 1.8rem;
            margin-bottom: 10px;
        }

        .welcome-text p {
            opacity: 0.9;
        }

        .search-box {
            display: flex;
            align-items: center;
            background: rgba(255, 255, 255, 0.2);
            padding: 10px 15px;
            border-radius: 50px;
            width: 300px;
            backdrop-filter: blur(10px);
        }

        .search-box input {
            border: none;
            outline: none;
            background: transparent;
            margin-left: 10px;
            width: 100%;
            color: white;
        }

        .search-box input::placeholder {
            color: rgba(255, 255, 255, 0.8);
        }

        /* Dashboard Sections */
        .dashboard-section {
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: var(--shadow);
            margin-bottom: 20px;
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 1px solid #eee;
        }

        .section-header h2 {
            font-size: 1.3rem;
            color: var(--dark);
        }

        .filter-options {
            display: flex;
            gap: 10px;
        }

        .filter-btn {
            padding: 8px 15px;
            background: var(--light);
            border: none;
            border-radius: 20px;
            cursor: pointer;
            font-size: 0.9rem;
            transition: var(--transition);
        }

        .filter-btn.active {
            background: var(--primary);
            color: white;
        }

        /* Internship Cards */
        .internship-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
        }

        .internship-card {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: var(--shadow);
            transition: var(--transition);
            border: 1px solid #eee;
        }

        .internship-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }

        .card-header {
            padding: 20px;
            border-bottom: 1px solid #eee;
        }

        .card-header h3 {
            font-size: 1.2rem;
            margin-bottom: 5px;
            color: var(--secondary);
        }

        .company {
            display: flex;
            align-items: center;
            color: var(--gray);
            font-size: 0.9rem;
        }

        .company img {
            width: 25px;
            height: 25px;
            border-radius: 50%;
            object-fit: cover;
            margin-right: 10px;
        }

        .card-body {
            padding: 20px;
        }

        .details {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
        }

        .detail-item {
            display: flex;
            align-items: center;
            color: var(--gray);
            font-size: 0.9rem;
        }

        .detail-item i {
            margin-right: 5px;
            color: var(--primary);
        }

        .tags {
            display: flex;
            flex-wrap: wrap;
            gap: 5px;
            margin-bottom: 15px;
        }

        .tag {
            padding: 5px 10px;
            background: var(--light);
            border-radius: 20px;
            font-size: 0.8rem;
            color: var(--gray);
        }

        .card-footer {
            padding: 15px 20px;
            background: #f9f9f9;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .status {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .status.open {
            background: rgba(46, 204, 113, 0.2);
            color: var(--success);
        }

        .status.closed {
            background: rgba(231, 76, 60, 0.2);
            color: var(--accent);
        }

        .btn {
            padding: 8px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 600;
            transition: var(--transition);
        }

        .btn-primary {
            background: var(--primary);
            color: white;
        }

        .btn-primary:hover {
            background: #2980b9;
        }

        .btn-outline {
            background: transparent;
            border: 1px solid var(--primary);
            color: var(--primary);
        }

        .btn-outline:hover {
            background: var(--primary);
            color: white;
        }

        /* Applications Section */
        .applications-list {
            width: 100%;
            border-collapse: collapse;
        }

        .applications-list th,
        .applications-list td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }

        .applications-list th {
            color: var(--gray);
            font-weight: 600;
        }

        .applications-list tr:hover {
            background: #f9f9f9;
        }

        .app-status {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .app-status.pending {
            background: rgba(243, 156, 18, 0.2);
            color: var(--warning);
        }

        .app-status.accepted {
            background: rgba(46, 204, 113, 0.2);
            color: var(--success);
        }

        .app-status.rejected {
            background: rgba(231, 76, 60, 0.2);
            color: var(--accent);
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

            .welcome-banner {
                flex-direction: column;
                text-align: center;
            }

            .search-box {
                margin-top: 15px;
                width: 100%;
            }

            .internship-grid {
                grid-template-columns: 1fr;
            }

            .filter-options {
                flex-wrap: wrap;
                justify-content: center;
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
                    <p>{{ $student->qualification }}</p>
                </div>
            </div>

            <!-- Dropdown Menu -->
            <div class="dropdown-menu">
                <a href="{{ route('student.profile') }}" class="dropdown-item">
                    <i class="fas fa-user-circle me-2"></i> Profile
                </a>
                <a href="" class="dropdown-item">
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
        <!-- Welcome Banner -->
        <div class="welcome-banner">
            <div class="welcome-text">
                <h2>Welcome back, {{ $student->name }}!</h2>
                <p>Discover your next internship opportunity from 100+ available positions</p>
            </div>
            <div class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" placeholder="Search internships...">
            </div>
        </div>

        <!-- Available Internships Section -->
        <div class="dashboard-section">
            <div class="section-header">
                <h2>Available Internships</h2>
                  <a href="{{ route('student.profile') }}" class="btn btn-outline-warning">
            Complete Profile to Apply
        </a>
                <div class="filter-options">
                    <button class="filter-btn active">All</button>
                    <button class="filter-btn">Technology</button>
                    <button class="filter-btn">Business</button>
                    <button class="filter-btn">Design</button>
                </div>
            </div>
            <div class="internship-grid">
                @foreach ($internships as $internship)
                    <div class="internship-card">
                        <div class="card-header">
                            <h3>{{ $internship->title }}</h3>
                            <div class="company">
                                {{-- Show HR profile image if available, else default --}}
                                @if ($internship->hr && $internship->hr->profile_image)
                                    <img src="{{ asset('storage/' . $internship->hr->profile_image) }}"
                                        alt="{{ $internship->hr->name }}">
                                @else
                                    <img src="https://via.placeholder.com/40" alt="HR">
                                @endif
                                <span>{{ $internship->hr ? $internship->hr->name : 'Unknown HR' }}</span>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="details">
                                <div class="detail-item">
                                    <i class="fas fa-map-marker-alt"></i>
                                    <span>{{ $internship->location }}</span>
                                </div>
                                <div class="detail-item">
                                    <i class="fas fa-rupee-sign"></i>
                                    <span>{{ $internship->stipend }}</span>
                                </div>
                            </div>
                            <p>{{ Str::limit($internship->description, 120) }}</p>
                            <div class="tags">
                                @foreach (explode(',', $internship->skills_required) as $skill)
                                    <span class="tag">{{ trim($skill) }}</span>
                                @endforeach
                            </div>
                        </div>

                        @php
                            $status = $appliedMap[$internship->id] ?? null;
                            $student = Auth::guard('student')->user();
                            $profileIncomplete =
                                empty($student->resume) || empty($student->skills) || empty($student->profile_image);
                        @endphp
                        <div class="card-footer">
                            <span class="status {{ $internship->status == 1 ? 'open' : 'closed' }}">
                                {{ $internship->status == 1 ? 'Open' : 'Closed' }}
                            </span>

                            @if ($profileIncomplete)
                                <button class="btn btn-secondary" disabled>
                                    Complete your profile to apply
                                </button>
                            @else
                                @if ($status)
                                    @if ($status === 'pending')
                                        <button class="btn btn-warning" disabled>Applied</button>
                                    @elseif ($status === 'shortlisted')
                                        <button class="btn btn-info" disabled>Shortlisted</button>
                                    @elseif ($status === 'selected')
                                        <button class="btn btn-success" disabled>Selected</button>
                                    @elseif ($status === 'rejected')
                                        <button class="btn btn-danger" disabled>Rejected</button>
                                    @endif
                                @else
                                    <button class="btn btn-primary apply-btn" data-id="{{ $internship->id }}">
                                        Apply Now
                                    </button>
                                @endif
                            @endif
                        </div>

                    </div>
                @endforeach

            </div>
        </div>
      
        <!-- My Applications Section -->
        <div class="dashboard-section">
            <div class="section-header">
                <h2>My Applications</h2>
                <button class="btn btn-outline">View All</button>
            </div>
            <table class="applications-list">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Location</th>
                        <th>Applied Date</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($studentApplied as $application)
                        <tr>
                            <td>{{ $application->internship->title }}</td>
                            <td>{{ $application->internship->location }}</td>
                            <td>{{ $application->created_at->format('M d, Y') }}</td>
                            <td>
                                @if ($application->status == 'pending')
                                    <span class="app-status pending">Pending</span>
                                @elseif($application->status == 'shortlisted')
                                    <span class="app-status shortlisted">Shortlisted</span>
                                @elseif($application->status == 'selected')
                                    <span class="app-status accepted">Selected</span>
                                @elseif($application->status == 'rejected')
                                    <span class="app-status rejected">Rejected</span>
                                @endif
                            </td>
                           
                            <td>
                                <button type="button" class="btn btn-outline view-btn" data-bs-toggle="modal"
                                    data-bs-target="#internshipModal" data-id="{{ $internship->id }}"
                                    data-hrname="{{ $internship->hr->name ?? 'N/A' }}"
                                    data-title="{{ $internship->title }}"
                                    data-description="{{ $internship->description }}"
                                    data-duration="{{ $internship->duration }}"
                                    data-location="{{ $internship->location }}"
                                    data-stipend="{{ $internship->stipend }}"
                                    data-deadline="{{ $internship->deadline->format('M d, Y') }}"
                                    data-skills="{{ $internship->skills_required }}"
                                    data-status="{{ $internship->status }}"
                                    data-created="{{ $internship->created_at->format('M d, Y') }}">
                                    View
                                </button>
                            </td>

                           
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">You have not applied to any internships yet.</td>
                        </tr>
                    @endforelse
                </tbody>


            </table>
        </div>
    </div>
    <div class="modal fade" id="internshipModal" tabindex="-1" aria-labelledby="internshipModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title" id="internshipModalLabel">Internship Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <table class="table table-bordered">
                        <tr>
                            <th>ID</th>
                            <td id="modal-id"></td>
                        </tr>
                        <tr>
                            <th>HR Name</th>
                            <td id="modal-hr"></td>
                        </tr>
                        <tr>
                            <th>Title</th>
                            <td id="modal-title"></td>
                        </tr>

                        <!-- Expandable Description -->
                        <tr>
                            <th>Description</th>
                            <td>
                                <span id="modal-description-short"></span>
                                <span id="modal-description-full" class="d-none"></span>
                                <a href="javascript:void(0)" id="toggle-desc" class="text-primary">Read More</a>
                            </td>
                        </tr>

                        <tr>
                            <th>Duration</th>
                            <td id="modal-duration"></td>
                        </tr>
                        <tr>
                            <th>Location</th>
                            <td id="modal-location"></td>
                        </tr>
                        <tr>
                            <th>Stipend</th>
                            <td id="modal-stipend"></td>
                        </tr>
                        <tr>
                            <th>Deadline</th>
                            <td id="modal-deadline"></td>
                        </tr>
                        <tr>
                            <th>Skills Required</th>
                            <td id="modal-skills"></td>
                        </tr>
                        <tr>
                            <th>Status</th>
                            <td id="modal-status"></td>
                        </tr>
                        <tr>
                            <th>Created At</th>
                            <td id="modal-created"></td>
                        </tr>

                    </table>
                </div>


                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>

            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        <p>© 2023 Nettech Student Portal. All rights reserved.</p>
    </footer>

    <script>
        // Filter functionality
        const filterButtons = document.querySelectorAll('.filter-btn');
        filterButtons.forEach(button => {
            button.addEventListener('click', () => {
                filterButtons.forEach(btn => btn.classList.remove('active'));
                button.classList.add('active');
                // In a real application, this would filter the internships
                console.log(`Filtering by: ${button.textContent}`);
            });
        });

        // Search functionality
        const searchBox = document.querySelector('.search-box input');
        searchBox.addEventListener('keyup', (e) => {
            if (e.key === 'Enter') {
                // In a real application, this would search internships
                console.log(`Searching for: ${searchBox.value}`);
            }
        });

        // Apply button functionality
        document.querySelectorAll('.apply-btn').forEach(button => {
            button.addEventListener('click', function() {
                let internshipId = this.getAttribute('data-id');

                fetch(`/apply/${internshipId}`, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify({})
                    })
                    .then(res => res.json())
                    .then(data => {
                        alert(data.message);
                    })
                    .catch(err => console.error(err));
            });
        });
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const profile = document.querySelector(".user-profile .profile-toggle");
            const userProfile = document.querySelector(".user-profile");

            if (profile) {
                profile.addEventListener("click", function(e) {
                    e.stopPropagation();
                    userProfile.classList.toggle("active");
                });
            }

            // Close dropdown when clicking outside
            document.addEventListener("click", function() {
                userProfile.classList.remove("active");
            });
        });

        // internship modal

        document.addEventListener("DOMContentLoaded", function() {
            var internshipModal = document.getElementById('internshipModal');

            internshipModal.addEventListener('show.bs.modal', function(event) {
                var button = event.relatedTarget;

                // Populate fields
                document.getElementById('modal-id').textContent = button.getAttribute('data-id');
                document.getElementById('modal-hr').textContent = button.getAttribute('data-hrname');
                document.getElementById('modal-title').textContent = button.getAttribute('data-title');

                let desc = button.getAttribute('data-description') || '';
                let shortDesc = desc.length > 100 ? desc.substring(0, 100) + "..." : desc;

                document.getElementById('modal-description-short').textContent = shortDesc;
                document.getElementById('modal-description-full').textContent = desc;

                document.getElementById('modal-duration').textContent = button.getAttribute(
                    'data-duration');
                document.getElementById('modal-location').textContent = button.getAttribute(
                    'data-location');
                document.getElementById('modal-stipend').textContent = button.getAttribute('data-stipend');
                document.getElementById('modal-deadline').textContent = button.getAttribute(
                    'data-deadline');
                document.getElementById('modal-skills').textContent = button.getAttribute('data-skills');
                document.getElementById('modal-status').textContent = button.getAttribute('data-status') ==
                    1 ? "Active" : "Inactive";
                document.getElementById('modal-created').textContent = button.getAttribute('data-created');
                document.getElementById('modal-updated').textContent = button.getAttribute('data-updated');

                // Reset description view
                document.getElementById('modal-description-full').classList.add("d-none");
                document.getElementById('modal-description-short').classList.remove("d-none");
                document.getElementById('toggle-desc').textContent = "Read More";
            });

            // Toggle description
            document.getElementById('toggle-desc').addEventListener('click', function() {
                let short = document.getElementById('modal-description-short');
                let full = document.getElementById('modal-description-full');
                if (full.classList.contains("d-none")) {
                    short.classList.add("d-none");
                    full.classList.remove("d-none");
                    this.textContent = "Read Less";
                } else {
                    short.classList.remove("d-none");
                    full.classList.add("d-none");
                    this.textContent = "Read More";
                }
            });
        });
    </script>

</body>

</html>
