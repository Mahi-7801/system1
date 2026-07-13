<?php session_start(); if(!isset($_SESSION['admin'])) { header('Location: index.php'); exit; } ?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Leaves - Enterprise HRMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/css/admin.css" rel="stylesheet">
</head>
<body>
<?php include 'includes/header.php'; ?>
<div class="container-fluid px-4 py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div><h4 class="fw-bold mb-0"><i class="bi bi-file-text me-2"></i>Leave Management</h4><small class="text-muted">Approve/reject employee leave requests</small></div>
    </div>

    <!-- Pending -->
    <div class="card mb-4 border-warning">
        <div class="card-header text-warning"><i class="bi bi-hourglass-split me-2"></i>Pending Requests</div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead><tr><th>Employee</th><th>Type</th><th>From</th><th>To</th><th>Days</th><th>Reason</th><th>Actions</th></tr></thead>
                    <tbody>
                        <?php
                        $ch = curl_init('http://localhost/api/index.php/leaves/pending');
                        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                        $res = curl_exec($ch);
                        curl_close($ch);
                        $leaves = json_decode($res, true)['data'] ?? [];
                        foreach ($leaves as $l):
                        $days = (strtotime($l['end_date']) - strtotime($l['start_date']))/86400 + 1;
                        ?>
                        <tr>
                            <td><?= htmlspecialchars($l['full_name'] ?? '') ?><br><small class="text-muted"><?= htmlspecialchars($l['department'] ?? '') ?></small></td>
                            <td><span class="badge bg-info"><?= htmlspecialchars($l['leave_type'] ?? '') ?></span></td>
                            <td><small><?= $l['start_date'] ?? '' ?></small></td>
                            <td><small><?= $l['end_date'] ?? '' ?></small></td>
                            <td class="text-center"><?= $days ?></td>
                            <td><small><?= htmlspecialchars($l['reason'] ?? '') ?></small></td>
                            <td>
                                <button class="btn btn-success btn-sm" onclick="handleLeave('<?= $l['id'] ?>','approve')"><i class="bi bi-check-lg"></i></button>
                                <button class="btn btn-danger btn-sm" onclick="handleLeave('<?= $l['id'] ?>','reject')"><i class="bi bi-x-lg"></i></button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if (empty($leaves)): ?>
                        <tr><td colspan="7" class="text-center text-muted py-3">No pending leave requests</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Leave History -->
    <div class="card">
        <div class="card-header"><i class="bi bi-clock-history me-2"></i>Leave History</div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover datatable mb-0">
                    <thead><tr><th>Employee</th><th>Type</th><th>Dates</th><th>Days</th><th>Status</th><th>Approved By</th></tr></thead>
                    <tbody>
                        <?php foreach ($leaves as $l): $days = (strtotime($l['end_date']) - strtotime($l['start_date']))/86400 + 1; ?>
                        <tr>
                            <td><?= htmlspecialchars($l['full_name'] ?? '') ?></td>
                            <td><?= htmlspecialchars($l['leave_type'] ?? '') ?></td>
                            <td><small><?= ($l['start_date']??'') . ' → ' . ($l['end_date']??'') ?></small></td>
                            <td class="text-center"><?= $days ?></td>
                            <td><span class="badge bg-<?= $l['status'] === 'approved' ? 'success' : ($l['status'] === 'rejected' ? 'danger' : 'warning') ?>"><?= $l['status'] ?? 'pending' ?></span></td>
                            <td><small><?= htmlspecialchars($l['approved_by'] ?? '-') ?></small></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
function handleLeave(id, action) {
    if (!confirm('Are you sure you want to ' + action + ' this leave?')) return;
    $.ajax({
        url: `../api/index.php/leaves/${id}/${action}`,
        method: 'PUT',
        success: function(res) {
            if (res.success) { showToast('Leave ' + action + 'd', 'success'); setTimeout(() => location.reload(), 1000); }
            else showToast('Failed', 'danger');
        }
    });
}
</script>
<?php include 'includes/footer.php'; ?>
</body>
</html>
