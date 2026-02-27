<?php
session_start();
require_once 'config.php';

// Redirect if already logged in
if(isset($_SESSION['user_id'])) {
    header("Location: vegetables page.html");
    exit();
}

$error = '';
$success = '';

if($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = mysqli_real_escape_string($conn, trim($_POST['username']));
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);
    
    // Validate inputs
    if(empty($username) || empty($email) || empty($password) || empty($confirm_password)) {
        $error = "Please fill in all fields";
    } elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address";
    } elseif(strlen($password) < 6) {
        $error = "Password must be at least 6 characters";
    } elseif($password !== $confirm_password) {
        $error = "Passwords do not match";
    } else {
        // Check if email already exists
        $check_sql = "SELECT id FROM users WHERE email = ?";
        if($check_stmt = mysqli_prepare($conn, $check_sql)) {
            mysqli_stmt_bind_param($check_stmt, "s", $email);
            mysqli_stmt_execute($check_stmt);
            mysqli_stmt_store_result($check_stmt);
            
            if(mysqli_stmt_num_rows($check_stmt) > 0) {
                $error = "Email already registered";
            } else {
                // Insert new user
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                
                $insert_sql = "INSERT INTO users (username, email, password, created_at) VALUES (?, ?, ?, NOW())";
                if($insert_stmt = mysqli_prepare($conn, $insert_sql)) {
                    mysqli_stmt_bind_param($insert_stmt, "sss", $username, $email, $hashed_password);
                    
                    if(mysqli_stmt_execute($insert_stmt)) {
                        $success = "Registration successful! You can now login.";
                        // Clear form data
                        $username = $email = "";
                    } else {
                        $error = "Something went wrong. Please try again.";
                    }
                    mysqli_stmt_close($insert_stmt);
                }
            }
            mysqli_stmt_close($check_stmt);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FreshHarvest - Register</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Roboto, sans-serif;
        }
        body {
            background: linear-gradient(135deg, #667e6b 0%, #2f5d3a 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .register-container {
            background: white;
            border-radius: 40px;
            box-shadow: 0 20px 40px rgba(0, 40, 0, 0.3);
            width: 90%;
            max-width: 500px;
            padding: 50px 40px;
            text-align: center;
        }
        .logo-area {
            margin-bottom: 30px;
        }
        .logo-icon {
            font-size: 4rem;
            color: #f5b342;
        }
        .logo-text {
            font-size: 2.2rem;
            font-weight: 700;
            color: #2f5d3a;
        }
        .logo-text span {
            color: #f5b342;
        }
        h2 {
            color: #1e4620;
            margin-bottom: 30px;
            font-size: 2rem;
        }
        .form-group {
            margin-bottom: 20px;
            text-align: left;
        }
        label {
            display: block;
            margin-bottom: 8px;
            color: #2f5d3a;
            font-weight: 600;
        }
        .input-group {
            display: flex;
            align-items: center;
            border: 2px solid #e0eed5;
            border-radius: 60px;
            background: #fafff7;
            transition: 0.2s;
        }
        .input-group:focus-within {
            border-color: #2f5d3a;
        }
        .input-group i {
            padding: 0 15px;
            color: #2f5d3a;
            font-size: 1.2rem;
        }
        .input-group input {
            width: 100%;
            padding: 15px 15px 15px 0;
            border: none;
            background: transparent;
            font-size: 1rem;
            outline: none;
        }
        .error-message {
            background: #ffebee;
            color: #c62828;
            padding: 15px;
            border-radius: 60px;
            margin-bottom: 25px;
            font-size: 0.95rem;
        }
        .success-message {
            background: #e8f5e9;
            color: #2e7d32;
            padding: 15px;
            border-radius: 60px;
            margin-bottom: 25px;
            font-size: 0.95rem;
        }
        .btn-register {
            background: #2f5d3a;
            color: white;
            font-size: 1.3rem;
            padding: 15px 40px;
            border: none;
            border-radius: 60px;
            font-weight: 700;
            cursor: pointer;
            width: 100%;
            transition: 0.2s;
            margin: 20px 0;
        }
        .btn-register:hover {
            background: #407b4d;
        }
        .login-link {
            margin-top: 25px;
            padding-top: 25px;
            border-top: 2px solid #e0eed5;
        }
        .login-link a {
            color: #2f5d3a;
            text-decoration: none;
            font-weight: 700;
            font-size: 1.1rem;
        }
        .login-link a:hover {
            color: #f5b342;
        }
        .terms {
            font-size: 0.9rem;
            color: #666;
            margin-top: 15px;
        }
        .terms a {
            color: #2f5d3a;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="register-container">
        <div class="logo-area">
            <i class="fas fa-carrot logo-icon"></i>
            <div class="logo-text">fresh<span>Harvest</span></div>
        </div>
        
        <h2><i class="fas fa-user-plus"></i> Create Account</h2>
        
        <?php if($error != ''): ?>
            <div class="error-message">
                <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
            </div>
        <?php endif; ?>
        
        <?php if($success != ''): ?>
            <div class="success-message">
                <i class="fas fa-check-circle"></i> <?php echo $success; ?>
            </div>
        <?php endif; ?>
        
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
            <div class="form-group">
                <label><i class="fas fa-user"></i> Username</label>
                <div class="input-group">
                    <i class="fas fa-user"></i>
                    <input type="text" name="username" value="<?php echo isset($username) ? htmlspecialchars($username) : ''; ?>" required placeholder="Choose a username">
                </div>
            </div>
            
            <div class="form-group">
                <label><i class="fas fa-envelope"></i> Email</label>
                <div class="input-group">
                    <i class="fas fa-envelope"></i>
                    <input type="email" name="email" value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>" required placeholder="Enter your email">
                </div>
            </div>
            
            <div class="form-group">
                <label><i class="fas fa-lock"></i> Password</label>
                <div class="input-group">
                    <i class="fas fa-lock"></i>
                    <input type="password" name="password" required placeholder="Minimum 6 characters">
                </div>
            </div>
            
            <div class="form-group">
                <label><i class="fas fa-lock"></i> Confirm Password</label>
                <div class="input-group">
                    <i class="fas fa-lock"></i>
                    <input type="password" name="confirm_password" required placeholder="Re-enter password">
                </div>
            </div>
            
            <button type="submit" class="btn-register">
                <i class="fas fa-user-check"></i> Register
            </button>
            
            <div class="terms">
                By registering, you agree to our <a href="#">Terms of Service</a> and <a href="#">Privacy Policy</a>
            </div>
        </form>
        
        <div class="login-link">
            <a href="login.php"><i class="fas fa-arrow-right"></i> Already have an account? Login here</a>
        </div>
    </div>
</body>
</html>s