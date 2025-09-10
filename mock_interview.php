<?php
$scheduled = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = trim($_POST['name'] ?? '');
  $email = trim($_POST['email'] ?? '');
  $slot = trim($_POST['slot'] ?? '');
  // In a real app we'd save this; here we just show confirmation
  $scheduled = true;
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Mock Interviews - Job Portal</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <div class="container">
    <a href="index.php" class="btn">Home</a>
    <h2>Mock Interviews</h2>

    <?php if ($scheduled): ?>
      <div class="job-card">
        <strong>Scheduled!</strong>
        <p>We'll email details to <?php echo htmlspecialchars($email ?? ''); ?></p>
      </div>
    <?php else: ?>
      <form method="post">
        <div class="form-row">
          <input type="text" name="name" placeholder="Your name" required>
        </div>
        <div class="form-row">
          <input type="email" name="email" placeholder="Email" required>
        </div>
        <div class="form-row">
          <select name="slot" required>
            <option value="">Choose a slot</option>
            <option>2025-09-15 10:00 IST</option>
            <option>2025-09-15 15:00 IST</option>
          </select>
        </div>
        <button class="btn" type="submit">Schedule Mock Interview</button>
      </form>
    <?php endif; ?>
  </div>
</body>
</html>
