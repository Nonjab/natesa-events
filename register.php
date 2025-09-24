<?php
session_start();
require_once 'db.php'; // include your DB connection

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Collect form data
    $fullName       = trim($_POST['full_name']);
    $email          = trim($_POST['email']);
    $password       = $_POST['password'];
    $confirmPassword= $_POST['confirm_password'];
    $branch         = $_POST['branch'];
    $roleType       = $_POST['role_type']; // BEC, NEC, or member
    $position       = trim($_POST['position']);

    $errors = [];

    // -----------------
    // Validations
    // -----------------
    if (empty($fullName) || empty($email) || empty($password) || empty($confirmPassword)) {
        $errors[] = "All fields are required.";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format.";
    }

    if ($password !== $confirmPassword) {
        $errors[] = "Passwords do not match.";
    }

    if (strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters long.";
    }

    if (empty($branch)) {
        $errors[] = "Please select your branch.";
    }

    if (empty($roleType)) {
        $errors[] = "Please select your role type.";
    }

    if (($roleType === 'bec' || $roleType === 'nec') && empty($position)) {
        $errors[] = "Please select your position.";
    }

    // -----------------
    // Save to DB if valid
    // -----------------
    if (empty($errors)) {
        // Check for duplicate email
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $errors[] = "Email is already registered. Please login instead.";
        } else {
            // Hash password
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);

            // Set role and position fields based on role type
            $role = $roleType;
            $isBecMember = ($roleType === 'bec') ? 1 : 0;
            
            // Set appropriate position fields
            $becPosition = ($roleType === 'bec') ? $position : NULL;
            $necPosition = ($roleType === 'nec') ? $position : NULL;

            // For now, branch_id = NULL until branches table is populated
            $branch_id = null;
            $status = 'active'; // Default status

            // Use your actual database columns
            $stmt = $conn->prepare("
                INSERT INTO users (full_name, email, password_hash, role, branch_id, is_bec_member, bec_position, nec_position, status, created_at)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())
            ");
            $stmt->bind_param(
                "ssssiisss",
                $fullName,
                $email,
                $passwordHash,
                $role,
                $branch_id,
                $isBecMember,
                $becPosition,
                $necPosition,
                $status
            );

            if ($stmt->execute()) {
                // Auto-login user
                $_SESSION['user_id']   = $stmt->insert_id;
                $_SESSION['role']      = $role;
                $_SESSION['full_name'] = $fullName;

                header("Location: login.php");
                exit;
            } else {
                $errors[] = "Error: " . $stmt->error;
            }
        }
    }

    // -----------------
    // Show errors if any
    // -----------------
    if (!empty($errors)) {
        echo "<div style='color:red; padding:10px;'>";
        foreach ($errors as $err) {
            echo "<p>• " . htmlspecialchars($err) . "</p>";
        }
        echo "</div><p><a href='register.php'>Go back</a></p>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - NaTeSA Student Information System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        :root {
            --primary: #2c3e50;
            --secondary: #3498db;
            --accent: #e74c3c;
            --light: #ecf0f1;
            --dark: #2c3e50;
            --success: #2ecc71;
            --warning: #f39c12;
        }

        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .container {
            display: flex;
            max-width: 1100px;
            width: 100%;
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .brand-section {
            flex: 1;
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            padding: 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
        }

        .brand-section h1 {
            font-size: 2.5rem;
            margin-bottom: 10px;
            font-weight: 700;
        }

        .brand-section .logo {
            width: 120px;
            height: 120px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            margin-bottom: 20px;
            font-size: 50px;
        }

        .brand-section p {
            font-size: 1.1rem;
            line-height: 1.6;
            margin-top: 20px;
            max-width: 400px;
        }

        .form-section {
            flex: 1.2;
            padding: 40px;
        }

        .form-header {
            margin-bottom: 30px;
        }

        .form-header h2 {
            color: var(--primary);
            font-size: 2rem;
            margin-bottom: 10px;
        }

        .form-header p {
            color: #7f8c8d;
            font-size: 1rem;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: var(--dark);
        }

        input, select {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.3s;
        }

        input:focus, select:focus {
            outline: none;
            border-color: var(--secondary);
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.2);
        }

        .position-section {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            margin-top: 10px;
            border-left: 4px solid var(--secondary);
        }

        .btn {
            background: var(--secondary);
            color: white;
            border: none;
            padding: 14px 20px;
            border-radius: 8px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            width: 100%;
            margin-top: 10px;
        }

        .btn:hover {
            background: #2980b9;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .login-link {
            text-align: center;
            margin-top: 20px;
            color: #7f8c8d;
        }

        .login-link a {
            color: var(--secondary);
            text-decoration: none;
            font-weight: 600;
        }

        .login-link a:hover {
            text-decoration: underline;
        }

        .form-footer {
            margin-top: 30px;
            font-size: 0.9rem;
            color: #7f8c8d;
            text-align: center;
        }

        .step-indicator {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
            position: relative;
        }

        .step-indicator::before {
            content: '';
            position: absolute;
            top: 15px;
            left: 0;
            right: 0;
            height: 2px;
            background: #ecf0f1;
            z-index: 1;
        }

        .step {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: #ecf0f1;
            display: flex;
            justify-content: center;
            align-items: center;
            font-weight: 600;
            position: relative;
            z-index: 2;
        }

        .step.active {
            background: var(--secondary);
            color: white;
        }

        .step.completed {
            background: var(--success);
            color: white;
        }

        .form-step {
            display: none;
        }

        .form-step.active {
            display: block;
        }

        .nav-buttons {
            display: flex;
            justify-content: space-between;
            margin-top: 30px;
        }

        .nav-btn {
            padding: 12px 25px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            border: none;
        }

        .nav-btn.prev {
            background: #ecf0f1;
            color: #7f8c8d;
        }

        .nav-btn.next {
            background: var(--secondary);
            color: white;
        }

        .hidden {
            display: none;
        }

        @media (max-width: 768px) {
            .container {
                flex-direction: column;
            }
            
            .brand-section {
                padding: 30px 20px;
            }
            
            .form-section {
                padding: 30px 20px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Brand Section -->
        <div class="brand-section">
            <div class="logo">
                <i class="fas fa-graduation-cap"></i>
            </div>
            <h1>NaTeSA</h1>
            <p>Nazareth Tertiary Students Association</p>
            <p>Join our community of students dedicated to academic excellence, leadership development, and community service.</p>
            <p>Register now to access exclusive resources, events, and networking opportunities.</p>
        </div>

        <!-- Form Section -->
        <div class="form-section">
            <div class="form-header">
                <h2>Create Your Account</h2>
                <p>Join the NaTeSA community in a few simple steps</p>
            </div>

            <!-- Step Indicator -->
            <div class="step-indicator">
                <div class="step completed">1</div>
                <div class="step active">2</div>
                <div class="step">3</div>
            </div>

            <!-- Multi-step Form -->
            <form id="registrationForm" action="register.php" method="POST">
                <!-- Step 1: Personal Information -->
                <div class="form-step active" id="step1">
                    <div class="form-group">
                        <label for="fullName">Full Name</label>
                        <input type="text" id="fullName" name="full_name" required placeholder="Enter your full name">
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email" required placeholder="Enter your email address">
                    </div>
                    
                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" required placeholder="Create a secure password">
                    </div>
                    
                    <div class="form-group">
                        <label for="confirmPassword">Confirm Password</label>
                        <input type="password" id="confirmPassword" name="confirm_password" required placeholder="Re-enter your password">
                    </div>
                    
                    <button type="button" class="nav-btn next" onclick="nextStep(1)">Next</button>
                </div>

                <!-- Step 2: Branch and Role Selection -->
                <div class="form-step" id="step2">
                    <div class="form-group">
                        <label for="branch">Select Your Branch</label>
                        <select id="branch" name="branch" required>
                            <option value="">-- Choose your university branch --</option>
                            <option value="uct">University of Cape Town (UCT)</option>
                            <option value="wits">University of the Witwatersrand (Wits)</option>
                            <option value="ukzn">University of KwaZulu-Natal (UKZN)</option>
                            <option value="up">University of Pretoria (UP)</option>
                            <option value="dut">Durban University of Technology (DUT)</option>
                            <option value="mut">Mangosuthu University of Technology (MUT)</option>
                            <option value="unizulu">University of Zululand (UniZulu)</option>
                            <option value="other">Other University</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="roleType">Select Your Role</label>
                        <select id="roleType" name="role_type" required onchange="togglePositionSection()">
                            <option value="">-- Select your role --</option>
                            <option value="member">Member</option>
                            <option value="bec">Branch Executive Committee (BEC)</option>
                            <option value="nec">National Executive Committee (NEC)</option>
                        </select>
                    </div>
                    
                    <div class="position-section hidden" id="positionSection">
                        <div class="form-group">
                            <label for="position">Select Your Position</label>
                            <select id="position" name="position">
                                <option value="">-- Select your position --</option>
                                <option value="president">President</option>
                                <option value="vice_president">Vice President</option>
                                <option value="secretary">Secretary</option>
                                <option value="treasurer">Treasurer</option>
                                <option value="academic_officer">Academic Officer</option>
                                <option value="events_coordinator">Events Coordinator</option>
                                <option value="public_relations">Public Relations Officer</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="nav-buttons">
                        <button type="button" class="nav-btn prev" onclick="prevStep(2)">Previous</button>
                        <button type="button" class="nav-btn next" onclick="nextStep(2)">Next</button>
                    </div>
                </div>

                <!-- Step 3: Confirmation -->
                <div class="form-step" id="step3">
                    <div class="form-group">
                        <h3>Review Your Information</h3>
                        <p>Please review your information before submitting</p>
                        
                        <div id="reviewInfo" style="background: #f8f9fa; padding: 15px; border-radius: 8px; margin-top: 15px;">
                            <!-- Review information will be populated by JavaScript -->
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <div class="checkbox-group">
                            <input type="checkbox" id="terms" name="terms" required>
                            <label for="terms">I agree to the <a href="#">Terms of Service</a> and <a href="#">Privacy Policy</a></label>
                        </div>
                    </div>
                    
                    <div class="nav-buttons">
                        <button type="button" class="nav-btn prev" onclick="prevStep(3)">Previous</button>
                        <button type="submit" class="btn">Create Account</button>
                    </div>
                </div>
            </form>

            <div class="login-link">
                Already have an account? <a href="login.php">Log in here</a>
            </div>

            <div class="form-footer">
                <p>By registering, you'll gain access to NaTeSA events, resources, and the student community.</p>
            </div>
        </div>
    </div>

    <script>
        // Toggle position section visibility based on role selection
        function togglePositionSection() {
            const roleType = document.getElementById('roleType').value;
            const positionSection = document.getElementById('positionSection');
            
            if (roleType === 'bec' || roleType === 'nec') {
                positionSection.classList.remove('hidden');
            } else {
                positionSection.classList.add('hidden');
                document.getElementById('position').value = '';
            }
        }

        // Form navigation functions
        function nextStep(currentStep) {
            // Validate current step before proceeding
            if (validateStep(currentStep)) {
                document.getElementById(`step${currentStep}`).classList.remove('active');
                document.getElementById(`step${currentStep + 1}`).classList.add('active');
                
                // Update step indicator
                updateStepIndicator(currentStep, currentStep + 1);
                
                // If moving to step 3, populate review information
                if (currentStep + 1 === 3) {
                    populateReviewInfo();
                }
            }
        }

        function prevStep(currentStep) {
            document.getElementById(`step${currentStep}`).classList.remove('active');
            document.getElementById(`step${currentStep - 1}`).classList.add('active');
            
            // Update step indicator
            updateStepIndicator(currentStep, currentStep - 1);
        }

        function updateStepIndicator(fromStep, toStep) {
            const steps = document.querySelectorAll('.step');
            
            // Reset all steps
            steps.forEach(step => {
                step.classList.remove('active', 'completed');
            });
            
            // Mark completed steps
            for (let i = 0; i < toStep - 1; i++) {
                steps[i].classList.add('completed');
            }
            
            // Mark current step as active
            steps[toStep - 1].classList.add('active');
        }

        function validateStep(step) {
            // Simple validation for demonstration
            if (step === 1) {
                const fullName = document.getElementById('fullName').value;
                const email = document.getElementById('email').value;
                const password = document.getElementById('password').value;
                const confirmPassword = document.getElementById('confirmPassword').value;
                
                if (!fullName || !email || !password || !confirmPassword) {
                    alert('Please fill in all required fields');
                    return false;
                }
                
                if (password !== confirmPassword) {
                    alert('Passwords do not match');
                    return false;
                }
                
                if (password.length < 6) {
                    alert('Password must be at least 6 characters long');
                    return false;
                }
            }
            
            if (step === 2) {
                const branch = document.getElementById('branch').value;
                const roleType = document.getElementById('roleType').value;
                
                if (!branch) {
                    alert('Please select your university branch');
                    return false;
                }
                
                if (!roleType) {
                    alert('Please select your role type');
                    return false;
                }
                
                if ((roleType === 'bec' || roleType === 'nec') && !document.getElementById('position').value) {
                    alert('Please select your position');
                    return false;
                }
            }
            
            return true;
        }

        function populateReviewInfo() {
            const fullName = document.getElementById('fullName').value;
            const email = document.getElementById('email').value;
            const branch = document.getElementById('branch').options[document.getElementById('branch').selectedIndex].text;
            const roleType = document.getElementById('roleType').value;
            const roleText = document.getElementById('roleType').options[document.getElementById('roleType').selectedIndex].text;
            const position = document.getElementById('position').value;
            const positionText = position ? document.getElementById('position').options[document.getElementById('position').selectedIndex].text : 'Not applicable';
            
            const reviewInfo = document.getElementById('reviewInfo');
            reviewInfo.innerHTML = `
                <p><strong>Name:</strong> ${fullName}</p>
                <p><strong>Email:</strong> ${email}</p>
                <p><strong>Branch:</strong> ${branch}</p>
                <p><strong>Role:</strong> ${roleText}</p>
                ${(roleType === 'bec' || roleType === 'nec') ? `<p><strong>Position:</strong> ${positionText}</p>` : ''}
            `;
        }

        // Form submission
        document.getElementById('registrationForm').addEventListener('submit', function(e) {
            // Validate final step
            if (!document.getElementById('terms').checked) {
                e.preventDefault();
                alert('Please agree to the Terms of Service and Privacy Policy');
                return;
            }
            
            // Show loading state
            const submitBtn = document.querySelector('.btn[type="submit"]');
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Creating Account...';
            submitBtn.disabled = true;
        });
    </script>
</body>
</html>