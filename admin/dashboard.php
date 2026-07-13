<?php session_start(); if(!isset($_SESSION['admin'])) { header('Location: index.php'); exit; } ?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Enterprise HRMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="assets/css/admin.css" rel="stylesheet">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <div class="container-fluid px-4 py-4">
        <!-- Welcome -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="fw-bold mb-0">🏢 Dashboard</h4>
                <small class="text-muted">Enterprise overview & real-time stats</small>
            </div>
            <div>
                <span class="badge bg-success fs-6 px-3 py-2"><i class="bi bi-circle-fill me-1 small"></i> Live</span>
            </div>
        </div>

        <!-- Stats Row -->
        <div class="row g-3 mb-4" id="statsContainer">
            <div class="col-xl-2 col-md-4 col-6">
                <div class="stat-card">
                    <div class="d-flex justify-content-between">
                        <div><div class="stat-value" id="totalEmployees">0</div><div class="stat-label">Total Employees</div></div>
                        <div class="icon bg-gradient-primary"><i class="bi bi-people"></i></div>
                    </div>
                </div>
            </div>
            <div class="col-xl-2 col-md-4 col-6">
                <div class="stat-card">
                    <div class="d-flex justify-content-between">
                        <div><div class="stat-value text-success" id="onlineNow">0</div><div class="stat-label">Active Now</div></div>
                        <div class="icon bg-gradient-success"><i class="bi bi-person-check"></i></div>
                    </div>
                </div>
            </div>
            <div class="col-xl-2 col-md-4 col-6">
                <div class="stat-card">
                    <div class="d-flex justify-content-between">
                        <div><div class="stat-value text-warning" id="presentToday">0</div><div class="stat-label">Present Today</div></div>
                        <div class="icon bg-gradient-warning"><i class="bi bi-calendar-check"></i></div>
                    </div>
                </div>
            </div>
            <div class="col-xl-2 col-md-4 col-6">
                <div class="stat-card">
                    <div class="d-flex justify-content-between">
                        <div><div class="stat-value text-info" id="activeProjects">0</div><div class="stat-label">Projects</div></div>
                        <div class="icon bg-gradient-info"><i class="bi bi-folder"></i></div>
                    </div>
                </div>
            </div>
            <div class="col-xl-2 col-md-4 col-6">
                <div class="stat-card">
                    <div class="d-flex justify-content-between">
                        <div><div class="stat-value text-danger" id="pendingLeaves">0</div><div class="stat-label">Pending Leaves</div></div>
                        <div class="icon bg-gradient-danger"><i class="bi bi-file-text"></i></div>
                    </div>
                </div>
            </div>
            <div class="col-xl-2 col-md-4 col-6">
                <div class="stat-card">
                    <div class="d-flex justify-content-between">
                        <div><div class="stat-value" style="color:#f1b44c" id="lateToday">0</div><div class="stat-label">Late Today</div></div>
                        <div class="icon bg-gradient-warning"><i class="bi bi-clock-history"></i></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content Row -->
        <div class="row g-3">
            <!-- Recent Attendance -->
            <div class="col-xl-8">
                <div class="card h-100">
                    <div class="card-header d-flex justify-content-between">
                        <span><i class="bi bi-list-check me-2"></i>Today's Attendance</span>
                        <a href="attendance.php" class="small text-muted">View All</a>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0" id="attendanceTable">
                                <thead><tr><th>Employee</th><th>ID</th><th>Check-in</th><th>Status</th><th>Hours</th></tr></thead>
                                <tbody id="attendanceBody"></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions / Pending -->
            <div class="col-xl-4">
                <div class="card h-100">
                    <div class="card-header"><i class="bi bi-bell me-2"></i>Quick Actions</div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <a href="employees.php" class="btn btn-outline-primary btn-lg text-start"><i class="bi bi-person-plus me-2"></i>Register Employee</a>
                            <a href="attendance.php" class="btn btn-outline-info btn-lg text-start"><i class="bi bi-calendar-check me-2"></i>View Attendance</a>
                            <a href="leaves.php" class="btn btn-outline-warning btn-lg text-start"><i class="bi bi-file-text me-2"></i>Pending Leaves <span class="badge bg-danger float-end" id="leaveBadge">0</span></a>
                            <a href="reports.php" class="btn btn-outline-success btn-lg text-start"><i class="bi bi-graph-up me-2"></i>Generate Report</a>
                            <a href="salary.php" class="btn btn-outline-secondary btn-lg text-start"><i class="bi bi-cash-coin me-2"></i>Salary Management</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts Row -->
        <div class="row g-3 mt-2">
            <div class="col-xl-6">
                <div class="card">
                    <div class="card-header"><i class="bi bi-bar-chart me-2"></i>Weekly Attendance Trend</div>
                    <div class="card-body"><canvas id="attendanceChart" height="250"></canvas></div>
                </div>
            </div>
            <div class="col-xl-6">
                <div class="card">
                    <div class="card-header"><i class="bi bi-pie-chart me-2"></i>Department Distribution</div>
                    <div class="card-body"><canvas id="deptChart" height="250"></canvas></div>
                </div>
            </div>
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Load dashboard data
async function loadDashboard() {
    try {
        const res = await fetch('../api/index.php/dashboard/summary');
        const data = await res.json();
        if (data.success) {
            const d = data.data;
            document.getElementById('totalEmployees').textContent = d.total_employees;
            document.getElementById('onlineNow').textContent = d.online_now;
            document.getElementById('presentToday').textContent = d.present_today;
            document.getElementById('activeProjects').textContent = d.active_projects;
            document.getElementById('pendingLeaves').textContent = d.pending_leaves;

            // Attendance table
            const tbody = document.getElementById('attendanceBody');
            if (d.recent_attendance && d.recent_attendance.length) {
                let late = 0;
                tbody.innerHTML = d.recent_attendance.map(a => {
                    if (a.status === 'late') late++;
                    const hours = a.total_working_minutes ? Math.floor(a.total_working_minutes/60)+'h '+ (a.total_working_minutes%60)+'m' : '-';
                    const statusClass = a.status === 'present' ? 'success' : a.status === 'late' ? 'warning' : 'secondary';
                    return `<tr>
                        <td>${a.full_name || 'N/A'}</td>
                        <td>${a.employee_id || ''}</td>
                        <td>${a.check_in ? new Date(a.check_in).toLocaleTimeString() : '-'}</td>
                        <td><span class="badge bg-${statusClass}">${a.status}</span></td>
                        <td>${hours}</td>
                    </tr>`;
                }).join('');
                document.getElementById('lateToday').textContent = late;
            }

            // Charts
            if (typeof loadCharts === 'function') loadCharts(d);
        }
    } catch(e) { console.log('Dashboard load error', e); }
}

