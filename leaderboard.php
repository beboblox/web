<?php
require_once('config.php');

// Set default mode if not specified
$mode = isset($_GET['mode']) ? (int)$_GET['mode'] : 1;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$recordsPerPage = 20;
$offset = ($page - 1) * $recordsPerPage;

// Get mode names from CF_RANK_MODE table
$modeQuery = "SELECT RANK_MODE, GAME_MODE, MAP FROM CF_RANK_MODE";
$modeResult = sqlsrv_query($conn, $modeQuery);
$modes = array();
while ($row = sqlsrv_fetch_array($modeResult, SQLSRV_FETCH_ASSOC)) {
    $modes[$row['RANK_MODE']] = $row;
}

// Get medal information for display
$medalQuery = "SELECT MEDAL, MIN_SCORE, MAX_SCORE, GRADE FROM CF_RANK_MEDAL ORDER BY GRADE DESC";
$medalResult = sqlsrv_query($conn, $medalQuery);
$medals = array();
while ($row = sqlsrv_fetch_array($medalResult, SQLSRV_FETCH_ASSOC)) {
    $medals[$row['GRADE']] = $row;
}

// Main leaderboard query
$query = "
    SELECT 
        r.USN, 
        r.RANK_SCORE, 
        r.WIN, 
        r.LOSE, 
        r.[KILL] AS KILLS, 
        r.DEATH,
        r.HEADSHOT,
        r.AVG_DAMAGE,
        r.CUR_MEDAL,
        ws.CUR_WIN_CNT AS WIN_STREAK,
        ws.SEASON_BEST_WIN AS BEST_STREAK,
        u.ENC_CALLNAME AS USERNAME
    FROM 
        CF_RANK_USER_CUR_MODE_SCORE r
    LEFT JOIN 
        CF_RANK_USER_CUR_WIN_STREAK ws ON r.USN = ws.USN
    LEFT JOIN 
        (SELECT DISTINCT USN, ENC_CALLNAME FROM CF_RANK_RECENT_PLAY_LOG) u ON r.USN = u.USN
    WHERE 
        r.RANK_MODE_INDEX = ?
    ORDER BY 
        r.RANK_SCORE DESC
    OFFSET " . $offset . " ROWS FETCH NEXT " . $recordsPerPage . " ROWS ONLY
";

$params = array($mode);
$result = sqlsrv_query($conn, $query, $params);

if ($result === false) {
    die(print_r(sqlsrv_errors(), true));
}

// Get total records for pagination
$countQuery = "SELECT COUNT(*) AS total FROM CF_RANK_USER_CUR_MODE_SCORE WHERE RANK_MODE_INDEX = ?";
$countResult = sqlsrv_query($conn, $countQuery, array($mode));
$totalRow = sqlsrv_fetch_array($countResult, SQLSRV_FETCH_ASSOC);
$totalRecords = $totalRow['total'];
$totalPages = ceil($totalRecords / $recordsPerPage);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>CF -Leaderboard</title>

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

    h1, h2, h3 {
      color: #ff0000;
    }

    .header-buttons {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 20px;
    }

    .home-btn {
      background-color: #333;
      color: white;
      padding: 10px 15px;
      border-radius: 4px;
      text-decoration: none;
      font-weight: bold;
      transition: background-color 0.3s;
    }

    .home-btn:hover {
      background-color: #ff5722;
    }

    .mode-selector {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 10px;
      margin-bottom: 20px;
    }

    .mode-btn {
      background-color: #333;
      color: white;
      padding: 10px 15px;
      border-radius: 4px;
      cursor: pointer;
      transition: background-color 0.3s;
      font-size: 0.9rem;
    }

    .mode-btn:hover {
      background-color: #e31b23;
    }

    .mode-btn.active {
      background-color: #e31b23;
      font-weight: bold;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 20px;
    }

    th {
      background-color: #c21010;
      color: white;
      padding: 12px;
      text-align: left;
    }

    td {
      padding: 12px;
      border-bottom: 1px solid rgba(255, 0, 0, 0.2);
    }

    tr:nth-child(even) td {
      background-color: rgba(255, 0, 0, 0.05);
    }

    tr:hover td {
      background-color: rgba(255, 0, 0, 0.1);
    }

    .rank {
      font-weight: bold;
      color: #ff9800;
    }

    .username {
      font-weight: bold;
    }

    .stats {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 15px;
      margin-top: 20px;
    }

    .stat-box {
      background-color: rgba(30, 30, 30, 0.8);
      border: 1px solid rgba(255, 0, 0, 0.2);
      border-radius: 8px;
      padding: 15px;
      transition: transform 0.3s ease;
    }

    .stat-box:hover {
      transform: scale(1.02);
    }

    .stat-title {
      color: #ff0000;
      font-weight: bold;
      margin-bottom: 8px;
    }

    .pagination {
      display: flex;
      justify-content: center;
      margin-top: 20px;
      flex-wrap: wrap;
    }

    .pagination a {
      color: white;
      padding: 8px 16px;
      text-decoration: none;
      background-color: rgba(51, 51, 51, 0.7);
      margin: 0 4px;
      border-radius: 4px;
      transition: background-color 0.3s;
    }

    .pagination a:hover:not(.active) {
      background-color: rgba(85, 85, 85, 0.7);
    }

    .pagination a.active {
      background-color: #e31b23;
      font-weight: bold;
    }
  </style>
