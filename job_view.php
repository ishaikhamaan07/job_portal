<?php
require_once __DIR__ . '/api/config.php';
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$stmt = $pdo->prepare('SELECT * FROM jobs WHERE id = ?');
$stmt->execute([$id]);
$job = $stmt->fetch();
if (!$job) {
  echo 'Job not found';
  exit;
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title><?php echo htmlspecialchars($job['title']); ?></title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <div class="container">
    <a href="jobs.php" class="btn">Back to Jobs</a>

    <h2><?php echo htmlspecialchars($job['title']); ?></h2>
    <div><strong><?php echo htmlspecialchars($job['company']); ?></strong> — <?php echo htmlspecialchars($job['location']); ?></div>

    <h4>Description</h4>
    <p><?php echo nl2br(htmlspecialchars($job['description'])); ?></p>

    <h4>Requirements</h4>
    <p><?php echo nl2br(htmlspecialchars($job['requirements'])); ?></p>

    <div style="margin-top:12px">
      <a href="apply.php?job_id=<?php echo urlencode($job['id']); ?>" class="btn">Apply for this job</a>
    </div>
  </div>
</body>
</html>
