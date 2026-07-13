<?php session_start(); if(!isset($_SESSION['admin'])) { header('Location: index.php'); exit; } ?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="dark"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Holidays - Enterprise HRMS</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.css" rel="stylesheet">
<link href="assets/css/admin.css" rel="stylesheet">
</head><body>
<?php include 'includes/header.php'; ?>
<div class="container-fluid px-4 py-4">
<div class="d-flex justify-content-between align-items-center mb-4">
<div><h4 class="fw-bold mb-0"><i class="bi bi-calendar-heart me-2"></i>Holidays 2026</h4></div>
<button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addHolidayModal"><i class="bi bi-plus-circle me-1"></i> Add Holiday</button>
</div>
<div class="card"><div class="card-body p-0">
<table class="table table-hover datatable mb-0">
<thead><tr><th>Date</th><th>Day</th><th>Holiday Name</th><th>Recurring</th><th>Actions</th></tr></thead>
<tbody>
<?php
$holidays = [
    ['2026-01-01','New Year','No'],
    ['2026-01-26','Republic Day','Yes'],
    ['2026-03-25','Holi','No'],
    ['2026-04-18','Good Friday','No'],
    ['2026-08-15','Independence Day','Yes'],
    ['2026-10-02','Gandhi Jayanti','Yes'],
    ['2026-11-01','Diwali','No'],
    ['2026-12-25','Christmas','Yes'],
];
foreach ($holidays as $h):
$day = date('l', strtotime($h[0]));
?>
<tr>
<td><strong><?= date('d M Y', strtotime($h[0])) ?></strong></td>
<td><?= $day ?></td>
<td><?= $h[1] ?></td>
<td><span class="badge bg-<?= $h[2]==='Yes'?'info':'secondary' ?>"><?= $h[2] ?></span></td>
<td><button class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></button></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div></div>
</div>
<?php include 'includes/footer.php'; ?>
</body></html>
