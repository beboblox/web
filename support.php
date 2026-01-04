<?php
require_once('config.php'); // Your existing database config
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>CF -Support</title>

  <!-- Tailwind CSS CDN -->
  <script src="https://cdn.tailwindcss.com "></script>

   <link rel="icon" href="img/favicon.png" type="image/png">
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
      max-width: 800px;
      width: 90%;
      margin: 40px auto;
      padding: 30px;
      transition: all 0.3s ease-in-out;
    }

    .glass-card:hover {
      transform: translateY(-5px);
    }

    h2, h3 {
      color: #ff0000;
    }

    input[type="text"],
    input[type="email"],
    textarea {
      width: 100%;
      padding: 10px;
      margin: 10px 0;
      border: none;
      border-radius: 5px;
      font-size: 1em;
      background-color: #1a1a1a;
      color: white;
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

    .faq-item {
      border-bottom: 1px solid rgba(255, 0, 0, 0.2);
      padding: 1rem 0;
      cursor: pointer;
    }

    .faq-answer {
      display: none;
      padding-top: 10px;
      color: #ccc;
    }

    .faq-question:hover {
      color: #ff4d4d;
    }
  </style>
</head>
<body>

  <!-- Navigation Bar -->
  <div class="glass-card text-center">
    <h1 class="text-3xl font-bold mb-2">Support Center</h1>
    <p>Have questions or need help? We're here for you.</p>
    <a href="index.php" class="btn mr-4 inline-block bg-red-700 hover:bg-red-600 px-4 py-2 rounded mt-4">← Back to Home</a>
  </div>

  <!-- Submit Ticket Form -->
  <div class="glass-card">
    <h2 class="text-2xl font-bold mb-4">Submit a Ticket</h2>
    <p>If you have an issue or question, submit a support ticket below and we'll get back to you soon.</p>

    <form action="support_handler.php" method="post" class="mt-6">
      <label for="username">Account Name:</label>
      <input type="text" id="username" name="username" placeholder="Enter your CrossFire account" required />

      <label for="email">Email Address:</label>
      <input type="email" id="email" name="email" placeholder="Enter your email address" required />

      <label for="subject">Subject:</label>
      <input type="text" id="subject" name="subject" placeholder="Brief summary of your issue" required />

      <label for="message">Message:</label>
      <textarea id="message" name="message" rows="5" placeholder="Describe your issue..."></textarea>

      <button type="submit" class="btn-submit mt-4">Send Ticket</button>
    </form>
  </div>

  <!-- Frequently Asked Questions -->
  <div class="glass-card">
    <h2 class="text-2xl font-bold mb-4">Frequently Asked Questions</h2>

    <div class="faq mt-4 space-y-4">
      <div class="faq-item">
        <div class="faq-question font-semibold text-lg" onclick="toggleAnswer(this)">How do I reset my password?</div>
        <div class="faq-answer">You can reset your password through the "Forgot Password" link on the login page. If you need further help, contact us via the form above.</div>
      </div>

      <div class="faq-item">
        <div class="faq-question font-semibold text-lg" onclick="toggleAnswer(this)">Where is my item after recharge?</div>
        <div class="faq-answer">Items are usually delivered within 1-2 minutes. If not received, check your in-game mailbox or contact our support team.</div>
      </div>

      <div class="faq-item">
        <div class="faq-question font-semibold text-lg" onclick="toggleAnswer(this)">Is there an API for GM tools?</div>
        <div class="faq-answer">Yes, internal APIs exist for authorized users. Please reach out if you're building tools or automation scripts.</div>
      </div>

      <div class="faq-item">
        <div class="faq-question font-semibold text-lg" onclick="toggleAnswer(this)">What should I do if I get hacked?</div>
        <div class="faq-answer">Contact support immediately with your account details and any suspicious activity logs.</div>
      </div>
    </div>
  </div>

  <!-- Live Chat & Discord Integration -->
  <div class="glass-card">
    <h2 class="text-2xl font-bold mb-4">Community & Support</h2>

    <!-- Live Chat Section -->
    <div class="mb-6">
      <h3 class="text-xl font-bold mb-2">Live Chat</h3>
      <p class="mb-4">Chat with our support team or other players in real-time.</p>

      <!-- Placeholder for live chat -->
      <div class="chat-box p-4 bg-black/30 rounded-lg border border-red-500/30">
        <p class="italic text-gray-400">Live chat coming soon...</p>
      </div>
    </div>

    <!-- Discord Server Invite Button -->
    <div>
      <h3 class="text-xl font-bold mb-2">Join Our Discord</h3>
      <p class="mb-4">Connect with the community, get updates, and join events.</p>

      <!-- Replace with your own invite link -->
      <a href="https://discord.gg/YOUR_INVITE_LINK " target="_blank" class="btn-submit flex items-center justify-center space-x-2">
        <img src="img/discord.png" alt="Discord Logo" class="w-6 h-6" />
        <span>Join Our Discord</span>
      </a>

      <!-- Optional: Embedded Discord Widget -->
      <div class="mt-6">
        <iframe src="https://discord.com/widget?id=YOUR_SERVER_ID&theme=dark "
                width="100%" height="500"
                allowtransparency="true" frameborder="0" style="border-radius: 8px; border: 1px solid rgba(255,0,0,0.3);">
        </iframe>
      </div>
    </div>
  </div>

  <!-- Footer -->
  <footer class="glass-card text-center text-sm mt-10">
    <p>&copy; <?= date('Y') ?> VirusX. All rights reserved.</p>
    <p>CrossFire and all related logos are trademarks of their respective owners.</p>
  </footer>

  <!-- JavaScript for FAQ Toggle -->
  <script>
    function toggleAnswer(element) {
      const answer = element.nextElementSibling;
      answer.style.display = answer.style.display === 'block' ? 'none' : 'block';
    }
  </script>

</body>
</html>