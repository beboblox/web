<?php
require_once('config.php');

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if user is logged in
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$username = $_SESSION['username'];
$error = '';
$success = '';

// Fetch current user data
$sql = "SELECT USER_ID, EMAIL FROM CF_MEMBER WHERE LUSER_ID = ?";
$params = array(strtolower($username));
$stmt = sqlsrv_query($conn, $sql, $params);

if ($stmt && sqlsrv_has_rows($stmt)) {
    $user_data = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);
} else {
    die("User not found.");
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['change_password'])) {
        $currentPassword = trim($_POST['current_password']);
        $newPassword = trim($_POST['new_password']);
        $confirmPassword = trim($_POST['confirm_password']);

        if (empty($currentPassword) || empty($newPassword) || empty($confirmPassword)) {
            $error = "All password fields are required.";
        } elseif ($newPassword !== $confirmPassword) {
            $error = "New passwords do not match.";
        } elseif (strlen($newPassword) < 6) {
            $error = "Password must be at least 6 characters.";
        } else {
            // Hash input with pepper
            $inputHash = strtoupper(md5($currentPassword . 'sB.0zJu!3Po8>9g5'));

            // Call stored procedure to get stored hash
            $storedHash = '';
            $sql = "{call PROC_WEB_USER_GET_PASSWORD(?, ?)}";
            $params = array(
                array(strtolower($username), SQLSRV_PARAM_IN),
                array(&$storedHash, SQLSRV_PARAM_OUT, null, SQLSRV_SQLTYPE_VARCHAR(32))
            );
            $stmt = sqlsrv_query($conn, $sql, $params);

            if ($stmt === false) {
                $error = "Database error occurred.";
            } elseif ($storedHash === '') {
                $error = "Stored password not found.";
            } elseif ($inputHash !== strtoupper($storedHash)) {
                $error = "❌ Current password is incorrect.";
            } else {
                // Generate new hash
                $newHash = strtoupper(md5($newPassword . 'sB.0zJu!3Po8>9g5'));

                // Update password
                $updateSql = "UPDATE CF_MEMBER SET USER_PASS = ? WHERE LUSER_ID = ?";
                $updateParams = array($newHash, strtolower($username));
                $updateStmt = sqlsrv_query($conn, $updateSql, $updateParams);

                if ($updateStmt === false) {
                    $error = "Failed to update password.";
                } else {
                    $success = "✅ Password updated successfully.";
                }
            }
        }
    }

    // Change Email
    if (isset($_POST['change_email'])) {
        $newEmail = trim($_POST['new_email']);
        $confirmEmail = trim($_POST['confirm_email']);
        $emailPassword = trim($_POST['email_password']);

        if (empty($newEmail) || empty($confirmEmail) || empty($emailPassword)) {
            $error = "All email fields are required.";
        } elseif ($newEmail !== $confirmEmail) {
            $error = "Email addresses do not match.";
        } elseif (!filter_var($newEmail, FILTER_VALIDATE_EMAIL)) {
            $error = "Invalid email format.";
        } else {
            // Verify password
            $inputHash = strtoupper(md5($emailPassword . 'sB.0zJu!3Po8>9g5'));

            $storedHash = '';
            $sql = "{call PROC_WEB_USER_GET_PASSWORD(?, ?)}";
            $params = array(
                array(strtolower($username), SQLSRV_PARAM_IN),
                array(&$storedHash, SQLSRV_PARAM_OUT, null, SQLSRV_SQLTYPE_VARCHAR(32))
            );
            $stmt = sqlsrv_query($conn, $sql, $params);

            if ($stmt === false) {
                $error = "Database error.";
            } elseif ($inputHash === strtoupper($storedHash)) {
                // Password verified — proceed with email change
                $updateSql = "UPDATE CF_MEMBER SET EMAIL = ? WHERE LUSER_ID = ?";
                $updateParams = array($newEmail, strtolower($username));
                $updateStmt = sqlsrv_query($conn, $updateSql, $updateParams);

                if ($updateStmt === false) {
                    $error = "Failed to update email.";
                } else {
                    $success = "✅ Email updated successfully.";
                    $user_data['EMAIL'] = $newEmail;
                }
            } else {
                $error = "❌ Password is incorrect.";
            }
        }
    }

    // Change Username
    if (isset($_POST['change_username'])) {
        $newUsername = trim($_POST['new_username']);
        $usernamePassword = trim($_POST['username_password']);

        if (empty($newUsername) || empty($usernamePassword)) {
            $error = "All username fields are required.";
        } elseif (strlen($newUsername) < 4 || strlen($newUsername) > 12) {
            $error = "Username must be between 4 and 12 characters.";
        } elseif (!preg_match('/^[a-zA-Z0-9_]+$/', $newUsername)) {
            $error = "Username can only contain letters, numbers, and underscores.";
        } else {
            // Verify password
            $inputHash = strtoupper(md5($usernamePassword . 'sB.0zJu!3Po8>9g5'));

            $storedHash = '';
            $sql = "{call PROC_WEB_USER_GET_PASSWORD(?, ?)}";
            $params = array(
                array(strtolower($username), SQLSRV_PARAM_IN),
                array(&$storedHash, SQLSRV_PARAM_OUT, null, SQLSRV_SQLTYPE_VARCHAR(32))
            );
            $stmt = sqlsrv_query($conn, $sql, $params);

            if ($stmt === false) {
                $error = "Database error while verifying password.";
            } elseif ($inputHash === strtoupper($storedHash)) {
                // Check if username exists
                $checkSql = "SELECT USER_ID FROM CF_MEMBER WHERE LUSER_ID = ?";
                $checkParams = array(strtolower($newUsername));
                $checkStmt = sqlsrv_query($conn, $checkSql, $checkParams);

                if (sqlsrv_has_rows($checkStmt)) {
                    $error = "Username already taken.";
                } else {
                    // Update username
                    $updateSql = "UPDATE CF_MEMBER SET USER_ID = ?, LUSER_ID = ? WHERE LUSER_ID = ?";
                    $updateParams = array($newUsername, strtolower($newUsername), strtolower($username));
                    $updateStmt = sqlsrv_query($conn, $updateSql, $updateParams);

                    if ($updateStmt === false) {
                        $error = "Failed to update username.";
                    } else {
                        $_SESSION['username'] = $newUsername;
                        $success = "✅ Username updated successfully.";
                        $user_data['USER_ID'] = $newUsername;
                    }
                }
            } else {
                $error = "❌ Password is incorrect.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>User Settings</title>

  <!-- Tailwind CSS CDN -->
  <script src="https://cdn.tailwindcss.com "></script>

  <style>
    body {
      margin: 0;
      padding: 0;
      background-image: url('cf_bg.jpg');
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
      max-width: 500px;
      width: 90%;
      margin: 100px auto;
      padding: 30px;
      transition: all 0.3s ease-in-out;
    }

    .glass-card:hover {
      transform: translateY(-5px);
    }

    h3 {
      color: #ff0000;
      font-weight: bold;
      text-align: center;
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

    .btn-submit {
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

    .btn-submit:hover {
      background-color: #ff2525;
      transform: scale(1.05);
    }

    .message {
      padding: 1rem;
      margin-bottom: 1rem;
      border-radius: 5px;
    }

    .success {
      background: rgba(0, 255, 0, 0.1);
      color: #00cc66;
      border: 1px solid #00cc66;
    }

    .error {
      background: rgba(255, 0, 0, 0.1);
      color: #ff6b6b;
      border: 1px solid #ff3333;
    }

    .nav-buttons {
      position: absolute;
      top: 15px;
      left: 15px;
    }

    .btn-nav {
      background-color: #333;
      color: white;
      padding: 10px 15px;
      border-radius: 4px;
      text-decoration: none;
      font-size: 0.9rem;
      transition: background-color 0.3s;
    }

    .btn-nav:hover {
      background-color: #e31b23;
    }

    .logout-btn {
      position: absolute;
      top: 15px;
      right: 15px;
      background-color: #333;
      color: #ff0000;
      padding: 10px 15px;
      border-radius: 4px;
      text-decoration: none;
      font-size: 0.9rem;
      transition: background-color 0.3s;
    }

    .logout-btn:hover {
      background-color: #e31b23;
    }

    .tab-buttons {
      display: flex;
      justify-content: space-between;
      margin-bottom: 20px;
    }

    .tab-button {
      flex: 1;
      padding: 10px;
      text-align: center;
      background: #333;
      color: white;
      cursor: pointer;
      border-radius: 5px;
      margin-right: 5px;
      transition: background 0.3s;
    }

    .tab-button.active {
      background: #e31b23;
      font-weight: bold;
    }

    .tab-button:hover {
      background: #555;
    }

    .tab-content {
      display: none;
    }

    .tab-content.active {
      display: block;
    }
  </style>
</head>
<body>

  <!-- Navigation -->
  <a href="index.php" class="btn-nav">← Back to Home</a>
  <a href="logout.php" class="logout-btn">🚪 Logout</a>

  <!-- Main Form Card -->
  <div class="glass-card">
    <h3>User Settings</h3>

    <?php if (!empty($error)): ?>
      <div class="message error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <?php if (!empty($success)): ?>
      <div class="message success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <!-- Tab Navigation -->
    <div class="tab-buttons">
      <div class="tab-button active" onclick="switchTab(this, 'password')">🔒 Change Password</div>
      <div class="tab-button" onclick="switchTab(this, 'email')">📧 Update Email</div>
      <div class="tab-button" onclick="switchTab(this, 'username')">👤 Change Username</div>
    </div>

    <!-- Tab Content -->
    <div id="password" class="tab-content active">
      <form method="post" action="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>">
        <label for="current_password">Current Password:</label>
        <input type="password" id="current_password" name="current_password" placeholder="Enter Current Password" required />

        <label for="new_password">New Password:</label>
        <input type="password" id="new_password" name="new_password" placeholder="Enter New Password" required />

        <label for="confirm_password">Confirm New Password:</label>
        <input type="password" id="confirm_password" name="confirm_password" placeholder="Re-enter New Password" required />

        <button type="submit" name="change_password" class="btn-submit mt-4">Change Password</button>
      </form>
    </div>

    <div id="email" class="tab-content">
      <form method="post" action="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>">
        <label for="new_email">New Email:</label>
        <input type="email" id="new_email" name="new_email" placeholder="<?= htmlspecialchars($user_data['EMAIL'] ?? '') ?>" required />

        <label for="confirm_email">Confirm Email:</label>
        <input type="email" id="confirm_email" name="confirm_email" required />

        <label for="email_password">Verify Password:</label>
        <input type="password" id="email_password" name="email_password" placeholder="Enter Current Password" required />

        <button type="submit" name="change_email" class="btn-submit mt-4">Update Email</button>
      </form>
    </div>

    <div id="username" class="tab-content">
      <form method="post" action="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>">
        <label for="new_username">New Username:</label>
        <input type="text" id="new_username" name="new_username" value="<?= htmlspecialchars($user_data['USER_ID'] ?? '') ?>" required />

        <label for="username_password">Verify Password:</label>
        <input type="password" id="username_password" name="username_password" placeholder="Enter Current Password" required />

        <button type="submit" name="change_username" class="btn-submit mt-4">Change Username</button>
      </form>
    </div>
  </div>

  <script>
    function switchTab(element, tabId) {
      const tabs = document.querySelectorAll('.tab-button');
      const contents = document.querySelectorAll('.tab-content');

      tabs.forEach(tab => tab.classList.remove('active'));
      contents.forEach(content => content.classList.remove('active'));

      element.classList.add('active');
      document.getElementById(tabId).classList.add('active');
    }
  </script>

</body>
</html>