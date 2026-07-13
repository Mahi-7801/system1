<?php session_start(); if(!isset($_SESSION['emp_logged_in'])) header('Location: index.php'); ?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="dark"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Attendance - Enterprise HRMS</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.css" rel="stylesheet">
<link href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css" rel="stylesheet">
<link href="assets/css/employee.css" rel="stylesheet">
</head><body>
<aside class="emp-sidebar"><?php include 'includes/sidebar.php'; ?></aside>
<main class="emp-main">
<nav class="emp-topbar"><button class="btn btn-dark d-lg-none" onclick="toggleSidebar()"><i class="bi bi-list"></i></button><div class="ms-auto text-success"><span class="live-dot me-1"></span>Online</div></nav>
<div class="container-fluid px-4 py-4">
<h4 class="fw-bold mb-4"><i class="bi bi-calendar-check me-2"></i>My Attendance</h4>
<div class="card mb-4">
<div class="card-body">
<div class="row g-3">
<div class="col-md-4"><label class="form-label">Month</label><input type="month" class="form-control" value="<?= date('Y-m') ?>"></div>
<div class="col-md-4 d-flex align-items-end"><button class="btn btn-primary"><i class="bi bi-search me-1"></i>Filter</button></div>
</div>
</div></div>
<div class="card"><div class="card-body p-0">
<table class="table table-hover datatable mb-0">
<thead><tr><th>Date</th><th>Day</th><th>Check-in</th><th>Check-out</th><th>Hours</th><th>Status</th><th>Verified</th></tr></thead>
<tbody>
<?php
$att = [['2026-07-13','Monday','11:48 AM','-','-','Late','Yes'],['2026-07-10','Friday','09:29 AM','06:15 PM','8h 46m','Late','Yes'],['2026-07-09','Thursday','09:15 AM','06:30 PM','9h 15m','Present','Yes']];
foreach ($att as $a):
$day = date('l', strtotime($a[0]));
?>
<tr>
<td><?= date('d M Y', strtotime($a[0])) ?></td>
<td><?= $day ?></td>
<td><?= $a[2] ?></td>
<td><?= $a[3] ?></td>
<td><?= $a[4] ?></td>
<td><span class="badge bg-<?= $a[5]==='Present'?'success':'warning' ?>"><?= $a[5] ?></span></td>
<td><?= $a[6]==='Yes'?'<i class="bi bi-shield-check text-success"></i>':'<i class="bi bi-shield text-muted"></i>' ?></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div></div>
</div>
</main>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
<script src="assets/js/employee.js"></script>
<script>function toggleSidebar(){document.querySelector('.emp-sidebar').classList.toggle('show-mobile');}</script>
</body></html>
