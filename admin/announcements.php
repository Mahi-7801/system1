<?php session_start(); if(!isset($_SESSION['admin'])) { header('Location: index.php'); exit; } ?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="dark"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Announcements - Enterprise HRMS</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.css" rel="stylesheet">
<link href="assets/css/admin.css" rel="stylesheet">
</head><body>
<?php include 'includes/header.php'; ?>
<div class="container-fluid px-4 py-4">
<div class="d-flex justify-content-between align-items-center mb-4">
<div><h4 class="fw-bold mb-0"><i class="bi bi-megaphone me-2"></i>Announcements</h4><small class="text-muted">Post company-wide announcements</small></div>
<button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addAnnouncementModal"><i class="bi bi-plus-circle me-1"></i> New Announcement</button>
</div>
<div class="row">
<?php for($i=0;$i<3;$i++): ?>
<div class="col-md-4 mb-3">
<div class="card h-100 border-<?= ['','primary','warning','info'][$i] ?>">
<div class="card-body">
<div class="d-flex justify-content-between mb-2">
<span class="badge bg-<?= ['','primary','warning','info'][$i] ?>"><?= ['Urgent','Important','General'][$i] ?></span>
<small class="text-muted">2h ago</small>
</div>
<h5 class="card-title"><?= ['Office Holiday on Friday','Team Building Event','New HR Policy Update'][$i] ?></h5>
<p class="card-text small text-muted"><?= ['The office will remain closed this Friday.','Join us for the annual team building event.','Please review the updated HR policies.'][$i] ?></p>
<small class="text-muted">Posted by: Admin</small>
</div>
</div>
</div>
<?php endfor; ?>
</div>
</div>
<!-- Add Modal -->
<div class="modal fade" id="addAnnouncementModal"><div class="modal-dialog">
<div class="modal-content bg-dark">
<div class="modal-header"><h5 class="modal-title">New Announcement</h5><button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button></div>
<form>
<div class="modal-body">
<div class="mb-3"><label class="form-label">Title</label><input type="text" class="form-control" required></div>
<div class="mb-3"><label class="form-label">Content</label><textarea class="form-control" rows="4"></textarea></div>
<div class="mb-3"><label class="form-label">Priority</label><select class="form-select"><option>Normal</option><option>High</option><option>Urgent</option></select></div>
</div>
<div class="modal-footer"><button type="submit" class="btn btn-primary">Post Announcement</button></div>
</form>
</div></div></div>
<?php include 'includes/footer.php'; ?>
</body></html>
