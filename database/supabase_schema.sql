-- ============================================================================
-- Enterprise HRMS - Supabase/PostgreSQL Schema
-- Compatible with Supabase PostgreSQL 15+
-- ============================================================================

-- Enable UUID generation
CREATE EXTENSION IF NOT EXISTS "uuid-ossp";
CREATE EXTENSION IF NOT EXISTS "pgcrypto";

-- ============================================================================
-- DEPARTMENTS
-- ============================================================================
CREATE TABLE departments (
    id UUID PRIMARY KEY DEFAULT uuid_generate_v4(),
    name VARCHAR(100) NOT NULL,
    code VARCHAR(20) NOT NULL UNIQUE,
    description TEXT,
    manager_id UUID,
    is_active BOOLEAN DEFAULT true,
    created_at TIMESTAMPTZ DEFAULT NOW(),
    updated_at TIMESTAMPTZ DEFAULT NOW()
);

-- ============================================================================
-- EMPLOYEES (core table - links to Supabase Auth)
-- ============================================================================
CREATE TABLE employees (
    id UUID PRIMARY KEY DEFAULT uuid_generate_v4(),
    employee_id VARCHAR(20) NOT NULL UNIQUE,
    full_name VARCHAR(200) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    phone VARCHAR(20),
    password_hash VARCHAR(255) NOT NULL,
    department_id UUID REFERENCES departments(id) ON DELETE SET NULL,
    designation VARCHAR(100),
    role VARCHAR(20) CHECK (role IN ('super_admin','admin','manager','hr','employee')) DEFAULT 'employee',
    profile_image TEXT,
    face_image TEXT,
    face_descriptor JSONB,
    joining_date DATE,
    salary DECIMAL(12,2) DEFAULT 0,
    bank_name VARCHAR(100),
    account_number VARCHAR(50),
    ifsc_code VARCHAR(20),
    is_active BOOLEAN DEFAULT true,
    is_online BOOLEAN DEFAULT false,
    last_login_at TIMESTAMPTZ,
    auth_uid UUID, -- Links to Supabase Auth (set manually or via trigger)
    created_at TIMESTAMPTZ DEFAULT NOW(),
    updated_at TIMESTAMPTZ DEFAULT NOW()
);

-- ============================================================================
-- PROJECTS
-- ============================================================================
CREATE TABLE projects (
    id UUID PRIMARY KEY DEFAULT uuid_generate_v4(),
    name VARCHAR(200) NOT NULL,
    description TEXT,
    department_id UUID REFERENCES departments(id) ON DELETE SET NULL,
    manager_id UUID REFERENCES employees(id) ON DELETE SET NULL,
    start_date DATE,
    end_date DATE,
    status VARCHAR(20) CHECK (status IN ('active','completed','on_hold','cancelled')) DEFAULT 'active',
    priority VARCHAR(10) CHECK (priority IN ('low','medium','high','urgent')) DEFAULT 'medium',
    is_active BOOLEAN DEFAULT true,
    created_at TIMESTAMPTZ DEFAULT NOW(),
    updated_at TIMESTAMPTZ DEFAULT NOW()
);

-- ============================================================================
-- PROJECT ASSIGNMENTS
-- ============================================================================
CREATE TABLE project_assignments (
    id UUID PRIMARY KEY DEFAULT uuid_generate_v4(),
    project_id UUID REFERENCES projects(id) ON DELETE CASCADE,
    employee_id UUID REFERENCES employees(id) ON DELETE CASCADE,
    role VARCHAR(100),
    hours_allocated DECIMAL(6,2),
    created_at TIMESTAMPTZ DEFAULT NOW(),
    UNIQUE(project_id, employee_id)
);

