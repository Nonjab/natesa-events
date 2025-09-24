<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile Management</title>
    <style>
        :root {
            --primary-color: #3498db;
            --secondary-color: #2980b9;
            --light-color: #ecf0f1;
            --dark-color: #2c3e50;
            --success-color: #2ecc71;
            --danger-color: #e74c3c;
            --warning-color: #f39c12;
            --border-radius: 8px;
            --box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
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
            line-height: 1.6;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        
        header {
            background-color: #3498db;
            box-shadow: var(--box-shadow);
            border-radius: var(--border-radius);
            padding: 20px;
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .logo {
            font-size: 24px;
            font-weight: bold;
            color: black;
        }
        
        .user-welcome {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background-color: var(--primary-color);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 20px;
        }
        
        .profile-container {
            display: grid;
            grid-template-columns: 300px 1fr;
            gap: 30px;
        }
        
        .sidebar {
            background-color: white;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            padding: 20px;
        }
        
        .nav-item {
            padding: 15px;
            margin-bottom: 10px;
            border-radius: var(--border-radius);
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .nav-item.active {
            background-color: var(--primary-color);
            color: white;
        }
        
        .nav-item:hover:not(.active) {
            background-color: var(--light-color);
        }
        
        .content {
            background-color: white;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            padding: 30px;
        }
        
        .section {
            display: none;
        }
        
        .section.active {
            display: block;
        }
        
        .section-title {
            font-size: 24px;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid var(--light-color);
            color: var(--dark-color);
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
        }
        
        input, select {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: var(--border-radius);
            font-size: 16px;
        }
        
        input:focus, select:focus {
            outline: none;
            border-color: var(--primary-color);
        }
        
        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: var(--border-radius);
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-primary {
            background-color: var(--primary-color);
            color: white;
        }
        
        .btn-primary:hover {
            background-color: var(--secondary-color);
        }
        
        .btn-secondary {
            background-color: var(--light-color);
            color: var(--dark-color);
        }
        
        .btn-secondary:hover {
            background-color: #dde4e6;
        }
        
        .btn-danger {
            background-color: var(--danger-color);
            color: white;
        }
        
        .btn-danger:hover {
            background-color: #c0392b;
        }
        
        .form-actions {
            display: flex;
            gap: 15px;
            margin-top: 30px;
        }
        
        .info-card {
            background-color: var(--light-color);
            border-radius: var(--border-radius);
            padding: 20px;
            margin-bottom: 20px;
        }
        
        .info-row {
            display: flex;
            margin-bottom: 10px;
        }
        
        .info-label {
            font-weight: 600;
            width: 150px;
        }
        
        .membership-status {
            display: inline-block;
            padding: 5px 15px;
            border-radius: 20px;
            font-weight: 600;
            margin-left: 10px;
        }
        
        .status-active {
            background-color: var(--success-color);
            color: white;
        }
        
        .status-inactive {
            background-color: var(--danger-color);
            color: white;
        }
        
        .history-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        
        .history-table th, .history-table td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        
        .history-table th {
            background-color: var(--light-color);
            font-weight: 600;
        }
        
        .alert {
            padding: 15px;
            border-radius: var(--border-radius);
            margin-bottom: 20px;
            display: none;
        }
        
        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .alert-error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .edit-btn {
            background: none;
            border: none;
            color: var(--primary-color);
            cursor: pointer;
            font-size: 14px;
            margin-left: 10px;
        }
        
        @media (max-width: 768px) {
            .profile-container {
                grid-template-columns: 1fr;
            }
            
            .sidebar {
                margin-bottom: 20px;
            }
            
            .form-actions {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <div class="logo">Profile Manager</div>
            <div class="user-welcome">
                <div class="avatar">JD</div>
                <div>
                    <div>John Doe</div>
                    <div style="font-size: 14px; color: black;">Premium Member</div>
                </div>
            </div>
        </header>
        
        <div class="profile-container">
            <div class="sidebar">
                <div class="nav-item active" data-target="profile-info">Profile Information</div>
                <div class="nav-item" data-target="edit-profile">Edit Personal Details</div>
                <div class="nav-item" data-target="change-password">Change Password</div>
                <div class="nav-item" data-target="membership">Membership Status</div>
            </div>
            
            <div class="content">
                <!-- Profile Information Section -->
                <div class="section active" id="profile-info">
                    <h2 class="section-title">Profile Information</h2>
                    
                    <div class="alert alert-success" id="profile-update-success">
                        Profile updated successfully!
                    </div>
                    
                    <div class="info-card">
                        <h3 style="margin-bottom: 15px;">Personal Information</h3>
                        <div class="info-row">
                            <div class="info-label">Full Name:</div>
                            <div id="display-name">John Doe</div>
                        </div>
                        <div class="info-row">
                            <div class="info-label">Date of Birth:</div>
                            <div id="display-dob">January 15, 1985</div>
                        </div>
                        <div class="info-row">
                            <div class="info-label">Gender:</div>
                            <div id="display-gender">Male</div>
                        </div>
                    </div>
                    
                    <div class="info-card">
                        <h3 style="margin-bottom: 15px;">Contact Information</h3>
                        <div class="info-row">
                            <div class="info-label">Email:</div>
                            <div id="display-email">john.doe@example.com</div>
                        </div>
                        <div class="info-row">
                            <div class="info-label">Phone:</div>
                            <div id="display-phone">+1 (555) 123-4567</div>
                        </div>
                        <div class="info-row">
                            <div class="info-label">Address:</div>
                            <div id="display-address">123 Main Street, Apt 4B, New York, NY 10001</div>
                        </div>
                    </div>
                    
                    <div class="info-card">
                        <h3 style="margin-bottom: 15px;">Preferences</h3>
                        <div class="info-row">
                            <div class="info-label">Language:</div>
                            <div id="display-language">English</div>
                        </div>
                        <div class="info-row">
                            <div class="info-label">Newsletter:</div>
                            <div id="display-newsletter">Subscribed</div>
                        </div>
                        <div class="info-row">
                            <div class="info-label">Theme:</div>
                            <div id="display-theme">Light</div>
                        </div>
                    </div>
                    
                    <div class="form-actions">
                        <button class="btn btn-primary" id="edit-profile-btn">Edit Profile</button>
                    </div>
                </div>
                
                <!-- Edit Profile Section -->
                <div class="section" id="edit-profile">
                    <h2 class="section-title">Edit Personal Details</h2>
                    
                    <form id="profile-form">
                        <h3 style="margin-bottom: 15px;">Personal Information</h3>
                        <div class="form-group">
                            <label for="name">Full Name</label>
                            <input type="text" id="name" name="name" value="John Doe" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="dob">Date of Birth</label>
                            <input type="date" id="dob" name="dob" value="1985-01-15" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="gender">Gender</label>
                            <select id="gender" name="gender">
                                <option value="male" selected>Male</option>
                                <option value="female">Female</option>
                                <option value="other">Other</option>
                                <option value="prefer-not-to-say">Prefer not to say</option>
                            </select>
                        </div>
                        
                        <h3 style="margin-bottom: 15px; margin-top: 30px;">Contact Information</h3>
                        <div class="form-group">
                            <label for="email">Email Address</label>
                            <input type="email" id="email" name="email" value="john.doe@example.com" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="phone">Phone Number</label>
                            <input type="tel" id="phone" name="phone" value="+1 (555) 123-4567">
                        </div>
                        
                        <div class="form-group">
                            <label for="address">Address</label>
                            <input type="text" id="address" name="address" value="123 Main Street, Apt 4B, New York, NY 10001">
                        </div>
                        
                        <h3 style="margin-bottom: 15px; margin-top: 30px;">Preferences</h3>
                        <div class="form-group">
                            <label for="language">Preferred Language</label>
                            <select id="language" name="language">
                                <option value="english" selected>English</option>
                                <option value="spanish">Spanish</option>
                                <option value="french">French</option>
                                <option value="german">German</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="newsletter">Newsletter Subscription</label>
                            <select id="newsletter" name="newsletter">
                                <option value="subscribed" selected>Subscribed</option>
                                <option value="unsubscribed">Unsubscribed</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="theme">Theme Preference</label>
                            <select id="theme" name="theme">
                                <option value="light" selected>Light</option>
                                <option value="dark">Dark</option>
                                <option value="auto">Auto (System)</option>
                            </select>
                        </div>
                        
                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary">Save Changes</button>
                            <button type="button" class="btn btn-secondary" id="cancel-edit">Cancel</button>
                        </div>
                    </form>
                </div>
                
                <!-- Change Password Section -->
                <div class="section" id="change-password">
                    <h2 class="section-title">Change Password</h2>
                    
                    <div class="alert alert-success" id="password-success" style="display: none;">
                        Password changed successfully!
                    </div>
                    
                    <div class="alert alert-error" id="password-error" style="display: none;">
                        Current password is incorrect or new passwords don't match.
                    </div>
                    
                    <form id="password-form">
                        <div class="form-group">
                            <label for="current-password">Current Password</label>
                            <input type="password" id="current-password" name="current-password" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="new-password">New Password</label>
                            <input type="password" id="new-password" name="new-password" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="confirm-password">Confirm New Password</label>
                            <input type="password" id="confirm-password" name="confirm-password" required>
                        </div>
                        
                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary">Change Password</button>
                            <button type="reset" class="btn btn-secondary">Reset</button>
                        </div>
                    </form>
                </div>
                
                <!-- Membership Section -->
                <div class="section" id="membership">
                    <h2 class="section-title">Membership Status & History</h2>
                    
                    <div class="info-card">
                        <h3 style="margin-bottom: 15px;">Current Membership</h3>
                        <div class="info-row">
                            <div class="info-label">Status:</div>
                            <div>Active <span class="membership-status status-active">Premium</span></div>
                        </div>
                        <div class="info-row">
                            <div class="info-label">Since:</div>
                            <div>March 15, 2022</div>
                        </div>
                        <div class="info-row">
                            <div class="info-label">Renewal Date:</div>
                            <div>March 15, 2024</div>
                        </div>
                        <div class="info-row">
                            <div class="info-label">Payment Method:</div>
                            <div>Credit Card ending in 4242</div>
                        </div>
                    </div>
                    
                    <h3 style="margin-top: 30px;">Membership History</h3>
                    <table class="history-table">
                        <thead>
                            <tr>
                                <th>Period</th>
                                <th>Plan</th>
                                <th>Status</th>
                                <th>Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Mar 2022 - Present</td>
                                <td>Premium</td>
                                <td><span class="membership-status status-active">Active</span></td>
                                <td>$99.99/year</td>
                            </tr>
                            <tr>
                                <td>Jun 2020 - Mar 2022</td>
                                <td>Basic</td>
                                <td><span class="membership-status status-inactive">Expired</span></td>
                                <td>$49.99/year</td>
                            </tr>
                            <tr>
                                <td>Jan 2019 - Jun 2020</td>
                                <td>Free</td>
                                <td><span class="membership-status status-inactive">Expired</span></td>
                                <td>Free</td>
                            </tr>
                        </tbody>
                    </table>
                    
                    <div class="form-actions" style="margin-top: 30px;">
                        <button class="btn btn-primary">Upgrade Membership</button>
                        <button class="btn btn-secondary">Update Payment Method</button>
                        <button class="btn btn-danger">Cancel Membership</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Navigation between sections
        document.querySelectorAll('.nav-item').forEach(item => {
            item.addEventListener('click', function() {
                // Remove active class from all nav items
                document.querySelectorAll('.nav-item').forEach(nav => {
                    nav.classList.remove('active');
                });
                
                // Add active class to clicked nav item
                this.classList.add('active');
                
                // Hide all sections
                document.querySelectorAll('.section').forEach(section => {
                    section.classList.remove('active');
                });
                
                // Show the target section
                const targetId = this.getAttribute('data-target');
                document.getElementById(targetId).classList.add('active');
            });
        });
        
        // Edit profile button
        document.getElementById('edit-profile-btn').addEventListener('click', function() {
            // Switch to edit profile section
            document.querySelectorAll('.nav-item').forEach(nav => {
                nav.classList.remove('active');
            });
            document.querySelector('[data-target="edit-profile"]').classList.add('active');
            
            document.querySelectorAll('.section').forEach(section => {
                section.classList.remove('active');
            });
            document.getElementById('edit-profile').classList.add('active');
        });
        
        // Cancel edit button
        document.getElementById('cancel-edit').addEventListener('click', function() {
            // Switch back to profile info section
            document.querySelectorAll('.nav-item').forEach(nav => {
                nav.classList.remove('active');
            });
            document.querySelector('[data-target="profile-info"]').classList.add('active');
            
            document.querySelectorAll('.section').forEach(section => {
                section.classList.remove('active');
            });
            document.getElementById('profile-info').classList.add('active');
        });
        
        // Profile form submission
        document.getElementById('profile-form').addEventListener('submit', function(e) {
            e.preventDefault();
            
            // In a real application, you would send this data to a server
            // For this demo, we'll just update the display values
            
            // Update profile information display
            document.getElementById('display-name').textContent = document.getElementById('name').value;
            
            const dob = new Date(document.getElementById('dob').value);
            document.getElementById('display-dob').textContent = dob.toLocaleDateString('en-US', {
                month: 'long', day: 'numeric', year: 'numeric'
            });
            
            document.getElementById('display-gender').textContent = 
                document.getElementById('gender').options[document.getElementById('gender').selectedIndex].text;
            
            document.getElementById('display-email').textContent = document.getElementById('email').value;
            document.getElementById('display-phone').textContent = document.getElementById('phone').value;
            document.getElementById('display-address').textContent = document.getElementById('address').value;
            
            document.getElementById('display-language').textContent = 
                document.getElementById('language').options[document.getElementById('language').selectedIndex].text;
            
            document.getElementById('display-newsletter').textContent = 
                document.getElementById('newsletter').value === 'subscribed' ? 'Subscribed' : 'Unsubscribed';
            
            document.getElementById('display-theme').textContent = 
                document.getElementById('theme').options[document.getElementById('theme').selectedIndex].text;
            
            // Show success message
            const successAlert = document.getElementById('profile-update-success');
            successAlert.style.display = 'block';
            
            // Hide success message after 3 seconds
            setTimeout(() => {
                successAlert.style.display = 'none';
            }, 3000);
            
            // Switch back to profile info section
            document.querySelectorAll('.nav-item').forEach(nav => {
                nav.classList.remove('active');
            });
            document.querySelector('[data-target="profile-info"]').classList.add('active');
            
            document.querySelectorAll('.section').forEach(section => {
                section.classList.remove('active');
            });
            document.getElementById('profile-info').classList.add('active');
        });
        
        // Password form submission
        document.getElementById('password-form').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const currentPassword = document.getElementById('current-password').value;
            const newPassword = document.getElementById('new-password').value;
            const confirmPassword = document.getElementById('confirm-password').value;
            
            // Simple validation (in a real app, this would be more secure)
            if (currentPassword === 'password' && newPassword === confirmPassword) {
                // Show success message
                document.getElementById('password-success').style.display = 'block';
                document.getElementById('password-error').style.display = 'none';
                
                // Reset form
                document.getElementById('password-form').reset();
                
                // Hide success message after 3 seconds
                setTimeout(() => {
                    document.getElementById('password-success').style.display = 'none';
                }, 3000);
            } else {
                // Show error message
                document.getElementById('password-error').style.display = 'block';
                document.getElementById('password-success').style.display = 'none';
            }
        });
        
        // Reset password form when switching to that section
        document.querySelector('[data-target="change-password"]').addEventListener('click', function() {
            document.getElementById('password-form').reset();
            document.getElementById('password-success').style.display = 'none';
            document.getElementById('password-error').style.display = 'none';
        });
    </script>
</body>
</html>

