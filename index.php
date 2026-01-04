<?php
require_once('config.php');

if (isset($_GET['logout'])) {
    logout();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VirusX -CF</title>
    <link rel="icon" href="img/favicon.png" type="image/png">

    <style>
        :root {
            --cf-red: #e31b23;
            --cf-dark: #0a0a0a;
            --cf-gray: #1a1a1a;
            --cf-light: #e0e0e0;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: var(--cf-dark);
            margin: 0;
            padding: 0;
            color: var(--cf-light);
            background-image: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('img/cf_bg.jpg');
            background-size: cover;
            background-attachment: fixed;
        }

        header {
            background-color: rgba(10, 10, 10, 0.95);
            padding: 1rem;
            border-bottom: 2px solid var(--cf-red);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            width: 120px;
            transition: transform 0.3s ease-in-out;
        }

        .logo:hover {
            transform: scale(1.05);
        }

        nav a {
            color: var(--cf-light);
            text-decoration: none;
            margin: 0 1rem;
            padding: 0.5rem;
            transition: all 0.3s;
        }

        nav a:hover {
            color: var(--cf-red);
        }

        .btn {
            background: var(--cf-red);
            color: white;
            border: none;
            padding: 0.6rem 1.2rem;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
            transition: all 0.3s ease;
        }

        .btn:hover {
            background: #c00;
            transform: translateY(-2px);
        }

        .container {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 1rem;
        }

        .hero {
            text-align: center;
            padding: 3rem 0;
        }

        .hero h1 {
            font-size: 2.5rem;
            color: var(--cf-red);
            margin-bottom: 1rem;
            text-shadow: 0 0 10px rgba(227, 27, 35, 0.5);
            animation: glow 2s infinite alternate;
        }

        @keyframes glow {
            from {
                text-shadow: 0 0 5px #ff0000;
            }
            to {
                text-shadow: 0 0 20px #ff0000, 0 0 10px #ff0000;
            }
        }

        .user-info {
            background-color: rgba(26, 26, 26, 0.8);
            padding: 1rem;
            border-radius: 4px;
            margin-bottom: 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border: 1px solid var(--cf-gray);
        }

        .news-section {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 2rem;
            margin: 2rem 0;
        }

        .news-card {
            background-color: rgba(26, 26, 26, 0.8);
            border-radius: 8px;
            overflow: hidden;
            border: 1px solid var(--cf-gray);
            transition: all 0.3s ease;
        }

        .news-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.3);
        }

        .news-img {
            width: 100%;
            height: 180px;
            object-fit: cover;
        }

        .news-content {
            padding: 1.5rem;
        }

        .news-title {
            color: var(--cf-red);
            margin-bottom: 0.5rem;
        }

        .news-date {
            color: #888;
            font-size: 0.8rem;
            margin-bottom: 1rem;
        }

        .action-buttons {
            display: flex;
            justify-content: center;
            gap: 1rem;
            margin: 2rem 0;
        }

        footer {
            background-color: rgba(10, 10, 10, 0.9);
            padding: 1.5rem;
            text-align: center;
            border-top: 2px solid var(--cf-red);
            margin-top: 2rem;
        }

        /* Optional: Glow effect on hero title */
        .hero h1 {
            animation: glow 2s infinite alternate;
        }

        @keyframes glow {
            from {
                text-shadow: 0 0 5px #ff0000;
            }
            to {
                text-shadow: 0 0 20px #ff0000, 0 0 10px #ff0000;
            }
        }
    </style>

    <!-- Sound Effects -->
    <audio id="hover-sound" src="sounds/hover.mp3"></audio>
    <audio id="click-sound" src="sounds/click.mp3"></audio>
</head>
<body>

    <!-- Navigation -->
    <header>
        <img src="img/cf_logo_small.png" alt="CrossFire Logo" class="logo" />
        <nav>
            <a href="index.php">Home</a>
            <a href="game_info.php">Game Info</a>
            <a href="rules.php">Game Rules</a>
            <a href="leaderboard.php">Leaderboards</a>
            <a href="support.php">Support</a>
            <a href="admin/index.html">GM - Panel</a>
            <?php if (isLoggedIn()): ?>
                <a href="?logout=1">Logout</a>
            <?php else: ?>
                <a href="login.php">Login</a>
            <?php endif; ?>
        </nav>
    </header>

    <!-- User Info (if logged in) -->
    <div class="container">
        <?php if (isLoggedIn()): ?>
            <div class="user-info">
                <div>Welcome back, <strong><?= htmlspecialchars($_SESSION['username']) ?></strong></div>
                <div class="flex gap-4">
                    <a href="user-panel.php" class="btn">🔧 User Panel</a>
                    <a href="?logout=1" class="btn">🚪 Logout</a>
                </div>
            </div>
        <?php endif; ?>

        <!-- Hero Section -->
        <section class="hero">
            <h1>JOIN THE BATTLEFIELD</h1>
            <p>Experience the ultimate tactical FPS warfare with millions of players worldwide</p>

            <div class="action-buttons">
                <?php if (!isLoggedIn()): ?>
                    <a href="register.php" class="btn" onmouseover="playHover()" onclick="playClick()">Register Now</a>
                <?php endif; ?>
                <a href="download.php" class="btn" onmouseover="playHover()" onclick="playClick()">Download Game</a>
            </div>
        </section>

        <!-- Latest News Section -->
        <h2>LATEST NEWS</h2>
        <div class="news-section">
            <div class="news-card">
                <img src="img/news1.jpg" alt="News 1" class="news-img">
                <div class="news-content">
                    <h3 class="news-title">NEW MAP: BLACK WIDOW</h3>
                    <div class="news-date">May 15, 2025</div>
                    <p>Experience intense close-quarters combat in the new urban warfare map now available!</p>
                </div>
            </div>

            <div class="news-card">
                <img src="img/news2.jpg" alt="News 2" class="news-img">
                <div class="news-content">
                    <h3 class="news-title">SEASON 8 UPDATE</h3>
                    <div class="news-date">May 5, 2025</div>
                    <p>New weapons, skins, and ranking system introduced in our biggest update yet!</p>
                </div>
            </div>

            <div class="news-card">
                <img src="img/news3.jpg" alt="News 3" class="news-img">
                <div class="news-content">
                    <h3 class="news-title">WORLD CHAMPIONSHIP 2025</h3>
                    <div class="news-date">April 28, 2025</div>
                    <p>Qualifiers begin next month with $500,000 prize pool. Register your team now!</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        <p>&copy; <?= date('Y') ?> VirusX. All rights reserved.</p>
    </footer>

    <!-- JavaScript for Sound FX -->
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

        // Add hover/click effects to all buttons and links
        const navLinks = document.querySelectorAll('nav a');
        const btnLinks = document.querySelectorAll('.btn');

        navLinks.forEach(link => {
            link.addEventListener('mouseover', playHover);
        });

        btnLinks.forEach(link => {
            link.addEventListener('mouseover', playHover);
            link.addEventListener('click', playClick);
        });
    </script>

</body>
</html>