</head>
<body>

  <!-- Navigation Bar -->
  <div class="glass-card text-center">
    <h1 class="text-3xl font-bold mb-2">Leaderboard</h1>
    <p>Top players in CrossFire ranked by score.</p>
    <a href="index.php" class="home-btn mt-2 inline-block">← Back to Home</a>
  </div>

  <!-- Mode Selector -->
  <div class="glass-card">
    <div class="mode-selector">
      <?php foreach ($modes as $modeId => $modeInfo): ?>
        <button class="mode-btn <?= $mode == $modeId ? 'active' : '' ?>"
                onclick="window.location.href='?mode=<?= $modeId ?>'">
          Mode <?= $modeId ?> | Map <?= $modeInfo['MAP'] ?>
        </button>
      <?php endforeach; ?>
    </div>
  </div>

  <!-- Stats Summary -->
  <div class="glass-card">
    <div class="stats">
      <div class="stat-box">
        <h3 class="stat-title">Total Players</h3>
        <p><?= number_format($totalRecords) ?></p>
      </div>
      <div class="stat-box">
        <h3 class="stat-title">Current Season</h3>
        <p>Season 10</p>
      </div>
      <div class="stat-box">
        <h3 class="stat-title">Last Updated</h3>
        <p><?= date('Y-m-d H:i:s') ?></p>
      </div>
    </div>
  </div>

  <!-- Leaderboard Table -->
  <div class="glass-card">
    <h2 class="text-xl font-bold mb-4">Rankings</h2>
    <div class="overflow-x-auto">
      <table class="min-w-full">
        <thead>
          <tr>
            <th>Rank</th>
            <th>Player</th>
            <th>Score</th>
            <th>Medal</th>
            <th>W/L</th>
            <th>K/D</th>
            <th>HS%</th>
            <th>Avg Dmg</th>
            <th>Streak</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $rank = $offset + 1;
          while ($row = sqlsrv_fetch_array($result, SQLSRV_FETCH_ASSOC)):
            $kdRatio = $row['DEATH'] > 0 ? round($row['KILLS'] / $row['DEATH'], 2) : $row['KILLS'];
            $winLossRatio = $row['LOSE'] > 0 ? round($row['WIN'] / $row['LOSE'], 2) : $row['WIN'];
            $headshotPercentage = ($row['KILLS'] > 0) ? round(($row['HEADSHOT'] / $row['KILLS']) * 100, 1) : 0;

            // Find the medal for this player's score
            $playerMedal = null;
            foreach ($medals as $medal) {
              if ($row['RANK_SCORE'] >= $medal['MIN_SCORE'] && $row['RANK_SCORE'] <= $medal['MAX_SCORE']) {
                $playerMedal = $medal;
                break;
              }
            }
          ?>
          <tr>
            <td class="rank">#<?= $rank ?></td>
            <td class="username"><?= htmlspecialchars($row['USERNAME'] ?? 'Unknown') ?></td>
            <td><?= number_format($row['RANK_SCORE']) ?></td>
            <td>
              <?php if ($playerMedal): ?>
                Medal <?= $playerMedal['GRADE'] ?>
              <?php else: ?>
                -
              <?php endif; ?>
            </td>
            <td><?= $row['WIN'] ?>/<?= $row['LOSE'] ?> (<?= number_format($winLossRatio, 2) ?>)</td>
            <td><?= $row['KILLS'] ?>/<?= $row['DEATH'] ?> (<?= number_format($kdRatio, 2) ?>)</td>
            <td><?= number_format($headshotPercentage, 1) ?>%</td>
            <td><?= number_format($row['AVG_DAMAGE']) ?></td>
            <td><?= $row['WIN_STREAK'] ?> (Best: <?= $row['BEST_STREAK'] ?>)</td>
          </tr>
          <?php
          $rank++;
          endwhile;
          ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Pagination -->
  <div class="glass-card">
    <div class="pagination">
      <?php if ($page > 1): ?>
        <a href="?mode=<?= $mode ?>&page=1">First</a>
        <a href="?mode=<?= $mode ?>&page=<?= $page - 1 ?>">Previous</a>
      <?php endif; ?>

      <?php
      $startPage = max(1, $page - 2);
      $endPage = min($totalPages, $page + 2);
      for ($i = $startPage; $i <= $endPage; $i++):
      ?>
        <a href="?mode=<?= $mode ?>&page=<?= $i ?>" <?= $i == $page ? 'class="active"' : '' ?>>
          <?= $i ?>
        </a>
      <?php endfor; ?>

      <?php if ($page < $totalPages): ?>
        <a href="?mode=<?= $mode ?>&page=<?= $page + 1 ?>">Next</a>
        <a href="?mode=<?= $mode ?>&page=<?= $totalPages ?>">Last</a>
      <?php endif; ?>
    </div>
  </div>

  <!-- Footer -->
  <footer class="glass-card text-center text-sm mt-10">
    <p>&copy; <?= date('Y') ?> VirusX. All rights reserved.</p>
    <p>CrossFire and all related logos are trademarks of their respective owners.</p>
  </footer>
</body>
</html>

<?php
// Free statement resources
sqlsrv_free_stmt($result);
sqlsrv_free_stmt($modeResult);
sqlsrv_free_stmt($medalResult);
sqlsrv_free_stmt($countResult);

// Close connection
sqlsrv_close($conn);
?>