<?php session_start(); if(!isset($_SESSION['admin'])) { header('Location: index.php'); exit; } ?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="dark"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Shifts - Enterprise HRMS</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.css" rel="stylesheet">
<link href="assets/css/admin.css" rel="stylesheet">
</head><body>
<?php include 'includes/header.php'; ?>
<div class="container-fluid px-4 py-4">
<div class="d-flex justify-content-between align-items-center mb-4">
<div><h4 class="fw-bold mb-0"><i class="bi bi-clock me-2"></i>Shift Management</h4></div>
<button class="btn btn-primary"><i class="bi bi-plus-circle me-1"></i> Add Shift</button>
</div>
<div class="card"><div class="card-body p-0">
<table class="table table-hover mb-0">
<thead><tr><th>Shift Name</th><th>Start Time</th><th>End Time</th><th>Grace Period</th><th>Late Threshold</th><th>Status</th><th>Actions</th></tr></thead>
<tbody>
<?php
$shifts = [['Morning Shift','09:00','18:00','15 min','30 min','Active'],['Evening Shift','14:00','23:00','15 min','30 min','Active'],['Night Shift','22:00','07:00','15 min','30 min','Inactive']];
foreach ($shifts as $s):
?>
<tr>
<td><strong><?= $s[0] ?></strong></td>
<td><?= $s[1] ?></td>
<td><?= $s[2] ?></td>
<td><?= $s[3] ?></td>
<td><?= $s[4] ?></td>
<td><span class="badge bg-<?= $s[5]==='Active'?'success':'secondary' ?>"><?= $s[5] ?></span></td>
<td><button class="btn btn-sm btn-outline-warning"><i class="bi bi-pencil"></i></button></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div></div>
</div>
<?php include 'includes/footer.php'; ?>
</body></html>
