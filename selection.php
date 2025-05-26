<?php
session_start();
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to Studdy Buddy</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #181818; /* Slightly lighter minimalist dark */
            color: #fff;
            min-height: 100vh;
            position: relative;
        }

        .background-image {
            display: none; /* Remove background image */
        }

        .home-container {
            max-width: 420px;
            margin: 60px auto 0 auto;
            background: #232323; /* Minimalist solid dark */
            border-radius: 14px;
            box-shadow: 0 4px 24px rgba(0,0,0,0.18);
            padding: 36px 32px 32px 32px;
            text-align: center;
        }

        .welcome-message h2 {
            margin: 0 0 8px 0;
            font-size: 2rem;
            background: linear-gradient(90deg, #2196f3, #e50914);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            color: transparent;
        }

        .welcome-message p {
            margin: 0 0 24px 0;
            color: #b3b3b3;
            font-size: 1rem;
        }

        .button-container {
            display: flex;
            flex-direction: column;
            gap: 18px;
            margin-top: 18px;
        }

        .btn, .button-container a:not(.logout) {
            display: block;
            padding: 16px 0;
            font-size: 1.1rem;
            font-weight: 600;
            border-radius: 8px;
            background: linear-gradient(90deg, #2196f3, #0d47a1); /* Blue gradient */
            color: #fff;
            text-decoration: none;
            letter-spacing: 1px;
            box-shadow: none;
            transition: background 0.3s, transform 0.2s;
            border: none;
        }

        .btn:hover, .button-container a:not(.logout):hover {
            background: linear-gradient(90deg, #1565c0, #1976d2); /* Slightly different blue gradient */
            transform: translateY(-3px) scale(1.03);
        }

        .logout {
            margin-top: 18px;
            background: linear-gradient(90deg, #2196f3, #e50914); /* Blue and Red gradient */
            color: #fff;
            border-radius: 8px;
            padding: 14px 0;
            font-size: 1rem;
            font-weight: 500;
            text-decoration: none;
            transition: background 0.3s, transform 0.2s;
            box-shadow: none;
            border: none;
        }

        .logout:hover {
            background: linear-gradient(90deg, #1565c0, #b20710); /* Slightly different blue and red gradient */
            color: #fff;
            transform: translateY(-2px) scale(1.01);
        }
    </style>
</head>
<body>

<div class="home-container">
    <div class="welcome-message">
        <h2>Hello, <?php echo htmlspecialchars($_SESSION["name"]); ?>!</h2>
        <p> Choose Your Quiz Topic</p>
    </div>
    
    <div class="button-container">
        <a href="html.php" class="btn">HTML</a>
        <a href="css.php" class="btn">CSS</a>
        <a href="php.php" class="btn">Hardware Components</a>
        <a href="mysql.php" class="btn">PC Troubleshooting</a>
        <a href="home.php" class="logout">Back to Home</a>  
    </div>
</div>

</body>
</html>
