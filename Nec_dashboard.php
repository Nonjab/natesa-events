<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NEC Dashboard - NaTeSA Student Information System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #1a73e8;
            --primary-dark: #0d47a1;
            --secondary: #34a853;
            --warning: #f9ab00;
            --danger: #ea4335;
            --light: #f8f9fa;
            --dark: #202124;
            --gray: #5f6368;
            --light-gray: #dadce0;
            --sidebar-width: 250px;
            --header-height: 70px;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }
        
        body {
            background-color: #f5f7fa;
            color: var(--dark);
            display: flex;
            min-height: 100vh;
        }
        
        /* Sidebar Styles */
        .sidebar {
            width: var(--sidebar-width);
            background: linear-gradient(180deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: white;
            height: 100vh;
            position: fixed;
            padding: 20px 0;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
            z-index: 100;
            transition: width 0.3s ease;
        }
        
        .logo-container {
            display: flex;
            align-items: center;
            padding: 0 20px 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
            margin-bottom: 20px;
        }
        
        .logo {
            font-size: 24px;
            font-weight: 700;
            margin-left: 10px;
            transition: opacity 0.3s ease;
        }
        
        .logo-icon {
            background: white;
            color: var(--primary);
            width: 40px;
            height: 40px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .nav-links {
            list-style: none;
            padding: 0 15px;
        }
        
        .nav-links li {
            margin-bottom: 5px;
        }
        
        .nav-links a {
            color: white;
            text-decoration: none;
            display: flex;
            align-items: center;
            padding: 12px 15px;
            border-radius: 8px;
            transition: all 0.3s ease;
        }
        
        .nav-links a:hover, .nav-links a.active {
            background: rgba(255, 255, 255, 0.1);
        }
        
        .nav-links i {
            margin-right: 15px;
            font-size: 18px;
            min-width: 20px;
            text-align: center;
        }
        
        .nav-links span {
            transition: opacity 0.3s ease;
        }
        
        /* Main Content Styles */
        .main-content {
            flex: 1;
            margin-left: var(--sidebar-width);
            padding: 20px;
            transition: margin-left 0.3s ease;
        }
        
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: white;
            padding: 15px 25px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            margin-bottom: 25px;
        }
        
        .header-title h1 {
            font-size: 24px;
            font-weight: 600;
            color: var(--dark);
        }
        
        .header-title p {
            color: var(--gray);
            font-size: 14px;
        }
        
        .user-info {
            display: flex;
            align-items: center;
        }
        
        .user-info img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            margin-right: 10px;
            object-fit: cover;
        }
        
        .user-details h4 {
            font-size: 14px;
            font-weight: 600;
        }
        
        .user-details p {
            font-size: 12px;
            color: var(--gray);
        }
        
        /* Dashboard Cards */
        .dashboard-cards {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 20px;
            margin-bottom: 25px;
        }
        
        .card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            transition: transform 0.3s ease;
        }
        
        .card:hover {
            transform: translateY(-5px);
        }
        
        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }
        
        .card-title {
            font-size: 16px;
            font-weight: 600;
            color: var(--gray);
        }
        
        .card-icon {
            width: 40px;
            height: 40px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
        }
        
        .card-icon.members {
            background: var(--primary);
        }
        
        .card-icon.branches {
            background: var(--secondary);
        }
        
        .card-icon.events {
            background: var(--warning);
        }
        
        .card-icon.alumni {
            background: var(--danger);
        }
        
        .card-value {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 5px;
        }
        
        .card-change {
            font-size: 12px;
            display: flex;
            align-items: center;
        }
        
        .card-change.positive {
            color: var(--secondary);
        }
        
        .card-change.negative {
            color: var(--danger);
        }
        
        /* Charts and Tables */
        .dashboard-content {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 20px;
            margin-bottom: 25px;
        }
        
        .content-card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }
        
        .content-card h3 {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 1px solid var(--light-gray);
        }
        
        .chart-container {
            height: 250px;
            position: relative;
        }
        
        .chart-bars {
            display: flex;
            align-items: flex-end;
            height: 200px;
            margin-top: 20px;
            gap: 10px;
            justify-content: center;
            position: relative;
        }
        
        .chart-bar {
            background: var(--primary);
            width: 30px;
            border-radius: 4px;
            transition: all 0.3s ease;
            position: relative;
            cursor: pointer;
        }
        
        .chart-bar:hover {
            background: var(--primary-dark);
            transform: scale(1.05);
        }
        
        .chart-bar:hover::after {
            content: attr(data-value);
            position: absolute;
            top: -30px;
            left: 50%;
            transform: translateX(-50%);
            background: var(--dark);
            color: white;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            white-space: nowrap;
        }
        
        .chart-labels {
            display: flex;
            justify-content: space-between;
            margin-top: 10px;
            padding: 0 10px;
            font-size: 12px;
            color: var(--gray);
        }
        
        .branch-list {
            list-style: none;
        }
        
        .branch-item {
            display: flex;
            align-items: center;
            padding: 12px 0;
            border-bottom: 1px solid var(--light-gray);
        }
        
        .branch-item:last-child {
            border-bottom: none;
        }
        
        .branch-icon {
            width: 40px;
            height: 40px;
            border-radius: 8px;
            background: var(--light);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            color: var(--primary);
        }
        
        .branch-info h4 {
            font-size: 14px;
            font-weight: 600;
        }
        
        .branch-info p {
            font-size: 12px;
            color: var(--gray);
        }
        
        .branch-stats {
            margin-left: auto;
            text-align: right;
        }
        
        .branch-stats .members {
            font-weight: 600;
            font-size: 14px;
        }
        
        .branch-stats .alumni {
            font-size: 12px;
            color: var(--gray);
        }
        
        /* Recent Activity */
        .recent-activity {
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }
        
        .activity-list {
            list-style: none;
        }
        
        .activity-item {
            display: flex;
            padding: 12px 0;
            border-bottom: 1px solid var(--light-gray);
        }
        
        .activity-item:last-child {
            border-bottom: none;
        }
        
        .activity-icon {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: var(--light);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            color: var(--primary);
        }
        
        .activity-details h4 {
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 3px;
        }
        
        .activity-details p {
            font-size: 12px;
            color: var(--gray);
        }
        
        .activity-time {
            margin-left: auto;
            font-size: 12px;
            color: var(--gray);
        }
        
        /* Buttons */
        .btn {
            padding: 8px 15px;
            border-radius: 6px;
            border: none;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        
        .btn i {
            margin-right: 5px;
        }
        
        .btn-primary {
            background: var(--primary);
            color: white;
        }
        
        .btn-primary:hover {
            background: var(--primary-dark);
        }
        
        .btn-outline {
            background: transparent;
            border: 1px solid var(--light-gray);
            color: var(--gray);
        }
        
        .btn-outline:hover {
            background: var(--light);
        }
        
        /* Toast Notification */
        .toast {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: var(--dark);
            color: white;
            padding: 12px 20px;
            border-radius: 6px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            transform: translateY(100px);
            opacity: 0;
            transition: all 0.3s ease;
            z-index: 1000;
        }
        
        .toast.show {
            transform: translateY(0);
            opacity: 1;
        }
        
        /* Responsive Design */
        @media (max-width: 992px) {
            .dashboard-content {
                grid-template-columns: 1fr;
            }
        }
        
        @media (max-width: 768px) {
            .sidebar {
                width: 70px;
            }
            
            .logo-text, .nav-links span {
                opacity: 0;
                position: absolute;
            }
            
            .logo-container {
                justify-content: center;
                padding: 10px;
            }
            
            .nav-links a {
                justify-content: center;
                padding: 15px;
            }
            
            .nav-links i {
                margin-right: 0;
                font-size: 20px;
            }
            
            .main-content {
                margin-left: 70px;
            }
            
            .dashboard-cards {
                grid-template-columns: 1fr;
            }
        }
        
        @media (max-width: 480px) {
            .header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }
            
            .user-info {
                align-self: flex-end;
            }
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="logo-container">
            <div class="logo-icon">
                <i class="fas fa-graduation-cap"></i>
            </div>
            <div class="logo">NaTeSA</div>
        </div>
        
        <ul class="nav-links">
            <li><a href="#" class="active"><i class="fas fa-home"></i> <span>Dashboard</span></a></li>
            <li><a href="#"><i class="fas fa-users"></i> <span>Members</span></a></li>
            <li><a href="branch.php"><i class="fas fa-code-branch"></i> <span>Branches</span></a></li>
            <li><a href="events_management.php"><i class="fas fa-calendar-alt"></i> <span>Events</span></a></li>
            <li><a href="#"><i class="fas fa-newspaper"></i> <span>News</span></a></li>
            <li><a href="resources.php"><i class="fas fa-file-alt"></i> <span>Resources</span></a></li>
            <li><a href="member.php"><i class="fas fa-user-graduate"></i> <span>Alumni</span></a></li>
            <li><a href="member.php"><i class="fas fa-cog"></i> <span>Settings</span></a></li>
        </ul>
    </div>
    
    <!-- Main Content -->
    <div class="main-content">
        <!-- Header -->
        <div class="header">
            <div class="header-title">
                <h1>National Executive Committee Dashboard</h1>
                <p>Overview of all NaTeSA branches nationwide</p>
            </div>
            
            <div class="user-info">
                <img src="https://randomuser.me/api/portraits/men/75.jpg" alt="User">
                <div class="user-details">
                    <h4>John Shembe</h4>
                    <p>NEC President</p>
                </div>
            </div>
        </div>
        
        <!-- Dashboard Cards -->
        <div class="dashboard-cards">
            <div class="card">
                <div class="card-header">
                    <div class="card-title">Total Members</div>
                    <div class="card-icon members">
                        <i class="fas fa-users"></i>
                    </div>
                </div>
                <div class="card-value">2,847</div>
                <div class="card-change positive">
                    <i class="fas fa-arrow-up"></i> 12% increase from last month
                </div>
            </div>
            
            <div class="card">
                <div class="card-header">
                    <div class="card-title">Active Branches</div>
                    <div class="card-icon branches">
                        <i class="fas fa-code-branch"></i>
                    </div>
                </div>
                <div class="card-value">24</div>
                <div class="card-change positive">
                    <i class="fas fa-arrow-up"></i> 2 new branches this year
                </div>
            </div>
            
            <div class="card">
                <div class="card-header">
                    <div class="card-title">Upcoming Events</div>
                    <div class="card-icon events">
                        <i class="fas fa-calendar-alt"></i>
                    </div>
                </div>
                <div class="card-value">18</div>
                <div class="card-change positive">
                    <i class="fas fa-arrow-up"></i> 5 events this week
                </div>
            </div>
            
            <div class="card">
                <div class="card-header">
                    <div class="card-title">Alumni Network</div>
                    <div class="card-icon alumni">
                        <i class="fas fa-user-graduate"></i>
                    </div>
                </div>
                <div class="card-value">1,243</div>
                <div class="card-change positive">
                    <i class="fas fa-arrow-up"></i> 45 new alumni this month
                </div>
            </div>
        </div>
        
        <!-- Charts and Branch List -->
        <div class="dashboard-content">
            <div class="content-card">
                <h3>Membership Growth</h3>
                <div class="chart-container">
                    <div class="chart-bars">
                        <div class="chart-bar" data-value="1,850" style="height: 40px;"></div>
                        <div class="chart-bar" data-value="1,920" style="height: 70px;"></div>
                        <div class="chart-bar" data-value="2,050" style="height: 100px;"></div>
                        <div class="chart-bar" data-value="2,200" style="height: 130px;"></div>
                        <div class="chart-bar" data-value="2,350" style="height: 160px;"></div>
                        <div class="chart-bar" data-value="2,450" style="height: 180px;"></div>
                        <div class="chart-bar" data-value="2,550" style="height: 150px;"></div>
                        <div class="chart-bar" data-value="2,600" style="height: 120px;"></div>
                        <div class="chart-bar" data-value="2,650" style="height: 90px;"></div>
                        <div class="chart-bar" data-value="2,700" style="height: 110px;"></div>
                        <div class="chart-bar" data-value="2,750" style="height: 140px;"></div>
                        <div class="chart-bar" data-value="2,847" style="height: 170px;"></div>
                    </div>
                    <div class="chart-labels">
                        <span>Jan</span><span>Feb</span><span>Mar</span><span>Apr</span><span>May</span><span>Jun</span>
                        <span>Jul</span><span>Aug</span><span>Sep</span><span>Oct</span><span>Nov</span><span>Dec</span>
                    </div>
                </div>
            </div>
            
            <div class="content-card">
                <h3>Top Branches</h3>
                <ul class="branch-list">
                    <li class="branch-item">
                        <div class="branch-icon">
                            <i class="fas fa-university"></i>
                        </div>
                        <div class="branch-info">
                            <h4>University of Zululand</h4>
                            <p>KwaZulu-Natal</p>
                        </div>
                        <div class="branch-stats">
                            <div class="members">428 members</div>
                            <div class="alumni">203 alumni</div>
                        </div>
                    </li>
                    
                    <li class="branch-item">
                        <div class="branch-icon">
                            <i class="fas fa-university"></i>
                        </div>
                        <div class="branch-info">
                            <h4>Durban University of Technology</h4>
                            <p>KwaZulu-Natal</p>
                        </div>
                        <div class="branch-stats">
                            <div class="members">395 members</div>
                            <div class="alumni">187 alumni</div>
                        </div>
                    </li>
                    
                    <li class="branch-item">
                        <div class="branch-icon">
                            <i class="fas fa-university"></i>
                        </div>
                        <div class="branch-info">
                            <h4>Mangosuthu University of Technology</h4>
                            <p>KwaZulu-Natal</p>
                        </div>
                        <div class="branch-stats">
                            <div class="members">372 members</div>
                            <div class="alumni">165 alumni</div>
                        </div>
                    </li>
                    
                    <li class="branch-item">
                        <div class="branch-icon">
                            <i class="fas fa-university"></i>
                        </div>
                        <div class="branch-info">
                            <h4>University of Cape Town</h4>
                            <p>Western Cape</p>
                        </div>
                        <div class="branch-stats">
                            <div class="members">321 members</div>
                            <div class="alumni">142 alumni</div>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
        
        <!-- Recent Activity -->
        <div class="recent-activity">
            <h3>Recent Activity</h3>
            <ul class="activity-list">
                <li class="activity-item">
                    <div class="activity-icon">
                        <i class="fas fa-user-plus"></i>
                    </div>
                    <div class="activity-details">
                        <h4>New Branch Created</h4>
                        <p>University of Pretoria branch added to the system</p>
                    </div>
                    <div class="activity-time">2 hours ago</div>
                </li>
                
                <li class="activity-item">
                    <div class="activity-icon">
                        <i class="fas fa-calendar-plus"></i>
                    </div>
                    <div class="activity-details">
                        <h4>New Event Created</h4>
                        <p>National Leadership Conference scheduled for November</p>
                    </div>
                    <div class="activity-time">5 hours ago</div>
                </li>
                
                <li class="activity-item">
                    <div class="activity-icon">
                        <i class="fas fa-user-graduate"></i>
                    </div>
                    <div class="activity-details">
                        <h4>Members Graduated</h4>
                        <p>15 members from DUT moved to alumni</p>
                    </div>
                    <div class="activity-time">1 day ago</div>
                </li>
                
                <li class="activity-item">
                    <div class="activity-icon">
                        <i class="fas fa-file-alt"></i>
                    </div>
                    <div class="activity-details">
                        <h4>Policy Updated</h4>
                        <p>National membership policy revised</p>
                    </div>
                    <div class="activity-time">2 days ago</div>
                </li>
            </ul>
        </div>
        
        <!-- Action Buttons -->
        <div style="display: flex; justify-content: flex-end; gap: 10px; margin-top: 20px;">
            <button class="btn btn-outline" id="exportBtn">
                <i class="fas fa-download"></i> Export Report
            </button>
            <button class="btn btn-primary" id="addBranchBtn">
                <i class="fas fa-plus"></i> Add New Branch
            </button>
        </div>
    </div>

    <!-- Toast Notification -->
    <div class="toast" id="toast"></div>

    <script>
        // Enhanced interactivity for the dashboard
        document.addEventListener('DOMContentLoaded', function() {
            // Highlight active nav link
            const navLinks = document.querySelectorAll('.nav-links a');
            navLinks.forEach(link => {
                link.addEventListener('click', function(e) {
                    if (this.getAttribute('href') !== '#') {
                        // Allow default navigation for actual links
                        return;
                    }
                    e.preventDefault();
                    navLinks.forEach(l => l.classList.remove('active'));
                    this.classList.add('active');
                    
                    // Show toast notification for navigation
                    showToast(`Navigating to ${this.querySelector('span').textContent}`);
                });
            });
            
            // Button functionality
            document.getElementById('exportBtn').addEventListener('click', function() {
                showToast('Exporting dashboard report...');
                // In a real application, this would trigger a file download
                setTimeout(() => {
                    showToast('Report exported successfully!');
                }, 1500);
            });
            
            document.getElementById('addBranchBtn').addEventListener('click', function() {
                showToast('Opening branch creation form...');
                // In a real application, this would open a modal or form
            });
            
            // Toast notification function
            function showToast(message) {
                const toast = document.getElementById('toast');
                toast.textContent = message;
                toast.classList.add('show');
                
                setTimeout(() => {
                    toast.classList.remove('show');
                }, 3000);
            }
            
            // Simulate loading data
            setTimeout(() => {
                console.log('Dashboard data loaded successfully');
                showToast('Dashboard updated with latest data');
            }, 1000);
        });
    </script>
</body>
</html>