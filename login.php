<?php
require_once('config.php');

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if (empty($username) || empty($password)) {
        $error = 'Username and password are required!';
    } else {
        // Initialize output variables
        $result = 0;
        $user_id = '';
        $usn = 0;

        // Call stored procedure
        $sql = "{call PROC_WEB_USER_LOGIN(?, ?, ?, ?, ?)}";
        $params = array(
            array(strtolower($username), SQLSRV_PARAM_IN),
            array($password, SQLSRV_PARAM_IN),
            array(&$result, SQLSRV_PARAM_OUT, null, SQLSRV_SQLTYPE_INT),
            array(&$user_id, SQLSRV_PARAM_OUT, null, SQLSRV_SQLTYPE_VARCHAR(12)),
            array(&$usn, SQLSRV_PARAM_OUT, null, SQLSRV_SQLTYPE_INT)
        );
        $stmt = sqlsrv_query($conn, $sql, $params);

        if ($stmt === false) {
            $error = "Database error occurred.";
            error_log("SQL Error: " . print_r(sqlsrv_errors(), true));
        } elseif ($result == 1) {
            $_SESSION['user_id'] = $usn;
            $_SESSION['username'] = $user_id;
            header("Location: index.php");
            exit();
        } else {
            $error = 'Invalid username or password.';
            error_log("Login failed for user: $username");
        }

        sqlsrv_free_stmt($stmt);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>CF -Login</title>

  <link rel="icon" href="img/favicon.png" type="image/png">
  <!-- Tailwind CSS CDN -->
  <script src="https://cdn.tailwindcss.com "></script>

  <style>
    body {
      margin: 0;
      padding: 0;
      background-image: url('img/Login.jpg');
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
      color: white;
      max-width: 400px;
      width: 90%;
      margin: 100px auto;
      padding: 30px;
      transition: all 0.3s ease-in-out;
    }

    .glass-card:hover {
      transform: translateY(-5px);
    }

    input[type="text"],
    input[type="password"] {
      width: 100%;
      padding: 10px;
      margin: 10px 0;
      border: none;
      border-radius: 5px;
      font-size: 1em;
    }

    label {
      display: block;
      margin-top: 10px;
      font-weight: bold;
      color: #ff4d4d;
    }

    .btn-submit,
    .btn-register {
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

    .btn-submit:hover,
    .btn-register:hover {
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

    h3 {
      color: #ff0000;
      font-weight: bold;
      text-align: center;
    }

    .back-home-btn {
      display: inline-block;
      margin-top: 20px;
      font-size: 0.9em;
      color: #ff0000;
      text-decoration: underline;
      cursor: pointer;
    }

    .back-home-btn:hover {
      color: #ff4d4d;
    }
  </style>
</head>
<body>

  <!-- Sound Effects -->
  <audio id="hover-sound" src="sounds/hover.mp3"></audio>
  <audio id="click-sound" src="sounds/click.mp3"></audio>

  <div class="glass-card">
    <form method="post" action="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>">
      <h3>CrossFire Login</h3>

      <?php if (!empty($error)): ?>
        <div class="error"><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>

      <label for="username">Username:</label>
      <input type="text" id="username" name="username" placeholder="Enter Username" required />

      <label for="password">Password:</label>
      <input type="password" id="password" name="password" placeholder="Enter Password" required />

      <button type="submit" name="submit" class="btn-submit mt-4" onclick="playClick()">Login</button>

      <a href="index.php" class="back-home-btn" onmouseover="playHover()">← Go Back Home</a>

      <a href="register.php" class="btn-register mt-4 inline-block" onmouseover="playHover()">Register New Account</a>
    </form>
  </div>

  <!-- JavaScript for Sound FX -->
  <script>
    function playHover() {
      var hoverSound = document.getElementById('hover-sound');
      if (hoverSound) hoverSound.play().catch(e => console.log("Sound blocked", e));
    }

    function playClick() {
      var clickSound = document.getElementById('click-sound');
      if (clickSound) clickSound.play().catch(e => console.log("Sound blocked", e));
    }
  </script>

</body>
</html>