-- ============================================================================
-- ATTENDANCE (with face & GPS verification)
-- ============================================================================
CREATE TABLE attendance (
    id UUID PRIMARY KEY DEFAULT uuid_generate_v4(),
    employee_id UUID NOT NULL REFERENCES employees(id) ON DELETE CASCADE,
    date DATE NOT NULL DEFAULT CURRENT_DATE,
    check_in TIMESTAMPTZ,
    check_out TIMESTAMPTZ,
    check_in_face_image TEXT,
    check_out_face_image TEXT,
    face_match_score DECIMAL(5,2),
    check_in_lat DECIMAL(10,7),
    check_in_lng DECIMAL(10,7),
    check_out_lat DECIMAL(10,7),
    check_out_lng DECIMAL(10,7),
    check_in_ip VARCHAR(45),
    check_out_ip VARCHAR(45),
    status VARCHAR(20) CHECK (status IN ('present','absent','late','half_day','weekend','holiday','leave')) DEFAULT 'absent',
    late_minutes INT DEFAULT 0,
    early_leave_minutes INT DEFAULT 0,
    total_working_minutes INT DEFAULT 0,
    is_verified BOOLEAN DEFAULT false,
    verified_by UUID REFERENCES employees(id) ON DELETE SET NULL,
    notes TEXT,
    created_at TIMESTAMPTZ DEFAULT NOW(),
    updated_at TIMESTAMPTZ DEFAULT NOW(),
    UNIQUE(employee_id, date)
);

-- ============================================================================
-- FACE LOCATIONS (registered face checkpoints)
-- ============================================================================
CREATE TABLE face_locations (
    id UUID PRIMARY KEY DEFAULT uuid_generate_v4(),
    name VARCHAR(200) NOT NULL,
    address TEXT,
    lat DECIMAL(10,7) NOT NULL,
    lng DECIMAL(10,7) NOT NULL,
    radius_meters INT DEFAULT 100,
    is_active BOOLEAN DEFAULT true,
    created_at TIMESTAMPTZ DEFAULT NOW()
);

-- ============================================================================
-- WORK REPORTS
-- ============================================================================
CREATE TABLE work_reports (
    id UUID PRIMARY KEY DEFAULT uuid_generate_v4(),
    employee_id UUID NOT NULL REFERENCES employees(id) ON DELETE CASCADE,
    report_date DATE NOT NULL DEFAULT CURRENT_DATE,
    project_id UUID REFERENCES projects(id) ON DELETE SET NULL,
    task_description TEXT,
    hours_worked DECIMAL(5,2),
    status VARCHAR(20) CHECK (status IN ('pending','approved','rejected')) DEFAULT 'pending',
    reviewed_by UUID REFERENCES employees(id) ON DELETE SET NULL,
    reviewed_at TIMESTAMPTZ,
    created_at TIMESTAMPTZ DEFAULT NOW(),
    updated_at TIMESTAMPTZ DEFAULT NOW()
);

-- ============================================================================
-- LEAVE REQUESTS
-- ============================================================================
CREATE TABLE leave_requests (
    id UUID PRIMARY KEY DEFAULT uuid_generate_v4(),
    employee_id UUID NOT NULL REFERENCES employees(id) ON DELETE CASCADE,
    leave_type VARCHAR(20) CHECK (leave_type IN ('annual','sick','personal','maternity','paternity','other')) NOT NULL,
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    total_days INT GENERATED ALWAYS AS ((end_date - start_date + 1)) STORED,
    reason TEXT,
    status VARCHAR(20) CHECK (status IN ('pending','approved','rejected','cancelled')) DEFAULT 'pending',
    approved_by UUID REFERENCES employees(id) ON DELETE SET NULL,
    approved_at TIMESTAMPTZ,
    rejection_reason TEXT,
    created_at TIMESTAMPTZ DEFAULT NOW(),
    updated_at TIMESTAMPTZ DEFAULT NOW()
);

-- ============================================================================
-- HOLIDAYS
-- ============================================================================
CREATE TABLE holidays (
    id UUID PRIMARY KEY DEFAULT uuid_generate_v4(),
    name VARCHAR(200) NOT NULL,
    holiday_date DATE NOT NULL,
    is_recurring BOOLEAN DEFAULT false,
    is_active BOOLEAN DEFAULT true,
    created_at TIMESTAMPTZ DEFAULT NOW()
);

