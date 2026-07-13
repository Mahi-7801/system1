<?php session_start(); if(!isset($_SESSION['emp_logged_in'])) header('Location: index.php'); ?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="dark"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Leave - Enterprise HRMS</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.css" rel="stylesheet">
<link href="assets/css/employee.css" rel="stylesheet">
</head><body>
<aside class="emp-sidebar"><?php include 'includes/sidebar.php'; ?></aside>
<main class="emp-main">
<nav class="emp-topbar"><button class="btn btn-dark d-lg-none" onclick="toggleSidebar()"><i class="bi bi-list"></i></button><div class="ms-auto text-success"><span class="live-dot me-1"></span>Online</div></nav>
<div class="container-fluid px-4 py-4">
<h4 class="fw-bold mb-4"><i class="bi bi-file-earmark me-2"></i>Apply Leave</h4>
<div class="row g-3">
<div class="col-lg-5">
<div class="card"><div class="card-body">
<form id="leaveForm">
<div class="mb-3"><label class="form-label">Leave Type</label>
<select class="form-select" name="leave_type">
<option value="annual">Annual Leave</option>
<option value="sick">Sick Leave</option>
<option value="personal">Personal Leave</option>
<option value="other">Other</option>
</select></div>
<div class="row g-3 mb-3">
<div class="col-6"><label class="form-label">From Date</label><input type="date" name="start_date" class="form-control"></div>
<div class="col-6"><label class="form-label">To Date</label><input type="date" name="end_date" class="form-control"></div>
</div>
<div class="mb-3"><label class="form-label">Reason</label><textarea class="form-control" name="reason" rows="4"></textarea></div>
<button type="submit" class="btn btn-primary w-100"><i class="bi bi-send me-1"></i> Submit Request</button>
</form>
</div></div>
</div>
<div class="col-lg-7">
<div class="card"><div class="card-header">Leave Balance</div>
<div class="card-body">
<div class="row g-3">
<div class="col-4"><div class="text-center p-3 border border-secondary rounded-3"><div class="fs-2 fw-bold text-info">12</div><small class="text-muted">Annual</small></div></div>
<div class="col-4"><div class="text-center p-3 border border-secondary rounded-3"><div class="fs-2 fw-bold text-success">6</div><small class="text-muted">Sick</small></div></div>
<div class="col-4"><div class="text-center p-3 border border-secondary rounded-3"><div class="fs-2 fw-bold text-warning">4</div><small class="text-muted">Personal</small></div></div>
</div>
</div></div>
<div class="card mt-3"><div class="card-header">My Leave History</div><div class="card-body p-0">
<table class="table table-hover mb-0">
<thead><tr><th>Type</th><th>Dates</th><th>Status</th></tr></thead>
<tbody><tr><td>Annual</td><td>15 Jun - 17 Jun</td><td><span class="badge bg-success">Approved</span></td></tr>
<tr><td>Sick</td><td>05 May - 05 May</td><td><span class="badge bg-success">Approved</span></td></tr>
<tr><td>Personal</td><td>10 Apr - 11 Apr</td><td><span class="badge bg-warning">Pending</span></td></tr>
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
$('#leaveForm').on('submit', function(e){e.preventDefault();
showToast('✓ Leave request submitted!', 'success');
$(this)[0].reset(); });
</script>
</body></html>
