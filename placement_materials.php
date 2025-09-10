<?php
require_once __DIR__ . '/api/config.php';
$stmt = $pdo->query('SELECT * FROM materials ORDER BY uploaded_at DESC');
$materials = $stmt->fetchAll();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Placement Materials - Job Portal</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <div class="container">
    <a href="index.php" class="btn">Home</a>
    <h2>Placement Materials</h2>

    <?php foreach ($materials as $m): ?>
      <div class="job-card">
        <h3>
          <?php echo htmlspecialchars($m['title']); ?>
          <small>(<?php echo htmlspecialchars($m['category']); ?>)</small>
        </h3>
        <p><?php echo nl2br(htmlspecialchars($m['description'])); ?></p>
        <?php if ($m['file_path']): ?>
          <a href="<?php echo htmlspecialchars($m['file_path']); ?>" class="btn">Download</a>
        <?php endif; ?>
      </div>
    <?php endforeach; ?>
  </div>
</body>
</html>
