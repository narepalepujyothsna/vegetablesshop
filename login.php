<?php
session_start();
require_once 'config.php';

// Redirect if already logged in
if(isset($_SESSION['user_id'])) {
    header("Location: vegetablespage.php");
    exit();
}

$error = '';

if($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $password = trim($_POST['password']);
    
    if(empty($email) || empty($password)) {
        $error = "Please fill in all fields";
    } else {
        $sql = "SELECT id, username, email, password FROM users WHERE email = ?";
        
        if($stmt = mysqli_prepare($conn, $sql)) {
            mysqli_stmt_bind_param($stmt, "s", $email);
            
            if(mysqli_stmt_execute($stmt)) {
                mysqli_stmt_store_result($stmt);
                
                if(mysqli_stmt_num_rows($stmt) == 1) {
                    mysqli_stmt_bind_result($stmt, $id, $username, $email, $hashed_password);
                    if(mysqli_stmt_fetch($stmt)) {
                        if(password_verify($password, $hashed_password)) {
                            // Password is correct, start a new session
                            session_start();
                            
                            // Store data in session variables
                            $_SESSION['user_id'] = $id;
                            $_SESSION['username'] = $username;
                            $_SESSION['email'] = $email;
                            $_SESSION['logged_in'] = true;
                            
                            // Redirect to vegetables page
                            header("Location: vegetables page.html");
                            exit();
                        } else {
                            $error = "Invalid email or password";
                        }
                    }
                } else {
                    $error = "Invalid email or password";
                }
            } else {
                $error = "Something went wrong. Please try again later.";
            }
            mysqli_stmt_close($stmt);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FreshHarvest - Login</title>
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
        }
        .login-container {
            background: white;
            border-radius: 40px;
            box-shadow: 0 20px 40px rgba(0, 40, 0, 0.3);
            width: 90%;
            max-width: 450px;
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
            margin-bottom: 25px;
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
        .btn-login {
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
            margin-bottom: 20px;
        }
        .btn-login:hover {
            background: #407b4d;
        }
        .links {
            display: flex;
            justify-content: space-between;
            margin-top: 20px;
        }
        .links a {
            color: #2f5d3a;
            text-decoration: none;
            font-weight: 600;
            transition: 0.2s;
        }
        .links a:hover {
            color: #f5b342;
        }
        .register-link {
            margin-top: 25px;
            padding-top: 25px;
            border-top: 2px solid #e0eed5;
        }
        .register-link a {
            color: #2f5d3a;
            text-decoration: none;
            font-weight: 700;
            font-size: 1.1rem;
        }
        .register-link a:hover {
            color: #f5b342;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="logo-area">
            <i class="fas fa-carrot logo-icon"></i>
            <div class="logo-text">fresh<span>Harvest</span></div>
        </div>
        
        <h2><i class="fas fa-lock"></i> Login</h2>
        
        <?php if($error != ''): ?>
            <div class="error-message">
                <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
            </div>
        <?php endif; ?>
        
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
            <div class="form-group">
                <label><i class="fas fa-envelope"></i> Email</label>
                <div class="input-group">
                    <i class="fas fa-envelope"></i>
                    <input type="email" name="email" required placeholder="Enter your email">
                </div>
            </div>
            
            <div class="form-group">
                <label><i class="fas fa-lock"></i> Password</label>
                <div class="input-group">
                    <i class="fas fa-lock"></i>
                    <input type="password" name="password" required placeholder="Enter your password">
                </div>
            </div>
            
            <button type="submit" class="btn-login">
                <i class="fas fa-sign-in-alt"></i> Login
            </button>
            
            <div class="links">
                <a href="#"><i class="fas fa-key"></i> Forgot Password?</a>
                <a href="register.php"><i class="fas fa-user-plus"></i> Register</a>
            </div>
        </form>
        
        <div class="register-link">
            <a href="register.php"><i class="fas fa-arrow-right"></i> Don't have an account? Sign up here</a>
        </div>
    </div>
</body>
</html>