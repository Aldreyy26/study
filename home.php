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
        :root {
            --primary-color: #4a90e2;
            --secondary-color: #2c3e50;
            --accent-color: #e74c3c;
            --text-color: #ecf0f1;
            --background-color: #1a1a1a;
            --card-background: #2c3e50;
            --hover-color: #3498db;
            --shadow-color: rgba(0, 0, 0, 0.3);
        }

        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: linear-gradient(135deg, var(--background-color), #151515);
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            color: var(--text-color);
            overflow-x: hidden;
        }

        .welcome-message {
            text-align: center;
            margin-bottom: 40px;
            animation: fadeInUp 1s ease-out;
        }

        .welcome-message h2 {
            font-size: 48px;
            color: var(--primary-color);
            margin: 0;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
            background: linear-gradient(45deg, var(--primary-color), var(--accent-color));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .welcome-message p {
            font-size: 20px;
            color: var(--text-color);
            margin: 10px 0 30px 0;
            opacity: 0.9;
        }

        .button-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 30px;
            width: 100%;
            max-width: 1200px;
            padding: 40px;
            background: rgba(44, 62, 80, 0.95);
            border-radius: 20px;
            box-shadow: 0 15px 35px var(--shadow-color);
            animation: slideIn 0.8s ease-out;
        }

        .button-card {
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            background: var(--card-background);
            border-radius: 15px;
            padding: 30px;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(5px);
            box-shadow: 
                0 0 10px rgba(255, 255, 255, 0.03),
                inset 0 0 10px rgba(255, 255, 255, 0.03);
        }

        .button-card::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: 
                radial-gradient(circle at 30% 30%, rgba(255, 255, 255, 0.05) 0%, transparent 30%),
                radial-gradient(circle at 70% 70%, rgba(255, 255, 255, 0.05) 0%, transparent 30%);
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .button-card:hover::after {
            opacity: 1;
        }

        .button-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(45deg, var(--primary-color), var(--accent-color));
            opacity: 0;
            transition: opacity 0.3s ease;
            z-index: -1;
        }

        .button-card:hover::before {
            opacity: 0.1;
        }

        .button-card a {
            text-decoration: none;
            color: var(--text-color);
            font-size: 18px;
            font-weight: 600;
            text-align: center;
            transition: all 0.3s ease;
            position: relative;
            z-index: 1;
            text-shadow: 0 0 8px rgba(255, 255, 255, 0.1);
        }

        .button-card:hover {
            transform: translateY(-10px) scale(1.05);
            box-shadow: 
                0 20px 40px var(--shadow-color),
                0 0 20px rgba(255, 255, 255, 0.1);
        }

        .button-card:hover a {
            color: var(--hover-color);
            text-shadow: 0 0 15px rgba(255, 255, 255, 0.3);
            transform: translateY(-2px);
            background: linear-gradient(45deg, var(--hover-color), var(--primary-color));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .logout-container {
            margin-top: 40px;
            text-align: center;
            animation: fadeIn 0.6s ease-out;
        }

        .logout-btn {
            display: inline-block;
            padding: 15px 40px;
            text-decoration: none;
            color: var(--text-color);
            background: linear-gradient(45deg, var(--primary-color), var(--accent-color));
            border-radius: 25px;
            font-size: 16px;
            font-weight: 600;
            letter-spacing: 1px;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px var(--shadow-color);
        }

        .logout-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px var(--shadow-color);
        }

        /* Animations */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(-50px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .welcome-message h2 {
                font-size: 36px;
            }

            .button-container {
                padding: 20px;
            }

            .button-card {
                padding: 20px;
            }
        }

        @media (max-width: 480px) {
            .welcome-message h2 {
                font-size: 28px;
            }

            .button-card {
                padding: 15px;
            }
        }
    </style>
</head>
<body>
<div style="width:100%; max-width:1200px; margin:0 auto; display:flex; align-items:center; justify-content:flex-start; padding-top:32px; padding-bottom:10px;">
    <div style="position:relative; display:flex; align-items:center;">
        <img src="bird.jfif" alt="StudyBuddy Logo"
            style="
                height:64px;
                width:64px;
                border-radius:50%;
                box-shadow:0 4px 18px 0 rgba(33,150,243,0.25), 0 0 0 6px rgba(229,9,20,0.12);
                border: 3px solid #2196f3;
                background: linear-gradient(135deg, #2196f3 60%, #e50914 100%);
                padding: 4px;
                transition: box-shadow 0.3s, transform 0.3s;
            "
            onmouseover="this.style.transform='scale(1.08)';this.style.boxShadow='0 8px 32px 0 rgba(229,9,20,0.25), 0 0 0 10px rgba(33,150,243,0.12)';"
            onmouseout="this.style.transform='scale(1)';this.style.boxShadow='0 4px 18px 0 rgba(33,150,243,0.25), 0 0 0 6px rgba(229,9,20,0.12)';"
        >
    </div>
</div>

<div class="welcome-message">
    <h2>Welcome, <?php echo htmlspecialchars($_SESSION["name"]); ?>!</h2>
    <p>Account Type: <?php echo htmlspecialchars($_SESSION["account_type"]); ?></p>
</div>

<div class="button-container">
    <div class="button-card">
        <a href="selection.php">Flashcards</a>
    </div>
    <div class="button-card">
        <a href="pomodoro.php">Pomodoro Timer</a>
    </div>
    <div class="button-card">
        <a href="notes.php">My Notes</a>
    </div>
    <div class="button-card review-btn">
        <a href="study_planner.php">Study Planner</a>
    </div>
</div>

<div class="logout-container">
    <a href="logout.php" class="logout-btn">Logout</a>
</div>

</body>
</html>
