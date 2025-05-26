<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header("Location: home.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Welcome to StuddyBuddy</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    body {
      margin: 0;
      padding: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: #181818;
      color: #fff;
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .intro-container {
      background: #232323;
      border-radius: 18px;
      box-shadow: 0 8px 32px rgba(0,0,0,0.45);
      padding: 44px 32px 36px 32px;
      max-width: 420px;
      width: 100%;
      text-align: center;
      animation: fadeIn 1.2s;
      position: relative;
      z-index: 1;
      overflow: hidden;
    }

    .intro-container::before {
      content: none;
      display: none;
    }

    .logo {
      width: 100px;
      height: 100px;
      margin-bottom: 20px;
      border-radius: 50%;
      object-fit: cover;
      border: 3px solid #2196f3;
      box-shadow: 0 0 12px rgba(33, 150, 243, 0.4);
    }

    .intro-title {
      font-size: 2.2rem;
      font-weight: 700;
      letter-spacing: 2px;
      margin-bottom: 18px;
      background: linear-gradient(90deg, #2196f3, #e50914);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      color: transparent;
    }

    .intro-desc {
      font-size: 1.1rem;
      color: #b3b3b3;
      margin-bottom: 28px;
      line-height: 1.7;
    }

    .start-btn {
      display: inline-block;
      padding: 16px 38px;
      font-size: 1.1rem;
      font-weight: 600;
      border-radius: 8px;
      background: linear-gradient(90deg, #2196f3, #e50914);
      color: #fff;
      text-decoration: none;
      letter-spacing: 1px;
      border: none;
      cursor: pointer;
      transition: background 0.3s, transform 0.2s;
      box-shadow: 0 2px 12px rgba(33,150,243,0.08);
    }

    .start-btn:hover {
      background: linear-gradient(90deg, #1565c0, #b20710);
      transform: translateY(-3px) scale(1.03);
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    @keyframes borderLightMove {
      100% {
        transform: rotate(1turn);
      }
    }
  </style>
</head>
<body>

<div class="intro-container">
  <img src="bird.jfif" alt="StudyBuddy Logo" class="logo">
  <div class="intro-title">StuddyBuddy</div>
  <div class="intro-desc">
    Your ultimate companion for smarter studying!<br>
    Practice with flashcards, take quizzes, and stay focused with the Pomodoro timer.<br>
    Ready to boost your web development skills?
  </div>
  <a href="register.php" class="start-btn">Get Started</a>
</div>

</body>
</html>
