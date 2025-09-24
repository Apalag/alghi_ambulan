<?php
include 'config.php';

$token = $_GET['token'] ?? '';
$error = '';
$success = '';

// Process password reset form
if($_SERVER["REQUEST_METHOD"] == "POST") {
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    $token = $_POST['token'];
    
    // Validate passwords
    if($new_password !== $confirm_password) {
        $error = "Password tidak sama";
    } else {
        // Check if token is valid
        $current_time = date("Y-m-d H:i:s");
        $sql = "SELECT id FROM user WHERE reset_token = ? AND reset_expires > ?";
        if($stmt = $conn->prepare($sql)) {
            $stmt->bind_param("ss", $token, $current_time);
            $stmt->execute();
            $stmt->store_result();
            
            if($stmt->num_rows == 1) {
                // Token valid, update password
                $updateSql = "UPDATE user SET password = ?, reset_token = NULL, reset_expires = NULL WHERE reset_token = ?";
                if($updateStmt = $conn->prepare($updateSql)) {
                    $updateStmt->bind_param("ss", $new_password, $token);
                    $updateStmt->execute();
                    $updateStmt->close();
                    
                    $success = "Password berhasil direset. Silakan login dengan password baru Anda.";
                }
            } else {
                $error = "Token tidak valid atau sudah kadaluarsa";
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
    <title>Ganti Password - Penyewaan Ambulan</title>
    <link href="asset/img/dkm.png" rel="icon">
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
        
        .forgot-container {
            position: relative;
            width: 400px;
            background: rgba(255, 255, 255, 0.9);
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            z-index: 1;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            text-align: center;
        }
        
        .forgot-container h2 {
            color: #1e90ff;
            margin-bottom: 10px;
            font-weight: 600;
        }
        
        .forgot-container p {
            color: #666;
            margin-bottom: 30px;
            font-size: 14px;
        }
        
        .input-group {
            position: relative;
            margin-bottom: 30px;
            text-align: left;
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
        
        .back-to-login {
            margin-top: 20px;
            font-size: 14px;
        }
        
        .back-to-login a {
            color: #1e90ff;
            text-decoration: none;
            transition: all 0.3s ease;
        }
        
        .back-to-login a:hover {
            text-decoration: underline;
        }
        
        .success-message {
            display: none;
            color: #2ecc71;
            margin-top: 20px;
            font-size: 14px;
        }
        .error-message {
            color: #e74c3c;
            margin-bottom: 20px;
            text-align: center;
            font-size: 14px;
        }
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
            background-color: rgba(135, 206, 235, 0.5);
            backdrop-filter: blur(5px);
        }
        
        .reset-container {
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
        
        .reset-container h2 {
            color: #1e90ff;
            text-align: center;
            margin-bottom: 20px;
            font-weight: 600;
        }
        
        .input-group {
            position: relative;
            margin-bottom: 25px;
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
        
        .error-message {
            color: #e74c3c;
            margin-bottom: 20px;
            text-align: center;
            font-size: 14px;
        }
        
        .success-message {
            color: #2ecc71;
            margin-bottom: 20px;
            text-align: center;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="reset-container">
        <h2>Ganti Password</h2>
        
        <?php if(!empty($error)): ?>
            <div class="error-message"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if(!empty($success)): ?>
            <div class="success-message"><?php echo $success; ?></div>
            <div style="text-align: center; margin-top: 20px;">
                <a href="index.php" style="color: #1e90ff; text-decoration: none;">Kembali ke Login</a>
            </div>
        <?php else: ?>
            <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
                <input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>">
                
                <div class="input-group">
                    <input type="password" name="new_password" required>
                    <label>Password Baru</label>
                </div>
                
                <div class="input-group">
                    <input type="password" name="confirm_password" required>
                    <label>Konfirmasi Password</label>
                </div>
                
                <button type="submit">Simpan Password</button>
            </form>
        <?php endif; ?>
    </div>
</body>
</html>