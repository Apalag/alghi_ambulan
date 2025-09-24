<?php 
include 'config.php';
session_start();

// Initialize variables
$email = $password = '';
$error = '';

// Process form submission
if($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    
    // Validate credentials
    if(empty($email) || empty($password)) {
        $error = "Email dan password harus diisi";
    } else {
        // Prepare SQL statement
        $sql = "SELECT id, nama, email, password, role FROM user WHERE email = ?";
        
        if($stmt = $conn->prepare($sql)) {
            $stmt->bind_param("s", $email);
            
            if($stmt->execute()) {
                $stmt->store_result();
                
                // Check if email exists
                if($stmt->num_rows == 1) {
                    $stmt->bind_result($id, $nama, $email, $db_password, $role);
                    if($stmt->fetch()) {
                        // Verify password (IMPORTANT: This is insecure - see note below)
                        if($password === $db_password) {
                            // Password is correct, start new session
                            session_regenerate_id(true); // Security measure
                            
                            // Store data in session variables
                            $_SESSION["loggedin"] = true;
                            $_SESSION["id"] = $id;
                            $_SESSION["nama"] = $nama;
                            $_SESSION["email"] = $email;
                            $_SESSION["role"] = $role;
                            
                            // Redirect based on role only
                            if($role == 1) {
                                header("location: dashboardketua.php");
                            } elseif($role == 0) {
                                header("location: dashboardadmin.php");
                            } else {
                                // Default page if role not recognized
                                header("location: default_dashboard.php");
                            }
                            exit();
                        } else {
                            // Password is not valid
                            $error = "Password yang Anda masukkan salah";
                        }
                    }
                } else {
                    // Email doesn't exist
                    $error = "Email tidak terdaftar";
                }
            } else {
                $error = "Oops! Terjadi kesalahan. Silakan coba lagi nanti.";
            }
            
            $stmt->close();
        }
    }
    
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Penyewaan Ambulan</title>
    <link href="asset/img/dkm.png" rel="icon">
    <link href="asset/img/apple-touch-icon.png" rel="apple-touch-icon">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background-image: url('asset/img/background.jpeg');
            background-size: cover;
            background-position: center;
            position: relative;
        }
        
        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(135, 206, 235, 0.5); /* Sky blue overlay */
            backdrop-filter: blur(5px);
        }
        
        .login-container {
            position: relative;
            width: 400px;
            background: rgba(255, 255, 255, 0.9);
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            z-index: 1;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
        
        .login-container h2 {
            color: #1e90ff;
            text-align: center;
            margin-bottom: 30px;
            font-weight: 600;
        }
        
        .input-group {
            position: relative;
            margin-bottom: 30px;
        }
        
        .input-group input {
            width: 100%;
            padding: 15px 20px;
            border: none;
            outline: none;
            background: rgba(255, 255, 255, 0.8);
            border-radius: 10px;
            font-size: 16px;
            color: #333;
            border: 1px solid rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }
        
        .input-group input:focus {
            border-color: #87ceeb;
            box-shadow: 0 0 10px rgba(135, 206, 235, 0.5);
        }
        
        .input-group label {
            position: absolute;
            top: 15px;
            left: 20px;
            color: #666;
            pointer-events: none;
            transition: all 0.3s ease;
        }
        
        .input-group input:focus ~ label,
        .input-group input:valid ~ label {
            top: -10px;
            left: 15px;
            font-size: 12px;
            background: white;
            padding: 0 5px;
            color: #1e90ff;
        }
        
        button {
            width: 100%;
            padding: 15px;
            background: linear-gradient(45deg, #87ceeb, #1e90ff);
            border: none;
            border-radius: 10px;
            color: white;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(30, 144, 255, 0.3);
        }
        
        button:hover {
            background: linear-gradient(45deg, #1e90ff, #87ceeb);
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(30, 144, 255, 0.4);
        }
        
        .forgot-signup {
            display: flex;
            justify-content: space-between;
            margin-top: 20px;
            font-size: 14px;
        }
        
        .forgot-signup a {
            color: #666;
            text-decoration: none;
            transition: color 0.3s ease;
        }
        
        .forgot-signup a:hover {
            color: #1e90ff;
            text-decoration: underline;
        }
        
        .social-login {
            margin-top: 30px;
            text-align: center;
        }
        
        .social-login p {
            color: #666;
            margin-bottom: 15px;
            position: relative;
        }
        
        .social-login p::before,
        .social-login p::after {
            content: '';
            position: absolute;
            top: 50%;
            width: 30%;
            height: 1px;
            background: #ddd;
        }
        
        .social-login p::before {
            left: 0;
        }
        
        .social-login p::after {
            right: 0;
        }
        
        .social-icons {
            display: flex;
            justify-content: center;
            gap: 15px;
        }
        
        .social-icons a {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: white;
            color: #666;
            text-decoration: none;
            box-shadow: 0 5px 10px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
        }
        
        .social-icons a:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.1);
        }
        
        .social-icons a:nth-child(1):hover {
            color: #3b5998;
        }
        
        .social-icons a:nth-child(2):hover {
            color: #1da1f2;
        }
        
        .social-icons a:nth-child(3):hover {
            color: #db4437;
        }
        .error-message {
            color: #ff3333;
            background-color: #ffeeee;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 20px;
            text-align: center;
            border: 1px solid #ffcccc;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <h2>Silakan Login</h2>
        
        <?php if(!empty($error)): ?>
            <div class="error-message"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
            <div class="input-group">
                <input type="text" name="email" value="<?php echo $email; ?>" required>
                <label>Email</label>
            </div>
            
            <div class="input-group">
                <input type="password" name="password" required>
                <label>Password</label>
            </div>
            
            <button type="submit">Login</button>
            
            <div class="forgot-signup">
                <a href="lupa_password.php">Lupa Password?</a>
            </div>
        </form>
    </div>
</body>
</html>