<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Member Management | NaTeSA Portal</title>
    <style>
        :root {
            --primary: #2c3e50;
            --secondary: #3498db;
            --accent: #e74c3c;
            --success: #27ae60;
            --warning: #f39c12;
            --light: #ecf0f1;
            --dark: #2c3e50;
            --gray: #95a5a6;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
        }

        .header {
            background: white;
            border-radius: 15px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header h1 {
            color: var(--primary);
            font-size: 2.5rem;
            margin-bottom: 10px;
        }

        .header p {
            color: var(--gray);
            font-size: 1.1rem;
        }

        .user-info {
            background: var(--light);
            padding: 15px;
            border-radius: 10px;
            text-align: right;
        }

        .role-badge {
            display: inline-block;
            padding: 5px 15px;
            border-radius: 20px;
            font-weight: bold;
            margin-left: 10px;
        }

        .nec-badge { background: var(--accent); color: white; }
        .bec-badge { background: var(--secondary); color: white; }
        .member-badge { background: var(--success); color: white; }
        .alumni-badge { background: var(--warning); color: white; }

        .dashboard {
            display: grid;
            grid-template-columns: 300px 1fr;
            gap: 30px;
        }

        .sidebar {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            height: fit-content;
        }

        .nav-item {
            padding: 15px;
            margin: 10px 0;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
        }

        .nav-item.active {
            background: var(--secondary);
            color: white;
        }

        .nav-item:hover:not(.active) {
            background: var(--light);
        }

        .nav-icon {
            margin-right: 10px;
            font-size: 1.2rem;
        }

        .main-content {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            min-height: 600px;
        }

        .section-title {
            color: var(--primary);
            font-size: 1.8rem;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid var(--light);
        }

        .stats-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: linear-gradient(135deg, var(--secondary), #2c3e50);
            color: white;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: bold;
            margin: 10px 0;
        }

        .action-bar {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
        }

        .btn {
            padding: 12px 25px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
        }

        .btn-primary {
            background: var(--secondary);
            color: white;
        }

        .btn-success {
            background: var(--success);
            color: white;
        }

        .btn-warning {
            background: var(--warning);
            color: white;
        }

        .btn-danger {
            background: var(--accent);
            color: white;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .search-box {
            padding: 12px;
            border: 1px solid var(--light);
            border-radius: 8px;
            width: 300px;
        }

        .members-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        .members-table th {
            background: var(--light);
            padding: 15px;
            text-align: left;
            color: var(--primary);
        }

        .members-table td {
            padding: 15px;
            border-bottom: 1px solid var(--light);
        }

        .members-table tr:hover {
            background: #f9f9f9;
        }

        .status-active {
            color: var(--success);
            font-weight: bold;
        }

        .status-alumni {
            color: var(--accent);
            font-weight: bold;
        }

        .action-cell {
            display: flex;
            gap: 10px;
        }

        .action-btn {
            padding: 5px 10px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 0.9rem;
        }

        .pagination {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 20px;
            padding: 10px 0;
        }

        .pagination-info {
            font-size: 0.9rem;
            color: var(--gray);
        }

        .pagination-controls {
            display: flex;
            gap: 10px;
        }

        .page-btn {
            padding: 8px 15px;
            border: 1px solid var(--light);
            background: white;
            border-radius: 5px;
            cursor: pointer;
            transition: all 0.3s;
        }

        .page-btn:hover {
            background: var(--light);
        }

        .page-btn.active {
            background: var(--secondary);
            color: white;
            border-color: var(--secondary);
        }

        .page-btn:disabled {
            background: #f5f5f5;
            color: #ccc;
            cursor: not-allowed;
        }

        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 1000;
            justify-content: center;
            align-items: center;
        }

        .modal-content {
            background: white;
            padding: 30px;
            border-radius: 15px;
            width: 90%;
            max-width: 600px;
            max-height: 90vh;
            overflow-y: auto;
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .close-modal {
            background: none;
            border: none;
            font-size: 1.5rem;
            cursor: pointer;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: var(--primary);
        }

        .form-control {
            width: 100%;
            padding: 12px;
            border: 1px solid var(--light);
            border-radius: 8px;
            font-size: 1rem;
        }

        .form-select {
            width: 100%;
            padding: 12px;
            border: 1px solid var(--light);
            border-radius: 8px;
            font-size: 1rem;
            background: white;
        }

        .tab-container {
            margin-top: 20px;
        }

        .tabs {
            display: flex;
            border-bottom: 1px solid var(--light);
            margin-bottom: 20px;
        }

        .tab {
            padding: 10px 20px;
            cursor: pointer;
            border-bottom: 3px solid transparent;
        }

        .tab.active {
            border-bottom: 3px solid var(--secondary);
            color: var(--secondary);
            font-weight: bold;
        }

        .section-content {
            display: none;
        }

        .section-content.active {
            display: block;
        }

        .alumni-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .alumni-card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            border-left: 5px solid var(--warning);
        }

        .alumni-card h3 {
            color: var(--primary);
            margin-bottom: 10px;
        }

        .branch-comparison {
            background: var(--light);
            padding: 20px;
            border-radius: 10px;
            margin-top: 20px;
        }

        .member-row {
            display: none;
        }

        .member-row.active {
            display: table-row;
        }

        .notification {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 15px 25px;
            border-radius: 8px;
            color: white;
            font-weight: bold;
            z-index: 1001;
            transition: all 0.3s;
            opacity: 0;
            transform: translateY(-20px);
        }

        .notification.show {
            opacity: 1;
            transform: translateY(0);
        }

        .notification.success {
            background-color: var(--success);
        }

        .notification.error {
            background-color: var(--accent);
        }

        @media (max-width: 768px) {
            .dashboard {
                grid-template-columns: 1fr;
            }
            
            .action-bar {
                flex-direction: column;
                gap: 15px;
            }
            
            .search-box {
                width: 100%;
            }
            
            .header {
                flex-direction: column;
                text-align: center;
            }
            
            .user-info {
                margin-top: 15px;
                text-align: center;
            }
            
            .pagination {
                flex-direction: column;
                gap: 15px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div>
                <h1>👥 Membership Management</h1>
                <p>Manage NaTeSA members with full CRUD operations and role-based access control</p>
            </div>
            <div class="user-info">
                Welcome, <strong>John Doe</strong> 
                <span class="role-badge nec-badge">NEC Member</span>
            </div>
        </div>

        <div class="dashboard">
            <div class="sidebar">
                <div class="nav-item active" onclick="showSection('member-directory')">
                    <span class="nav-icon">👥</span> Member Directory
                </div>
                <div class="nav-item" onclick="showSection('alumni-management')">
                    <span class="nav-icon">🎓</span> Alumni Management
                </div>
                <div class="nav-item" onclick="showSection('add-new-member')">
                    <span class="nav-icon">➕</span> Add New Member
                </div>
                <div class="nav-item" onclick="showSection('branch-statistics')">
                    <span class="nav-icon">📊</span> Branch Statistics
                </div>
                <div class="nav-item" onclick="showSection('system-settings')">
                    <span class="nav-icon">⚙️</span> System Settings
                </div>
            </div>

            <div class="main-content">
                <!-- Member Directory Section -->
                <div id="member-directory" class="section-content active">
                    <h2 class="section-title">Member Directory</h2>
                    
                    <div class="stats-cards">
                        <div class="stat-card">
                            <div>Total Members</div>
                            <div class="stat-number" id="total-members">0</div>
                            <div>Across <span id="total-branches">0</span> Branches</div>
                        </div>
                        <div class="stat-card">
                            <div>Active Members</div>
                            <div class="stat-number" id="active-members">0</div>
                            <div>Currently Enrolled</div>
                        </div>
                        <div class="stat-card">
                            <div>Alumni</div>
                            <div class="stat-number" id="alumni-count">0</div>
                            <div>Graduated Members</div>
                        </div>
                        <div class="stat-card">
                            <div>BEC Members</div>
                            <div class="stat-number" id="bec-count">0</div>
                            <div>Branch Committee</div>
                        </div>
                    </div>

                    <div class="action-bar">
                        <div>
                            <button class="btn btn-primary" onclick="openAddMemberModal()">
                                <span style="margin-right: 8px;">➕</span> Add New Member
                            </button>
                            <button class="btn btn-warning" onclick="openBulkOperationsModal()">
                                <span style="margin-right: 8px;">📋</span> Bulk Operations
                            </button>
                        </div>
                        <input type="text" class="search-box" id="searchInput" placeholder="Search members..." onkeyup="searchMembers()">
                    </div>

                    <div class="tab-container">
                        <div class="tabs">
                            <div class="tab active" onclick="filterMembers('active')">Active Members</div>
                            <div class="tab" onclick="filterMembers('bec')">BEC Committee</div>
                            <div class="tab" onclick="filterMembers('alumni')">Alumni</div>
                        </div>

                        <!-- Single Table that filters based on tab selection -->
                        <table class="members-table">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Branch</th>
                                    <th>Role</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="members-table-body">
                                <!-- Members will be dynamically loaded here -->
                            </tbody>
                        </table>

                        <!-- Pagination Controls -->
                        <div class="pagination">
                            <div class="pagination-info" id="paginationInfo">Showing 0-0 of 0 Members</div>
                            <div class="pagination-controls">
                                <button class="page-btn" id="prevBtn" onclick="changePage(-1)">Previous</button>
                                <button class="page-btn" id="nextBtn" onclick="changePage(1)">Next</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Alumni Management Section -->
                <div id="alumni-management" class="section-content">
                    <h2 class="section-title">🎓 Alumni Management</h2>
                    
                    <div class="alumni-stats">
                        <div class="alumni-card">
                            <h3>Total Alumni</h3>
                            <div class="stat-number" id="total-alumni">0</div>
                            <p>Graduated members across all branches</p>
                        </div>
                        <div class="alumni-card">
                            <h3>Alumni This Year</h3>
                            <div class="stat-number" id="alumni-this-year">0</div>
                            <p>Members graduated in <span id="current-year"></span></p>
                        </div>
                        <div class="alumni-card">
                            <h3>Active Alumni</h3>
                            <div class="stat-number" id="active-alumni">0</div>
                            <p>Participating in alumni activities</p>
                        </div>
                    </div>

                    <div class="action-bar">
                        <div>
                            <button class="btn btn-primary" onclick="sendNewsletter()">
                                <span style="margin-right: 8px;">📧</span> Send Newsletter
                            </button>
                            <button class="btn btn-success" onclick="exportAlumni()">
                                <span style="margin-right: 8px;">📥</span> Export Alumni
                            </button>
                            <button class="btn btn-warning" onclick="openMentorshipModal()">
                                <span style="margin-right: 8px;">🤝</span> Mentorship Program
                            </button>
                        </div>
                        <input type="text" class="search-box" id="alumniSearch" placeholder="Search alumni..." onkeyup="searchAlumni()">
                    </div>

                    <!-- Alumni Table in Alumni Management Section -->
                    <table class="members-table">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Branch</th>
                                <th>Graduation Date</th>
                                <th>Degree</th>
                                <th>Current Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="alumni-table-body">
                            <!-- Alumni will be dynamically loaded here -->
                        </tbody>
                    </table>

                    <div class="branch-comparison">
                        <h3>Alumni by Branch</h3>
                        <div id="alumni-by-branch">
                            <!-- Alumni by branch will be dynamically loaded here -->
                        </div>
                    </div>
                </div>

                <!-- Add New Member Section -->
                <div id="add-new-member" class="section-content">
                    <h2 class="section-title">➕ Add New Member</h2>
                    
                    <form id="addMemberFormSection" style="max-width: 600px;" onsubmit="addMember(event)">
                        <div class="form-group">
                            <label class="form-label">Full Name</label>
                            <input type="text" class="form-control" id="memberName" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Email Address</label>
                            <input type="email" class="form-control" id="memberEmail" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Phone Number</label>
                            <input type="tel" class="form-control" id="memberPhone">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Select Branch</label>
                            <select class="form-select" id="memberBranch" required>
                                <option value="">-- Choose Branch --</option>
                                <option value="Durban University of Technology">Durban University of Technology</option>
                                <option value="Mangosuthu University of Technology">Mangosuthu University of Technology</option>
                                <option value="University of Zululand">University of Zululand</option>
                                <option value="University of Cape Town">University of Cape Town</option>
                                <option value="University of the Witwatersrand">University of the Witwatersrand</option>
                                <option value="University of Pretoria">University of Pretoria</option>
                                <option value="University of KwaZulu-Natal">University of KwaZulu-Natal</option>
                                <option value="Nelson Mandela University">Nelson Mandela University</option>
                                <option value="University of the Free State">University of the Free State</option>
                                <option value="Rhodes University">Rhodes University</option>
                                <option value="University of Johannesburg">University of Johannesburg</option>
                                <option value="Stellenbosch University">Stellenbosch University</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Member Role</label>
                            <select class="form-select" id="memberRole" required>
                                <option value="General Member">General Member</option>
                                <option value="BEC Committee Member">BEC Committee Member</option>
                                <option value="NEC Member">NEC Member</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Position (if applicable)</label>
                            <select class="form-select" id="memberPosition">
                                <option value="">-- Not Applicable --</option>
                                <option value="President">President</option>
                                <option value="Vice President">Vice President</option>
                                <option value="Secretary">Secretary</option>
                                <option value="Treasurer">Treasurer</option>
                                <option value="Coordinator">Coordinator</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary">Add Member</button>
                    </form>
                </div>

                <!-- Branch Statistics Section -->
                <div id="branch-statistics" class="section-content">
                    <h2 class="section-title">📊 Branch Statistics</h2>
                    
                    <div class="stats-cards">
                        <div class="stat-card">
                            <div>Total Branches</div>
                            <div class="stat-number" id="stat-total-branches">0</div>
                            <div>Nationwide</div>
                        </div>
                        <div class="stat-card">
                            <div>Largest Branch</div>
                            <div class="stat-number" id="largest-branch">-</div>
                            <div id="largest-branch-count">0 Members</div>
                        </div>
                        <div class="stat-card">
                            <div>Newest Branch</div>
                            <div class="stat-number" id="newest-branch">-</div>
                            <div id="newest-branch-year">Est. -</div>
                        </div>
                        <div class="stat-card">
                            <div>Total Alumni</div>
                            <div class="stat-number" id="stat-total-alumni">0</div>
                            <div>Across all branches</div>
                        </div>
                    </div>

                    <div class="branch-comparison">
                        <h3>Branch Comparison</h3>
                        <div id="branch-comparison-data">
                            <!-- Branch comparison data will be dynamically loaded here -->
                        </div>
                    </div>
                </div>

                <!-- System Settings Section -->
                <div id="system-settings" class="section-content">
                    <h2 class="section-title">⚙️ System Settings</h2>
                    
                    <div style="max-width: 600px;">
                        <div class="form-group">
                            <label class="form-label">System Administrator</label>
                            <input type="text" class="form-control" value="John Doe" readonly>
                        </div>
                        <div class="form-group">
                            <label class="form-label">User Permissions</label>
                            <select class="form-select">
                                <option>NEC - Full Access</option>
                                <option>BEC - Branch Access</option>
                                <option>Member - Limited Access</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Data Backup</label>
                            <button class="btn btn-warning" onclick="backupDatabase()">Backup Database</button>
                        </div>
                        <div class="form-group">
                            <label class="form-label">System Status</label>
                            <div style="color: var(--success); font-weight: bold;">🟢 All Systems Operational</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Member Modal -->
    <div id="addMemberModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Add New Member</h2>
                <button class="close-modal" onclick="closeAddMemberModal()">&times;</button>
            </div>
            <form id="addMemberForm" onsubmit="addMemberFromModal(event)">
                <div class="form-group">
                    <label class="form-label">Full Name</label>
                    <input type="text" class="form-control" id="modalMemberName" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Email Address</label>
                    <input type="email" class="form-control" id="modalMemberEmail" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Phone Number</label>
                    <input type="tel" class="form-control" id="modalMemberPhone">
                </div>
                <div class="form-group">
                    <label class="form-label">Select Branch</label>
                    <select class="form-select" id="modalMemberBranch" required>
                        <option value="">-- Choose Branch --</option>
                        <option value="Durban University of Technology">Durban University of Technology</option>
                        <option value="Mangosuthu University of Technology">Mangosuthu University of Technology</option>
                        <option value="University of Zululand">University of Zululand</option>
                        <option value="University of Cape Town">University of Cape Town</option>
                        <option value="University of the Witwatersrand">University of the Witwatersrand</option>
                        <option value="University of Pretoria">University of Pretoria</option>
                        <option value="University of KwaZulu-Natal">University of KwaZulu-Natal</option>
                        <option value="Nelson Mandela University">Nelson Mandela University</option>
                        <option value="University of the Free State">University of the Free State</option>
                        <option value="Rhodes University">Rhodes University</option>
                        <option value="University of Johannesburg">University of Johannesburg</option>
                        <option value="Stellenbosch University">Stellenbosch University</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Member Role</label>
                    <select class="form-select" id="modalMemberRole" required>
                        <option value="General Member">General Member</option>
                        <option value="BEC Committee Member">BEC Committee Member</option>
                        <option value="NEC Member">NEC Member</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Position (if applicable)</label>
                    <select class="form-select" id="modalMemberPosition">
                        <option value="">-- Not Applicable --</option>
                        <option value="President">President</option>
                        <option value="Vice President">Vice President</option>
                        <option value="Secretary">Secretary</option>
                        <option value="Treasurer">Treasurer</option>
                        <option value="Coordinator">Coordinator</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">Add Member</button>
            </form>
        </div>
    </div>

    <!-- Edit Member Modal -->
    <div id="editMemberModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Edit Member</h2>
                <button class="close-modal" onclick="closeEditMemberModal()">&times;</button>
            </div>
            <form id="editMemberForm" onsubmit="updateMember(event)">
                <input type="hidden" id="editMemberId">
                <div class="form-group">
                    <label class="form-label">Full Name</label>
                    <input type="text" class="form-control" id="editMemberName" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Email Address</label>
                    <input type="email" class="form-control" id="editMemberEmail" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Phone Number</label>
                    <input type="tel" class="form-control" id="editMemberPhone">
                </div>
                <div class="form-group">
                    <label class="form-label">Select Branch</label>
                    <select class="form-select" id="editMemberBranch" required>
                        <option value="">-- Choose Branch --</option>
                        <option value="Durban University of Technology">Durban University of Technology</option>
                        <option value="Mangosuthu University of Technology">Mangosuthu University of Technology</option>
                        <option value="University of Zululand">University of Zululand</option>
                        <option value="University of Cape Town">University of Cape Town</option>
                        <option value="University of the Witwatersrand">University of the Witwatersrand</option>
                        <option value="University of Pretoria">University of Pretoria</option>
                        <option value="University of KwaZulu-Natal">University of KwaZulu-Natal</option>
                        <option value="Nelson Mandela University">Nelson Mandela University</option>
                        <option value="University of the Free State">University of the Free State</option>
                        <option value="Rhodes University">Rhodes University</option>
                        <option value="University of Johannesburg">University of Johannesburg</option>
                        <option value="Stellenbosch University">Stellenbosch University</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Member Role</label>
                    <select class="form-select" id="editMemberRole" required>
                        <option value="General Member">General Member</option>
                        <option value="BEC Committee Member">BEC Committee Member</option>
                        <option value="NEC Member">NEC Member</option>
                        <option value="Alumni">Alumni</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Position (if applicable)</label>
                    <select class="form-select" id="editMemberPosition">
                        <option value="">-- Not Applicable --</option>
                        <option value="President">President</option>
                        <option value="Vice President">Vice President</option>
                        <option value="Secretary">Secretary</option>
                        <option value="Treasurer">Treasurer</option>
                        <option value="Coordinator">Coordinator</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Status</label>
                    <select class="form-select" id="editMemberStatus" required>
                        <option value="Active">Active</option>
                        <option value="Alumni">Alumni</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">Update Member</button>
            </form>
        </div>
    </div>

    <!-- Notification Element -->
    <div id="notification" class="notification"></div>

    <script>
        // Database simulation using localStorage
        const DB_KEY = 'natesa_members_db';
        
        // Initialize database if it doesn't exist
        function initializeDatabase() {
            if (!localStorage.getItem(DB_KEY)) {
                const initialData = {
                    members: [
                        {
                            id: 1,
                            name: "Sarah Johnson",
                            email: "s.johnson@student.dut.ac.za",
                            phone: "+27 123 456 789",
                            branch: "Durban University of Technology",
                            role: "General Member",
                            position: "",
                            status: "Active",
                            joinDate: "2023-01-15",
                            graduationDate: null
                        },
                        {
                            id: 2,
                            name: "Mike Williams",
                            email: "m.williams@student.mut.ac.za",
                            phone: "+27 987 654 321",
                            branch: "Mangosuthu University of Technology",
                            role: "BEC Committee Member",
                            position: "President",
                            status: "Active",
                            joinDate: "2022-08-10",
                            graduationDate: null
                        },
                        {
                            id: 3,
                            name: "Lisa Brown",
                            email: "l.brown@student.unizulu.ac.za",
                            phone: "+27 456 789 123",
                            branch: "University of Zululand",
                            role: "General Member",
                            position: "",
                            status: "Active",
                            joinDate: "2023-03-22",
                            graduationDate: null
                        },
                        {
                            id: 4,
                            name: "David Wilson",
                            email: "d.wilson@alumni.dut.ac.za",
                            phone: "+27 789 123 456",
                            branch: "Durban University of Technology",
                            role: "Alumni",
                            position: "",
                            status: "Alumni",
                            joinDate: "2020-02-10",
                            graduationDate: "2023-05-15"
                        }
                    ],
                    nextId: 5
                };
                localStorage.setItem(DB_KEY, JSON.stringify(initialData));
            }
            return JSON.parse(localStorage.getItem(DB_KEY));
        }

        // Save database to localStorage
        function saveDatabase(db) {
            localStorage.setItem(DB_KEY, JSON.stringify(db));
        }

        // Get all members
        function getAllMembers() {
            const db = initializeDatabase();
            return db.members;
        }

        // Add a new member
        function addMemberToDatabase(member) {
            const db = initializeDatabase();
            member.id = db.nextId++;
            member.joinDate = new Date().toISOString().split('T')[0];
            member.graduationDate = null;
            db.members.push(member);
            saveDatabase(db);
            return member.id;
        }

        // Update a member
        function updateMemberInDatabase(id, updatedMember) {
            const db = initializeDatabase();
            const index = db.members.findIndex(m => m.id === id);
            if (index !== -1) {
                db.members[index] = { ...db.members[index], ...updatedMember };
                saveDatabase(db);
                return true;
            }
            return false;
        }

        // Delete a member
        function deleteMemberFromDatabase(id) {
            const db = initializeDatabase();
            const index = db.members.findIndex(m => m.id === id);
            if (index !== -1) {
                db.members.splice(index, 1);
                saveDatabase(db);
                return true;
            }
            return false;
        }

        // Graduate a member (move to alumni)
        function graduateMember(id) {
            const db = initializeDatabase();
            const index = db.members.findIndex(m => m.id === id);
            if (index !== -1) {
                db.members[index].status = "Alumni";
                db.members[index].role = "Alumni";
                db.members[index].graduationDate = new Date().toISOString().split('T')[0];
                saveDatabase(db);
                return true;
            }
            return false;
        }

        // Reactivate a member (move from alumni to active)
        function reactivateMember(id) {
            const db = initializeDatabase();
            const index = db.members.findIndex(m => m.id === id);
            if (index !== -1) {
                db.members[index].status = "Active";
                db.members[index].role = "General Member";
                db.members[index].graduationDate = null;
                saveDatabase(db);
                return true;
            }
            return false;
        }

        // Get statistics
        function getStatistics() {
            const members = getAllMembers();
            const totalMembers = members.length;
            const activeMembers = members.filter(m => m.status === "Active").length;
            const alumniCount = members.filter(m => m.status === "Alumni").length;
            const becCount = members.filter(m => m.role === "BEC Committee Member").length;
            
            // Get unique branches
            const branches = [...new Set(members.map(m => m.branch))];
            const totalBranches = branches.length;
            
            // Get largest branch
            let largestBranch = "";
            let largestBranchCount = 0;
            branches.forEach(branch => {
                const count = members.filter(m => m.branch === branch).length;
                if (count > largestBranchCount) {
                    largestBranchCount = count;
                    largestBranch = branch;
                }
            });
            
            // Get alumni by branch
            const alumniByBranch = {};
            branches.forEach(branch => {
                alumniByBranch[branch] = members.filter(m => m.branch === branch && m.status === "Alumni").length;
            });
            
            // Get alumni this year
            const currentYear = new Date().getFullYear();
            const alumniThisYear = members.filter(m => {
                if (m.graduationDate) {
                    const gradYear = new Date(m.graduationDate).getFullYear();
                    return gradYear === currentYear;
                }
                return false;
            }).length;
            
            return {
                totalMembers,
                activeMembers,
                alumniCount,
                becCount,
                totalBranches,
                largestBranch,
                largestBranchCount,
                alumniByBranch,
                alumniThisYear,
                currentYear
            };
        }

        // Show notification
        function showNotification(message, type = "success") {
            const notification = document.getElementById("notification");
            notification.textContent = message;
            notification.className = `notification ${type}`;
            notification.classList.add("show");
            
            setTimeout(() => {
                notification.classList.remove("show");
            }, 3000);
        }

        // Pagination variables
        let currentPage = 1;
        let currentType = 'active';
        const membersPerPage = 5;

        // Section switching functionality
        function showSection(sectionName) {
            // Hide all sections
            document.querySelectorAll('.section-content').forEach(section => {
                section.classList.remove('active');
            });
            
            // Remove active class from all nav items
            document.querySelectorAll('.nav-item').forEach(item => {
                item.classList.remove('active');
            });
            
            // Show selected section and activate nav item
            document.getElementById(sectionName).classList.add('active');
            event.target.classList.add('active');
            
            // Load data for the section
            if (sectionName === 'member-directory') {
                currentPage = 1;
                updatePagination();
                loadMembersTable();
                updateStatistics();
            } else if (sectionName === 'alumni-management') {
                loadAlumniTable();
                updateAlumniStatistics();
            } else if (sectionName === 'branch-statistics') {
                updateBranchStatistics();
            }
        }

        // Load members table
        function loadMembersTable() {
            const members = getAllMembers();
            const tableBody = document.getElementById("members-table-body");
            tableBody.innerHTML = "";
            
            members.forEach(member => {
                const row = document.createElement("tr");
                row.className = `member-row ${member.status === "Alumni" ? "alumni" : "active"}`;
                row.setAttribute("data-type", 
                    member.role === "BEC Committee Member" ? "bec" : 
                    member.status === "Alumni" ? "alumni" : "active");
                
                row.innerHTML = `
                    <td>${member.name}</td>
                    <td>${member.email}</td>
                    <td>${member.branch}</td>
                    <td>${member.role}</td>
                    <td class="${member.status === "Active" ? "status-active" : "status-alumni"}">${member.status}</td>
                    <td class="action-cell">
                        <button class="action-btn btn-primary" onclick="editMember(${member.id})">Edit</button>
                        <button class="action-btn btn-warning" onclick="viewProfile(${member.id})">View</button>
                        ${member.status === "Active" ? 
                            `<button class="action-btn btn-danger" onclick="moveToAlumni(${member.id})">Graduate</button>` : 
                            `<button class="action-btn btn-success" onclick="reactivateMember(${member.id})">Reactivate</button>`}
                    </td>
                `;
                
                tableBody.appendChild(row);
            });
            
            updatePagination();
        }

        // Load alumni table
        function loadAlumniTable() {
            const members = getAllMembers().filter(m => m.status === "Alumni");
            const tableBody = document.getElementById("alumni-table-body");
            tableBody.innerHTML = "";
            
            members.forEach(member => {
                const row = document.createElement("tr");
                row.innerHTML = `
                    <td>${member.name}</td>
                    <td>${member.email}</td>
                    <td>${member.branch}</td>
                    <td>${member.graduationDate || "N/A"}</td>
                    <td>Alumni</td>
                    <td>Graduated</td>
                    <td class="action-cell">
                        <button class="action-btn btn-primary" onclick="contactAlumni(${member.id})">Contact</button>
                        <button class="action-btn btn-warning" onclick="editMember(${member.id})">Update</button>
                    </td>
                `;
                
                tableBody.appendChild(row);
            });
        }

        // Update statistics
        function updateStatistics() {
            const stats = getStatistics();
            
            document.getElementById("total-members").textContent = stats.totalMembers;
            document.getElementById("active-members").textContent = stats.activeMembers;
            document.getElementById("alumni-count").textContent = stats.alumniCount;
            document.getElementById("bec-count").textContent = stats.becCount;
            document.getElementById("total-branches").textContent = stats.totalBranches;
        }

        // Update alumni statistics
        function updateAlumniStatistics() {
            const stats = getStatistics();
            
            document.getElementById("total-alumni").textContent = stats.alumniCount;
            document.getElementById("alumni-this-year").textContent = stats.alumniThisYear;
            document.getElementById("current-year").textContent = stats.currentYear;
            document.getElementById("active-alumni").textContent = stats.alumniCount; // Simplified
            
            // Update alumni by branch
            const alumniByBranchDiv = document.getElementById("alumni-by-branch");
            alumniByBranchDiv.innerHTML = "";
            
            for (const [branch, count] of Object.entries(stats.alumniByBranch)) {
                const p = document.createElement("p");
                p.innerHTML = `<strong>${branch}:</strong> ${count} alumni`;
                alumniByBranchDiv.appendChild(p);
            }
        }

        // Update branch statistics
        function updateBranchStatistics() {
            const stats = getStatistics();
            
            document.getElementById("stat-total-branches").textContent = stats.totalBranches;
            document.getElementById("largest-branch").textContent = stats.largestBranch.substring(0, 10) + "...";
            document.getElementById("largest-branch-count").textContent = `${stats.largestBranchCount} Members`;
            document.getElementById("newest-branch").textContent = "DUT"; // Simplified
            document.getElementById("newest-branch-year").textContent = "Est. 2020"; // Simplified
            document.getElementById("stat-total-alumni").textContent = stats.alumniCount;
            
            // Update branch comparison
            const branchComparisonDiv = document.getElementById("branch-comparison-data");
            branchComparisonDiv.innerHTML = "";
            
            const branches = [...new Set(getAllMembers().map(m => m.branch))];
            branches.forEach(branch => {
                const totalMembers = getAllMembers().filter(m => m.branch === branch).length;
                const alumniCount = getAllMembers().filter(m => m.branch === branch && m.status === "Alumni").length;
                
                const p = document.createElement("p");
                p.innerHTML = `<strong>${branch}:</strong> ${totalMembers} members, ${alumniCount} alumni`;
                branchComparisonDiv.appendChild(p);
            });
        }

        // Member filtering functionality
        function filterMembers(type) {
            // Remove active class from all tabs
            document.querySelectorAll('.tab').forEach(tab => {
                tab.classList.remove('active');
            });
            
            // Add active class to clicked tab
            event.target.classList.add('active');
            
            // Update current type and reset to first page
            currentType = type;
            currentPage = 1;
            
            // Update pagination
            updatePagination();
        }

        // Update pagination based on current filter and page
        function updatePagination() {
            // Get all member rows of the current type
            const members = document.querySelectorAll(`.member-row[data-type="${currentType}"]`);
            const totalMembers = members.length;
            const totalPages = Math.ceil(totalMembers / membersPerPage);
            
            // Hide all members
            document.querySelectorAll('.member-row').forEach(row => {
                row.classList.remove('active');
            });
            
            // Show members for current page
            const startIndex = (currentPage - 1) * membersPerPage;
            const endIndex = startIndex + membersPerPage;
            
            for (let i = startIndex; i < endIndex && i < totalMembers; i++) {
                members[i].classList.add('active');
            }
            
            // Update pagination info
            const startMember = startIndex + 1;
            const endMember = Math.min(endIndex, totalMembers);
            
            // Format member type for display
            let typeDisplay = '';
            switch(currentType) {
                case 'active': typeDisplay = 'Active Members'; break;
                case 'bec': typeDisplay = 'BEC Committee Members'; break;
                case 'alumni': typeDisplay = 'Alumni'; break;
            }
            
            document.getElementById('paginationInfo').textContent = 
                `Showing ${startMember}-${endMember} of ${totalMembers} ${typeDisplay}`;
            
            // Update button states
            document.getElementById('prevBtn').disabled = currentPage === 1;
            document.getElementById('nextBtn').disabled = currentPage === totalPages;
            
            // Show/hide pagination if needed
            const pagination = document.querySelector('.pagination');
            if (totalMembers <= membersPerPage) {
                pagination.style.display = 'none';
            } else {
                pagination.style.display = 'flex';
            }
        }

        // Change page function
        function changePage(direction) {
            const members = document.querySelectorAll(`.member-row[data-type="${currentType}"]`);
            const totalPages = Math.ceil(members.length / membersPerPage);
            
            currentPage += direction;
            
            // Ensure page stays within bounds
            if (currentPage < 1) currentPage = 1;
            if (currentPage > totalPages) currentPage = totalPages;
            
            updatePagination();
        }

        // Search members
        function searchMembers() {
            const searchTerm = document.getElementById("searchInput").value.toLowerCase();
            const rows = document.querySelectorAll(".member-row");
            
            rows.forEach(row => {
                const name = row.cells[0].textContent.toLowerCase();
                const email = row.cells[1].textContent.toLowerCase();
                const branch = row.cells[2].textContent.toLowerCase();
                
                if (name.includes(searchTerm) || email.includes(searchTerm) || branch.includes(searchTerm)) {
                    row.style.display = "";
                } else {
                    row.style.display = "none";
                }
            });
        }

        // Search alumni
        function searchAlumni() {
            const searchTerm = document.getElementById("alumniSearch").value.toLowerCase();
            const rows = document.querySelectorAll("#alumni-table-body tr");
            
            rows.forEach(row => {
                const name = row.cells[0].textContent.toLowerCase();
                const email = row.cells[1].textContent.toLowerCase();
                const branch = row.cells[2].textContent.toLowerCase();
                
                if (name.includes(searchTerm) || email.includes(searchTerm) || branch.includes(searchTerm)) {
                    row.style.display = "";
                } else {
                    row.style.display = "none";
                }
            });
        }

        // Modal functions
        function openAddMemberModal() {
            document.getElementById("addMemberModal").style.display = "flex";
        }

        function closeAddMemberModal() {
            document.getElementById("addMemberModal").style.display = "none";
            document.getElementById("addMemberForm").reset();
        }

        function openEditMemberModal(id) {
            const member = getAllMembers().find(m => m.id === id);
            if (member) {
                document.getElementById("editMemberId").value = member.id;
                document.getElementById("editMemberName").value = member.name;
                document.getElementById("editMemberEmail").value = member.email;
                document.getElementById("editMemberPhone").value = member.phone || "";
                document.getElementById("editMemberBranch").value = member.branch;
                document.getElementById("editMemberRole").value = member.role;
                document.getElementById("editMemberPosition").value = member.position || "";
                document.getElementById("editMemberStatus").value = member.status;
                
                document.getElementById("editMemberModal").style.display = "flex";
            }
        }

        function closeEditMemberModal() {
            document.getElementById("editMemberModal").style.display = "none";
            document.getElementById("editMemberForm").reset();
        }

        // Add member from modal
        function addMemberFromModal(event) {
            event.preventDefault();
            
            const member = {
                name: document.getElementById("modalMemberName").value,
                email: document.getElementById("modalMemberEmail").value,
                phone: document.getElementById("modalMemberPhone").value,
                branch: document.getElementById("modalMemberBranch").value,
                role: document.getElementById("modalMemberRole").value,
                position: document.getElementById("modalMemberPosition").value,
                status: "Active"
            };
            
            addMemberToDatabase(member);
            showNotification("Member added successfully!");
            closeAddMemberModal();
            loadMembersTable();
            updateStatistics();
        }

        // Add member from section form
        function addMember(event) {
            event.preventDefault();
            
            const member = {
                name: document.getElementById("memberName").value,
                email: document.getElementById("memberEmail").value,
                phone: document.getElementById("memberPhone").value,
                branch: document.getElementById("memberBranch").value,
                role: document.getElementById("memberRole").value,
                position: document.getElementById("memberPosition").value,
                status: "Active"
            };
            
            addMemberToDatabase(member);
            showNotification("Member added successfully!");
            document.getElementById("addMemberFormSection").reset();
            loadMembersTable();
            updateStatistics();
        }

        // Update member
        function updateMember(event) {
            event.preventDefault();
            
            const id = parseInt(document.getElementById("editMemberId").value);
            const updatedMember = {
                name: document.getElementById("editMemberName").value,
                email: document.getElementById("editMemberEmail").value,
                phone: document.getElementById("editMemberPhone").value,
                branch: document.getElementById("editMemberBranch").value,
                role: document.getElementById("editMemberRole").value,
                position: document.getElementById("editMemberPosition").value,
                status: document.getElementById("editMemberStatus").value
            };
            
            if (updateMemberInDatabase(id, updatedMember)) {
                showNotification("Member updated successfully!");
                closeEditMemberModal();
                loadMembersTable();
                updateStatistics();
            } else {
                showNotification("Error updating member!", "error");
            }
        }

        // Member action functions
        function editMember(id) {
            openEditMemberModal(id);
        }

        function viewProfile(id) {
            const member = getAllMembers().find(m => m.id === id);
            if (member) {
                alert(`Viewing profile for: ${member.name}\nEmail: ${member.email}\nBranch: ${member.branch}\nRole: ${member.role}\nStatus: ${member.status}`);
            }
        }

        function moveToAlumni(id) {
            if(confirm('Are you sure you want to move this member to alumni? This action can be reversed.')) {
                if (graduateMember(id)) {
                    showNotification("Member moved to alumni successfully!");
                    loadMembersTable();
                    updateStatistics();
                } else {
                    showNotification("Error moving member to alumni!", "error");
                }
            }
        }

        function reactivateMember(id) {
            if(confirm('Are you sure you want to reactivate this alumni member?')) {
                if (reactivateMember(id)) {
                    showNotification("Alumni member reactivated successfully!");
                    loadMembersTable();
                    updateStatistics();
                } else {
                    showNotification("Error reactivating alumni member!", "error");
                }
            }
        }

        function contactAlumni(id) {
            const member = getAllMembers().find(m => m.id === id);
            if (member) {
                alert(`Contacting: ${member.name}\nEmail: ${member.email}\nPhone: ${member.phone || "Not provided"}`);
            }
        }

        // Other functions
        function openBulkOperationsModal() {
            alert('Bulk operations modal would open here');
        }

        function sendNewsletter() {
            alert('Newsletter functionality would be implemented here');
        }

        function exportAlumni() {
            alert('Export alumni functionality would be implemented here');
        }

        function openMentorshipModal() {
            alert('Mentorship program modal would open here');
        }

        function backupDatabase() {
            // In a real application, this would export the database
            const db = initializeDatabase();
            const dataStr = "data:text/json;charset=utf-8," + encodeURIComponent(JSON.stringify(db, null, 2));
            const downloadAnchorNode = document.createElement('a');
            downloadAnchorNode.setAttribute("href", dataStr);
            downloadAnchorNode.setAttribute("download", "natesa_backup_" + new Date().toISOString().split('T')[0] + ".json");
            document.body.appendChild(downloadAnchorNode);
            downloadAnchorNode.click();
            downloadAnchorNode.remove();
            
            showNotification("Database backup downloaded successfully!");
        }

        // Initialize the application
        document.addEventListener('DOMContentLoaded', function() {
            initializeDatabase();
            loadMembersTable();
            updateStatistics();
            updatePagination();
        });
    </script>

    <!-- Add this to the existing HTML file - replace the placeholder functions with these implementations -->

    <script>
        // Reactivate Member Function (already exists but needs improvement)
        function reactivateMember(id) {
            if(confirm('Are you sure you want to reactivate this alumni member?')) {
                const db = initializeDatabase();
                const index = db.members.findIndex(m => m.id === id);
                if (index !== -1) {
                    db.members[index].status = "Active";
                    db.members[index].role = "General Member";
                    db.members[index].graduationDate = null;
                    saveDatabase(db);
                    
                    showNotification("Alumni member reactivated successfully!");
                    loadMembersTable();
                    updateStatistics();
                    
                    // If we're in the alumni management section, refresh that too
                    if (document.getElementById('alumni-management').classList.contains('active')) {
                        loadAlumniTable();
                        updateAlumniStatistics();
                    }
                } else {
                    showNotification("Error reactivating alumni member!", "error");
                }
            }
        }

        // Mentorship Program Function
        function openMentorshipModal() {
            // Create mentorship modal if it doesn't exist
            if (!document.getElementById('mentorshipModal')) {
                const modal = document.createElement('div');
                modal.id = 'mentorshipModal';
                modal.className = 'modal';
                modal.innerHTML = `
                    <div class="modal-content">
                        <div class="modal-header">
                            <h2>🤝 Mentorship Program</h2>
                            <button class="close-modal" onclick="closeMentorshipModal()">&times;</button>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Program Name</label>
                            <input type="text" class="form-control" id="mentorshipName" value="NaTeSA Alumni-Student Mentorship Program">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Description</label>
                            <textarea class="form-control" id="mentorshipDesc" rows="4">Connect experienced alumni with current students for guidance and career development.</textarea>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Select Alumni Mentors</label>
                            <select class="form-select" id="mentorAlumni" multiple style="height: 150px;">
                                <!-- Alumni options will be populated dynamically -->
                            </select>
                            <small>Hold Ctrl/Cmd to select multiple mentors</small>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Select Student Mentees</label>
                            <select class="form-select" id="menteeStudents" multiple style="height: 150px;">
                                <!-- Student options will be populated dynamically -->
                            </select>
                            <small>Hold Ctrl/Cmd to select multiple mentees</small>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Program Duration (months)</label>
                            <input type="number" class="form-control" id="mentorshipDuration" value="6" min="1" max="12">
                        </div>
                        <button class="btn btn-primary" onclick="launchMentorshipProgram()">Launch Program</button>
                    </div>
                `;
                document.body.appendChild(modal);
            }
            
            // Populate alumni and student options
            populateMentorshipOptions();
            
            // Show the modal
            document.getElementById('mentorshipModal').style.display = "flex";
        }

        function closeMentorshipModal() {
            document.getElementById('mentorshipModal').style.display = "none";
        }

        function populateMentorshipOptions() {
            const members = getAllMembers();
            const alumniSelect = document.getElementById('mentorAlumni');
            const studentsSelect = document.getElementById('menteeStudents');
            
            // Clear existing options
            alumniSelect.innerHTML = '';
            studentsSelect.innerHTML = '';
            
            // Add alumni as potential mentors
            members.filter(m => m.status === "Alumni").forEach(alumni => {
                const option = document.createElement('option');
                option.value = alumni.id;
                option.textContent = `${alumni.name} (${alumni.branch})`;
                alumniSelect.appendChild(option);
            });
            
            // Add active students as potential mentees
            members.filter(m => m.status === "Active").forEach(student => {
                const option = document.createElement('option');
                option.value = student.id;
                option.textContent = `${student.name} (${student.branch})`;
                studentsSelect.appendChild(option);
            });
        }

        function launchMentorshipProgram() {
            const programName = document.getElementById('mentorshipName').value;
            const programDesc = document.getElementById('mentorshipDesc').value;
            const duration = document.getElementById('mentorshipDuration').value;
            
            const mentorOptions = document.getElementById('mentorAlumni');
            const menteeOptions = document.getElementById('menteeStudents');
            
            const selectedMentors = Array.from(mentorOptions.selectedOptions).map(opt => parseInt(opt.value));
            const selectedMentees = Array.from(menteeOptions.selectedOptions).map(opt => parseInt(opt.value));
            
            if (selectedMentors.length === 0 || selectedMentees.length === 0) {
                showNotification("Please select at least one mentor and one mentee", "error");
                return;
            }
            
            // Save mentorship program to database
            const db = initializeDatabase();
            if (!db.mentorshipPrograms) {
                db.mentorshipPrograms = [];
            }
            
            const program = {
                id: db.mentorshipPrograms.length + 1,
                name: programName,
                description: programDesc,
                duration: parseInt(duration),
                mentors: selectedMentors,
                mentees: selectedMentees,
                startDate: new Date().toISOString().split('T')[0],
                status: "Active"
            };
            
            db.mentorshipPrograms.push(program);
            saveDatabase(db);
            
            showNotification(`Mentorship program "${programName}" launched successfully!`);
            closeMentorshipModal();
        }

        // Export Alumni Function
        function exportAlumni() {
            const alumni = getAllMembers().filter(m => m.status === "Alumni");
            
            if (alumni.length === 0) {
                showNotification("No alumni data to export", "error");
                return;
            }
            
            // Create CSV content
            let csvContent = "Name,Email,Phone,Branch,Graduation Date,Current Status\n";
            
            alumni.forEach(member => {
                const row = [
                    `"${member.name}"`,
                    `"${member.email}"`,
                    `"${member.phone || ''}"`,
                    `"${member.branch}"`,
                    `"${member.graduationDate || 'N/A'}"`,
                    `"${member.status}"`
                ].join(',');
                csvContent += row + '\n';
            });
            
            // Create download link
            const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
            const url = URL.createObjectURL(blob);
            const link = document.createElement("a");
            const timestamp = new Date().toISOString().split('T')[0];
            
            link.setAttribute("href", url);
            link.setAttribute("download", `natesa_alumni_${timestamp}.csv`);
            link.style.visibility = 'hidden';
            
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
            
            showNotification(`Exported ${alumni.length} alumni records successfully!`);
        }

        // Send Newsletter Function
        function sendNewsletter() {
            // Create newsletter modal if it doesn't exist
            if (!document.getElementById('newsletterModal')) {
                const modal = document.createElement('div');
                modal.id = 'newsletterModal';
                modal.className = 'modal';
                modal.innerHTML = `
                    <div class="modal-content">
                        <div class="modal-header">
                            <h2>📧 Send Newsletter</h2>
                            <button class="close-modal" onclick="closeNewsletterModal()">&times;</button>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Newsletter Subject</label>
                            <input type="text" class="form-control" id="newsletterSubject" placeholder="Enter newsletter subject">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Recipients</label>
                            <div>
                                <label><input type="checkbox" id="sendToActive" checked> Active Members</label>
                                <label><input type="checkbox" id="sendToAlumni" checked> Alumni</label>
                                <label><input type="checkbox" id="sendToBEC" checked> BEC Committee</label>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Newsletter Content</label>
                            <textarea class="form-control" id="newsletterContent" rows="10" placeholder="Enter your newsletter content here..."></textarea>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Include Attachment</label>
                            <input type="file" class="form-control" id="newsletterAttachment">
                        </div>
                        <button class="btn btn-primary" onclick="sendNewsletterNow()">Send Newsletter</button>
                        <button class="btn btn-warning" onclick="previewNewsletter()">Preview</button>
                    </div>
                `;
                document.body.appendChild(modal);
            }
            
            document.getElementById('newsletterModal').style.display = "flex";
        }

        function closeNewsletterModal() {
            document.getElementById('newsletterModal').style.display = "none";
        }

        function previewNewsletter() {
            const subject = document.getElementById('newsletterSubject').value || '[No Subject]';
            const content = document.getElementById('newsletterContent').value || '[No Content]';
            
            const previewWindow = window.open('', '_blank');
            previewWindow.document.write(`
                <html>
                <head><title>Newsletter Preview</title></head>
                <body style="font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; padding: 20px;">
                    <h1>${subject}</h1>
                    <div style="white-space: pre-wrap;">${content}</div>
                    <hr>
                    <p><em>This is a preview of the newsletter that will be sent to selected recipients.</em></p>
                </body>
                </html>
            `);
            previewWindow.document.close();
        }

        function sendNewsletterNow() {
            const subject = document.getElementById('newsletterSubject').value;
            const content = document.getElementById('newsletterContent').value;
            
            if (!subject || !content) {
                showNotification("Please enter both subject and content for the newsletter", "error");
                return;
            }
            
            const sendToActive = document.getElementById('sendToActive').checked;
            const sendToAlumni = document.getElementById('sendToAlumni').checked;
            const sendToBEC = document.getElementById('sendToBEC').checked;
            
            if (!sendToActive && !sendToAlumni && !sendToBEC) {
                showNotification("Please select at least one recipient group", "error");
                return;
            }
            
            // Determine recipients based on selections
            const allMembers = getAllMembers();
            let recipients = [];
            
            if (sendToActive) {
                recipients = recipients.concat(allMembers.filter(m => m.status === "Active"));
            }
            if (sendToAlumni) {
                recipients = recipients.concat(allMembers.filter(m => m.status === "Alumni"));
            }
            if (sendToBEC) {
                recipients = recipients.concat(allMembers.filter(m => m.role === "BEC Committee Member"));
            }
            
            // Remove duplicates (if someone falls into multiple categories)
            const uniqueRecipients = Array.from(new Set(recipients.map(m => m.id)))
                .map(id => recipients.find(m => m.id === id));
            
            // Simulate sending process with progress
            simulateNewsletterSending(uniqueRecipients.length, subject);
        }

        function simulateNewsletterSending(recipientCount, subject) {
            let progress = 0;
            const interval = setInterval(() => {
                progress += 5;
                if (progress >= 100) {
                    clearInterval(interval);
                    showNotification(`Newsletter "${subject}" sent successfully to ${recipientCount} recipients!`);
                    closeNewsletterModal();
                }
            }, 100);
            
            // Show progress (in a real app, this would be an actual progress indicator)
            alert(`Sending newsletter to ${recipientCount} recipients...\n\nThis would connect to an email service in a real application.`);
        }
    </script>
</body>
</html>