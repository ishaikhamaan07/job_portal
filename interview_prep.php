<?php
$questions = [
  ['q' => 'What is the time complexity of binary search?', 'a' => 'O(log n)'],
  ['q' => 'Name one HTTP method used to update a resource.', 'a' => 'PUT']
];
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Interview Prep - Job Portal</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <div class="container">
    <a href="index.php" class="btn">Home</a>

    <h2>Interview Preparation</h2>
    <p>Resources: DSA patterns, System Design basics, Behavioral questions, Mock coding problems.</p>

    <h3>Quick quiz</h3>
    <?php foreach ($questions as $i => $qq): ?>
      <div class="job-card">
        <strong>Q<?php echo $i + 1; ?>. <?php echo htmlspecialchars($qq['q']); ?></strong>
        <div><em>Answer:</em> <?php echo htmlspecialchars($qq['a']); ?></div>
      </div>
    <?php endforeach; ?>
  </div>
</body>
</html>
