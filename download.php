<?php
require_once('config.php'); // Your existing database config
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Download CF</title>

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

    .glass-card:hover {
      transform: translateY(-5px);
    }

    h1,
    h2,
    h3 {
      color: #ff0000;
    }

    .nav-buttons {
      display: flex;
      justify-content: space-between;
      margin-bottom: 20px;
    }

    .btn {
      background-color: #333;
      color: white;
      padding: 10px 15px;
      border-radius: 4px;
      text-decoration: none;
      font-weight: bold;
      transition: background-color 0.3s;
    }

    .btn:hover {
      background-color: #e31b23;
    }

    .btn-primary {
      background-color: #c21010;
      color: white;
      border: none;
      padding: 12px 20px;
      cursor: pointer;
      font-weight: bold;
      font-size: 1em;
      transition: background-color 0.3s;
    }

    .btn-primary:hover {
      background-color: #ff2525;
    }

    .download-options {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 20px;
      margin-top: 20px;
    }

    .download-card {
      background-color: rgba(30, 30, 30, 0.8);
      border: 1px solid rgba(255, 0, 0, 0.2);
      border-radius: 10px;
      padding: 20px;
      text-align: center;
      transition: transform 0.3s ease;
    }

    .download-card:hover {
      transform: scale(1.02);
      box-shadow: 0 8px 16px rgba(255, 0, 0, 0.3);
    }

    .step {
      display: flex;
      align-items: center;
      margin-bottom: 15px;
    }

    .step-number {
      background-color: #c21010;
      color: white;
      width: 30px;
      height: 30px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-right: 15px;
    }

    .req-table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 10px;
    }

    .req-table th {
      background-color: #c21010;
      color: white;
      padding: 12px;
      text-align: left;
    }

    .req-table td {
      padding: 12px;
      border-bottom: 1px solid #333;
    }

    .req-table tr:nth-child(even) td {
      background-color: rgba(51, 51, 51, 0.2);
    }
  </style>
</head>
<body>

  <!-- Navigation Bar -->
  <div class="glass-card text-center">
    <h1 class="text-3xl font-bold mb-2">Download CrossFire</h1>
    <p>The ultimate tactical first-person shooter experience</p>
    <a href="index.php" class="btn mt-2 inline-block">← Back to Home</a>
  </div>

  <!-- Download Options Section -->
  <div class="glass-card">
    <h2 class="text-2xl font-bold mb-4">PC Download Options</h2>
    <p>Select the appropriate version for your Windows system.</p>

    <div class="download-options mt-6">
      <div class="download-card">
        <i class="fas fa-windows text-4xl text-red-500 mb-2"></i>
        <h3 class="text-xl mb-2">Full Game Client</h3>
        <p class="mb-2"><strong>File Size:</strong> 12.5 GB</p>
        <p>Complete installation package for Windows 7/8/10/11</p>
        <p>Includes all game files for offline installation</p>
        <a href="#" class="btn-primary mt-4 block">Download Now</a>
      </div>
      <div class="download-card">
        <i class="fas fa-cloud-download-alt text-4xl text-red-500 mb-2"></i>
        <h3 class="text-xl mb-2">Web Installer</h3>
        <p class="mb-2"><strong>File Size:</strong> 2.8 MB</p>
        <p>Small installer that downloads the latest version</p>
        <p>Recommended for slower internet connections</p>
        <a href="#" class="btn-primary mt-4 block">Download Now</a>
      </div>
    </div>
  </div>

  <!-- Installation Steps -->
  <div class="glass-card">
    <h2 class="text-2xl font-bold mb-4">Installation Guide</h2>
    <div class="download-steps">
      <div class="step">
        <div class="step-number">1</div>
        <div>
          <h3 class="text-lg">Download the Client</h3>
          <p>Choose and download either the full client or web installer from the options above.</p>
        </div>
      </div>
      <div class="step">
        <div class="step-number">2</div>
        <div>
          <h3 class="text-lg">Run the Installer</h3>
          <p>Locate the downloaded file and run the installer as administrator.</p>
        </div>
      </div>
      <div class="step">
        <div class="step-number">3</div>
        <div>
          <h3 class="text-lg">Follow Installation Wizard</h3>
          <p>Select your installation directory and follow the on-screen instructions.</p>
          <p class="italic text-sm mt-1">Note: The web installer will require an active internet connection to download game files.</p>
        </div>
      </div>
      <div class="step">
        <div class="step-number">4</div>
        <div>
          <h3 class="text-lg">Launch the Game</h3>
          <p>Once installed, launch CrossFire from your desktop shortcut or start menu.</p>
        </div>
      </div>
      <div class="step">
        <div class="step-number">5</div>
        <div>
          <h3 class="text-lg">Create Your Account</h3>
          <p>Register for a free account or log in to start playing!</p>
        </div>
      </div>
    </div>
  </div>

  <!-- System Requirements -->
  <div class="glass-card">
    <h2 class="text-2xl font-bold mb-4">System Requirements</h2>
    <p>Ensure your system meets these requirements for optimal performance:</p>

    <div class="requirements mt-6">
      <div class="mb-6">
        <h3>Minimum Requirements</h3>
        <table class="req-table">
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

      <div>
        <h3>Recommended Requirements</h3>
        <table class="req-table">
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

  <!-- Support Section -->
  <div class="glass-card">
    <h2 class="text-2xl font-bold mb-4">Need Help?</h2>
    <p>If you encounter any issues during download or installation, please visit our <a href="support.php" class="text-red-400 underline">Support Page</a> or contact our customer service team.</p>
    <p class="mt-2">For troubleshooting common installation issues, check out our <a href="faq.php" class="text-red-400 underline">FAQ section</a>.</p>
  </div>

  <!-- Footer -->
  <footer class="glass-card text-center text-sm mt-10">
    <p>&copy; <?= date('Y') ?> VirusX. All rights reserved.</p>
    <p>CrossFire and all related logos are trademarks of their respective owners.</p>
  </footer>

  <!-- Font Awesome Icons -->
  <script src="https://kit.fontawesome.com/a0c29b9d43.js " crossorigin="anonymous"></script>

</body>
</html>