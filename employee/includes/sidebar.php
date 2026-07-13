<div class="sidebar-header text-center py-4">
    <div class="avatar-circle mx-auto mb-2">KN</div>
    <h6 class="fw-bold mb-0"><?= htmlspecialchars($_SESSION['emp_name']) ?></h6>
    <small class="text-muted"><?= htmlspecialchars($_SESSION['emp_designation'] ?? 'Employee') ?></small>
</div>
<ul class="nav flex-column px-2">
    <li class="nav-item"><a class="nav-link <?= basename($_SERVER['PHP_SELF'])==='index.php'?'active':'' ?>" href="index.php"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a></li>
    <li class="nav-item"><a class="nav-link" href="projects.php"><i class="bi bi-folder me-2"></i>Projects</a></li>
    <li class="nav-item"><a class="nav-link <?= basename($_SERVER['PHP_SELF'])==='attendance.php'?'active':'' ?>" href="attendance.php"><i class="bi bi-calendar-check me-2"></i>Attendance</a></li>
    <li class="nav-item"><a class="nav-link" href="work-report.php"><i class="bi bi-file-text me-2"></i>Work Report</a></li>
    <li class="nav-item"><a class="nav-link <?= basename($_SERVER['PHP_SELF'])==='leave.php'?'active':'' ?>" href="leave.php"><i class="bi bi-file-earmark me-2"></i>Leave</a></li>
    <li class="nav-item"><a class="nav-link" href="announcements.php"><i class="bi bi-megaphone me-2"></i>Announcements</a></li>
    <li class="nav-item"><a class="nav-link" href="documents.php"><i class="bi bi-file-earmark-text me-2"></i>Documents</a></li>
    <li class="nav-item"><a class="nav-link" href="salary.php"><i class="bi bi-cash-coin me-2"></i>Salary</a></li>
    <li class="nav-item"><a class="nav-link" href="notifications.php"><i class="bi bi-bell me-2"></i>Notifications</a></li>
    <li class="nav-item"><a class="nav-link" href="settings.php"><i class="bi bi-gear me-2"></i>Settings</a></li>
    <li class="nav-item mt-3"><a class="nav-link text-danger" href="logout.php"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
</ul>
