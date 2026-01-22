<?php
/**
 * User Login Page
 * user_login.php
 */

session_start();
require_once 'config.php';

$error = '';
$success = '';

// Handle login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if ($username === '' || $password === '') {
        $error = 'Please enter both username and password';
    } else {
        $conn = getConnection();
        
        if (!$conn) {
            $error = 'Database connection failed. Please try again later.';
        } else {
            $sql = "SELECT * FROM users WHERE username = ? AND role = 'user'";
            $stmt = $conn->prepare($sql);
            
            if ($stmt === false) {
                $error = 'System error. Please contact administrator.';
                error_log("SQL Error: " . $conn->error);
            } else {
                $stmt->bind_param("s", $username);
                $stmt->execute();
                $result = $stmt->get_result();
                
                if ($result->num_rows === 1) {
                    $user = $result->fetch_assoc();
                    
                    if (password_verify($password, $user['password'])) {
                        // Set session data
                        $_SESSION['user_logged_in'] = true;
                        $_SESSION['user_id'] = $user['id'];
                        $_SESSION['user_name'] = $user['full_name'];
                        $_SESSION['user_username'] = $user['username'];
                        $_SESSION['user_role'] = $user['role'];

                        // Redirect to diagnose.php
                        header('Location: diagnose.php');
                        exit;
                    } else {
                        $error = 'Invalid username or password';
                    }
                } else {
                    $error = 'Invalid username or password';
                }
                $stmt->close();
            }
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
<title>User Login - Crop Disease System</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
* { margin:0; padding:0; box-sizing:border-box; }
body {
    font-family: 'Segoe UI', sans-serif;
    background: linear-gradient(135deg, #6a89cc, #b8e994);
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 20px;
}
.login-container {
    background:#fff;
    padding:40px 35px;
    width:100%;
    max-width:420px;
    border-radius:20px;
    box-shadow:0 15px 50px rgba(0,0,0,0.15);
}
.login-header { text-align:center; margin-bottom:30px; }
.login-header .logo { font-size:3.8em; color:#4a69bd; margin-bottom:10px; }
.login-header h1 { color:#2c3e50; font-size:1.8em; margin-bottom:8px; font-weight:700; }
.login-header p { color:#7f8c8d; font-size:0.95em; }
.form-group { margin-bottom:22px; }
label { font-weight:600; margin-bottom:7px; display:block; color:#2c3e50; font-size:0.95em; }
.input-with-icon { position:relative; }
.input-with-icon i { position:absolute; left:15px; top:50%; transform:translateY(-50%); color:#7f8c8d; font-size:1.1em; }
input[type="text"], input[type="password"] {
    width:100%;
    padding:15px 15px 15px 45px;
    border-radius:12px;
    border:2px solid #e0e0e0;
    font-size:1em;
    transition: all 0.3s;
    background-color: #f9f9f9;
}
input:focus {
    border-color:#4a69bd;
    background-color:#fff;
    box-shadow:0 0 0 3px rgba(74,105,189,0.15);
    outline:none;
}
.password-toggle {
    position:absolute;
    right:15px;
    top:50%;
    transform:translateY(-50%);
    cursor:pointer;
    color:#7f8c8d;
    font-size:1.1em;
}
.btn-login {
    width:100%;
    padding:15px;
    background: linear-gradient(to right, #4a69bd, #6a89cc);
    color:#fff;
    border:none;
    border-radius:12px;
    font-size:1.05em;
    cursor:pointer;
    font-weight:600;
    transition: all 0.3s;
    margin-top:5px;
}
.btn-login:hover { background: linear-gradient(to right, #3c5aa8, #5a7bc9); transform:translateY(-2px); }
.alert { padding:14px 16px; margin-bottom:22px; border-radius:10px; background:#ffebee; color:#d32f2f; border-left:4px solid #f44336; }
.alert-success { background:#e8f5e9; color:#2e7d32; border-left:4px solid #4caf50; }
.signup-link { text-align:center; margin-top:25px; color:#7f8c8d; font-size:0.95em; }
.signup-link a { color:#4a69bd; text-decoration:none; font-weight:600; margin-left:5px; }
.signup-link a:hover { text-decoration:underline; }
</style>
</head>
<body>

<div class="login-container">
    <div class="login-header">
        <div class="logo"><i class="fas fa-leaf"></i></div>
        <h1>User Login</h1>
        <p>Crop Disease Diagnosis System</p>
    </div>

    <?php if ($error): ?>
        <div class="alert"><i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="form-group">
            <label for="username">Username</label>
            <div class="input-with-icon">
                <i class="fas fa-user"></i>
                <input type="text" id="username" name="username" required placeholder="Enter your username"
                       value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>">
            </div>
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <div class="input-with-icon">
                <i class="fas fa-lock"></i>
                <input type="password" id="password" name="password" required placeholder="Enter your password">
                <span class="password-toggle" onclick="togglePassword()"><i class="fas fa-eye"></i></span>
            </div>
        </div>

        <button class="btn-login" type="submit"><i class="fas fa-sign-in-alt"></i> Login</button>
    </form>

    <div class="signup-link">
        Don't have an account? <a href="user_register.php">Create Account</a>
    </div>
</div>

<script>
function togglePassword() {
    let field = document.getElementById("password");
    let icon = document.querySelector(".password-toggle i");
    if (field.type === "password") {
        field.type = "text";
        icon.classList.remove("fa-eye");
        icon.classList.add("fa-eye-slash");
    } else {
        field.type = "password";
        icon.classList.remove("fa-eye-slash");
        icon.classList.add("fa-eye");
    }
}
</script>

</body>
</html>
