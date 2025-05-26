<?php
session_start();
include 'db.php';

$error_message = "";
$success_message = "";

$token = isset($_GET['token']) ? $_GET['token'] : '';
if (empty($token) && isset($_POST['token'])) {
    $token = $_POST['token'];
}

if (empty($token)) {
    $error_message = "Invalid or missing password reset token.";
} else {
    $sql = "SELECT * FROM users WHERE reset_token = ? AND reset_token_expiry > NOW()";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $token);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        $user_id = $user['id'];

        if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["password"])) {
            $password = $_POST["password"];
            $confirm_password = $_POST["confirm_password"];

            if (strlen($password) < 6) {
                $error_message = "Password must be at least 6 characters long.";
            } elseif ($password !== $confirm_password) {
                $error_message = "Passwords do not match.";
            } else {
                $hashed = password_hash($password, PASSWORD_DEFAULT);
                $sql = "UPDATE users SET password = ?, reset_token = NULL, reset_token_expiry = NULL WHERE id = ?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("si", $hashed, $user_id);
                $stmt->execute();

                $success_message = "Your password has been reset successfully.<br><a href='login.php'>Login</a>";
            }
        }
    } else {
        $error_message = "Invalid or expired reset token. Please request a new link.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Reset Password | Study Buddy</title>
    <link rel="stylesheet" href="style.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #141414;
            margin: 0;
            padding: 0;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            color: #fff;
        }

        .form-container {
            background: rgba(0, 0, 0, 0.75);
            padding: 30px;
            border-radius: 8px;
            width: 100%;
            max-width: 400px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.5);
            margin: 0 auto;
        }

        .form-container h1 {
            font-size: 24px;
            margin-bottom: 20px;
            text-align: center;
            color: #fff;
        }

        .form-container .button {
            width: 100%;
            padding: 10px;
            background: linear-gradient(90deg, #2196f3, #e50914);
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            margin-top: 15px;
        }

        .form-container .button:hover {
            background: linear-gradient(90deg, #1565c0, #e50914);
        }

        .back-button {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid #2196f3;
            border-radius: 5px;
            color: #2196f3;
            text-decoration: none;
            font-size: 14px;
            margin-top: 20px;
            transition: all 0.3s ease;
        }

        .back-button:hover {
            background: rgba(255, 255, 255, 0.2);
            border-color: #e50914;
            color: #e50914;
            transform: translateY(-2px);
        }

        .back-button i {
            font-size: 16px;
        }

        .form-container .message {
            text-align: center;
            padding: 10px;
            margin-bottom: 15px;
            color: white;
            background: linear-gradient(90deg, #2196f3, #e50914);
            border-radius: 5px;
            font-weight: bold;
        }

        .form-container .message.success {
            background-color: #4CAF50;
        }

        .form-container label {
            display: block;
            margin-bottom: 5px;
            font-size: 14px;
            color: #b3b3b3;
        }

        .form-container input {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #444;
            border-radius: 5px;
            background-color: rgba(255, 255, 255, 0.1);
            color: #fff;
        }

        .form-container input:focus {
            outline: none;
            border-color: #2196f3;
        }
    </style>
</head>
<body>

<div class="form-container">
    <a href="login.php" class="back-button">
        <i class="fas fa-arrow-left"></i>
        Back to Login
    </a>

    <h1>Reset Password</h1>

    <?php if (!empty($error_message)): ?>
        <div class="message"><?php echo $error_message; ?></div>
    <?php endif; ?>

    <?php if (!empty($success_message)): ?>
        <div class="message success"><?php echo $success_message; ?></div>
    <?php elseif (empty($error_message)): ?>
    <form method="post" autocomplete="off">
        <input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>">

        <label for="password">New Password</label>
        <input type="password" name="password" id="password" required placeholder="Enter new password">

        <label for="confirm_password">Confirm New Password</label>
        <input type="password" name="confirm_password" id="confirm_password" required placeholder="Confirm new password">

        <button type="submit" class="button">Reset Password</button>
    </form>
    <?php endif; ?>
</div>

</body>
</html>