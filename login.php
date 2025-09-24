<?php
session_start();

// Database configuration (replace with your actual database credentials)
$servername = "localhost";
$username = "root";
$password = "Nonja@23";
$dbname = "natesa_compilecrew_db";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Process login if POST request
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    
    // Set content type to JSON
    header('Content-Type: application/json');
    
    // Validation
    if (empty($email) || empty($password)) {
        echo json_encode(['success' => false, 'message' => 'Please fill in all fields']);
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['success' => false, 'message' => 'Please enter a valid email address']);
        exit;
    }

    try {
        // Check if user exists
        $stmt = $conn->prepare("SELECT id, full_name, email, password_hash, role, is_bec_member 
                                FROM users WHERE email = ?");
        if (!$stmt) {
            echo json_encode(['success' => false, 'message' => 'Database error: ' . $conn->error]);
            exit;
        }

        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 0) {
            echo json_encode(['success' => false, 'message' => 'Invalid email or password']);
            exit;
        }

        $user = $result->fetch_assoc();

        // Verify password
        if (password_verify($password, $user['password_hash'])) {
            // Set session variables
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['full_name'] = $user['full_name'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['is_bec_member'] = (int)$user['is_bec_member'];
            $_SESSION['logged_in'] = true;

            // Handle "Remember me"
            if (!empty($_POST['rememberMe']) && $_POST['rememberMe'] === 'on') {
                $token = bin2hex(random_bytes(32));
                $expiry = date('Y-m-d H:i:s', strtotime('+30 days'));

                $update = $conn->prepare("UPDATE users SET remember_token = ?, token_expiry = ? WHERE id = ?");
                if ($update) {
                    $update->bind_param("ssi", $token, $expiry, $user['id']);
                    $update->execute();
                }

                setcookie('remember_token', $token, time() + (30 * 24 * 60 * 60), "/");
            }

            // Determine default dashboard based on role
            $default_dashboard = 'home.php'; // Default for regular members
            
            if ($user['role'] === 'nec') {
                $default_dashboard = 'Nec_dashboard.php';
            } elseif ($user['role'] === 'bec' || $user['is_bec_member'] == 1) {
                $default_dashboard = 'member.php';
            }

            // Success JSON response
            echo json_encode([
                'success' => true,
                'message' => 'Login successful!',
                'user' => [
                    'id' => $user['id'],
                    'name' => $user['full_name'],
                    'email' => $user['email'],
                    'role' => $user['role'],
                    'is_bec_member' => (int)$user['is_bec_member']
                ],
                'default_dashboard' => $default_dashboard
            ]);
            exit;
        } else {
            echo json_encode(['success' => false, 'message' => 'Invalid email or password']);
            exit;
        }
    } catch (Exception $e) {
        error_log("Login error: " . $e->getMessage());
        echo json_encode(['success' => false, 'message' => 'An error occurred. Please try again.']);
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NaTeSA - Login</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            line-height: 1.6;
            color: #333;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* Navigation */
        .navbar {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 1000;
            box-shadow: 0 2px 20px rgba(0, 0, 0, 0.1);
        }

        .nav-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 70px;
        }

        .nav-logo {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }

        .logo-icon {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #2D5AA0, #1E3A8A);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 20px;
        }

        .logo-text {
            font-size: 24px;
            font-weight: 700;
            background: linear-gradient(135deg, #2D5AA0, #1E3A8A);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .nav-menu {
            display: flex;
            align-items: center;
            gap: 30px;
        }

        .nav-link {
            text-decoration: none;
            color: #666;
            font-weight: 500;
            transition: color 0.3s;
            position: relative;
        }

        .nav-link:hover {
            color: #2D5AA0;
        }

        .nav-link.active {
            color: #2D5AA0;
        }

        .nav-link.active::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 100%;
            height: 2px;
            background: #2D5AA0;
        }

        .nav-auth {
            display: flex;
            gap: 15px;
            margin-left: 20px;
        }

        .login-btn {
            padding: 8px 20px;
            background: linear-gradient(135deg, #2D5AA0, #1E3A8A);
            color: white;
            text-decoration: none;
            font-weight: 500;
            border-radius: 6px;
            transition: transform 0.3s;
        }

        .login-btn:hover {
            transform: translateY(-2px);
        }

        .register-btn {
            padding: 8px 20px;
            color: #2D5AA0;
            text-decoration: none;
            font-weight: 500;
            border: 2px solid #2D5AA0;
            border-radius: 6px;
            transition: all 0.3s;
        }

        .register-btn:hover {
            background: #2D5AA0;
            color: white;
        }

        .hamburger {
            display: none;
            flex-direction: column;
            gap: 4px;
            cursor: pointer;
        }

        .hamburger span {
            width: 25px;
            height: 3px;
            background: #333;
            transition: 0.3s;
        }

        /* Login Section */
        .login-section {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 120px 0 60px;
        }

        .login-container {
            display: flex;
            gap: 60px;
            align-items: center;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            flex-wrap: nowrap;
        }

        .login-info {
            flex: 1;
            min-width: 0;
        }

        .login-form-container {
            flex: 1;
            min-width: 0;
        }

        .login-info {
            color: #2D5AA0;
        }

        .login-info h1 {
            font-size: 3rem;
            font-weight: 700;
            margin-bottom: 20px;
            background: linear-gradient(135deg, #2D5AA0, #1E3A8A);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .login-info p {
            font-size: 1.2rem;
            margin-bottom: 30px;
            line-height: 1.6;
        }

        .features-list {
            list-style: none;
            margin-bottom: 40px;
        }

        .features-list li {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 15px;
            font-size: 1.1rem;
        }

        .features-list i {
            color: #2D5AA0;
            font-size: 1.2rem;
        }

        .info-stats {
            display: flex;
            gap: 30px;
        }

        .info-stat {
            text-align: center;
        }

        .info-stat .number {
            display: block;
            font-size: 2.5rem;
            font-weight: 700;
            color: #2D5AA0;
        }

        .info-stat .label {
            font-size: 1rem;
            color: #666;
        }

        /* Login Form */
        .login-form-container {
            background: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            position: relative;
            overflow: hidden;
        }

        .form-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .form-header h2 {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 10px;
            background: linear-gradient(135deg, #2D5AA0, #1E3A8A);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .form-header p {
            color: #666;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #333;
        }

        .form-group input {
            width: 100%;
            padding: 15px;
            border: 2px solid #e1e5e9;
            border-radius: 10px;
            font-size: 1rem;
            transition: all 0.3s;
        }

        .form-group input:focus {
            outline: none;
            border-color: #2D5AA0;
            box-shadow: 0 0 0 3px rgba(45, 90, 160, 0.1);
        }

        .password-container {
            position: relative;
        }

        .toggle-password {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #666;
            cursor: pointer;
            font-size: 1.1rem;
        }

        .form-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .remember-me {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .remember-me input {
            width: auto;
        }

        .forgot-password {
            color: #2D5AA0;
            text-decoration: none;
            font-weight: 500;
        }

        .forgot-password:hover {
            text-decoration: underline;
        }

        .submit-btn {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, #2D5AA0, #1E3A8A);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.3s;
            margin-bottom: 20px;
        }

        .submit-btn:hover {
            transform: translateY(-2px);
        }

        .submit-btn:active {
            transform: translateY(0);
        }

        .submit-btn:disabled {
            background: #ccc;
            cursor: not-allowed;
            transform: none;
        }

        .divider {
            text-align: center;
            margin: 20px 0;
            position: relative;
            color: #666;
        }

        .divider::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 0;
            right: 0;
            height: 1px;
            background: #e1e5e9;
            z-index: 1;
        }

        .divider span {
            background: white;
            padding: 0 15px;
            position: relative;
            z-index: 2;
        }

        .social-login {
            display: flex;
            gap: 15px;
            margin-bottom: 20px;
        }

        .social-btn {
            flex: 1;
            padding: 12px;
            border: 2px solid #e1e5e9;
            border-radius: 10px;
            background: white;
            color: #333;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .social-btn.google:hover {
            border-color: #DB4437;
            color: #DB4437;
        }

        .social-btn.facebook:hover {
            border-color: #4267B2;
            color: #4267B2;
        }

        .register-link {
            text-align: center;
            margin-top: 20px;
            color: #666;
        }

        .register-link a {
            color: #2D5AA0;
            text-decoration: none;
            font-weight: 500;
        }

        .register-link a:hover {
            text-decoration: underline;
        }

        /* Role Selection */
        .role-selection {
            display: none;
            margin-top: 20px;
            padding: 20px;
            background: #f8fafc;
            border-radius: 10px;
            text-align: center;
        }

        .role-selection.active {
            display: block;
            animation: fadeIn 0.5s ease;
        }

        .role-selection h3 {
            margin-bottom: 15px;
            color: #2D5AA0;
        }

        .role-buttons {
            display: flex;
            gap: 10px;
            justify-content: center;
        }

        .role-btn {
            padding: 10px 20px;
            border: 2px solid #2D5AA0;
            border-radius: 8px;
            background: white;
            color: #2D5AA0;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s;
        }

        .role-btn:hover {
            background: #2D5AA0;
            color: white;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Footer */
        .footer {
            background: #1a202c;
            color: white;
            padding: 40px 0 20px;
            margin-top: auto;
        }

        .footer-content {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr;
            gap: 40px;
            margin-bottom: 40px;
        }

        .footer-logo {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px;
        }

        .footer-section h3 {
            margin-bottom: 20px;
            color: #e2e8f0;
        }

        .footer-section a {
            display: block;
            color: #a0aec0;
            text-decoration: none;
            margin-bottom: 10px;
            transition: color 0.3s;
        }

        .footer-section a:hover {
            color: white;
        }

        .footer-section p {
            color: #a0aec0;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .social-links {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }

        .social-links a {
            width: 40px;
            height: 40px;
            background: #2d3748;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background 0.3s;
        }

        .social-links a:hover {
            background: #2D5AA0;
        }

        .footer-bottom {
            border-top: 1px solid #2d3748;
            padding-top: 20px;
            text-align: center;
            color: #a0aec0;
        }

        /* Responsive Design */
        @media (max-width: 968px) {
            .login-container {
                grid-template-columns: 1fr;
                gap: 40px;
            }
            
            .login-info h1 {
                font-size: 2.5rem;
            }
        }

        @media (max-width: 768px) {
            .nav-menu {
                display: none;
            }
            
            .hamburger {
                display: flex;
            }
            
            .login-info h1 {
                font-size: 2rem;
            }
            
            .info-stats {
                flex-direction: column;
                gap: 20px;
            }
            
            .footer-content {
                grid-template-columns: 1fr;
                text-align: center;
            }
            
            .login-form-container {
                padding: 30px 20px;
            }
            
            .form-options {
                flex-direction: column;
                gap: 15px;
                align-items: flex-start;
            }
            
            .social-login {
                flex-direction: column;
            }
            
            .role-buttons {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="nav-container">
            <a href="index.html" class="nav-logo">
                <div class="logo-icon">N</div>
                <span class="logo-text">NaTeSA</span>
            </a>
        </div>
    </nav>

    <!-- Login Section -->
    <section class="login-section">
        <div class="login-container">
            <div class="login-info">
                <h1>Welcome Back to NaTeSA</h1>
                <p>Sign in to your account to access member resources, events, and connect with the NaTeSA community.</p>
                
                <ul class="features-list">
                    <li><i class="fas fa-calendar-alt"></i> Access exclusive events and workshops</li>
                    <li><i class="fas fa-book-open"></i> Download study materials and resources</li>
                    <li><i class="fas fa-users"></i> Connect with students across all branches</li>
                    <li><i class="fas fa-briefcase"></i> Explore career opportunities</li>
                    <li><i class="fas fa-chart-line"></i> Track your academic progress</li>
                </ul>
            </div>
            
            <div class="login-form-container">
                <div class="form-header">
                    <h2>Sign In to Your Account</h2>
                    <p>Enter your credentials to access your dashboard</p>
                </div>
                
                <form id="loginForm" method="POST" action="">
                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email" required placeholder="Enter your email address">
                    </div>
                    
                    <div class="form-group">
                        <label for="password">Password</label>
                        <div class="password-container">
                            <input type="password" id="password" name="password" required placeholder="Enter your password">
                            <button type="button" class="toggle-password" id="togglePassword">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>
                    
                    <div class="form-options">
                        <div class="remember-me">
                            <input type="checkbox" id="rememberMe" name="rememberMe">
                            <label for="rememberMe">Remember me</label>
                        </div>
                        <a href="forgot-password.html" class="forgot-password">Forgot Password?</a>
                    </div>
                    
                    <button type="submit" class="submit-btn" id="loginButton">
                        <i class="fas fa-sign-in-alt"></i> Sign In
                    </button>
                    
                    <div class="divider">
                        <span>Or continue with</span>
                    </div>
                    
                    <div class="social-login">
                        <button type="button" class="social-btn google">
                            <i class="fab fa-google"></i> Google
                        </button>
                        <button type="button" class="social-btn facebook">
                            <i class="fab fa-facebook-f"></i> Facebook
                        </button>
                    </div>
                    
                    <div class="register-link">
                        Don't have an account? <a href="register.php">Create one here</a>
                    </div>
                </form>
                
                <!-- Role Selection (shown after successful login) -->
                <div class="role-selection" id="roleSelection">
                    <h3>Select Your Dashboard</h3>
                    <p>You have multiple roles. Which dashboard would you like to access?</p>
                    <div class="role-buttons">
                        <button class="role-btn" data-role="member">Member Dashboard</button>
                        <button class="role-btn" data-role="bec">BEC Dashboard</button>
                        <button class="role-btn" data-role="nec">NEC Dashboard</button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <div class="footer-logo">
                        <div class="logo-icon">N</div>
                        <span class="logo-text">NaTeSA</span>
                    </div>
                    <p>Empowering students through community, resources, and opportunities.</p>
                    <div class="social-links">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
                
                <div class="footer-section">
                    <h3>Quick Links</h3>
                    <a href="index.html">Home</a>
                    <a href="about.html">About Us</a>
                    <a href="events.html">Events</a>
                    <a href="resources.html">Resources</a>
                </div>
                
                <div class="footer-section">
                    <h3>Membership</h3>
                    <a href="register.php">Join NaTeSA</a>
                    <a href="benefits.html">Benefits</a>
                    <a href="branches.html">Branches</a>
                    <a href="faq.html">FAQ</a>
                </div>
                
                <div class="footer-section">
                    <h3>Contact Us</h3>
                    <p><i class="fas fa-map-marker-alt"></i> Nazareth Campus, Main Building</p>
                    <p><i class="fas fa-phone"></i> +123 456 7890</p>
                    <p><i class="fas fa-envelope"></i> info@natesa.org</p>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p>&copy; 2024 Nazareth Tertiary Students Association. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
    // Toggle password visibility
    document.getElementById('togglePassword').addEventListener('click', function() {
        const passwordInput = document.getElementById('password');
        const icon = this.querySelector('i');

        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            passwordInput.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    });

    // Enhanced role selection based on user data
    function showRoleSelection(user) {
        const roleSelection = document.getElementById('roleSelection');
        const roleButtons = roleSelection.querySelector('.role-buttons');
        
        // Clear existing buttons
        roleButtons.innerHTML = '';
        
        // Determine available roles based on user data
        const availableRoles = [];
        
        // All users get member access
        availableRoles.push({role: 'member', label: 'Member Dashboard', url: 'home.php'});
        
        // Check if user is BEC member
        if (user.is_bec_member == 1 || user.role === 'bec') {
            availableRoles.push({role: 'bec', label: 'BEC Dashboard', url: 'member.php'});
        }
        
        // Check if user is NEC member
        if (user.role === 'nec') {
            availableRoles.push({role: 'nec', label: 'NEC Dashboard', url: 'Nec_dashboard.php'});
        }
        
        // Create buttons for available roles
        availableRoles.forEach(roleInfo => {
            const button = document.createElement('button');
            button.className = 'role-btn';
            button.setAttribute('data-role', roleInfo.role);
            button.setAttribute('data-url', roleInfo.url);
            button.textContent = roleInfo.label;
            button.addEventListener('click', function() {
                redirectToDashboard(roleInfo.role, roleInfo.url);
            });
            roleButtons.appendChild(button);
        });
        
        // Show role selection if multiple roles available, otherwise redirect directly
        if (availableRoles.length > 1) {
            roleSelection.classList.add('active');
        } else if (availableRoles.length === 1) {
            // Only one role available, redirect directly
            setTimeout(() => {
                redirectToDashboard(availableRoles[0].role, availableRoles[0].url);
            }, 1000);
        }
    }

    // Redirect to appropriate dashboard
    function redirectToDashboard(role, url) {
        // Store role preference in session storage
        sessionStorage.setItem('userRole', role);
        
        // Redirect to the appropriate dashboard based on role
        window.location.href = url;
    }

    // Role selection buttons (for manual selection if shown)
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('role-btn')) {
            const role = e.target.getAttribute('data-role');
            const url = e.target.getAttribute('data-url');
            redirectToDashboard(role, url);
        }
    });

    // Social login buttons
    document.querySelector('.social-btn.google').addEventListener('click', function() {
        alert('Google login would be implemented here');
    });

    document.querySelector('.social-btn.facebook').addEventListener('click', function() {
        alert('Facebook login would be implemented here');
    });

    // Email validation function
    function isValidEmail(email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email);
    }

    // Error message function
    function showError(message) {
        // Remove existing error messages
        const existingErrors = document.querySelectorAll('.error-message');
        existingErrors.forEach(error => error.remove());

        // Create error message element
        const errorElement = document.createElement('div');
        errorElement.className = 'error-message';
        errorElement.style.cssText = `
            background: #f8d7da;
            color: #721c24;
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            border: 1px solid #f5c6cb;
            font-size: 14px;
        `;
        errorElement.innerHTML = `<i class="fas fa-exclamation-circle"></i> ${message}`;
        
        const formHeader = document.querySelector('.form-header');
        formHeader.parentNode.insertBefore(errorElement, formHeader.nextSibling);

        // Remove error after 5 seconds
        setTimeout(() => {
            if (errorElement.parentNode) {
                errorElement.remove();
            }
        }, 5000);
    }

    // Form validation and submission
    document.getElementById('loginForm').addEventListener('submit', function(e) {
        e.preventDefault();

        // Get form values
        const email = document.getElementById('email').value;
        const password = document.getElementById('password').value;
        const rememberMe = document.getElementById('rememberMe').checked;

        // Basic validation
        if (!email || !password) {
            showError('Please fill in all fields');
            return;
        }

        if (!isValidEmail(email)) {
            showError('Please enter a valid email address');
            return;
        }

        // Disable button and show loading state
        const loginButton = document.getElementById('loginButton');
        loginButton.disabled = true;
        loginButton.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Signing In...';

        // Send login request to PHP backend
        const formData = new FormData();
        formData.append('email', email);
        formData.append('password', password);
        if (rememberMe) {
            formData.append('rememberMe', 'on');
        }

        fetch('', {
            method: 'POST',
            body: formData
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                loginButton.innerHTML = '<i class="fas fa-check"></i> Login Successful';
                
                // Store user data in session storage
                sessionStorage.setItem('userData', JSON.stringify(data.user));
                
                // If there's a default dashboard and only one role, redirect directly
                if (data.default_dashboard) {
                    // Check if user has multiple roles
                    const user = data.user;
                    let hasMultipleRoles = false;
                    
                    if (user.role === 'nec') {
                        hasMultipleRoles = (user.is_bec_member == 1);
                    } else if (user.role === 'bec' || user.is_bec_member == 1) {
                        hasMultipleRoles = false; // BEC members typically only have one role
                    } else {
                        hasMultipleRoles = false; // Regular members
                    }
                    
                    if (!hasMultipleRoles) {
                        // Single role, redirect directly to default dashboard
                        setTimeout(() => {
                            window.location.href = data.default_dashboard;
                        }, 1000);
                        return;
                    }
                }
                
                // Show role selection for users with multiple roles
                showRoleSelection(data.user);
                
            } else {
                showError(data.message);
                loginButton.disabled = false;
                loginButton.innerHTML = '<i class="fas fa-sign-in-alt"></i> Sign In';
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showError('Network error. Please try again.');
            loginButton.disabled = false;
            loginButton.innerHTML = '<i class="fas fa-sign-in-alt"></i> Sign In';
        });
    });

    // Check for existing session or remember me token on page load
    document.addEventListener('DOMContentLoaded', function() {
        // You can add auto-login logic here if using remember me tokens
        // This would check for existing session or valid remember token
    });
</script>
</body>
</html>