<nav class="navbar navbar-dark bg-dark border-bottom border-secondary sticky-top px-3">
    <div class="d-flex align-items-center">
        <button class="btn btn-dark d-lg-none me-2" onclick="toggleSidebar()"><i class="bi bi-list"></i></button>
        <a class="navbar-brand fw-bold" href="dashboard.php"><i class="bi bi-building me-2 text-primary"></i>Enterprise HRMS</a>
    </div>
    <div class="d-flex align-items-center gap-2">
        <span class="text-success small d-none d-md-inline"><span class="live-dot me-1"></span>Live</span>
        <div class="dropdown">
            <button class="btn btn-dark dropdown-toggle" data-bs-toggle="dropdown">
                <i class="bi bi-person-circle me-1"></i><?= $_SESSION['admin_name'] ?? 'Admin' ?>
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item" href="profile.php"><i class="bi bi-person me-2"></i>Profile</a></li>
                <li><a class="dropdown-item" href="settings.php"><i class="bi bi-gear me-2"></i>Settings</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item text-danger" href="logout.php"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="d-flex">
    <aside class="sidebar bg-dark border-end border-secondary" id="sidebar">
        <ul class="nav nav-pills flex-column p-2">
            <li class="nav-item"><a class="nav-link active" href="dashboard.php"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a></li>
            <li class="nav-item"><a class="nav-link" href="employees.php"><i class="bi bi-people me-2"></i>Employees</a></li>
            <li class="nav-item"><a class="nav-link" href="projects.php"><i class="bi bi-folder me-2"></i>Projects</a></li>
            <li class="nav-item"><a class="nav-link" href="attendance.php"><i class="bi bi-calendar-check me-2"></i>Attendance</a></li>
            <li class="nav-item"><a class="nav-link" href="face-locations.php"><i class="bi bi-geo-alt me-2"></i>Face Locations</a></li>
            <li class="nav-item"><a class="nav-link" href="salary.php"><i class="bi bi-cash-coin me-2"></i>Finance</a>
                <ul class="nav flex-column ms-3 small">
                    <li><a class="nav-link" href="salary-calc.php">Salary Calc</a></li>
                    <li><a class="nav-link" href="salary-month.php">Month Details</a></li>
                </ul>
            </li>
            <li class="nav-item"><a class="nav-link" href="reports.php"><i class="bi bi-graph-up me-2"></i>Reports</a>
                <ul class="nav flex-column ms-3 small">
                    <li><a class="nav-link" href="dept-reports.php">Dept Reports</a></li>
                    <li><a class="nav-link" href="work-reports.php">Work Reports</a></li>
                </ul>
            </li>
            <li class="nav-item"><a class="nav-link" href="leaves.php"><i class="bi bi-file-text me-2"></i>Leaves</a></li>
            <li class="nav-item"><a class="nav-link" href="holidays.php"><i class="bi bi-calendar-heart me-2"></i>Holidays</a></li>
            <li class="nav-item"><a class="nav-link" href="shifts.php"><i class="bi bi-clock me-2"></i>Shifts</a></li>
            <li class="nav-item"><a class="nav-link" href="announcements.php"><i class="bi bi-megaphone me-2"></i>Announcements</a></li>
            <li class="nav-item"><a class="nav-link" href="documents.php"><i class="bi bi-file-earmark me-2"></i>Documents</a></li>
            <li class="nav-item"><a class="nav-link" href="outside-work.php"><i class="bi bi-geo me-2"></i>Outside Work</a></li>
            <li class="nav-item"><a class="nav-link" href="late-employees.php"><i class="bi bi-clock-history me-2"></i>Late Employees</a></li>
            <li class="nav-item"><a class="nav-link" href="notifications.php"><i class="bi bi-bell me-2"></i>Notifications</a></li>
            <li class="nav-item mt-2"><hr class="border-secondary"></li>
            <li class="nav-item"><a class="nav-link" href="activity-monitor.php"><i class="bi bi-activity me-2"></i>Activity Monitor</a></li>
            <li class="nav-item"><a class="nav-link" href="activity-logs.php"><i class="bi bi-journal-text me-2"></i>Activity Logs</a></li>
            <li class="nav-item"><a class="nav-link" href="settings.php"><i class="bi bi-gear me-2"></i>Settings</a></li>
            <li class="nav-item mt-2"><a class="nav-link text-danger" href="logout.php"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
        </ul>
    </aside>
    <main class="flex-grow-1" style="min-height:calc(100vh - 56px);background:#0f0f1a;">

<script>
function toggleSidebar() {
    document.getElementById('sidebar').classList.toggle('show-mobile');
}
</script>
<style>
.sidebar { width: 250px; min-height: calc(100vh - 56px); position: sticky; top: 56px; overflow-y: auto; }
.sidebar .nav-link { color: #a6b0cf; padding: 0.55rem 1rem; border-radius: 6px; margin: 1px 0; font-size: 0.85rem; }
.sidebar .nav-link:hover { background: rgba(85,110,230,0.08); color: #fff; }
.sidebar .nav-link.active, .sidebar .nav-link.active:hover { background: #556ee6; color: #fff; }
.sidebar .nav-link i { width: 1.4rem; }
@media (max-width: 991px) {
    .sidebar { position: fixed; left: -260px; top: 56px; bottom: 0; z-index: 1050; transition: left 0.3s; }
    .sidebar.show-mobile { left: 0; }
}
.stat-card { background: #1e1e2d; border: 1px solid #2b2b3d; border-radius: 10px; padding: 1.25rem; }
.stat-card .stat-value { font-size: 1.8rem; font-weight: 700; }
.stat-card .stat-label { color: #a6b0cf; font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.5px; }
.stat-card .icon { width: 44px; height: 44px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.3rem; color: #fff; }
.bg-gradient-primary { background: linear-gradient(135deg,#556ee6,#3b5de7); }
.bg-gradient-success { background: linear-gradient(135deg,#34c38f,#2dab7a); }
.bg-gradient-warning { background: linear-gradient(135deg,#f1b44c,#e39c2a); }
.bg-gradient-danger { background: linear-gradient(135deg,#f46a6a,#e74c4c); }
.bg-gradient-info { background: linear-gradient(135deg,#50a5f1,#3d8bd9); }
.live-dot { width: 8px; height: 8px; border-radius: 50%; background: #34c38f; display: inline-block; animation: pulse 2s infinite; }
@keyframes pulse { 0% { opacity: 1; } 50% { opacity: 0.4; } 100% { opacity: 1; } }
.card { background: #1e1e2d; border: 1px solid #2b2b3d; border-radius: 10px; }
.card-header { background: transparent; border-bottom: 1px solid #2b2b3d; padding: 1rem 1.25rem; font-weight: 600; }
.table { color: #e0e0e0; } .table th { border-bottom: 2px solid #2b2b3d; color: #a6b0cf; font-size: 0.8rem; text-transform: uppercase; }
.table td { border-color: #2b2b3d; }
.form-control, .form-select { background: #15152b; border: 1px solid #2b2b3d; color: #e0e0e0; }
.form-control:focus { background: #15152b; border-color: #556ee6; color: #fff; box-shadow: 0 0 0 0.2rem rgba(85,110,230,0.15); }
</style>
