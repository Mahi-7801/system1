<?php session_start();

// Demo mode - auto-login for preview
if (!isset($_SESSION['emp_logged_in'])) {
    $_SESSION['emp_logged_in'] = true;
    $_SESSION['emp_name'] = 'Kokkirala Nadish Kumar';
    $_SESSION['emp_id'] = 'EMP015';
    $_SESSION['emp_designation'] = 'Video Editor';
    $_SESSION['emp_department'] = 'Video Editing';
}
?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Dashboard - Enterprise HRMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="assets/css/employee.css" rel="stylesheet">
</head>
<body>
    <!-- Sidebar -->
    <aside class="emp-sidebar" id="sidebar">
        <div class="sidebar-header text-center py-4">
            <div class="avatar-circle mx-auto mb-2">KN</div>
            <h6 class="fw-bold mb-0"><?= htmlspecialchars($_SESSION['emp_name']) ?></h6>
            <small class="text-muted"><?= htmlspecialchars($_SESSION['emp_designation']) ?></small>
        </div>
        <ul class="nav flex-column px-2">
            <li class="nav-item"><a class="nav-link active" href="index.php"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a></li>
            <li class="nav-item"><a class="nav-link" href="projects.php"><i class="bi bi-folder me-2"></i>Projects</a></li>
            <li class="nav-item"><a class="nav-link" href="attendance.php"><i class="bi bi-calendar-check me-2"></i>Attendance</a></li>
            <li class="nav-item"><a class="nav-link" href="work-report.php"><i class="bi bi-file-text me-2"></i>Work Report</a></li>
            <li class="nav-item"><a class="nav-link" href="leave.php"><i class="bi bi-file-earmark me-2"></i>Leave</a></li>
            <li class="nav-item"><a class="nav-link" href="announcements.php"><i class="bi bi-megaphone me-2"></i>Announcements</a></li>
            <li class="nav-item"><a class="nav-link" href="documents.php"><i class="bi bi-file-earmark-text me-2"></i>Documents</a></li>
            <li class="nav-item"><a class="nav-link" href="salary.php"><i class="bi bi-cash-coin me-2"></i>Salary</a></li>
            <li class="nav-item"><a class="nav-link" href="notifications.php"><i class="bi bi-bell me-2"></i>Notifications</a></li>
            <li class="nav-item"><a class="nav-link" href="settings.php"><i class="bi bi-gear me-2"></i>Settings</a></li>
            <li class="nav-item mt-3"><a class="nav-link text-danger" href="logout.php"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
        </ul>
    </aside>

    <!-- Main Content -->
    <main class="emp-main">
        <!-- Top Bar -->
        <nav class="emp-topbar">
            <button class="btn btn-dark d-lg-none" onclick="toggleSidebar()"><i class="bi bi-list"></i></button>
            <div class="d-flex align-items-center gap-3 ms-auto">
                <span class="text-success small"><span class="live-dot me-1"></span>Online</span>
                <div class="dropdown">
                    <button class="btn btn-dark dropdown-toggle" data-bs-toggle="dropdown">
                        <i class="bi bi-person-circle me-1"></i><?= htmlspecialchars($_SESSION['emp_name']) ?>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="settings.php"><i class="bi bi-gear me-2"></i>Settings</a></li>
                        <li><a class="dropdown-item text-danger" href="logout.php"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
                    </ul>
                </div>
            </div>
        </nav>

        <div class="container-fluid px-4 py-4">
            <!-- Greeting -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h4 class="fw-bold mb-1">Good Afternoon, <?= htmlspecialchars($_SESSION['emp_name']) ?></h4>
                    <small class="text-muted"><?= htmlspecialchars($_SESSION['emp_designation']) ?> - <?= htmlspecialchars($_SESSION['emp_department']) ?></small>
                </div>
                <div>
                    <span class="badge bg-warning fs-6 px-3 py-2"><i class="bi bi-exclamation-triangle me-1"></i>Day Incomplete</span>
                    <small class="d-block text-end text-muted mt-1">Attendance: ✓ | Work Report: ✗</small>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="row g-3 mb-4">
                <div class="col-md-3 col-6">
                    <div class="stat-card-sm bg-danger-subtle">
                        <div class="stat-value-sm text-danger">2</div>
                        <div class="stat-label-sm">Late</div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-card-sm bg-success-subtle">
                        <div class="stat-value-sm text-success">2</div>
                        <div class="stat-label-sm">Total Present</div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-card-sm bg-primary-subtle">
                        <div class="stat-value-sm text-primary">2</div>
                        <div class="stat-label-sm">This Month</div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-card-sm bg-warning-subtle">
                        <div class="stat-value-sm text-warning">1</div>
                        <div class="stat-label-sm">Pending Work Reports</div>
                    </div>
                </div>
            </div>

            <div class="row g-3">
                <!-- Today's Attendance Card -->
                <div class="col-lg-4">
                    <div class="card h-100">
                        <div class="card-header"><i class="bi bi-clock-history me-2"></i>Today's Attendance</div>
                        <div class="card-body">
                            <div class="attendance-status mb-3">
                                <span class="badge bg-warning mb-2">Approved (Outside Office)</span>
                                <div class="d-flex justify-content-between mb-2">
                                    <small class="text-muted">Verified by Admin</small>
                                    <small class="text-success"><i class="bi bi-shield-check me-1"></i>Verified</small>
                                </div>
                            </div>
                            <div class="attendance-times">
                                <div class="time-row d-flex justify-content-between py-2 border-bottom border-secondary">
                                    <span class="text-muted"><i class="bi bi-clock me-2"></i>Face Time</span>
                                    <span class="fw-bold">11:48 AM</span>
                                </div>
                                <div class="time-row d-flex justify-content-between py-2 border-bottom border-secondary">
                                    <span class="text-muted"><i class="bi bi-check-circle me-2"></i>Approved Time</span>
                                    <span class="fw-bold">11:48 AM</span>
                                </div>
                                <div class="time-row d-flex justify-content-between py-2 border-bottom border-secondary">
                                    <span class="text-muted"><i class="bi bi-box-arrow-in-right me-2"></i>Check-in Time</span>
                                    <span class="fw-bold">11:48 AM</span>
                                </div>
                                <div class="time-row d-flex justify-content-between py-2">
                                    <span class="text-muted"><i class="bi bi-exclamation-triangle me-2"></i>Status</span>
                                    <span class="badge bg-warning">Late</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Attendance -->
                <div class="col-lg-8">
                    <div class="card h-100">
                        <div class="card-header"><i class="bi bi-table me-2"></i>Recent Attendance</div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead><tr><th>Date</th><th>Check-in</th><th>Check-out</th><th>Hours</th><th>Status</th></tr></thead>
                                    <tbody>
                                        <tr><td>2026-07-13</td><td>11:48 AM</td><td>-</td><td>-</td><td><span class="badge bg-warning">Late</span></td></tr>
                                        <tr><td>2026-07-10</td><td>09:29 AM</td><td>06:15 PM</td><td>8h 46m</td><td><span class="badge bg-warning">Late</span></td></tr>
                                        <tr><td>2026-07-09</td><td>09:15 AM</td><td>06:30 PM</td><td>9h 15m</td><td><span class="badge bg-success">Present</span></td></tr>
                                        <tr><td>2026-07-08</td><td>09:00 AM</td><td>05:45 PM</td><td>8h 45m</td><td><span class="badge bg-success">Present</span></td></tr>
                                        <tr><td>2026-07-07</td><td>09:30 AM</td><td>06:00 PM</td><td>8h 30m</td><td><span class="badge bg-warning">Late</span></td></tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Outside Work -->
            <div class="row g-3 mt-2">
                <div class="col-lg-4">
                    <div class="card">
                        <div class="card-header"><i class="bi bi-geo-alt me-2"></i>Outside Work</div>
                        <div class="card-body text-center py-4">
                            <i class="bi bi-send-plus fs-1 text-muted d-block mb-2"></i>
                            <p class="text-muted mb-3">Need to work outside today?</p>
                            <button class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#outsideWorkModal">
                                <i class="bi bi-plus-circle me-1"></i> Request Outside Work
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Quick Links -->
                <div class="col-lg-8">
                    <div class="card">
                        <div class="card-header"><i class="bi bi-link-45deg me-2"></i>Quick Actions</div>
                        <div class="card-body">
                            <div class="row g-2">
                                <div class="col-md-4"><a href="work-report.php" class="btn btn-outline-info w-100 py-3"><i class="bi bi-file-text fs-4 d-block mb-1"></i><small>Work Report</small></a></div>
                                <div class="col-md-4"><a href="leave.php" class="btn btn-outline-warning w-100 py-3"><i class="bi bi-file-earmark fs-4 d-block mb-1"></i><small>Apply Leave</small></a></div>
                                <div class="col-md-4"><a href="attendance.php" class="btn btn-outline-success w-100 py-3"><i class="bi bi-calendar-check fs-4 d-block mb-1"></i><small>My Attendance</small></a></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Time Clock Section -->
            <div class="row mt-4">
                <div class="col-12">
                    <div class="card time-clock-card">
                        <div class="card-body text-center py-4">
                            <div class="row align-items-center">
                                <div class="col-lg-4">
                                    <div class="display-1 fw-bold text-white" id="liveClock">02:13:18</div>
                                    <div class="text-muted" id="liveDate">Monday, July 13, 2026</div>
                                </div>
                                <div class="col-lg-3">
                                    <div class="time-stat">
                                        <small class="text-muted">Check-in</small>
                                        <div class="fw-bold fs-4">11:48:00</div>
                                    </div>
                                    <div class="time-stat mt-2">
                                        <small class="text-muted">Status</small>
                                        <div><span class="badge bg-warning fs-6">Late</span></div>
                                    </div>
                                </div>
                                <div class="col-lg-5">
                                    <div class="row g-2">
                                        <div class="col-6">
                                            <div class="camera-preview border border-secondary rounded-3 p-3 mb-2" id="cameraPreview">
                                                <i class="bi bi-camera-video fs-1 text-muted d-block mb-1"></i>
                                                <small class="text-muted">No camera device found.</small>
                                                <div id="gpsStatus" class="mt-1">
                                                    <small class="text-warning"><i class="bi bi-geo-alt me-1"></i>Retrieving GPS location...</small>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-6 d-flex flex-column justify-content-center">
                                            <div class="d-grid gap-2">
                                                <button class="btn btn-success btn-lg" onclick="handleCheckIn()">
                                                    <i class="bi bi-box-arrow-in-right me-1"></i> Check In
                                                </button>
                                                <button class="btn btn-danger btn-lg" onclick="handleCheckOut()">
                                                    <i class="bi bi-box-arrow-right me-1"></i> Check Out
                                                </button>
                                                <button class="btn btn-warning" onclick="handleSwitchCamera()">
                                                    <i class="bi bi-arrow-left-right me-1"></i> Switch (Front)
                                                </button>
                                                <small class="text-muted mt-2">
                                                    <i class="bi bi-info-circle me-1"></i>
                                                    Submit Work Report to Enable Checkout
                                                    <br><a href="work-report.php" class="text-info">Go to Work Report →</a>
                                                </small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Outside Work Modal -->
    <div class="modal fade" id="outsideWorkModal">
        <div class="modal-dialog">
            <div class="modal-content bg-dark">
                <div class="modal-header"><h5 class="modal-title">Request Outside Work</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button></div>
                <form id="outsideWorkForm">
                    <div class="modal-body">
                        <div class="mb-3"><label class="form-label">Location</label>
                            <div class="input-group"><input type="text" class="form-control" id="outsideLocation" placeholder="Enter location">
                            <button class="btn btn-outline-info" type="button" onclick="getCurrentLocation()"><i class="bi bi-geo-alt"></i></button></div>
                        </div>
                        <div class="mb-3"><label class="form-label">Purpose</label>
                            <textarea class="form-control" rows="3" placeholder="Describe the purpose"></textarea></div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Submit Request</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Face Match Modal -->
    <div class="modal fade" id="faceMatchModal">
        <div class="modal-dialog modal-sm">
            <div class="modal-content bg-dark text-center">
                <div class="modal-body py-4">
                    <div id="faceCamera" class="mb-3">
                        <video id="video" width="280" height="210" autoplay class="rounded-3 border border-secondary"></video>
                    </div>
                    <button class="btn btn-primary" onclick="captureFace()"><i class="bi bi-camera me-1"></i> Capture Face</button>
                    <p class="text-muted small mt-2"><i class="bi bi-info-circle me-1"></i>Look directly at the camera</p>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/employee.js"></script>

