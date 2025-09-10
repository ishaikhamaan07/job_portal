// Minimal JS for interactions
function applyToJob(id){
  window.location.href = '/apply.php?job_id=' + id;
}
function searchJobs(){
  const q = document.getElementById('q').value;
  window.location.href = '/jobs.php?q=' + encodeURIComponent(q);
}