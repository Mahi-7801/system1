<?php session_start(); if(!isset($_SESSION['admin'])) { header('Location: index.php'); exit; } ?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Salary - Enterprise HRMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/css/admin.css" rel="stylesheet">
</head>
<body>
<?php include 'includes/header.php'; ?>
<div class="container-fluid px-4 py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div><h4 class="fw-bold mb-0"><i class="bi bi-cash-coin me-2"></i>Salary Management</h4><small class="text-muted">Process & manage employee salaries</small></div>
        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#processSalaryModal"><i class="bi bi-calculator me-1"></i> Process Salary</button>
    </div>

    <!-- Stats -->
    <div class="row g-3 mb-4">
        <div class="col-md-3"><div class="stat-card"><div class="stat-value text-success">₹<?= number_format(1250000) ?></div><div class="stat-label">Total Payroll (This Month)</div></div></div>
        <div class="col-md-3"><div class="stat-card"><div class="stat-value text-info">42</div><div class="stat-label">Employees Processed</div></div></div>
        <div class="col-md-3"><div class="stat-card"><div class="stat-value text-warning">5</div><div class="stat-label">Pending</div></div></div>
        <div class="col-md-3"><div class="stat-card"><div class="stat-value text-primary">₹<?= number_format(29762) ?></div><div class="stat-label">Average Salary</div></div></div>
    </div>

    <div class="card">
        <div class="card-header"><i class="bi bi-table me-2"></i>Salary Records</div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover datatable mb-0">
                    <thead><tr><th>Employee</th><th>Month</th><th>Basic</th><th>HRA</th><th>DA</th><th>Deductions</th><th>Net Salary</th><th>Status</th><th>Action</th></tr></thead>
                    <tbody>
                        <?php
                        $emps = json_decode(file_get_contents('http://localhost/api/index.php/employees'), true)['data'] ?? [];
                        foreach ($emps as $e):
                        ?>
                        <tr>
                            <td><?= htmlspecialchars($e['full_name'] ?? '') ?></td>
                            <td><?= date('F Y') ?></td>
                            <td>₹<?= number_format(($e['salary'] ?? 0) * 0.5) ?></td>
                            <td>₹<?= number_format(($e['salary'] ?? 0) * 0.2) ?></td>
                            <td>₹<?= number_format(($e['salary'] ?? 0) * 0.1) ?></td>
                            <td>₹<?= number_format(($e['salary'] ?? 0) * 0.12) ?></td>
                            <td><strong>₹<?= number_format(($e['salary'] ?? 0) * 0.68) ?></strong></td>
                            <td><span class="badge bg-warning">Pending</span></td>
                            <td><button class="btn btn-sm btn-success"><i class="bi bi-check-lg"></i> Pay</button></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
</body>
</html>
