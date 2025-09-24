<?php
session_start();
require_once 'db.php';

// Always return JSON
header('Content-Type: application/json');

// Only accept POST requests
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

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
                ]
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Invalid email or password']);
        }
    } catch (Exception $e) {
        error_log("Login error: " . $e->getMessage());
        echo json_encode(['success' => false, 'message' => 'An error occurred. Please try again.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
