<?php
// Simple landing page
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Job Portal</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <div class="container">
    <div class="header">
      <h1>Campus Job Portal</h1>
      <div class="nav">
        <a href="/jobs.php">Jobs</a>
        <a href="/placement_materials.php">Placement Materials</a>
        <a href="/resume_review.php">Resume Review</a>
        <a href="/interview_prep.php">Interview Prep</a>
        <a href="/mock_interview.php">Mock Interviews</a>
      </div>
    </div>

    <p>Welcome! This portal helps freshers and students find jobs, prepare for interviews, and improve their resumes.</p>

    <div style="margin-top:20px">
      <input id="q" type="text" placeholder="Search jobs by title, company, or location" style="padding:8px;width:70%">
      <button class="btn" onclick="searchJobs()">Search</button>
    </div>

    <script src="assets/js/main.js"></script>
  </div>
</body>
</html>
