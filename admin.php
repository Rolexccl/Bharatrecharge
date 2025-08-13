<?php
// File path
$jsonFile = 'storage.json';

// Load claims
if (!file_exists($jsonFile)) {
    file_put_contents($jsonFile, json_encode([]));
}
$claims = json_decode(file_get_contents($jsonFile), true) ?: [];

// Delete request handling
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    if (isset($claims[$id])) {
        unset($claims[$id]);
        $claims = array_values($claims); // reindex
        file_put_contents($jsonFile, json_encode($claims, JSON_PRETTY_PRINT));
        header("Location: admin.php?deleted=1");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Panel - Bharat Free Data Claims</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<!-- DataTables -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<!-- Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

<style>
body {
    background: linear-gradient(to right, #00c6ff, #0072ff);
}
.container {
    background: white;
    border-radius: 12px;
    padding: 20px;
    margin-top: 30px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.3);
}
h1 {
    text-align: center;
    margin-bottom: 20px;
    color: #0072ff;
    font-weight: bold;
}
.table thead th {
    white-space: nowrap;
}
@media (max-width: 768px) {
    h1 {
        font-size: 1.5rem;
    }
}
</style>
</head>
<body>

<div class="container">
    <h1>📊 Bharat Free Data Claims</h1>

    <?php if (isset($_GET['deleted'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            ✅ Claim deleted successfully.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="table-responsive">
        <table id="claimsTable" class="table table-striped table-bordered align-middle">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Mobile</th>
                    <th>Operator</th>
                    <th>State</th>
                    <th>Claim Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($claims as $index => $claim): ?>
                <tr>
                    <td><?= $index + 1 ?></td>
                    <td><?= htmlspecialchars($claim['phone'] ?? '') ?></td>
                    <td><?= htmlspecialchars($claim['operator'] ?? '') ?></td>
                    <td><?= htmlspecialchars($claim['state'] ?? '') ?></td>
                    <td><?= htmlspecialchars($claim['date'] ?? '') ?></td>
                    <td>
                        <button class="btn btn-sm btn-danger" onclick="confirmDelete(<?= $index ?>)">
                            <i class="bi bi-trash"></i> Delete
                        </button>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title"><i class="bi bi-exclamation-triangle"></i> Confirm Delete</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        Are you sure you want to delete this claim? This action cannot be undone.
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <a id="deleteLink" class="btn btn-danger">Yes, Delete</a>
      </div>
    </div>
  </div>
</div>

<!-- JS -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script>
$(document).ready(function () {
    $('#claimsTable').DataTable({
        "order": [[ 4, "desc" ]],
        "pageLength": 10
    });
});

function confirmDelete(id) {
    let modal = new bootstrap.Modal(document.getElementById('deleteModal'));
    document.getElementById('deleteLink').href = 'admin.php?delete=' + id;
    modal.show();
}
</script>

</body>
</html>
