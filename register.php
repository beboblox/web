<?php
require_once('config.php');
//session_start();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $email = trim($_POST['email']);

    // Enhanced validation
    if (empty($username) || empty($password) || empty($email)) {
        $error = 'All fields are required!';
    } elseif (strlen($username) > 12 || strlen($username) < 4) {
        $error = 'Username must be 4-12 characters!';
    } elseif (!preg_match('/^[a-zA-Z0-9_]+$/', $username)) {
        $error = 'Username can only contain letters, numbers, and underscores!';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters!';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Invalid email format!';
    } else {
        // Check if username already exists
        $sql = "SELECT USER_ID FROM CF_MEMBER WHERE LUSER_ID = ?";
        $params = array(strtolower($username));
        $stmt = sqlsrv_query($conn, $sql, $params);

        if ($stmt && sqlsrv_has_rows($stmt)) {
            $error = 'Username already exists!';
        } else {
            // Initialize the output parameter variable
            $result = 0;

            // Call the stored procedure
            $sql = "{call PROC_WEB_USER_INFO_INS(?, ?, ?, ?)}";
            $params = array(
                array($username, SQLSRV_PARAM_IN),
                array($password, SQLSRV_PARAM_IN),
                array($email, SQLSRV_PARAM_IN),
                array(&$result, SQLSRV_PARAM_OUT)
            );

            $stmt = sqlsrv_query($conn, $sql, $params);

            if ($stmt === false) {
                $error = 'Registration failed. Please try again.';
                $errors = sqlsrv_errors();
                if ($errors !== null) {
                    foreach ($errors as $err) {
                        $error .= "<p><strong>SQL Error:</strong> " . htmlspecialchars($err['message']) . "</p>";
                    }
                }
            } elseif ($result === 0) {
                // ✅ Success — stay on same page and show message
                $success = '✅ Registration successful! You may now log in.';
                $username = '';
                $password = '';
                $email = '';
            } else {
                $error = 'Registration failed. Error code: ' . htmlspecialchars($result);
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>CF - Register</title>

  <!-- Tailwind CSS CDN -->
  <script src="https://cdn.tailwindcss.com "></script>
  
  <!-- Favicon -->
  <link rel="icon" href="img/favicon.png" type="image/png">

  <style>
    body {
      margin: 0;
      padding: 0;
      background-image: url('img/register.jpg');
      background-repeat: no-repeat;
      background-size: cover;
      background-attachment: fixed;
      font-family: Arial, sans-serif;
      min-height: 100vh;
      backdrop-filter: brightness(0.7);
    }

    .glass-card {
      background: rgba(0, 0, 0, 0.6);
      border-radius: 15px;
      box-shadow: 0 4px 30px rgba(255, 0, 0, 0.4);
      backdrop-filter: blur(10px);
      border: 1px solid rgba(255, 0, 0, 0.3);
      color: black;
      max-width: 450px;
      width: 90%;
      margin: 100px auto;
      padding: 30px;
      transition: all 0.3s ease-in-out;
    }

    .glass-card:hover {
      transform: translateY(-5px);
    }

    h1 {
      text-align: center;
      color: #ff0000;
      font-weight: bold;
      margin-bottom: 20px;
    }

    label {
      display: block;
      margin-top: 10px;
      font-weight: bold;
      color: #ff4d4d;
    }

    input[type="text"],
    input[type="password"],
    input[type="email"] {
      width: 100%;
      padding: 10px;
      margin: 5px 0 15px;
      border: none;
      border-radius: 5px;
      font-size: 1em;
    }

    button {
      background-color: #c21010;
      color: white;
      padding: 12px 20px;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      font-weight: bold;
      font-size: 1em;
      width: 100%;
      transition: 0.3s ease;
    }

    button:hover {
      background-color: #ff2525;
      transform: scale(1.05);
    }

    .error {
      background: rgba(255, 0, 0, 0.2);
      border: 1px solid #ff3333;
      color: #ff6b6b;
      padding: 1rem;
      border-radius: 5px;
      margin-bottom: 1rem;
    }

    .success {
      background: rgba(0, 255, 0, 0.1);
      border: 1px solid #00cc66;
      color: #00cc66;
      padding: 1rem;
      border-radius: 5px;
      margin-bottom: 1rem;
    }

    .form-group {
      margin-bottom: 1.5rem;
    }

    small {
      color: #aaa;
      display: block;
      margin-top: -10px;
      margin-bottom: 10px;
    }

    .footer {
      text-align: center;
      margin-top: 20px;
      font-size: 0.9rem;
      color: #ccc;
    }

    .footer a {
      color: #ff4d4d;
      text-decoration: none;
    }

    .footer a:hover {
      text-decoration: underline;
    }

    .back-btn {
      position: absolute;
      top: 15px;
      left: 20px;
      color: #ff0000;
      text-decoration: none;
      font-size: 0.9rem;
    }

    .back-btn:hover {
      color: #ff4d4d;
    }
  </style>
</head>
<body>

  <!-- Back to Home Button -->
  <a href="index.php" class="back-btn">← Back to Home</a>

  <!-- Registration Form Card -->
  <div class="glass-card">
    <h1>OPERATIVE REGISTRATION</h1>

    <?php if (!empty($error)): ?>
      <div class="error"><?= $error ?></div>
    <?php endif; ?>

    <?php if (!empty($success)): ?>
      <div class="success"><?= $success ?></div>
    <?php endif; ?>

    <form method="post" action="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>">
      <div class="form-group">
        <label for="username">Account Name</label>
        <input type="text" id="username" name="username" maxlength="12"
               value="<?= htmlspecialchars($username ?? '') ?>" required>
        <small>4–12 characters (letters, numbers, _)</small>
      </div>

      <div class="form-group">
        <label for="password">Create Password</label>
        <input type="password" id="password" name="password"
               value="" required>
        <small>Minimum 6 characters</small>
      </div>

      <div class="form-group">
        <label for="email">Email Address</label>
        <input type="email" id="email" name="email"
               value="<?= htmlspecialchars($email ?? '') ?>" required>
      </div>

      <button type="submit" name="submit">Enlist Now</button>
    </form>

    <div class="footer mt-4">
      Already enlisted? <a href="login.php">Login here</a>
    </div>
  </div>

  <!-- Sound Effects -->
  <audio id="hover-sound" src="sounds/hover.mp3"></audio>
  <audio id="click-sound" src="sounds/click.mp3"></audio>

  <script>
    function playHover() {
      var sound = document.getElementById("hover-sound");
      if (sound) {
        sound.currentTime = 0;
        sound.play().catch(e => console.log("Sound blocked", e));
      }
    }

    function playClick() {
      var sound = document.getElementById("click-sound");
      if (sound) {
        sound.currentTime = 0;
        sound.play().catch(e => console.log("Sound blocked", e));
      }
    }

    // Attach hover/click effects to buttons
    const buttons = document.querySelectorAll('button, .back-btn');
    buttons.forEach(btn => {
      btn.addEventListener('mouseover', playHover);
      btn.addEventListener('click', playClick);
    });
  </script>

</body>
</html>