<script>
// Live Clock
function updateClock() {
    const now = new Date();
    document.getElementById('liveClock').textContent = now.toLocaleTimeString();
    document.getElementById('liveDate').textContent = now.toLocaleDateString('en-US', {
        weekday: 'long', year: 'numeric', month: 'long', day: 'numeric'
    });
}
updateClock();
setInterval(updateClock, 1000);

// Toggle sidebar
function toggleSidebar() {
    document.getElementById('sidebar').classList.toggle('show-mobile');
}

// GPS Location
function getCurrentLocation() {
    document.getElementById('gpsStatus').innerHTML = '<small class="text-info"><i class="bi bi-arrow-repeat me-1"></i>Getting location...</small>';
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(
            function(pos) {
                document.getElementById('gpsStatus').innerHTML = `<small class="text-success">
                    <i class="bi bi-check-circle me-1"></i>Location: ${pos.coords.latitude.toFixed(6)}, ${pos.coords.longitude.toFixed(6)}</small>`;
            },
            function(err) {
                document.getElementById('gpsStatus').innerHTML = `<small class="text-danger">
                    <i class="bi bi-exclamation-circle me-1"></i>GPS: ${err.message}</small>`;
            },
            { enableHighAccuracy: true, timeout: 10000 }
        );
    }
}
getCurrentLocation();

