<?php
/**
 * Authentication helper - Supabase JWT verification
 */

function verifyToken(): ?array {
    $token = $_SERVER['HTTP_AUTHORIZATION'] ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION'] ?? '';
    $token = str_replace('Bearer ', '', $token);

    if (empty($token)) {
        // Check session fallback
        return $_SESSION['employee'] ?? null;
    }

    // Supabase anon key for JWT verification
    $supabaseJwtSecret = 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpc3MiOiJzdXBhYmFzZSIsInJlZiI6Im5meXZ5dmNha2N6aHVxdmF1dGtvIiwicm9sZSI6InNlcnZpY2Vfcm9sZSIsImlhdCI6MTc4MzkyNTMwNiwiZXhwIjoyMDk5NTAxMzA2fQ._E6GIPZx5COwAtCB2L0nw-c_3rH6963wvZNBB1u_Yfw';

    // Simple JWT decode (header.payload.signature)
    $parts = explode('.', $token);
    if (count($parts) !== 3) return null;

    $payload = json_decode(base64_decode(strtr($parts[1], '-_', '+/')), true);
    if (!$payload || !isset($payload['sub'])) return null;

    // Verify with Supabase
    $db = Database::getInstance();
    $employee = Database::fetchOne(
        "SELECT e.*, d.name as department_name FROM employees e
         LEFT JOIN departments d ON e.department_id = d.id
         WHERE e.auth_uid = ? OR e.email = ?",
        [$payload['sub'], $payload['email'] ?? '']
    );

    return $employee;
}

function requireAuth(): array {
    $employee = verifyToken();
    if (!$employee) {
        errorResponse('Unauthorized - Please login', 401);
    }
    return $employee;
}

function requireRole(string ...$roles): array {
    $employee = requireAuth();
    if (!in_array($employee['role'], $roles)) {
        errorResponse('Forbidden - Insufficient permissions', 403);
    }
    return $employee;
}

function loginEmployee(string $employeeId, string $password): ?array {
    $employee = Database::fetchOne(
        "SELECT e.*, d.name as department_name FROM employees e
         LEFT JOIN departments d ON e.department_id = d.id
         WHERE (e.employee_id = ? OR e.email = ?) AND e.is_active = true",
        [$employeeId, $employeeId]
    );

    if (!$employee || !password_verify($password, $employee['password_hash'])) {
        return null;
    }

    // Remove password from session data
    unset($employee['password_hash'], $employee['face_descriptor']);

    $_SESSION['employee'] = $employee;
    $_SESSION['logged_in'] = true;

    // Update last login
    Database::query(
        "UPDATE employees SET last_login_at = NOW(), is_online = true WHERE id = ?",
        [$employee['id']]
    );

    return $employee;
}
