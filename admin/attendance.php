<?php session_start(); if(!isset($_SESSION['admin'])) { header('Location: index.php'); exit; } ?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance - Enterprise HRMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="assets/css/admin.css" rel="stylesheet">
</head>
<body>
<?php include 'includes/header.php'; ?>
<div class="container-fluid px-4 py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div><h4 class="fw-bold mb-0"><i class="bi bi-calendar-check me-2"></i>Attendance</h4><small class="text-muted">Daily attendance tracking with face & GPS verification</small></div>
    </div>

    <div class="card mb-4">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-3"><label class="form-label">Date</label><input type="date" class="form-control" id="filterDate" value="<?= date('Y-m-d') ?>"></div>
                <div class="col-md-3"><label class="form-label">Department</label><select class="form-select"><option>All</option><option>Engineering</option><option>Marketing</option><option>HR</option></select></div>
                <div class="col-md-3"><label class="form-label">Status</label><select class="form-select" id="filterStatus"><option>All</option><option>Present</option><option>Late</option><option>Absent</option></select></div>
                <div class="col-md-3 d-flex align-items-end"><button class="btn btn-primary w-100"><i class="bi bi-funnel me-1"></i>Apply Filter</button></div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover datatable mb-0">
                    <thead><tr><th>Date</th><th>Employee</th><th>Dept</th><th>Check-in</th><th>Check-out</th><th>Hours</th><th>Status</th><th>Verification</th></tr></thead>
                    <tbody>
                        <?php
                        $ch = curl_init('http://localhost/api/index.php/dashboard/summary');
                        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                        $res = curl_exec($ch);
                        curl_close($ch);
                        $data = json_decode($res, true)['data'] ?? [];
                        foreach ($data['recent_attendance'] ?? [] as $a):
                        ?>
                        <tr>
                            <td><?= $a['date'] ?? date('Y-m-d') ?></td>
                            <td><?= htmlspecialchars($a['full_name'] ?? '') ?></td>
                            <td><?= htmlspecialchars($a['department_name'] ?? '-') ?></td>
                            <td><?= isset($a['check_in']) ? date('h:i A', strtotime($a['check_in'])) : '-' ?></td>
                            <td><?= isset($a['check_out']) ? date('h:i A', strtotime($a['check_out'])) : '-' ?></td>
                            <td><?= $a['total_working_minutes'] ? floor($a['total_working_minutes']/60).'h '.($a['total_working_minutes']%60).'m' : '-' ?></td>
                            <td><span class="badge bg-<?= ($a['status']??'absent') === 'present' ? 'success' : (($a['status']??'') === 'late' ? 'warning' : 'secondary') ?>"><?= $a['status'] ?? 'absent' ?></span></td>
                            <td><?= ($a['is_verified'] ?? false) ? '<i class="bi bi-shield-check text-success"></i>' : '<i class="bi bi-shield text-muted"></i>' ?></td>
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