-- ============================================================================
-- SHIFTS
-- ============================================================================
CREATE TABLE shifts (
    id UUID PRIMARY KEY DEFAULT uuid_generate_v4(),
    name VARCHAR(100) NOT NULL,
    start_time TIME NOT NULL,
    end_time TIME NOT NULL,
    grace_period_minutes INT DEFAULT 15,
    late_threshold_minutes INT DEFAULT 30,
    is_active BOOLEAN DEFAULT true,
    created_at TIMESTAMPTZ DEFAULT NOW()
);

-- ============================================================================
-- EMPLOYEE SHIFTS
-- ============================================================================
CREATE TABLE employee_shifts (
    id UUID PRIMARY KEY DEFAULT uuid_generate_v4(),
    employee_id UUID NOT NULL REFERENCES employees(id) ON DELETE CASCADE,
    shift_id UUID NOT NULL REFERENCES shifts(id) ON DELETE CASCADE,
    effective_from DATE NOT NULL,
    effective_to DATE,
    is_active BOOLEAN DEFAULT true,
    created_at TIMESTAMPTZ DEFAULT NOW(),
    UNIQUE(employee_id, effective_from)
);

-- ============================================================================
-- ANNOUNCEMENTS
-- ============================================================================
CREATE TABLE announcements (
    id UUID PRIMARY KEY DEFAULT uuid_generate_v4(),
    title VARCHAR(300) NOT NULL,
    content TEXT,
    priority VARCHAR(10) CHECK (priority IN ('low','normal','high','urgent')) DEFAULT 'normal',
    posted_by UUID REFERENCES employees(id) ON DELETE SET NULL,
    department_id UUID REFERENCES departments(id) ON DELETE SET NULL,
    is_active BOOLEAN DEFAULT true,
    expires_at TIMESTAMPTZ,
    created_at TIMESTAMPTZ DEFAULT NOW()
);

-- ============================================================================
-- DOCUMENTS
-- ============================================================================
CREATE TABLE documents (
    id UUID PRIMARY KEY DEFAULT uuid_generate_v4(),
    employee_id UUID REFERENCES employees(id) ON DELETE CASCADE,
    title VARCHAR(300) NOT NULL,
    file_path TEXT NOT NULL,
    file_type VARCHAR(50),
    file_size INT,
    category VARCHAR(50) CHECK (category IN ('contract','id_proof','education','certification','other')) DEFAULT 'other',
    is_verified BOOLEAN DEFAULT false,
    uploaded_at TIMESTAMPTZ DEFAULT NOW()
);

-- ============================================================================
-- SALARY RECORDS
-- ============================================================================
CREATE TABLE salary_records (
    id UUID PRIMARY KEY DEFAULT uuid_generate_v4(),
    employee_id UUID NOT NULL REFERENCES employees(id) ON DELETE CASCADE,
    month DATE NOT NULL,
    basic_pay DECIMAL(12,2) DEFAULT 0,
    hra DECIMAL(12,2) DEFAULT 0,
    da DECIMAL(12,2) DEFAULT 0,
    ta DECIMAL(12,2) DEFAULT 0,
    bonus DECIMAL(12,2) DEFAULT 0,
    deductions DECIMAL(12,2) DEFAULT 0,
    tax DECIMAL(12,2) DEFAULT 0,
    net_salary DECIMAL(12,2) GENERATED ALWAYS AS (basic_pay + hra + da + ta + bonus - deductions - tax) STORED,
    status VARCHAR(20) CHECK (status IN ('pending','processed','paid','cancelled')) DEFAULT 'pending',
    paid_at TIMESTAMPTZ,
    created_at TIMESTAMPTZ DEFAULT NOW(),
    updated_at TIMESTAMPTZ DEFAULT NOW(),
    UNIQUE(employee_id, month)
);

