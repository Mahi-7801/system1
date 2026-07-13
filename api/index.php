<?php
/**
 * Enterprise HRMS - API Router
 */
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/auth.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(200); exit; }

$method = $_SERVER['REQUEST_METHOD'];
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$uri = '/' . trim(str_replace(['/api', '/index.php'], '', $uri), '/');
$body = json_decode(file_get_contents('php://input'), true) ?? [];
$query = $_GET;

try {
    // PUBLIC ROUTES
    if ($uri === '/login' && $method === 'POST') {
        $emp = loginEmployee($body['employee_id'] ?? '', $body['password'] ?? '');
        if (!$emp) errorResponse('Invalid credentials', 401);
        successResponse('Login successful', $emp);
    }

    if ($uri === '/health') {
        successResponse('API is running', ['version' => '2.0', 'time' => date('Y-m-d H:i:s')]);
    }

    // PROTECTED ROUTES
    $employee = requireAuth();
    $empId = $employee['id'];
    $isAdmin = in_array($employee['role'], ['super_admin', 'admin', 'hr']);

    // --- DASHBOARD ---
    if ($uri === '/dashboard/summary' && $method === 'GET') {
        $totalEmp = Database::fetchOne("SELECT COUNT(*) as c FROM employees WHERE is_active = true");
        $onlineEmp = Database::fetchOne("SELECT COUNT(*) as c FROM employees WHERE is_online = true");
        $todayAtt = Database::fetchOne("SELECT COUNT(*) as c FROM attendance WHERE date = CURRENT_DATE AND status IN ('present','late')");
        $totalProjects = Database::fetchOne("SELECT COUNT(*) as c FROM projects WHERE status = 'active'");
        $pendingLeaves = Database::fetchOne("SELECT COUNT(*) as c FROM leave_requests WHERE status = 'pending'");

        // Recent attendance
        $recentAttendance = Database::fetchAll(
            "SELECT a.*, e.full_name, e.employee_id FROM attendance a
             JOIN employees e ON a.employee_id = e.id
             WHERE a.date = CURRENT_DATE ORDER BY a.check_in DESC LIMIT 10"
        );

        successResponse('Dashboard data', [
            'total_employees' => (int)($totalEmp['c'] ?? 0),
            'online_now' => (int)($onlineEmp['c'] ?? 0),
            'present_today' => (int)($todayAtt['c'] ?? 0),
            'active_projects' => (int)($totalProjects['c'] ?? 0),
            'pending_leaves' => (int)($pendingLeaves['c'] ?? 0),
            'recent_attendance' => $recentAttendance
        ]);
    }

    // --- EMPLOYEES ---
    if ($uri === '/employees' && $method === 'GET') {
        $employees = Database::fetchAll(
            "SELECT e.id, e.employee_id, e.full_name, e.email, e.phone, e.designation,
                    e.role, e.is_active, e.is_online, e.joining_date, e.salary,
                    d.name as department_name
             FROM employees e LEFT JOIN departments d ON e.department_id = d.id
             WHERE e.is_active = true ORDER BY e.full_name"
        );
        successResponse('Employees list', $employees);
    }

    if ($uri === '/employees' && $method === 'POST') {
        requireRole('super_admin', 'admin');
        $hash = password_hash($body['password'] ?? 'default123', PASSWORD_BCRYPT);
        $id = Database::insert('employees', [
            'employee_id' => $body['employee_id'],
            'full_name' => $body['full_name'],
            'email' => $body['email'],
            'phone' => $body['phone'] ?? '',
            'password_hash' => $hash,
            'department_id' => $body['department_id'] ?? null,
            'designation' => $body['designation'] ?? '',
            'role' => $body['role'] ?? 'employee',
            'joining_date' => $body['joining_date'] ?? null,
            'salary' => $body['salary'] ?? 0,
            'bank_name' => $body['bank_name'] ?? '',
            'account_number' => $body['account_number'] ?? '',
            'ifsc_code' => $body['ifsc_code'] ?? ''
        ]);
        successResponse('Employee created', ['id' => $id]);
    }

    if (preg_match('#^/employees/([a-f0-9-]+)$#', $uri, $m) && $method === 'GET') {
        $emp = Database::fetchOne(
            "SELECT e.*, d.name as department_name FROM employees e
             LEFT JOIN departments d ON e.department_id = d.id WHERE e.id = ?",
            [$m[1]]
        );
        if (!$emp) errorResponse('Not found', 404);
        unset($emp['password_hash'], $emp['face_descriptor']);

        // Get attendance this month
        $emp['attendance_this_month'] = Database::fetchAll(
            "SELECT date, check_in, check_out, status, total_working_minutes FROM attendance
             WHERE employee_id = ? AND date >= date_trunc('month', CURRENT_DATE) ORDER BY date",
            [$m[1]]
        );

        // Get salary
        $emp['salary_records'] = Database::fetchAll(
            "SELECT * FROM salary_records WHERE employee_id = ? ORDER BY month DESC LIMIT 6",
            [$m[1]]
        );

        successResponse('Employee details', $emp);
    }

    // --- ATTENDANCE ---
    if ($uri === '/attendance/checkin' && $method === 'POST') {
        $today = date('Y-m-d');
        $existing = Database::fetchOne(
            "SELECT id FROM attendance WHERE employee_id = ? AND date = CURRENT_DATE",
            [$empId]
        );
        if ($existing) errorResponse('Already checked in today', 400);

        $shift = Database::fetchOne(
            "SELECT s.* FROM employee_shifts es JOIN shifts s ON es.shift_id = s.id
             WHERE es.employee_id = ? AND es.is_active = true LIMIT 1",
            [$empId]
        );
        if (!$shift) $shift = ['start_time' => '09:00', 'grace_period_minutes' => 15];

        $checkInTime = date('H:i:s');
        $lateMinutes = 0;
        $status = 'present';
        if ($checkInTime > $shift['start_time']) {
            $lateMinutes = (strtotime($checkInTime) - strtotime($shift['start_time'])) / 60;
            if ($lateMinutes > ($shift['grace_period_minutes'] ?? 15)) {
                $status = 'late';
            }
        }

        $attId = Database::insert('attendance', [
            'employee_id' => $empId,
            'date' => $today,
            'check_in' => date('Y-m-d H:i:s'),
            'status' => $status,
            'late_minutes' => (int)$lateMinutes,
            'check_in_lat' => $body['lat'] ?? null,
            'check_in_lng' => $body['lng'] ?? null,
            'check_in_ip' => $_SERVER['REMOTE_ADDR'] ?? null,
            'check_in_face_image' => $body['face_image'] ?? null,
            'face_match_score' => $body['face_score'] ?? null
        ]);

        successResponse('Check-in recorded', [
            'id' => $attId,
            'status' => $status,
            'time' => date('H:i:s'),
            'late_minutes' => (int)$lateMinutes
        ]);
    }

    if ($uri === '/attendance/checkout' && $method === 'POST') {
        $att = Database::fetchOne(
            "SELECT id, check_in FROM attendance WHERE employee_id = ? AND date = CURRENT_DATE AND check_out IS NULL",
            [$empId]
        );
        if (!$att) errorResponse('No active check-in found', 400);

        $checkIn = strtotime($att['check_in']);
        $checkOut = time();
        $totalMinutes = (int)(($checkOut - $checkIn) / 60);

        Database::update('attendance', [
            'check_out' => date('Y-m-d H:i:s'),
            'total_working_minutes' => $totalMinutes,
            'check_out_lat' => $body['lat'] ?? null,
            'check_out_lng' => $body['lng'] ?? null,
            'check_out_face_image' => $body['face_image'] ?? null
        ], "id = ?", ['id' => $att['id']]);

        successResponse('Check-out recorded', ['total_minutes' => $totalMinutes]);
    }

    if ($uri === '/attendance/my' && $method === 'GET') {
        $month = $query['month'] ?? date('Y-m');
        $attendance = Database::fetchAll(
            "SELECT * FROM attendance WHERE employee_id = ?
             AND to_char(date, 'YYYY-MM') = ? ORDER BY date DESC",
            [$empId, $month]
        );
        successResponse('My attendance', $attendance);
    }

    // --- LEAVE ---
    if ($uri === '/leaves' && $method === 'POST') {
        Database::insert('leave_requests', [
            'employee_id' => $empId,
            'leave_type' => $body['leave_type'],
            'start_date' => $body['start_date'],
            'end_date' => $body['end_date'],
            'reason' => $body['reason'] ?? ''
        ]);

        // Notify admin
        $admins = Database::fetchAll("SELECT id FROM employees WHERE role IN ('super_admin','admin')");
        foreach ($admins as $admin) {
            Database::insert('notifications', [
                'employee_id' => $admin['id'],
                'title' => 'New Leave Request',
                'message' => $employee['full_name'] . ' requested ' . $body['leave_type'] . ' leave',
                'type' => 'alert'
            ]);
        }

        successResponse('Leave request submitted');
    }

    if ($uri === '/leaves/my' && $method === 'GET') {
        $leaves = Database::fetchAll(
            "SELECT l.*, a.full_name as approver_name FROM leave_requests l
             LEFT JOIN employees a ON l.approved_by = a.id
             WHERE l.employee_id = ? ORDER BY l.created_at DESC",
            [$empId]
        );
        successResponse('My leaves', $leaves);
    }

    if (preg_match('#^/leaves/([a-f0-9-]+)/(approve|reject)$#', $uri, $m) && $method === 'PUT') {
        requireRole('super_admin', 'admin', 'hr');
        $status = $m[2] === 'approve' ? 'approved' : 'rejected';
        Database::update('leave_requests', [
            'status' => $status,
            'approved_by' => $empId,
            'approved_at' => date('Y-m-d H:i:s')
        ], "id = ?", ['id' => $m[1]]);

        // Notify employee
        $leave = Database::fetchOne("SELECT employee_id FROM leave_requests WHERE id = ?", [$m[1]]);
        if ($leave) {
            Database::insert('notifications', [
                'employee_id' => $leave['employee_id'],
                'title' => 'Leave ' . ucfirst($status),
                'message' => 'Your leave request has been ' . $status,
                'type' => $status === 'approved' ? 'success' : 'error'
            ]);
        }

        successResponse('Leave ' . $status);
    }

    if ($uri === '/leaves/pending' && $method === 'GET') {
        requireRole('super_admin', 'admin', 'hr');
        $leaves = Database::fetchAll(
            "SELECT l.*, e.full_name, e.employee_id, e.designation, d.name as department
             FROM leave_requests l JOIN employees e ON l.employee_id = e.id
             LEFT JOIN departments d ON e.department_id = d.id
             WHERE l.status = 'pending' ORDER BY l.created_at DESC"
        );
        successResponse('Pending leaves', $leaves);
    }

    // --- WORK REPORTS ---
    if ($uri === '/work-reports' && $method === 'POST') {
        Database::insert('work_reports', [
            'employee_id' => $empId,
            'report_date' => $body['report_date'] ?? date('Y-m-d'),
            'project_id' => $body['project_id'] ?? null,
            'task_description' => $body['task_description'],
            'hours_worked' => $body['hours_worked'] ?? 0
        ]);
        successResponse('Work report submitted');
    }

    if ($uri === '/work-reports/my' && $method === 'GET') {
        $reports = Database::fetchAll(
            "SELECT wr.*, p.name as project_name FROM work_reports wr
             LEFT JOIN projects p ON wr.project_id = p.id
             WHERE wr.employee_id = ? ORDER BY wr.report_date DESC LIMIT 30",
            [$empId]
        );
        successResponse('My work reports', $reports);
    }

    // --- PROJECTS ---
    if ($uri === '/projects' && $method === 'GET') {
        $projects = Database::fetchAll(
            "SELECT p.*, d.name as department_name,
                    (SELECT COUNT(*) FROM project_assignments WHERE project_id = p.id) as team_size
             FROM projects p LEFT JOIN departments d ON p.department_id = d.id
             WHERE p.is_active = true ORDER BY p.created_at DESC"
        );
        successResponse('Projects', $projects);
    }

    // --- NOTIFICATIONS ---
    if ($uri === '/notifications' && $method === 'GET') {
        $notifs = Database::fetchAll(
            "SELECT * FROM notifications WHERE employee_id = ? ORDER BY created_at DESC LIMIT 20",
            [$empId]
        );
        $unread = Database::fetchOne(
            "SELECT COUNT(*) as c FROM notifications WHERE employee_id = ? AND is_read = false",
            [$empId]
        );
        successResponse('Notifications', ['items' => $notifs, 'unread' => (int)($unread['c'] ?? 0)]);
    }

    if ($uri === '/notifications/read' && $method === 'POST') {
        Database::query(
            "UPDATE notifications SET is_read = true WHERE employee_id = ?",
            [$empId]
        );
        successResponse('All marked read');
    }

    // --- SALARY ---
    if ($uri === '/salary/my' && $method === 'GET') {
        $salary = Database::fetchAll(
            "SELECT * FROM salary_records WHERE employee_id = ? ORDER BY month DESC",
            [$empId]
        );
        $current = Database::fetchOne(
            "SELECT salary, bank_name, account_number, ifsc_code FROM employees WHERE id = ?",
            [$empId]
        );
        successResponse('Salary info', ['records' => $salary, 'current' => $current]);
    }

    // --- DOCUMENTS ---
    if ($uri === '/documents/my' && $method === 'GET') {
        $docs = Database::fetchAll(
            "SELECT id, title, file_type, file_size, category, is_verified, uploaded_at
             FROM documents WHERE employee_id = ? ORDER BY uploaded_at DESC",
            [$empId]
        );
        successResponse('My documents', $docs);
    }

    // --- ANNOUNCEMENTS ---
    if ($uri === '/announcements' && $method === 'GET') {
        $announce = Database::fetchAll(
            "SELECT a.*, e.full_name as posted_by_name
             FROM announcements a LEFT JOIN employees e ON a.posted_by = e.id
             WHERE a.is_active = true AND (a.expires_at IS NULL OR a.expires_at > NOW())
             ORDER BY a.created_at DESC"
        );
        successResponse('Announcements', $announce);
    }

    // --- OUTSIDE WORK ---
    if ($uri === '/outside-work' && $method === 'POST') {
        Database::insert('outside_work', [
            'employee_id' => $empId,
            'location_description' => $body['location'] ?? '',
            'lat' => $body['lat'] ?? null,
            'lng' => $body['lng'] ?? null,
            'purpose' => $body['purpose'] ?? ''
        ]);
        successResponse('Outside work requested');
    }

    // --- DASHBOARD STATS (Employee) ---
    if ($uri === '/dashboard/my' && $method === 'GET') {
        $today = Database::fetchOne(
            "SELECT * FROM attendance WHERE employee_id = ? AND date = CURRENT_DATE",
            [$empId]
        );
        $monthAtt = Database::fetchOne(
            "SELECT COUNT(*) as total,
                    SUM(CASE WHEN status IN ('present','late') THEN 1 ELSE 0 END) as present,
                    SUM(CASE WHEN status = 'late' THEN 1 ELSE 0 END) as late_days
             FROM attendance WHERE employee_id = ?
             AND date >= date_trunc('month', CURRENT_DATE)",
            [$empId]
        );
        $pendingReports = Database::fetchOne(
            "SELECT COUNT(*) as c FROM work_reports
             WHERE employee_id = ? AND report_date = CURRENT_DATE",
            [$empId]
        );
        $leaveBalance = Database::fetchOne(
            "SELECT COUNT(*) as taken FROM leave_requests
             WHERE employee_id = ? AND status = 'approved'
             AND date_part('year', start_date) = date_part('year', CURRENT_DATE)",
            [$empId]
        );

        successResponse('Dashboard', [
            'today' => $today,
            'monthly' => $monthAtt,
            'pending_report' => (int)($pendingReports['c'] ?? 0) === 0,
            'leaves_taken' => (int)($leaveBalance['taken'] ?? 0),
            'employee_name' => $employee['full_name'],
            'designation' => $employee['designation'],
            'department' => $employee['department_name']
        ]);
    }

    // --- DEPARTMENTS ---
    if ($uri === '/departments' && $method === 'GET') {
        $depts = Database::fetchAll("SELECT * FROM departments WHERE is_active = true ORDER BY name");
        successResponse('Departments', $depts);
    }

    // Fallback
    errorResponse('Route not found: ' . $method . ' ' . $uri, 404);

} catch (Exception $e) {
    errorResponse('Server error: ' . $e->getMessage(), 500);
}
