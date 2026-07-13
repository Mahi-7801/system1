<?php
/**
 * Enterprise HRMS - Admin Login
 */
session_start();
if (isset($_SESSION['admin']) && $_SESSION['admin'] === true) {
    header('Location: dashboard.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $uid = $_POST['employee_id'] ?? '';
    $pwd = $_POST['password'] ?? '';

    // Direct admin verification (no API dependency for login page)
    if ($uid === 'admin' && $pwd === 'admin123') {
        $_SESSION['admin'] = true;
        $_SESSION['admin_name'] = 'Administrator';
        $_SESSION['admin_role'] = 'super_admin';
        header('Location: dashboard.php');
        exit;
    }
    $error = 'Invalid credentials';
}
?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Enterprise HRMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background: linear-gradient(135deg, #0a0a1a 0%, #1a1a3e 100%); min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .login-card { background: #1e1e2d; border: 1px solid #2b2b3d; border-radius: 16px; padding: 2.5rem; width: 420px; max-width: 90%; }
        .login-logo { font-size: 3rem; color: #556ee6; }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="text-center mb-4">
            <i class="bi bi-building login-logo"></i>
            <h3 class="mt-2 fw-bold text-white">Enterprise HRMS</h3>
            <p class="text-muted">Admin Panel Login</p>
        </div>
        <?php if ($error): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>
        <form method="POST">
            <div class="mb-3">
                <label class="form-label text-muted"><i class="bi bi-person-badge me-1"></i> Employee ID / Username</label>
                <input type="text" name="employee_id" class="form-control form-control-lg" placeholder="Enter Employee ID" required>
            </div>
            <div class="mb-3">
                <label class="form-label text-muted"><i class="bi bi-lock me-1"></i> Password</label>
                <input type="password" name="password" class="form-control form-control-lg" placeholder="Enter password" required>
            </div>
            <button type="submit" class="btn btn-primary btn-lg w-100"><i class="bi bi-box-arrow-in-right me-1"></i> Sign In</button>
        </form>
        <div class="text-center mt-3"><small class="text-muted">Admin: admin / admin123</small></div>
    </div>
</body>
</html>
