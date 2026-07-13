<?php session_start(); if(!isset($_SESSION['emp_logged_in'])) header('Location: index.php'); ?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="dark"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Salary - Enterprise HRMS</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.css" rel="stylesheet">
<link href="assets/css/employee.css" rel="stylesheet">
</head><body>
<aside class="emp-sidebar"><?php include 'includes/sidebar.php'; ?></aside>
<main class="emp-main">
<nav class="emp-topbar"><button class="btn btn-dark d-lg-none" onclick="toggleSidebar()"><i class="bi bi-list"></i></button><div class="ms-auto text-success"><span class="live-dot me-1"></span>Online</div></nav>
<div class="container-fluid px-4 py-4">
<h4 class="fw-bold mb-4"><i class="bi bi-cash-coin me-2"></i>My Salary</h4>
<div class="row g-3">
<div class="col-lg-4">
<div class="card text-center">
<div class="card-body">
<div class="text-muted mb-1">Current Basic Salary</div>
<div class="display-5 fw-bold text-success mb-2">₹1,50,000</div>
<small class="text-muted">per month</small>
<hr class="border-secondary">
<div class="d-flex justify-content-between py-1"><span class="text-muted">Bank</span><span>SBI</span></div>
<div class="d-flex justify-content-between py-1"><span class="text-muted">Account</span><span>*****67890</span></div>
<div class="d-flex justify-content-between py-1"><span class="text-muted">IFSC</span><span>SBIN0001234</span></div>
</div></div>
</div>
<div class="col-lg-8">
<div class="card"><div class="card-header"><i class="bi bi-table me-2"></i>Salary History</div>
<div class="card-body p-0">
<table class="table table-hover mb-0">
<thead><tr><th>Month</th><th>Basic</th><th>HRA</th><th>DA</th><th>Deductions</th><th>Net Salary</th><th>Status</th></tr></thead>
<tbody>
<?php
$salaries = [['Jul 2026',75000,30000,15000,18000,102000,'Paid'],['Jun 2026',75000,30000,15000,18000,102000,'Paid'],['May 2026',75000,30000,15000,18000,102000,'Paid']];
foreach($salaries as $s):
?>
<tr><td><strong><?= $s[0] ?></strong></td><td>₹<?= number_format($s[1]) ?></td><td>₹<?= number_format($s[2]) ?></td><td>₹<?= number_format($s[3]) ?></td><td>₹<?= number_format($s[4]) ?></td><td><strong class="text-success">₹<?= number_format($s[5]) ?></strong></td><td><span class="badge bg-success"><?= $s[6] ?></span></td></tr>
<?php endforeach; ?>
</tbody></table>
</div></div>
</div>
</div>
</div>
</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/employee.js"></script>
<script>function toggleSidebar(){document.querySelector('.emp-sidebar').classList.toggle('show-mobile');}</script>
</body></html>
