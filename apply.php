<?php
require_once __DIR__ . '/api/config.php';

$job_id = isset($_GET['job_id']) ? intval($_GET['job_id']) : 0;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $job_id = intval($_POST['job_id']);
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $cover = trim($_POST['cover_letter'] ?? '');
    $resume_path = null;

    if (isset($_FILES['resume']) && $_FILES['resume']['error'] === UPLOAD_ERR_OK) {
        $uploaddir = __DIR__ . '/uploads/';
        if (!is_dir($uploaddir)) mkdir($uploaddir, 0755, true);
        $fname = time() . '_' . basename($_FILES['resume']['name']);
        $target = $uploaddir . $fname;
        if (move_uploaded_file($_FILES['resume']['tmp_name'], $target)) {
            $resume_path = 'uploads/' . $fname;
        }
    }

    $stmt = $pdo->prepare('INSERT INTO applications (job_id, user_name, user_email, resume_path, cover_letter) VALUES (?, ?, ?, ?, ?)');
    $stmt->execute([$job_id, $name, $email, $resume_path, $cover]);
    $success = true;
}

$stmt = $pdo->prepare('SELECT id, title FROM jobs WHERE id = ?');
$stmt->execute([$job_id]);
$job = $stmt->fetch();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Apply - Job Portal</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <div class="container">
    <a href="jobs.php" class="btn">Back to Jobs</a>

    <?php if (!empty($success)): ?>
      <h3>Application submitted — thank you!</h3>
      <p>We received your application.</p>
    <?php else: ?>
      <h3>Apply for: <?php echo htmlspecialchars($job['title'] ?? ''); ?></h3>
      <form method="post" enctype="multipart/form-data">
        <input type="hidden" name="job_id" value="<?php echo intval($job_id); ?>">
        <div class="form-row">
          <input type="text" name="name" placeholder="Full name" required>
        </div>
        <div class="form-row">
          <input type="email" name="email" placeholder="Email" required>
        </div>
        <div class="form-row">
          <input type="file" name="resume" accept=".pdf,.doc,.docx" required>
        </div>
        <div class="form-row">
          <textarea name="cover_letter" rows="5" placeholder="Cover letter (optional)"></textarea>
        </div>
        <button class="btn" type="submit">Submit Application</button>
      </form>
    <?php endif; ?>
  </div>
</body>
</html>