loadDashboard();
setInterval(loadDashboard, 30000);

// Chart.js
function loadCharts(data) {
    // Attendance chart
    const ctx1 = document.getElementById('attendanceChart');
    if (ctx1) {
        new Chart(ctx1, {
            type: 'bar',
            data: {
                labels: ['Mon','Tue','Wed','Thu','Fri','Sat','Sun'],
                datasets: [{
                    label: 'Present',
                    data: [12, 15, 14, 13, 16, 8, 2],
                    backgroundColor: '#34c38f'
                }, {
                    label: 'Late',
                    data: [3, 2, 4, 1, 2, 0, 0],
                    backgroundColor: '#f1b44c'
                }]
            },
            options: { responsive: true, maintainAspectRatio: false,
                plugins: { legend: { labels: { color: '#a6b0cf' } } },
                scales: { x: { ticks: { color: '#a6b0cf' } }, y: { ticks: { color: '#a6b0cf' } } }
            }
        });
    }

    // Dept chart
    const ctx2 = document.getElementById('deptChart');
    if (ctx2) {
        new Chart(ctx2, {
            type: 'doughnut',
            data: {
                labels: ['Engineering','Marketing','HR','Finance','Operations'],
                datasets: [{
                    data: [12, 8, 5, 6, 4],
                    backgroundColor: ['#556ee6','#34c38f','#f1b44c','#f46a6a','#50a5f1']
                }]
            },
            options: { responsive: true, plugins: { legend: { position: 'bottom', labels: { color: '#a6b0cf' } } } }
        });
    }
}
</script>
</body>
</html>
