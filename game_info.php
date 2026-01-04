<?php
require_once('config.php'); // Your existing database config
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Game Information</title>

  <link rel="icon" href="img/favicon.png" type="image/png">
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
      max-width: 1200px;
      width: 90%;
      margin: 40px auto;
      padding: 30px;
      transition: all 0.3s ease-in-out;
    }

    .section {
      margin-bottom: 40px;
    }

    h1,
    h2,
    h3 {
      color: #ff0000;
    }

    .subtitle {
      font-size: 1.2rem;
      color: #ccc;
      margin-bottom: 20px;
    }

    .feature-grid,
    .requirements-grid,
    .screenshots-grid {
      display: grid;
      gap: 20px;
      margin-top: 20px;
    }

    .feature-grid {
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    }

    .requirements-grid {
      grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
    }

    .feature-card,
    .requirement-card {
      background: rgba(0, 0, 0, 0.4);
      border: 1px solid rgba(255, 0, 0, 0.2);
      border-radius: 10px;
      padding: 20px;
      transition: transform 0.3s ease;
    }

    .feature-card:hover,
    .requirement-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 8px 16px rgba(255, 0, 0, 0.3);
    }

    .btn {
      display: inline-block;
      background-color: #c21010;
      color: white;
      padding: 10px 20px;
      text-decoration: none;
      border-radius: 5px;
      font-weight: bold;
      transition: 0.3s ease;
    }

    .btn:hover {
      background-color: #ff2525;
      transform: scale(1.05);
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 10px;
    }

    th {
      background-color: #c21010;
      color: white;
      padding: 12px;
      text-align: left;
    }

    td {
      padding: 10px;
      border-bottom: 1px solid rgba(255, 0, 0, 0.2);
    }

    tr:nth-child(even) td {
      background-color: rgba(255, 0, 0, 0.05);
    }

    .screenshot img {
      width: 100%;
      height: auto;
      border-radius: 10px;
      box-shadow: 0 0 15px rgba(255, 0, 0, 0.5);
    }

    .screenshots-grid {
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    }
  </style>
</head>
<body>

  <!-- Navigation Bar -->
  <div class="glass-card text-center">
    <h1 class="text-4xl font-bold mb-2">CrossFire</h1>
    <p class="subtitle">The Ultimate Tactical First-Person Shooter Experience</p>
    <a href="index.php" class="btn mr-4">← Back to Home</a>
    <a href="leaderboard.php" class="btn">View Leaderboards</a>
  </div>

  <!-- About Section -->
  <div class="glass-card section">
    <h2 class="text-2xl font-bold mb-4">About the Game</h2>
    <p>
      CrossFire is a free-to-play online tactical first-person shooter that pits two mercenary groups, Global Risk and Black List, against each other in intense combat scenarios.
      With a wide variety of game modes, weapons, and maps, CrossFire offers endless hours of competitive gameplay.
    </p>
    <p class="mt-4">
      Since its launch, CrossFire has become one of the most played FPS games worldwide, known for its fast-paced action, strategic gameplay, and regular content updates.
    </p>

    <div class="feature-grid mt-6">
      <div class="feature-card">
        <h3>Multiple Game Modes</h3>
        <p>Team Deathmatch, Search & Destroy, Ghost Mode, and more - each offering unique challenges and playstyles.</p>
      </div>
      <div class="feature-card">
        <h3>Extensive Arsenal</h3>
        <p>Choose from hundreds of weapons including rifles, SMGs, shotguns, sniper rifles, and melee weapons.</p>
      </div>
      <div class="feature-card">
        <h3>Competitive Ranking</h3>
        <p>Climb the leaderboards and prove your skills in our competitive ranking system with seasonal rewards.</p>
      </div>
      <div class="feature-card">
        <h3>Regular Updates</h3>
        <p>New maps, weapons, and events added regularly to keep the gameplay fresh and exciting.</p>
      </div>
      <div class="feature-card">
        <h3>Clan System</h3>
        <p>Form or join clans to compete in special clan tournaments and events.</p>
      </div>
      <div class="feature-card">
        <h3>Customization</h3>
        <p>Personalize your character with unique skins, outfits, and equipment.</p>
      </div>
    </div>
  </div>

  <!-- System Requirements Section -->
  <div class="glass-card section">
    <h2 class="text-2xl font-bold mb-4">System Requirements</h2>
    <p>CrossFire is designed to run on a wide range of systems, from older machines to high-end gaming PCs.</p>

    <div class="requirements-grid mt-6">
      <div class="requirement-card">
        <h3>Minimum Requirements</h3>
        <table>
          <tr><th>Component</th><th>Requirement</th></tr>
          <tr><td>OS</td><td>Windows 7/8/10 (64-bit)</td></tr>
          <tr><td>Processor</td><td>Intel Core 2 Duo E6600 / AMD Athlon 64 X2 5000+</td></tr>
          <tr><td>Memory</td><td>2 GB RAM</td></tr>
          <tr><td>Graphics</td><td>NVIDIA GeForce 8600 GT / ATI Radeon HD 2600 XT</td></tr>
          <tr><td>DirectX</td><td>Version 9.0c</td></tr>
          <tr><td>Storage</td><td>15 GB available space</td></tr>
          <tr><td>Network</td><td>Broadband Internet connection</td></tr>
        </table>
      </div>
      <div class="requirement-card">
        <h3>Recommended Requirements</h3>
        <table>
          <tr><th>Component</th><th>Requirement</th></tr>
          <tr><td>OS</td><td>Windows 10 (64-bit)</td></tr>
          <tr><td>Processor</td><td>Intel Core i5-3470 / AMD FX-8350</td></tr>
          <tr><td>Memory</td><td>4 GB RAM</td></tr>
          <tr><td>Graphics</td><td>NVIDIA GeForce GTX 660 / AMD Radeon HD 7870</td></tr>
          <tr><td>DirectX</td><td>Version 11</td></tr>
          <tr><td>Storage</td><td>20 GB available space (SSD recommended)</td></tr>
          <tr><td>Network</td><td>Broadband Internet connection (10 Mbps or faster)</td></tr>
        </table>
      </div>
    </div>
  </div>

  <!-- Screenshots Section -->
  <div class="glass-card section">
    <h2 class="text-2xl font-bold mb-4">Game Screenshots</h2>
    <div class="screenshots-grid">
      <div class="screenshot"><img src="img/screen1.jpg" alt="CrossFire Gameplay 1" /></div>
      <div class="screenshot"><img src="img/screen2.jpg" alt="CrossFire Gameplay 2" /></div>
      <div class="screenshot"><img src="img/screen3.jpg" alt="CrossFire Gameplay 3" /></div>
    </div>
  </div>

  <!-- Footer -->
  <footer class="glass-card text-center text-sm mt-10">
    <p>&copy; <?= date('Y') ?> VirusX. All rights reserved.</p>
    <p>CrossFire and all related logos are trademarks of their respective owners.</p>
  </footer>

</body>
</html>