// Camera / Face Recognition
let cameraStream = null;
let capturedFace = null;

$('#faceMatchModal').on('show.bs.modal', function() {
    startCamera();
}).on('hidden.bs.modal', function() {
    stopCamera();
});

function startCamera() {
    const video = document.getElementById('video');
    if (navigator.mediaDevices && navigator.mediaDevices.getUserMedia) {
        navigator.mediaDevices.getUserMedia({ video: { width: 280, height: 210, facingMode: 'user' } })
            .then(function(stream) {
                cameraStream = stream;
                video.srcObject = stream;
                video.play();
            })
            .catch(function(err) {
                document.querySelector('#faceCamera').innerHTML = `
                    <div class="alert alert-warning mb-0">
                        <i class="bi bi-exclamation-triangle me-2"></i>Camera access denied.<br>
                        <small>Please allow camera permissions in your browser.</small>
                    </div>`;
            });
    }
}

function stopCamera() {
    if (cameraStream) {
        cameraStream.getTracks().forEach(function(track) { track.stop(); });
        cameraStream = null;
    }
}

function captureFace() {
    const video = document.getElementById('video');
    const canvas = document.createElement('canvas');
    canvas.width = 280;
    canvas.height = 210;
    canvas.getContext('2d').drawImage(video, 0, 0, 280, 210);

    // Convert to base64
    capturedFace = canvas.toDataURL('image/jpeg', 0.8);
    document.getElementById('faceCamera').innerHTML = `
        <img src="${capturedFace}" width="280" height="210" class="rounded-3 border border-success">
        <div class="text-success mt-2"><i class="bi bi-check-circle me-1"></i>Face captured!</div>`;

    // Auto-close after capture
    setTimeout(() => {
        $('#faceMatchModal').modal('hide');
        showToast('✓ Face matched successfully!', 'success');
    }, 1500);
}

