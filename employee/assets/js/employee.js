/**
 * Enterprise HRMS - Employee Dashboard JavaScript
 */

// Notification Toast
function showToast(message, type = 'success') {
    const container = document.getElementById('toastContainer') || (() => {
        const c = document.createElement('div');
        c.id = 'toastContainer';
        c.className = 'toast-container';
        document.body.appendChild(c);
        return c;
    })();

    const toast = document.createElement('div');
    toast.className = `toast align-items-center text-bg-${type} border-0 show fade-in`;
    toast.role = 'alert';
    toast.innerHTML = `
        <div class="d-flex">
            <div class="toast-body">${message}</div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>`;
    container.appendChild(toast);
    setTimeout(() => toast.remove(), 4000);
}

// Format time
function formatTime(date) {
    return date.toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit' });
}

// Load employee dashboard data
async function loadEmployeeData() {
    try {
        const res = await fetch('../api/index.php/dashboard/my');
        const data = await res.json();
        if (data.success) {
            const d = data.data;
            // Update stats
            if (d.monthly) {
                document.querySelectorAll('.stat-value-sm')[0].textContent = d.monthly.late_days || 0;
                document.querySelectorAll('.stat-value-sm')[1].textContent = d.monthly.present || 0;
                document.querySelectorAll('.stat-value-sm')[2].textContent = d.monthly.total || 0;
            }
            if (d.today) {
                document.querySelector('.attendance-status .badge').textContent =
                    d.today.status === 'late' ? 'Late' : d.today.status === 'present' ? 'Present' : 'Not Checked In';
            }
        }
    } catch (e) {
        console.log('Dashboard data unavailable (demo mode)');
    }
}

// Initialize
document.addEventListener('DOMContentLoaded', function() {
    loadEmployeeData();

    // Initialize DataTables
    $('.datatable').each(function() {
        if (!$(this).hasClass('no-init')) {
            $(this).DataTable({ pageLength: 25, responsive: true });
        }
    });
});
