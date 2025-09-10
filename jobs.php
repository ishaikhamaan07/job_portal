<?php
require_once __DIR__ . '/api/config.php';
$q = isset($_GET['q']) ? trim($_GET['q']) : '';

if ($q) {
  $stmt = $pdo->prepare("SELECT * FROM jobs WHERE title LIKE ? OR company LIKE ? OR location LIKE ? ORDER BY posted_at DESC");
  $like = "%" . $q . "%";
  $stmt->execute([$like, $like, $like]);
} else {
  $stmt = $pdo->query("SELECT * FROM jobs ORDER BY posted_at DESC");
}
$jobs = $stmt->fetchAll();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Jobs - Job Portal</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <div class="container">
    <div class="header">
      <h2>Available Jobs</h2>
      <div class="nav">
        <a href="index.php" class="btn">Home</a>
      </div>
    </div>

    <form method="get" action="jobs.php" style="margin:12px 0; display:flex; gap:8px;">
      <input id="q" name="q" type="text" placeholder="Search jobs by title, company, or location" value="<?php echo htmlspecialchars($q); ?>" style="padding:8px;flex:1;">
      <button class="btn" type="submit">Search</button>
    </form>

    <?php if (empty($jobs)): ?>
      <p>No jobs found.</p>
    <?php else: ?>
      <?php foreach ($jobs as $job): ?>
        <div class="job-card">
          <h3><?php echo htmlspecialchars($job['title']); ?></h3>
          <div><strong><?php echo htmlspecialchars($job['company']); ?></strong> — <?php echo htmlspecialchars($job['location']); ?></div>
          <p><?php echo nl2br(htmlspecialchars(substr($job['description'], 0, 250))); ?>...</p>
          <div style="margin-top:8px">
            <a href="job_view.php?id=<?php echo urlencode($job['id']); ?>" class="btn">View</a>
            <button class="btn" style="background:#10b981" onclick="applyToJob(<?php echo htmlspecialchars(json_encode($job['id'])); ?>)">Apply</button>
          </div>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>

  </div>

  <script src="assets/js/main.js"></script>
</body>
</html>