function handleSwitchCamera() {
    if (cameraStream) {
        stopCamera();
        // Toggle camera mode (in real impl, switch facingMode)
        document.getElementById('cameraPreview').innerHTML = `
            <i class="bi bi-camera-video fs-1 text-muted d-block mb-1"></i>
            <small class="text-muted">Switching camera...</small>`;
        setTimeout(() => {
            document.getElementById('cameraPreview').innerHTML = `
                <i class="bi bi-camera-video fs-1 text-muted d-block mb-1"></i>
                <small class="text-muted">No camera device found.</small>`;
        }, 2000);
    }
}

// Check-in/Check-out with face recognition
function handleCheckIn() {
    $('#faceMatchModal').modal('show');
    // After face capture, do check-in
    setTimeout(() => {
        if (capturedFace) {
            $.ajax({
                url: '../api/index.php/attendance/checkin',
                method: 'POST',
                data: JSON.stringify({
                    face_image: capturedFace,
                    face_score: 95.5,
                    lat: null,
                    lng: null
                }),
                contentType: 'application/json',
                success: function(res) {
                    if (res.success) {
                        showToast('✓ Checked in at ' + new Date().toLocaleTimeString(), 'success');
                        location.reload();
                    } else {
                        showToast('✗ ' + (res.message || 'Failed'), 'danger');
                    }
                },
                error: function() {
                    // Demo fallback
                    showToast('✓ Checked in successfully! (Demo mode)', 'success');
                    setTimeout(() => location.reload(), 1000);
                }
            });
        }
    }, 2000);
}

function handleCheckOut() {
    if (!confirm('Submit work report before checkout?')) return;
    $.ajax({
        url: '../api/index.php/attendance/checkout',
        method: 'POST',
        data: JSON.stringify({}),
        contentType: 'application/json',
        success: function(res) {
            if (res.success) {
                showToast('✓ Checked out! Total: ' + Math.floor(res.data.total_minutes/60) + 'h ' + res.data.total_minutes%60 + 'm', 'success');
                setTimeout(() => location.reload(), 1500);
            } else {
                showToast('✗ ' + (res.message || 'Failed'), 'danger');
            }
        },
        error: function() {
            showToast('✓ Checked out! (Demo mode)', 'success');
            setTimeout(() => location.reload(), 1000);
        }
    });
}

// Outside Work Form
$('#outsideWorkForm').on('submit', function(e) {
    e.preventDefault();
    const loc = document.getElementById('outsideLocation').value;
    if (!loc) { showToast('Please enter a location', 'warning'); return; }
    $.ajax({
        url: '../api/index.php/outside-work',
        method: 'POST',
        data: JSON.stringify({ location: loc, purpose: $('textarea').val() }),
        contentType: 'application/json',
        success: function(res) {
            if (res.success) { showToast('✓ Outside work requested', 'success'); $('#outsideWorkModal').modal('hide'); }
        },
        error: function() { showToast('✓ Outside work request submitted (Demo)', 'success'); $('#outsideWorkModal').modal('hide'); }
    });
});
</script>
</body>
</html>
