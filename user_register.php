<?php
/**
 * User Registration Page
 * user_register.php
 */

session_start();
require_once 'config.php';

$error = '';
$success = '';

// Handle registration
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $full_name = trim($_POST['full_name'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    // Validation
    if (empty($username) || empty($full_name) || empty($password) || empty($confirm_password)) {
        $error = 'Please fill in all required fields';
    } elseif ($password !== $confirm_password) {
        $error = 'Passwords do not match';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters long';
    } else {
        $conn = getConnection();

        if (!$conn) {
            $error = 'Database connection failed. Please try again later.';
        } else {
            // Check if username exists
            $check_sql = "SELECT id FROM users WHERE username = ?";
            $check_stmt = $conn->prepare($check_sql);
            if ($check_stmt === false) {
                die("Prepare failed: " . $conn->error);
            }

            $check_stmt->bind_param("s", $username);
            $check_stmt->execute();
            $check_stmt->store_result();

            if ($check_stmt->num_rows > 0) {
                $error = 'Username already taken. Please choose another.';
            } else {
                // Hash password
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);

                // Insert user as active account
                $insert_sql = "INSERT INTO users (username, full_name, password, role) VALUES (?, ?, ?, 'user')";
                $insert_stmt = $conn->prepare($insert_sql);
                if ($insert_stmt === false) {
                    die("Prepare failed: " . $conn->error);
                }

                $insert_stmt->bind_param("sss", $username, $full_name, $hashed_password);
                if ($insert_stmt->execute()) {
                    $success = 'Account created successfully! You can now login.';
                    $username = $full_name = '';
                } else {
                    $error = 'Registration failed. Please try again.';
                }
                $insert_stmt->close();
            }
            $check_stmt->close();
            $conn->close();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Create Account - Crop Disease System</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
* { margin:0; padding:0; box-sizing:border-box; }
body {
    font-family: 'Segoe UI', sans-serif;
    background: linear-gradient(135deg, #6a89cc, #b8e994);
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    padding:20px;
}
.register-container {
    background:#fff;
    padding:40px 35px;
    width:100%;
    max-width:480px;
    border-radius:20px;
    box-shadow:0 15px 50px rgba(0,0,0,0.15);
}
.register-header { text-align:center; margin-bottom:30px; }
.register-header .logo { font-size:3.8em; color:#4a69bd; margin-bottom:10px; }
.register-header h1 { color:#2c3e50; font-size:1.8em; margin-bottom:8px; }
.form-group { margin-bottom:20px; }
label { font-weight:600; margin-bottom:7px; display:block; color:#2c3e50; }
.input-with-icon { position:relative; }
.input-with-icon i { position:absolute; left:15px; top:50%; transform:translateY(-50%); color:#7f8c8d; }
input[type="text"], input[type="password"] {
    width:100%;
    padding:14px 14px 14px 45px;
    border-radius:10px;
    border:2px solid #e0e0e0;
    font-size:1em;
    transition:0.3s;
}
input:focus {
    border-color:#4a69bd;
    box-shadow:0 0 0 3px rgba(74,105,189,0.2);
    outline:none;
}
.btn-register {
    width:100%;
    padding:15px;
    background: linear-gradient(to right, #4a69bd, #6a89cc);
    color:#fff;
    border:none;
    border-radius:10px;
    font-size:1.05em;
    cursor:pointer;
    font-weight:600;
    transition:0.3s;
    margin-top:10px;
}
.btn-register:hover {
    background: linear-gradient(to right, #3c5aa8, #5a7bc9);
    transform:translateY(-2px);
}
.alert { padding:14px; margin-bottom:20px; border-radius:10px; }
.alert-error { background:#ffebee; color:#d32f2f; border-left:4px solid #f44336; }
.alert-success { background:#e8f5e9; color:#2e7d32; border-left:4px solid #4caf50; }
.login-link { text-align:center; margin-top:25px; color:#7f8c8d; }
.login-link a { color:#4a69bd; text-decoration:none; font-weight:600; }
.login-link a:hover { text-decoration:underline; }
</style>
</head>
<body>
<div class="register-container">
    <div class="register-header">
        <div class="logo"><i class="fas fa-user-plus"></i></div>
        <h1>Create Account</h1>
        <p>Join our Crop Disease Diagnosis System</p>
    </div>

    <?php if ($error): ?>
        <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($success); ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="form-group">
            <label>Username *</label>
            <div class="input-with-icon">
                <i class="fas fa-user"></i>
                <input type="text" name="username" required placeholder="Enter a username"
                       value="<?php echo isset($username) ? htmlspecialchars($username) : ''; ?>">
            </div>
        </div>

        <div class="form-group">
            <label>Full Name *</label>
            <div class="input-with-icon">
                <i class="fas fa-id-card"></i>
                <input type="text" name="full_name" required placeholder="Enter your full name"
                       value="<?php echo isset($full_name) ? htmlspecialchars($full_name) : ''; ?>">
            </div>
        </div>

        <div class="form-group">
            <label>Password *</label>
            <div class="input-with-icon">
                <i class="fas fa-lock"></i>
                <input type="password" name="password" required placeholder="Enter your password">
            </div>
        </div>

        <div class="form-group">
            <label>Confirm Password *</label>
            <div class="input-with-icon">
                <i class="fas fa-lock"></i>
                <input type="password" name="confirm_password" required placeholder="Confirm your password">
            </div>
        </div>

        <button type="submit" class="btn-register">Create Account</button>
    </form>

    <div class="login-link">
        Already have an account? <a href="user_login.php">Login here</a>
    </div>
</div>
</body>
</html>
