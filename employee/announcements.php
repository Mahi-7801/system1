<?php session_start(); if(!isset($_SESSION['emp_logged_in'])) header('Location: index.php'); ?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="dark"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Announcements - Enterprise HRMS</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.css" rel="stylesheet">
<link href="assets/css/employee.css" rel="stylesheet">
</head><body>
<aside class="emp-sidebar"><?php include 'includes/sidebar.php'; ?></aside>
<main class="emp-main">
<nav class="emp-topbar"><button class="btn btn-dark d-lg-none" onclick="toggleSidebar()"><i class="bi bi-list"></i></button><div class="ms-auto text-success"><span class="live-dot me-1"></span>Online</div></nav>
<div class="container-fluid px-4 py-4">
<h4 class="fw-bold mb-4"><i class="bi bi-megaphone me-2"></i>Announcements</h4>
<div class="list-group">
<div class="list-group-item bg-transparent border-secondary">
<div class="d-flex justify-content-between"><h6 class="mb-1">📢 Office Holiday on Friday</h6><small class="text-muted">2 hours ago</small></div>
<p class="mb-1 small text-muted">The office will remain closed this Friday for maintenance.</p>
<small class="text-primary">Priority: Urgent</small>
</div>
<div class="list-group-item bg-transparent border-secondary">
<div class="d-flex justify-content-between"><h6 class="mb-1">🎉 Team Building Event</h6><small class="text-muted">1 day ago</small></div>
<p class="mb-1 small text-muted">Join us for the annual team building event this Saturday.</p>
<small class="text-info">Priority: High</small>
</div>
<div class="list-group-item bg-transparent border-secondary">
<div class="d-flex justify-content-between"><h6 class="mb-1">📋 New HR Policy Update</h6><small class="text-muted">3 days ago</small></div>
<p class="mb-1 small text-muted">Please review the updated HR policies regarding work from home.</p>
<small class="text-success">Priority: Normal</small>
</div>
</div>
</div>
</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/employee.js"></script>
<script>function toggleSidebar(){document.querySelector('.emp-sidebar').classList.toggle('show-mobile');}</script>
</body></html>
