    </main>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/moment@2.29.4/moment.min.js"></script>
<script>
$(document).ready(function() {
    $('.datatable').each(function() {
        if (!$(this).hasClass('no-init')) {
            $(this).DataTable({ pageLength: 25, responsive: true,
                language: { search: '', searchPlaceholder: 'Search...' },
                dom: '<"d-flex justify-content-between mb-2"fl>rtip'
            });
        }
    });
});
function showToast(msg, type='success') {
    const container = document.getElementById('toastContainer') || (() => {
        const c = document.createElement('div'); c.id = 'toastContainer';
        c.style.cssText = 'position:fixed;top:20px;right:20px;z-index:9999';
        document.body.appendChild(c); return c;
    })();
    const t = document.createElement('div');
    t.className = `toast align-items-center text-bg-${type} border-0 show fade-in`;
    t.role = 'alert';
    t.innerHTML = `<div class="d-flex"><div class="toast-body">${msg}</div>
        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button></div>`;
    container.appendChild(t);
    setTimeout(() => t.remove(), 4000);
}
</script>
</body>
</html>
