<?php session_start(); if(!isset($_SESSION['admin'])) { header('Location: index.php'); exit; } ?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employees - Enterprise HRMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="assets/css/admin.css" rel="stylesheet">
</head>
<body>
<?php include 'includes/header.php'; ?>

<div class="container-fluid px-4 py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-0"><i class="bi bi-people me-2"></i>Employee Management</h4>
            <small class="text-muted">Register & manage all employees</small>
        </div>
        <button class="btn btn-primary btn-lg" data-bs-toggle="modal" data-bs-target="#addEmployeeModal">
            <i class="bi bi-person-plus me-1"></i> Register Employee
        </button>
    </div>

    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover datatable mb-0" id="employeesTable">
                    <thead>
                        <tr><th>Photo</th><th>Emp ID</th><th>Full Name</th><th>Department</th><th>Designation</th><th>Phone</th><th>Email</th><th>Salary</th><th>Status</th><th>Actions</th></tr>
                    </thead>
                    <tbody>
                        <?php
                        $ch = curl_init('http://localhost/api/index.php/employees');
                        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                        $res = curl_exec($ch);
                        curl_close($ch);
                        $emps = json_decode($res, true)['data'] ?? [];
                        foreach ($emps as $e):
                        ?>
                        <tr>
                            <td><div class="rounded-circle bg-secondary d-flex align-items-center justify-content-center" style="width:36px;height:36px;font-size:0.8rem"><?= strtoupper(substr($e['full_name']??'?',0,1)) ?></div></td>
                            <td><strong><?= htmlspecialchars($e['employee_id'] ?? '') ?></strong></td>
                            <td><?= htmlspecialchars($e['full_name'] ?? '') ?></td>
                            <td><?= htmlspecialchars($e['department_name'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($e['designation'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($e['phone'] ?? '-') ?></td>
                            <td><small><?= htmlspecialchars($e['email'] ?? '') ?></small></td>
                            <td>₹<?= number_format($e['salary'] ?? 0) ?></td>
                            <td>
                                <?php if($e['is_online']): ?><span class="live-dot me-1" title="Online"></span><?php endif; ?>
                                <span class="badge bg-<?= $e['is_active'] ? 'success' : 'secondary' ?>"><?= $e['is_active'] ? 'Active' : 'Inactive' ?></span>
                            </td>
                            <td>
                                <a href="employee-view.php?id=<?= $e['id'] ?>" class="btn btn-sm btn-outline-info"><i class="bi bi-eye"></i></a>
                                <button class="btn btn-sm btn-outline-warning" onclick="editEmployee('<?= $e['id'] ?>')"><i class="bi bi-pencil"></i></button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Register Employee Modal -->
<div class="modal fade" id="addEmployeeModal" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content bg-dark">
            <div class="modal-header border-secondary">
                <h5 class="modal-title"><i class="bi bi-person-plus me-2 text-primary"></i>Register New Employee</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="empForm">
            <div class="modal-body">
                <ul class="nav nav-tabs nav-justified mb-3" id="empTabs" role="tablist">
                    <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tabBasic">Basic Info</button></li>
                    <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tabSalary">Salary & Bank</button></li>
                    <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tabLogin">Login Credentials</button></li>
                    <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tabFace">Face Image</button></li>
                </ul>

                <div class="tab-content">
                    <!-- Basic Info -->
                    <div class="tab-pane fade show active" id="tabBasic">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label">Employee ID <span class="text-danger">*</span></label>
                                <input type="text" name="employee_id" class="form-control" placeholder="EMP001" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Full Name <span class="text-danger">*</span></label>
                                <input type="text" name="full_name" class="form-control" placeholder="John Doe" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Department <span class="text-danger">*</span></label>
                                <select name="department_id" class="form-select">
                                    <option value="">Select Department</option>
                                    <option value="Engineering">Engineering</option>
                                    <option value="Marketing">Marketing</option>
                                    <option value="HR">Human Resources</option>
                                    <option value="Finance">Finance</option>
                                    <option value="Operations">Operations</option>
                                    <option value="IT">IT</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Designation</label>
                                <input type="text" name="designation" class="form-control" placeholder="Software Engineer">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Phone</label>
                                <input type="text" name="phone" class="form-control" placeholder="+1 234 567 890">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Email <span class="text-danger">*</span></label>
                                <input type="email" name="email" class="form-control" placeholder="employee@example.com" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Joining Date</label>
                                <input type="date" name="joining_date" class="form-control">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Role</label>
                                <select name="role" class="form-select">
                                    <option value="employee">Employee</option>
                                    <option value="manager">Manager</option>
                                    <option value="hr">HR</option>
                                    <option value="admin">Admin</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Salary & Bank -->
                    <div class="tab-pane fade" id="tabSalary">
                        <h6 class="text-primary mb-3">Salary Information</h6>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label">Salary (₹)</label>
                                <input type="number" name="salary" class="form-control" placeholder="e.g. 150000">
                            </div>
                        </div>
                        <hr class="border-secondary">
                        <h6 class="text-primary mb-3">Bank Details</h6>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label">Bank Name</label>
                                <input type="text" name="bank_name" class="form-control" placeholder="SBI">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Account Number</label>
                                <input type="text" name="account_number" class="form-control" placeholder="1234567890">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">IFSC Code</label>
                                <input type="text" name="ifsc_code" class="form-control" placeholder="SBIN0001234">
                            </div>
                        </div>
                    </div>

                    <!-- Login Credentials -->
                    <div class="tab-pane fade" id="tabLogin">
                        <div class="alert alert-info">
                            <i class="bi bi-info-circle me-2"></i>Login credentials will be sent to the employee's email.
                        </div>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Username (Email)</label>
                                <input type="text" name="username" class="form-control" placeholder="ceo.vone@gmail.com">
                                <small class="text-muted">Leave blank to use Employee ID</small>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Password <span class="text-danger">*</span></label>
                                <input type="password" name="password" class="form-control" placeholder="Leave blank for default" required>
                            </div>
                        </div>
                    </div>

                    <!-- Face Image -->
                    <div class="tab-pane fade" id="tabFace">
                        <div class="text-center py-4">
                            <div class="border border-secondary rounded-3 p-5 mb-3" style="border-style:dashed !important;">
                                <i class="bi bi-camera fs-1 text-muted d-block mb-2"></i>
                                <p class="text-muted mb-2">Click to upload employee face image</p>
                                <input type="file" name="face_image" class="form-control" accept="image/*">
                                <small class="text-muted">Supported: JPG, PNG. Max 5MB</small>
                            </div>
                            <div id="facePreview"></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-secondary">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary btn-lg px-4"><i class="bi bi-check-lg me-1"></i> Register Employee</button>
            </div>
            </form>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

<script>
$('#empForm').on('submit', function(e) {
    e.preventDefault();
    const btn = $(this).find('button[type="submit"]');
    btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span>Registering...');

    const data = {
        employee_id: $('[name="employee_id"]').val(),
        full_name: $('[name="full_name"]').val(),
        email: $('[name="email"]').val(),
        phone: $('[name="phone"]').val(),
        department_id: $('[name="department_id"]').val(),
        designation: $('[name="designation"]').val(),
        joining_date: $('[name="joining_date"]').val(),
        role: $('[name="role"]').val(),
        salary: $('[name="salary"]').val(),
        bank_name: $('[name="bank_name"]').val(),
        account_number: $('[name="account_number"]').val(),
        ifsc_code: $('[name="ifsc_code"]').val(),
        password: $('[name="password"]').val() || 'default123'
    };

    $.ajax({
        url: '../api/index.php/employees',
        method: 'POST',
        data: JSON.stringify(data),
        contentType: 'application/json',
        success: function(res) {
            if (res.success) {
                showToast('✓ Employee registered successfully! Login credentials sent to email.', 'success');
                setTimeout(() => location.reload(), 1500);
            } else {
                showToast('✗ ' + (res.message || 'Failed'), 'danger');
                btn.prop('disabled', false).html('<i class="bi bi-check-lg me-1"></i> Register Employee');
            }
        },
        error: function() {
            showToast('✗ Server error', 'danger');
            btn.prop('disabled', false).html('<i class="bi bi-check-lg me-1"></i> Register Employee');
        }
    });
});

// Face image preview
$('[name="face_image"]').on('change', function() {
    const file = this.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            $('#facePreview').html(`<img src="${e.target.result}" class="img-thumbnail" style="max-height:200px">`);
        };
        reader.readAsDataURL(file);
    }
});
</script>
</body>
</html>
