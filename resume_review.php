<?php
// Very simple resume review stub - returns automated tips based on file name/size
$tip = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (isset($_FILES['resume']) && $_FILES['resume']['error'] === UPLOAD_ERR_OK) {
    $size = $_FILES['resume']['size'];
    $name = $_FILES['resume']['name'];
    $tips = [];

    if ($size < 5000) {
      $tips[] = 'Your resume seems very short — aim for 1 page and include projects.';
    }
    if (strpos(strtolower($name), 'final') !== false) {
      $tips[] = 'Avoid non-professional file names; use Firstname_Lastname_Resume.pdf';
    }
    if (empty($tips)) {
      $tips[] = 'Looks good on a quick scan. Consider adding bullet points with measurable impact.';
    }

    $tip = implode(PHP_EOL, $tips);
  } else {
    $tip = 'Please upload a resume (pdf/doc).';
  }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Resume Review - Job Portal</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <div class="container">
    <a href="index.php" class="btn">Home</a>
    <h2>Resume Review (Automated Tips)</h2>

    <?php if ($tip): ?>
      <div class="job-card">
        <pre><?php echo htmlspecialchars($tip); ?></pre>
      </div>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data">
      <div class="form-row">
        <input type="file" name="resume" accept=".pdf,.doc,.docx" required>
      </div>
      <button class="btn" type="submit">Upload & Review</button>
    </form>
  </div>
</body>
</html>
