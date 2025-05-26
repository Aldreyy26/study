<?php
session_start();
include 'db.php';

$error_message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_message = "Invalid email format.";
    } elseif (strlen($password) < 6) {
        $error_message = "Password must be at least 6 characters long.";
    } else {
        $sql = "SELECT * FROM users WHERE email = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user["password"])) {
                $_SESSION["user_id"] = $user["id"];
                $_SESSION["name"] = $user["name"];
                $_SESSION["account_type"] = $user["account_type"];
                header("Location: home.php");
                exit();
            } else {
                $error_message = "Invalid password.";
            }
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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Studdy Buddy</title>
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
            /* Remove any margin-top or margin-bottom if present */
        }

        .form-container h1 {
            font-size: 28px;
            margin-bottom: 20px;
            text-align: center;
            color: #fff;
        }

        .form-container .message {
            text-align: center;
            padding: 10px;
            margin-bottom: 15px;
            color: white;
            background: linear-gradient(90deg, #2196f3, #e50914); /* Blue and Red gradient */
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
            border: 1px solid #333;
            border-radius: 5px;
            font-size: 14px;
            background-color: #333;
            color: #fff;
            box-sizing: border-box;
        }

        .form-container input:focus {
            border-color: #2196f3; /* Blue */
            background-color: #444;
            color: #fff;
            outline: none;
        }

        .form-container .password-wrapper {
            position: relative;
        }

        .form-container .password-wrapper input {
            padding-right: 35px;
        }

        .form-container .toggle-password {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #666;
        }

        .form-container .checkbox-agree {
            display: flex;
            flex-direction: row;           /* Place label and checkbox in a row */
            align-items: center;           /* Vertically center */
            font-size: 14px;
            margin-bottom: 15px;
            color: #b3b3b3;
            gap: 10px;                     /* Space between label and checkbox */
        }

        .form-container .checkbox-agree label {
            margin: 0;
            line-height: 1.5;
            order: 1;                      /* Label first */
        }

        .form-container .checkbox-agree input[type="checkbox"] {
            margin-bottom: 0;
            transform: scale(1.2);
            order: 2;                      /* Checkbox second (right side) */
        }

        .form-container .button {
            width: 100%;
            padding: 10px;
            background: linear-gradient(90deg, #2196f3, #e50914); /* Blue and Red gradient */
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
        }

        .form-container .button:hover {
            background: linear-gradient(90deg, #1565c0, #e50914); /* Blue and Red gradient on hover */
        }

        .form-container .already-have-account {
            text-align: center;
            margin-top: 15px;
            font-size: 14px;
        }

        .form-container .already-have-account a {
            color: #2196f3; /* Blue */
            text-decoration: none;
        }

        .form-container .already-have-account a:hover {
            text-decoration: underline;
        }

        .checkbox-agree {
      position: relative;
      left: 105px;}

       #agree{
      position: relative;
      right:120px;
      bottom: -12px;
    }
    </style>
</head>
<body>
<div class="form-container">
    <h1>Login</h1>

    <?php if (!empty($error_message)): ?>
        <div class="message"><?php echo $error_message; ?></div>
    <?php endif; ?>

    <form method="post" id="loginForm">
        <label for="email">Email</label>
        <input type="email" name="email" id="email" required placeholder="Enter your email">

        <label for="password">Password</label>
        <div class="password-wrapper">
            <input type="password" name="password" id="password" required placeholder="Enter your password">
            <i class="fa fa-eye toggle-password" onclick="togglePassword(this)"></i>
        </div>

        <button type="submit" class="button">Login</button>

        <div class="already-have-account">
            <p>Don't have an account? <a href="register.php">Register here</a></p>
            <p><a href="forgot_password.php">Forgot Password?</a></p>
        </div>
    </form>
</div>

<script>
function togglePassword(icon) {
    const input = document.getElementById("password");
    const isPassword = input.type === "password";
    input.type = isPassword ? "text" : "password";
    icon.classList.toggle("fa-eye");
    icon.classList.toggle("fa-eye-slash");
}
</script>
</body>
</html>
