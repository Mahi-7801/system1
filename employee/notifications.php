<?php session_start(); if(!isset($_SESSION['emp_logged_in'])) header('Location: index.php'); ?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="dark"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Notifications - Enterprise HRMS</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.css" rel="stylesheet">
<link href="assets/css/employee.css" rel="stylesheet">
</head><body>
<aside class="emp-sidebar"><?php include 'includes/sidebar.php'; ?></aside>
<main class="emp-main">
<nav class="emp-topbar"><button class="btn btn-dark d-lg-none" onclick="toggleSidebar()"><i class="bi bi-list"></i></button>
<div class="ms-auto d-flex align-items-center gap-2">
<button class="btn btn-sm btn-outline-info" onclick="markAllRead()"><i class="bi bi-check-all me-1"></i>Mark All Read</button>
</div></nav>
<div class="container-fluid px-4 py-4">
<h4 class="fw-bold mb-4"><i class="bi bi-bell me-2"></i>Notifications</h4>
<div class="list-group">
<?php
$notifs = [
    ['Leave Approved','Your annual leave has been approved.','success','2h ago',false],
    ['Work Report Reviewed','Your work report for Jul 10 has been approved.','info','1d ago',false],
    ['Salary Credited','Your salary for June has been credited.','success','5d ago',true],
    ['Holiday Reminder','Upcoming holiday: Independence Day on Aug 15.','warning','1w ago',true],
];
foreach($notifs as $n):
?>
<div class="list-group-item bg-transparent border-secondary d-flex justify-content-between align-items-start <?= $n[4]?'':'border-start border-start-3 border-start-primary' ?>">
<div><div class="fw-bold <?= $n[4]?'':'text-white' ?>"><?= $n[0] ?></div>
<small class="text-muted"><?= $n[1] ?></small></div>
<small class="text-muted"><?= $n[3] ?></small>
</div>
<?php endforeach; ?>
</div>
</div>
</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/employee.js"></script>
<script>
function toggleSidebar(){document.querySelector('.emp-sidebar').classList.toggle('show-mobile');}
function markAllRead(){showToast('✓ All notifications marked as read','success');}
</script>
</body></html>
