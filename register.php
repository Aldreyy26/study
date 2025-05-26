<?php
include 'db.php';

$registrationMessage = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST["name"]);
    $last_name = trim($_POST["last_name"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];
    $account_type = $_POST["account_type"];
    $agree = isset($_POST["agree"]);

    if (!$agree) {
        $registrationMessage = "Error: You must agree to the Privacy Policy and Terms.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $registrationMessage = "Error: Invalid email format.";
    } elseif (strlen($password) < 6) {
        $registrationMessage = "Error: Password must be at least 6 characters long.";
    } elseif (empty($name) || empty($last_name)) {
        $registrationMessage = "Error: First Name and Last Name are required.";
    } else {
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $registrationMessage = "Error: Email already exists.";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $insert_stmt = $conn->prepare("INSERT INTO users (name, last_name, email, password, account_type) VALUES (?, ?, ?, ?, ?)");
            $insert_stmt->bind_param("sssss", $name, $last_name, $email, $hashed_password, $account_type);

            if ($insert_stmt->execute()) {
                $registrationMessage = "Registration successful!";
            } else {
                $registrationMessage = "Error: " . $conn->error;
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Register</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #141414;
      margin: 0;
      padding: 0;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      color: #fff;
    }

    .form-container {
      background: rgba(0, 0, 0, 0.75);
      padding: 30px;
      border-radius: 8px;
      width: 100%;
      max-width: 400px;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.5);
    }

    .form-container h1 {
      font-size: 28px;
      margin-bottom: 20px;
      text-align: center;
      background: linear-gradient(90deg, #2196f3, #e50914);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      color: transparent;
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

    .form-container input,
    .form-container select {
      width: 100%;
      padding: 10px;
      margin-bottom: 15px;
      border: 1px solid #333;
      border-radius: 5px;
      font-size: 14px;
      background-color: #333;
      color: #fff;
    }

    .form-container input:focus,
    .form-container select:focus {
      border-color: #2196f3;
      outline: none;
    }

    .form-container .checkbox-agree {
      display: flex;
      flex-direction: column;
      align-items: flex-start;
      font-size: 14px;
      margin-bottom: 15px;
      color: #b3b3b3;
    }

    .form-container .checkbox-agree input[type="checkbox"] {
      margin-bottom: 5px;
      transform: scale(1.2);
    }

    .form-container .checkbox-agree a {
      color: #e50914;
      text-decoration: none;
    }

    .form-container .checkbox-agree a:hover {
      text-decoration: underline;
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
      }

      .form-container .button:hover {
        background: linear-gradient(90deg, #1565c0, #e50914);
      }

      .form-container .already-have-account {
        text-align: center;
        margin-top: 15px;
        font-size: 14px;
      }

    .name-row {
      display: flex;
      gap: 15px;
      margin-bottom: 15px;
    }

    .name-group {
      flex: 1;
    }
#name{
width: 170px;
}
    .input-error {
      color: #e50914;
      font-size: 13px;
      margin-top: -10px;
      margin-bottom: 10px;
    }

  #account_type{
    width: 423px;
  }

  #agree{
    position: relative;
    left: 50px;
    bottom: -20px;
  }
  
  .login-link {
    text-align: center;
    margin-top: 20px;
  }

  .login-link p {
    color: #b3b3b3;
    font-size: 14px;
  }

  .login-link a {
    color: #2196f3;
    text-decoration: none;
    font-weight: 500;
    transition: color 0.3s ease;
  }

  .login-link a:hover {
    color: #e50914;
  }
  
  </style>
</head>
<body>

<div class="form-container">
  <h1>Register</h1>

  <?php if (!empty($registrationMessage)): ?>
    <div class="message <?php echo strpos($registrationMessage, 'Error') === false ? 'success' : ''; ?>">
      <?php echo $registrationMessage; ?>
    </div>
  <?php endif; ?>

  <form method="post" novalidate>
    <div class="name-row">
      <div class="name-group">
        <label for="name">First Name</label>
        <input type="text" name="name" id="name" required>
        <div class="input-error" id="error-name"></div>
      </div>
      <div class="name-group">
        <label for="last_name">Last Name</label>
        <input type="text" name="last_name" id="last_name" required>
        <div class="input-error" id="error-lastname"></div>
      </div>
    </div>

    <label for="email">Email</label>
    <input type="email" name="email" id="email" required>
    <div class="input-error" id="error-email"></div>

    <label for="password">Password</label>
    <input type="password" name="password" id="password" required>
    <div class="input-error" id="error-password"></div>

    <label for="account_type">Account Type</label>
    <select name="account_type" id="account_type">
      <option value="Student">Student</option>
      <option value="Teacher">Teacher</option>
    </select>

    <div class="checkbox-agree">
      <input type="checkbox" name="agree" id="agree" />
      <label for="agree">
        I agree to the <a href="privacy.html" target="_blank">Privacy Policy</a> and <a href="terms.html" target="_blank">Terms</a>
      </label>
      <div class="input-error" id="error-agree"></div>
    </div>

    <button type="submit" class="button">Register</button>

    <div class="login-link">
      <p>Already have an account? <a href="login.php">Login here</a></p>
    </div>
  </form>
</div>

<script>
document.querySelector("form").addEventListener("submit", function(e) {
  let valid = true;

  const name = document.getElementById("name");
  const last_name = document.getElementById("last_name");
  const email = document.getElementById("email");
  const password = document.getElementById("password");
  const agree = document.getElementById("agree");

  // Reset error messages
  document.querySelectorAll(".input-error").forEach(e => e.textContent = "");

  if (name.value.trim() === "") {
    document.getElementById("error-name").textContent = "First name is required.";
    valid = false;
  }

  if (last_name.value.trim() === "") {
    document.getElementById("error-lastname").textContent = "Last name is required.";
    valid = false;
  }

  const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  if (!emailPattern.test(email.value.trim())) {
    document.getElementById("error-email").textContent = "Invalid email address.";
    valid = false;
  }

  if (password.value.length < 6) {
    document.getElementById("error-password").textContent = "Password must be at least 6 characters.";
    valid = false;
  }

  if (!agree.checked) {
    document.getElementById("error-agree").textContent = "You must agree to the policy.";
    valid = false;
  }

  if (!valid) e.preventDefault();
});
</script>

</body>
</html>