-- ============================================================================
-- OUTSIDE WORK REQUESTS
-- ============================================================================
CREATE TABLE outside_work (
    id UUID PRIMARY KEY DEFAULT uuid_generate_v4(),
    employee_id UUID NOT NULL REFERENCES employees(id) ON DELETE CASCADE,
    date DATE NOT NULL DEFAULT CURRENT_DATE,
    location_description TEXT,
    lat DECIMAL(10,7),
    lng DECIMAL(10,7),
    purpose TEXT,
    status VARCHAR(20) CHECK (status IN ('pending','approved','rejected')) DEFAULT 'pending',
    approved_by UUID REFERENCES employees(id) ON DELETE SET NULL,
    approved_at TIMESTAMPTZ,
    created_at TIMESTAMPTZ DEFAULT NOW()
);

-- ============================================================================
-- ACTIVITY LOGS
-- ============================================================================
CREATE TABLE activity_logs (
    id BIGSERIAL PRIMARY KEY,
    employee_id UUID REFERENCES employees(id) ON DELETE CASCADE,
    action VARCHAR(100) NOT NULL,
    entity_type VARCHAR(50),
    entity_id UUID,
    old_values JSONB,
    new_values JSONB,
    ip_address VARCHAR(45),
    user_agent TEXT,
    logged_at TIMESTAMPTZ DEFAULT NOW()
);

-- ============================================================================
-- NOTIFICATIONS
-- ============================================================================
CREATE TABLE notifications (
    id UUID PRIMARY KEY DEFAULT uuid_generate_v4(),
    employee_id UUID NOT NULL REFERENCES employees(id) ON DELETE CASCADE,
    title VARCHAR(300) NOT NULL,
    message TEXT,
    type VARCHAR(20) CHECK (type IN ('info','warning','success','error','alert')) DEFAULT 'info',
    is_read BOOLEAN DEFAULT false,
    link TEXT,
    created_at TIMESTAMPTZ DEFAULT NOW()
);

-- ============================================================================
-- SYSTEM SETTINGS
-- ============================================================================
CREATE TABLE settings (
    id UUID PRIMARY KEY DEFAULT uuid_generate_v4(),
    setting_key VARCHAR(100) NOT NULL UNIQUE,
    setting_value JSONB NOT NULL,
    setting_group VARCHAR(50) DEFAULT 'general',
    description TEXT,
    created_at TIMESTAMPTZ DEFAULT NOW(),
    updated_at TIMESTAMPTZ DEFAULT NOW()
);

-- ============================================================================
-- INDEXES
-- ============================================================================
CREATE INDEX idx_employees_dept ON employees(department_id);
CREATE INDEX idx_employees_role ON employees(role);
CREATE INDEX idx_attendance_emp_date ON attendance(employee_id, date);
CREATE INDEX idx_attendance_date ON attendance(date);
CREATE INDEX idx_attendance_status ON attendance(status);
CREATE INDEX idx_leave_employee ON leave_requests(employee_id);
CREATE INDEX idx_leave_status ON leave_requests(status);
CREATE INDEX idx_work_reports_employee ON work_reports(employee_id, report_date);
CREATE INDEX idx_notifications_employee ON notifications(employee_id, is_read);
CREATE INDEX idx_activity_logged_at ON activity_logs(logged_at);
CREATE INDEX idx_salary_employee ON salary_records(employee_id, month);
CREATE INDEX idx_projects_status ON projects(status);
CREATE INDEX idx_announcements_active ON announcements(is_active);

-- ============================================================================
-- DEFAULT DATA
-- ============================================================================

-- Default Departments
INSERT INTO departments (name, code, description) VALUES
('Administration', 'ADMIN', 'System Administration'),
('Information Technology', 'IT', 'Information Technology'),
('Human Resources', 'HR', 'Human Resources'),
('Finance', 'FIN', 'Finance & Accounting'),
('Engineering', 'ENG', 'Engineering Department'),
('Marketing', 'MKT', 'Marketing & Sales'),
('Operations', 'OPS', 'Operations');

-- Default Shifts
INSERT INTO shifts (name, start_time, end_time) VALUES
('Morning Shift', '09:00', '18:00'),
('Evening Shift', '14:00', '23:00'),
('Night Shift', '22:00', '07:00');

