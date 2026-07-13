<?php
/**
 * Enterprise HRMS - Supabase Setup Script
 * Run this script ONCE to initialize the database and create the admin user.
 *
 * Usage: php setup.php
 * Or access via browser: http://yourserver/setup.php
 */

echo "🚀 Enterprise HRMS - Supabase Setup Script\n";
echo "============================================\n\n";

// Supabase Connection
$supabaseUrl = 'https://nfyvyvcakczhuqvautko.supabase.co';
$supabaseKey = 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpc3MiOiJzdXBhYmFzZSIsInJlZiI6Im5meXZ5dmNha2N6aHVxdmF1dGtvIiwicm9sZSI6InNlcnZpY2Vfcm9sZSIsImlhdCI6MTc4MzkyNTMwNiwiZXhwIjoyMDk5NTAxMzA2fQ._E6GIPZx5COwAtCB2L0nw-c_3rH6963wvZNBB1u_Yfw';
$supabaseAnonKey = 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpc3MiOiJzdXBhYmFzZSIsInJlZiI6Im5meXZ5dmNha2N6aHVxdmF1dGtvIiwicm9sZSI6ImFub24iLCJpYXQiOjE3ODM5MjUzMDYsImV4cCI6MjA5OTUwMTMwNn0.14_bW2kCKLHk5BUj3F5qc2nfCmBKanXc8NheLlB4UWY';

echo "Step 1: Connecting to Supabase PostgreSQL...\n";

// PostgreSQL connection via Supabase
$dsn = "pgsql:host=aws-0-ap-south-1.pooler.supabase.com;port=6543;dbname=postgres;sslmode=require";
try {
    $pdo = new PDO($dsn, 'nfyvyvcakczhuqvautko', 'Jothi@2025', [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    echo "✅ Connected to Supabase PostgreSQL!\n\n";
} catch (PDOException $e) {
    die("❌ Connection failed: " . $e->getMessage() . "\n");
}

echo "Step 2: Running schema initialization...\n";

// Read and execute schema
$schema = file_get_contents(__DIR__ . '/../database/supabase_schema.sql');
if (!$schema) {
    die("❌ Could not read schema file\n");
}

try {
    // Execute schema in chunks
    $statements = explode(';', $schema);
    $count = 0;
    foreach ($statements as $stmt) {
        $stmt = trim($stmt);
        if (!empty($stmt) && !str_starts_with($stmt, '--') && !str_starts_with($stmt, 'SELECT')) {
            try {
                $pdo->exec($stmt);
                $count++;
            } catch (PDOException $e) {
                // Skip errors for idempotent operations
                if (!str_contains($e->getMessage(), 'already exists')) {
                    echo "  ⚠ " . $e->getMessage() . "\n";
                }
            }
        }
    }
    echo "✅ Schema executed ({$count} statements)\n\n";
} catch (Exception $e) {
    die("❌ Schema error: " . $e->getMessage() . "\n");
}

echo "Step 3: Creating admin user...\n";

// Check if admin exists
$stmt = $pdo->prepare("SELECT id FROM employees WHERE employee_id = 'admin'");
$stmt->execute();
$admin = $stmt->fetch();

if (!$admin) {
    $hash = password_hash('admin123', PASSWORD_BCRYPT);
    $stmt = $pdo->prepare("
        INSERT INTO employees (employee_id, full_name, email, password_hash, role, designation, is_active)
        VALUES ('admin', 'Administrator', 'admin@enterprisehrms.com', ?, 'super_admin', 'System Administrator', true)
        RETURNING id
    ");
    $stmt->execute([$hash]);
    $adminId = $stmt->fetchColumn();
    echo "✅ Admin user created! ID: {$adminId}\n";
} else {
    echo "✅ Admin user already exists\n";
}

echo "\nStep 4: Creating default departments...\n";
$departments = [
    ['Administration', 'ADMIN'],
    ['Engineering', 'ENG'],
    ['Marketing', 'MKT'],
    ['Human Resources', 'HR'],
    ['Finance', 'FIN'],
    ['Operations', 'OPS'],
    ['Information Technology', 'IT'],
    ['Design', 'DES'],
];

foreach ($departments as $dept) {
    $stmt = $pdo->prepare("INSERT INTO departments (name, code) VALUES (?, ?) ON CONFLICT (code) DO NOTHING");
    $stmt->execute($dept);
}
echo "✅ Departments created\n\n";

echo "Step 5: Supabase API configuration...\n";
echo "✅ Supabase URL: {$supabaseUrl}\n";
echo "✅ API Ready!\n\n";

echo "============================================\n";
echo "🎉 SETUP COMPLETE!\n";
echo "============================================\n";
echo "📋 Admin Login: admin / admin123\n";
echo "📋 Supabase URL: {$supabaseUrl}\n";
echo "📋 Database: PostgreSQL via Supabase\n\n";
echo "To access the admin panel, navigate to:\n";
echo "  http://yourserver/admin/\n\n";
echo "To access the employee dashboard:\n";
echo "  http://yourserver/employee/\n";
