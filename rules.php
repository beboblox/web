<?php
// Optional: Start session if you want to restrict access
session_start();

// Example: Only allow logged-in users
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Server Rules</title>

  <!-- Tailwind CSS CDN -->
  <script src="https://cdn.tailwindcss.com "></script>

  <!-- Favicon -->
  <link rel="icon" href="img/favicon.png" type="image/png" />

  <style>
    body {
      margin: 0;
      padding: 0;
      background-image: url('img/crossfire-bg.jpg');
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
      max-width: 900px;
      width: 95%;
      margin: 60px auto;
      padding: 30px;
      transition: all 0.3s ease-in-out;
    }

    .glass-card:hover {
      transform: translateY(-5px);
    }

    h1,
    h2,
    h3 {
      color: #ff0000;
      font-weight: bold;
    }

    ol,
    ul {
      padding-left: 1.5rem;
      margin-bottom: 1rem;
    }

    li {
      margin-bottom: 0.5rem;
      color: #ccc;
    }

    .rule-section {
      margin-bottom: 2rem;
    }

    .btn-back {
      display: inline-block;
      margin-top: 20px;
      color: #ff0000;
      text-decoration: none;
      font-size: 0.9rem;
    }

    .btn-back:hover {
      text-decoration: underline;
      color: #ff4d4d;
    }

    .nav-buttons {
      position: absolute;
      top: 15px;
      right: 20px;
    }

    .logout-btn {
      background-color: #333;
      color: #ff0000;
      padding: 10px 15px;
      border-radius: 5px;
      text-decoration: none;
      font-size: 0.9rem;
      transition: background-color 0.3s;
    }

    .logout-btn:hover {
      background-color: #e31b23;
      color: white;
    }
  </style>
</head>
<body>

  <!-- Navigation Bar -->
  <div class="nav-buttons">
    <a href="index.php" class="logout-btn">← Back to Home</a>
  </div>

  <!-- Main Rules Card -->
  <div class="glass-card">
    <h1 class="text-center mb-4">📜 Server Rules & Policies</h1>
    <p class="mb-6 text-center">Welcome to the official rules and policies for VirusX CF server.</p>

    <!-- Rule Section -->
    <div class="rule-section">
      <h2>📌 General Rules</h2>
      <ul>
        <li>1. Respect other players at all times.</li>
        <li>2. No toxic behavior or hate speech in chat.</li>
        <li>3. Cheating, exploiting, or botting will result in permanent ban.</li>
        <li>4. Do not share personal information in public chat.</li>
        <li>5. Report rule violations to staff via support tools.</li>
      </ul>
    </div>

    <div class="rule-section">
      <h2>🛠️ Game Integrity</h2>
      <ul>
        <li>1. Use of third-party software is strictly prohibited.</li>
        <li>2. Glitch abuse or weapon duplication is grounds for ban.</li>
        <li>3. Account sharing or trading is not allowed.</li>
        <li>4. All GM actions are logged and monitored.</li>
      </ul>
    </div>

    <div class="rule-section">
      <h2>🔐 Account Security</h2>
      <ul>
        <li>1. Never share your password with anyone.</li>
        <li>2. Enable account protection by updating email regularly.</li>
        <li>3. If compromised, contact support immediately.</li>
        <li>4. Password changes require current credentials for verification.</li>
      </ul>
    </div>

    <div class="rule-section">
      <h2>⚠️ Consequences</h2>
      <ul>
        <li>1. First offense → Warning + temporary mute.</li>
        <li>2. Second offense → Temporary suspension (24 hours).</li>
        <li>3. Third offense → Permanent account ban.</li>
        <li>4. Appeals can be submitted via Discord or Support Page.</li>
      </ul>
    </div>

    <div class="rule-section">
      <h2>📝 Additional Notes</h2>
      <p>All rules apply across game chat, forums, and Discord channels.</p>
      <p>Staff reserves the right to update rules without prior notice.</p>
    </div>

    <!-- Back to Home Button -->
    <p class="text-center mt-6">
      <a href="index.php" class="btn-back">← Back to Home</a>
    </p>
  </div>

  <!-- Footer -->
  <footer class="text-center mt-10 text-sm text-gray-500">
    &copy; <?= date('Y') ?> VirusX. All rights reserved.
  </footer>

</body>
</html>