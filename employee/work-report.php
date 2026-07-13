<?php session_start(); if(!isset($_SESSION['emp_logged_in'])) header('Location: index.php'); ?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="dark"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Work Report - Enterprise HRMS</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.css" rel="stylesheet">
<link href="assets/css/employee.css" rel="stylesheet">
</head><body>
<aside class="emp-sidebar"><?php include 'includes/sidebar.php'; ?></aside>
<main class="emp-main">
<nav class="emp-topbar"><button class="btn btn-dark d-lg-none" onclick="toggleSidebar()"><i class="bi bi-list"></i></button><div class="ms-auto text-success"><span class="live-dot me-1"></span>Online</div></nav>
<div class="container-fluid px-4 py-4">
<h4 class="fw-bold mb-4"><i class="bi bi-file-text me-2"></i>Daily Work Report</h4>
<div class="row g-3">
<div class="col-lg-5">
<div class="card">
<div class="card-body"><form id="workReportForm">
<div class="mb-3"><label class="form-label">Date</label><input type="date" class="form-control" name="report_date" value="<?= date('Y-m-d') ?>"></div>
<div class="mb-3"><label class="form-label">Project</label>
<select class="form-select" name="project_id">
<option value="">General Work</option>
<option>Project Alpha</option><option>Project Beta</option><option>Website Redesign</option>
</select></div>
<div class="mb-3"><label class="form-label">Task Description</label>
<textarea class="form-control" name="task_description" rows="5" placeholder="Describe what you worked on today..."></textarea></div>
<div class="mb-3"><label class="form-label">Hours Worked</label>
<input type="number" class="form-control" name="hours_worked" step="0.5" max="24" value="8"></div>
<button type="submit" class="btn btn-primary w-100"><i class="bi bi-send me-1"></i> Submit Report</button>
</form></div></div>
</div>
<div class="col-lg-7">
<div class="card"><div class="card-header"><i class="bi bi-clock-history me-2"></i>Recent Reports</div>
<div class="card-body p-0">
<table class="table table-hover mb-0">
<thead><tr><th>Date</th><th>Project</th><th>Task</th><th>Hours</th><th>Status</th></tr></thead>
<tbody>
<tr><td>2026-07-13</td><td>General Work</td><td><small>Video editing and post-production...</small></td><td>8h</td><td><span class="badge bg-warning">Pending</span></td></tr>
<tr><td>2026-07-10</td><td>Project Alpha</td><td><small>Completed UI design review</small></td><td>7.5h</td><td><span class="badge bg-success">Approved</span></td></tr>
<tr><td>2026-07-09</td><td>Website Redesign</td><td><small>Frontend development</small></td><td>9h</td><td><span class="badge bg-success">Approved</span></td></tr>
</tbody></table>
</div></div>
</div>
</div>
</div>
</main>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/employee.js"></script>
<script>
function toggleSidebar(){document.querySelector('.emp-sidebar').classList.toggle('show-mobile');}
$('#workReportForm').on('submit', function(e){e.preventDefault();
showToast('✓ Work report submitted!', 'success'); $(this)[0].reset(); });
</script>
</body></html>