-- Default Settings
INSERT INTO settings (setting_key, setting_value, setting_group, description) VALUES
('company_name', '"Enterprise HRMS"', 'general', 'Company name'),
('timezone', '"Asia/Kolkata"', 'general', 'Default timezone'),
('work_start_time', '"09:00"', 'work_hours', 'Work start time'),
('work_end_time', '"18:00"', 'work_hours', 'Work end time'),
('late_threshold_minutes', '15', 'attendance', 'Minutes before marking late'),
('half_day_hours', '4', 'attendance', 'Minimum hours for half day'),
('full_day_hours', '8', 'attendance', 'Minimum hours for full day'),
('face_recognition_enabled', 'true', 'attendance', 'Enable face recognition'),
('gps_tracking_enabled', 'true', 'attendance', 'Enable GPS tracking'),
('allow_outside_work', 'true', 'attendance', 'Allow outside work requests');

-- Holidays 2026
INSERT INTO holidays (name, holiday_date) VALUES
('New Year', '2026-01-01'),
('Republic Day', '2026-01-26'),
('Holi', '2026-03-25'),
('Good Friday', '2026-04-18'),
('Independence Day', '2026-08-15'),
('Gandhi Jayanti', '2026-10-02'),
('Diwali', '2026-11-01'),
('Christmas', '2026-12-25');

-- ============================================================================
-- AUTO-CREATE ADMIN (password: admin123)
-- Note: In production, use Supabase Auth UI instead
-- ============================================================================
-- The admin user is created AFTER all tables. We need departments first.
-- This INSERT assumes the departments above inserted correctly.
INSERT INTO employees (employee_id, full_name, email, password_hash, department_id, designation, role, is_active, joining_date)
SELECT 'admin', 'Administrator', 'admin@enterprisehrms.com',
       '$2y$10$NFSJ/zs3aUsg/4CDTrkWMORjCyIal8orwNp7ZTGvB1zoAZa4hRoWm',
       id, 'System Administrator', 'super_admin', true, CURRENT_DATE
FROM departments WHERE code = 'ADMIN'
LIMIT 1
ON CONFLICT (employee_id) DO NOTHING;

-- ============================================================================
-- ROW LEVEL SECURITY (Supabase)
-- ============================================================================
ALTER TABLE employees ENABLE ROW LEVEL SECURITY;
ALTER TABLE attendance ENABLE ROW LEVEL SECURITY;
ALTER TABLE leave_requests ENABLE ROW LEVEL SECURITY;
ALTER TABLE work_reports ENABLE ROW LEVEL SECURITY;
ALTER TABLE notifications ENABLE ROW LEVEL SECURITY;
ALTER TABLE documents ENABLE ROW LEVEL SECURITY;
ALTER TABLE salary_records ENABLE ROW LEVEL SECURITY;

-- Drop existing policies first (makes script re-runnable)
DROP POLICY IF EXISTS "Employees read own" ON employees;
DROP POLICY IF EXISTS "Attendance access" ON attendance;
DROP POLICY IF EXISTS "Notifications access" ON notifications;

-- Employees can read their own data
CREATE POLICY "Employees read own" ON employees
    FOR SELECT USING (auth.uid() = auth_uid OR role IN ('super_admin','admin','hr'));

-- Attendance: employees read own, admins read all
CREATE POLICY "Attendance access" ON attendance
    FOR SELECT USING (
        employee_id IN (SELECT id FROM employees WHERE auth_uid = auth.uid())
        OR EXISTS (SELECT 1 FROM employees WHERE auth_uid = auth.uid() AND role IN ('super_admin','admin','hr'))
    );

-- Notifications: employees read own
CREATE POLICY "Notifications access" ON notifications
    FOR SELECT USING (
        employee_id IN (SELECT id FROM employees WHERE auth_uid = auth.uid())
    );

-- ============================================================================
-- COMPLETE
-- ============================================================================
SELECT 'Enterprise HRMS Supabase schema installed successfully.' AS message;
