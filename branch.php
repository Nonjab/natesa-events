<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NEC - Branch Management</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: #f5f7fa;
            color: #333;
            line-height: 1.6;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        
        header {
            background: linear-gradient(135deg, #1a237e, #303f9f);
            color: white;
            padding: 20px 0;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        
        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .logo {
            display: flex;
            align-items: center;
        }
        
        .logo h1 {
            margin-left: 10px;
            font-size: 24px;
        }
        
        nav ul {
            display: flex;
            list-style: none;
        }
        
        nav ul li {
            margin-left: 20px;
        }
        
        nav ul li a {
            color: white;
            text-decoration: none;
            font-weight: 500;
            padding: 5px 10px;
            border-radius: 4px;
            transition: background 0.3s;
        }
        
        nav ul li a:hover {
            background: rgba(255, 255, 255, 0.2);
        }
        
        .page-title {
            margin: 30px 0;
            text-align: center;
            color: #1a237e;
        }
        
        .content-wrapper {
            display: flex;
            gap: 30px;
        }
        
        .form-section {
            flex: 1;
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        
        .branches-section {
            flex: 1;
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #1a237e;
        }
        
        input, select, textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 16px;
            transition: border 0.3s;
        }
        
        input:focus, select:focus, textarea:focus {
            border-color: #303f9f;
            outline: none;
        }
        
        .btn {
            background: #303f9f;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            transition: background 0.3s;
        }
        
        .btn:hover {
            background: #1a237e;
        }
        
        .btn-remove {
            background: #e53935;
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
        }
        
        .btn-remove:hover {
            background: #c62828;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        
        th, td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        
        th {
            background-color: #f8f9fa;
            color: #1a237e;
            font-weight: 600;
        }
        
        tr:hover {
            background-color: #f5f5f5;
        }
        
        footer {
            text-align: center;
            margin-top: 40px;
            padding: 20px;
            color: #666;
            border-top: 1px solid #ddd;
        }
        
        .success-message {
            background: #4caf50;
            color: white;
            padding: 10px;
            border-radius: 4px;
            margin-bottom: 20px;
            text-align: center;
            display: none;
        }
        
        .error-message {
            background: #f44336;
            color: white;
            padding: 10px;
            border-radius: 4px;
            margin-bottom: 20px;
            text-align: center;
            display: none;
        }
        
        .search-filter {
            display: flex;
            gap: 15px;
            margin-bottom: 20px;
        }
        
        .search-filter input, .search-filter select {
            flex: 1;
        }
        
        @media (max-width: 768px) {
            .content-wrapper {
                flex-direction: column;
            }
            
            .header-content {
                flex-direction: column;
                text-align: center;
            }
            
            nav ul {
                margin-top: 15px;
                justify-content: center;
            }
            
            nav ul li {
                margin: 0 10px;
            }
            
            .search-filter {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="container">
            <div class="header-content">
                <div class="logo">
                    <h1>NEC - Branch Management</h1>
                </div>
                <nav>
                    <ul>
                        <li><a href="#">Dashboard</a></li>
                        <li><a href="#" class="active">Branches</a></li>
                        <li><a href="#">Members</a></li>
                        <li><a href="#">Reports</a></li>
                        <li><a href="#">Settings</a></li>
                    </ul>
                </nav>
            </div>
        </div>
    </header>

    <div class="container">
        <h2 class="page-title">Branch Management System</h2>
        
        <div class="success-message" id="successMessage">
            Branch added successfully!
        </div>
        
        <div class="error-message" id="errorMessage">
            Error occurred while processing your request!
        </div>
        
        <div class="content-wrapper">
            <section class="form-section">
                <h3>Add New Branch</h3>
                <form id="branchForm">
                    <div class="form-group">
                        <label for="name">Branch Name *</label>
                        <input type="text" id="name" name="name" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="university">University *</label>
                        <input type="text" id="university" name="university" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="province">Province *</label>
                        <select id="province" name="province" required>
                            <option value="">Select Province</option>
                            <option value="Eastern Province">Eastern Province</option>
                            <option value="Western Province">Western Province</option>
                            <option value="Northern Province">Northern Province</option>
                            <option value="Southern Province">Southern Province</option>
                            <option value="Kigali City">Kigali City</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="year">Year Established *</label>
                        <input type="number" id="year" name="year" min="1900" max="2030" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="member_count">Number of Members</label>
                        <input type="number" id="member_count" name="member_count" min="0">
                    </div>
                    
                    <div class="form-group">
                        <label for="alumni_count">Number of Alumni</label>
                        <input type="number" id="alumni_count" name="alumni_count" min="0">
                    </div>
                    
                    <button type="submit" class="btn">Add Branch</button>
                </form>
            </section>
            
            <section class="branches-section">
                <h3>Existing Branches</h3>
                
                <div class="search-filter">
                    <input type="text" id="searchInput" placeholder="Search branches...">
                    <select id="provinceFilter">
                        <option value="">All Provinces</option>
                        <option value="Eastern Province">Eastern Province</option>
                        <option value="Western Province">Western Province</option>
                        <option value="Northern Province">Northern Province</option>
                        <option value="Southern Province">Southern Province</option>
                        <option value="Kigali City">Kigali City</option>
                    </select>
                </div>
                
                <table id="branchesTable">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>University</th>
                            <th>Province</th>
                            <th>Year</th>
                            <th>Members</th>
                            <th>Alumni</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="branchesTableBody">
                        <!-- Branches will be loaded here dynamically -->
                    </tbody>
                </table>
            </section>
        </div>
    </div>

    <footer>
        <div class="container">
            <p>NEC Branch Management System &copy; 2023. All rights reserved.</p>
        </div>
    </footer>

    <script>
        // Database simulation using localStorage
        const BRANCHES_KEY = 'nec_branches';
        
        // Initialize with sample data if no data exists
        function initializeBranches() {
            if (!localStorage.getItem(BRANCHES_KEY)) {
                const sampleBranches = [
                    {
                        id: 1,
                        name: 'University of Rwanda - Main',
                        university: 'University of Rwanda',
                        province: 'Kigali City',
                        year: 2013,
                        member_count: 250,
                        alumni_count: 1200,
                        created_at: '2020-05-15'
                    },
                    {
                        id: 2,
                        name: 'INES Ruhengeri',
                        university: 'INES Ruhengeri',
                        province: 'Northern Province',
                        year: 2015,
                        member_count: 180,
                        alumni_count: 850,
                        created_at: '2021-02-10'
                    },
                    {
                        id: 3,
                        name: 'University of Kibungo',
                        university: 'University of Kibungo',
                        province: 'Eastern Province',
                        year: 2018,
                        member_count: 120,
                        alumni_count: 420,
                        created_at: '2022-08-22'
                    }
                ];
                localStorage.setItem(BRANCHES_KEY, JSON.stringify(sampleBranches));
            }
        }
        
        // Get all branches from the database
        function getBranches() {
            const branches = localStorage.getItem(BRANCHES_KEY);
            return branches ? JSON.parse(branches) : [];
        }
        
        // Save a new branch to the database
        function saveBranch(branchData) {
            const branches = getBranches();
            // Generate a unique ID
            const newId = branches.length > 0 ? Math.max(...branches.map(b => b.id)) + 1 : 1;
            branchData.id = newId;
            branchData.created_at = new Date().toISOString().split('T')[0]; // Current date
            branches.push(branchData);
            localStorage.setItem(BRANCHES_KEY, JSON.stringify(branches));
            return branchData;
        }
        
        // Remove a branch from the database by ID
        function removeBranchById(branchId) {
            const branches = getBranches();
            const updatedBranches = branches.filter(branch => branch.id !== branchId);
            localStorage.setItem(BRANCHES_KEY, JSON.stringify(updatedBranches));
        }
        
        // Display branches in the table
        function displayBranches(branches = null) {
            const branchesToDisplay = branches || getBranches();
            const tableBody = document.getElementById('branchesTableBody');
            tableBody.innerHTML = '';
            
            if (branchesToDisplay.length === 0) {
                tableBody.innerHTML = '<tr><td colspan="7" style="text-align: center;">No branches found</td></tr>';
                return;
            }
            
            branchesToDisplay.forEach(branch => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>${branch.name}</td>
                    <td>${branch.university}</td>
                    <td>${branch.province}</td>
                    <td>${branch.year}</td>
                    <td>${branch.member_count || 0}</td>
                    <td>${branch.alumni_count || 0}</td>
                    <td>
                        <button class="btn-remove" onclick="removeBranch(${branch.id})">Remove</button>
                    </td>
                `;
                tableBody.appendChild(row);
            });
        }
        
        // Filter branches based on search and province
        function filterBranches() {
            const searchTerm = document.getElementById('searchInput').value.toLowerCase();
            const provinceFilter = document.getElementById('provinceFilter').value;
            
            const branches = getBranches();
            const filteredBranches = branches.filter(branch => {
                const matchesSearch = branch.name.toLowerCase().includes(searchTerm) || 
                                     branch.university.toLowerCase().includes(searchTerm);
                const matchesProvince = !provinceFilter || branch.province === provinceFilter;
                
                return matchesSearch && matchesProvince;
            });
            
            displayBranches(filteredBranches);
        }
        
        // Remove branch function
        function removeBranch(branchId) {
            if (confirm('Are you sure you want to remove this branch?')) {
                try {
                    removeBranchById(branchId);
                    filterBranches(); // Refresh the table with current filters
                    showMessage('Branch removed successfully!', 'success');
                } catch (error) {
                    console.error('Error removing branch:', error);
                    showMessage('Error removing branch!', 'error');
                }
            }
        }
        
        // Show message function
        function showMessage(message, type) {
            const successMessage = document.getElementById('successMessage');
            const errorMessage = document.getElementById('errorMessage');
            
            if (type === 'success') {
                successMessage.textContent = message;
                successMessage.style.display = 'block';
                errorMessage.style.display = 'none';
                
                setTimeout(() => {
                    successMessage.style.display = 'none';
                }, 3000);
            } else {
                errorMessage.textContent = message;
                errorMessage.style.display = 'block';
                successMessage.style.display = 'none';
                
                setTimeout(() => {
                    errorMessage.style.display = 'none';
                }, 3000);
            }
        }
        
        // Initialize the application
        document.addEventListener('DOMContentLoaded', function() {
            initializeBranches();
            displayBranches();
            
            // Form submission handler
            document.getElementById('branchForm').addEventListener('submit', function(e) {
                e.preventDefault();
                
                // Get form values
                const name = document.getElementById('name').value;
                const university = document.getElementById('university').value;
                const province = document.getElementById('province').value;
                const year = parseInt(document.getElementById('year').value);
                const member_count = document.getElementById('member_count').value ? 
                    parseInt(document.getElementById('member_count').value) : 0;
                const alumni_count = document.getElementById('alumni_count').value ? 
                    parseInt(document.getElementById('alumni_count').value) : 0;
                
                try {
                    // Save to database
                    saveBranch({
                        name,
                        university,
                        province,
                        year,
                        member_count,
                        alumni_count
                    });
                    
                    // Refresh the table
                    filterBranches();
                    
                    // Show success message
                    showMessage('Branch added successfully!', 'success');
                    
                    // Reset form
                    document.getElementById('branchForm').reset();
                } catch (error) {
                    console.error('Error adding branch:', error);
                    showMessage('Error adding branch!', 'error');
                }
            });
            
            // Add event listeners for search and filter
            document.getElementById('searchInput').addEventListener('input', filterBranches);
            document.getElementById('provinceFilter').addEventListener('change', filterBranches);
        });
    </script>
</body>
</html>