<?php
session_start();
include 'db.php';

$error_message = "";
$success_message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST["email"]);

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_message = "Invalid email format.";
    } else {
        $sql = "SELECT * FROM users WHERE email = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $token = bin2hex(random_bytes(32));
            $expiry = date("Y-m-d H:i:s", strtotime("+1 hour"));
            $sql = "UPDATE users SET reset_token = ?, reset_token_expiry = ? WHERE email = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sss", $token, $expiry, $email);
            $stmt->execute();

            $reset_link = "http://" . $_SERVER["HTTP_HOST"] . dirname($_SERVER["PHP_SELF"]) . "/reset_password.php?token=$token";
            $success_message = "A password reset link has been sent to your email.<br>(For demo: <a href='$reset_link'>Reset Password</a>)";
        } else {
            $error_message = "No user found with that email.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Forgot Password | Study Buddy</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            background: linear-gradient(120deg, #232526 0%, #414345 100%);
            color: #fff;
            font-family: 'Segoe UI', Arial, sans-serif;
            min-height: 100vh;
            margin: 0;
        }
        .form-container {
            background: rgba(20, 20, 20, 0.93);
            padding: 36px 30px 28px 30px;
            border-radius: 14px;
            max-width: 400px;
            margin: 70px auto 0 auto;
            box-shadow: 0 6px 24px rgba(0,0,0,0.49);
            transition: box-shadow 0.3s;
        }
        .form-container:hover {
            box-shadow: 0 8px 32px rgba(33,150,243,0.18), 0 1.5px 9px rgba(229,9,20,0.17);
        }
        h1 {
            text-align: center;
            font-size: 2.1em;
            letter-spacing: 1px;
            margin-bottom: 18px;
            background: linear-gradient(90deg, #2196f3 10%, #e50914 90%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            color: transparent;
            font-weight: bold;
        }
        .message {
            padding: 13px;
            border-radius: 6px;
            margin-bottom: 18px;
            text-align: center;
            font-size: 1.02em;
            letter-spacing: 0.2px;
        }
        .message.error {
            background: #e50914;
            color: #fff;
        }
        .message.success {
            background: #2196f3;
            color: #fff;
        }
        label {
            display:block;
            margin-bottom: 7px;
            font-size: 1em;
            color: #b3b3b3;
            margin-top: 7px;
        }
        input[type="email"] {
            width: 100%;
            padding: 13px 12px;
            margin-bottom: 18px;
            border: 1px solid #315cfd;
            border-radius: 6px;
            background: #232526;
            color: #fff;
            font-size: 1em;
            transition: border-color 0.2s;
        }
        input[type="email"]:focus {
            border-color: #e50914;
            outline: none;
            background: #26282b;
        }
        .button {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 6px;
            font-size: 1.08em;
            font-weight: 600;
            color: #fff;
            background: linear-gradient(90deg, #2196f3 30%, #e50914 95%);
            cursor: pointer;
            margin-top: 3px;
            margin-bottom: 3px;
            transition: background 0.2s, transform 0.2s;
        }
        .button:hover {
            background: linear-gradient(90deg, #1565c0 20%, #e53935 85%);
            transform: translateY(-2px) scale(1.03);
        }
        .back-link {
            text-align: center;
            margin-top: 17px;
        }
        .back-link a {
            color: #2196f3;
            text-decoration: none;
            font-weight: 500;
            letter-spacing: 0.2px;
        }
        .back-link a:hover {
            color: #e50914;
            text-decoration: underline;
        }
        @media (max-width: 480px) {
            .form-container {
                padding: 22px 8px 15px 8px;
                max-width: 97vw;
                margin-top: 30px;
            }
            h1 {
                font-size: 1.4em;
            }
        }
    </style>
</head>
<body>
<div class="form-container">
    <h1>Forgot Password</h1>
    <?php if (!empty($error_message)): ?>
        <div class="message error"><?php echo $error_message; ?></div>
    <?php endif; ?>
    <?php if (!empty($success_message)): ?>
        <div class="message success"><?php echo $success_message; ?></div>
    <?php endif; ?>
    <?php if (empty($success_message)): ?>
    <form method="post" autocomplete="off">
        <label for="email">Enter your registered email</label>
        <input type="email" name="email" id="email" required placeholder="Email">
        <button type="submit" class="button">Send Reset Link</button>
    </form>
    <?php endif; ?>
    <div class="back-link">
        <a href="login.php">&larr; Back to Login</a>
    </div>
</div>
</body>
</html>