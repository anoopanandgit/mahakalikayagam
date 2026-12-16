<?php
require __DIR__ . '/includes/auth.php';
require __DIR__ . '/includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h2 class="h5">Users</h2>
        <p class="text-muted small">Registered users</p>
    </div>
    <div>
        <form class="d-flex" method="get" action="">
            <input class="form-control form-control-sm me-2 list-search" type="search" placeholder="Search users" aria-label="Search" name="q" value="<?php echo isset($_GET['q'])?htmlspecialchars($_GET['q']):''; ?>">
            <button class="btn btn-sm btn-outline-secondary" type="submit"><i class="bi bi-search me-1"></i>Search</button>
        </form>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-striped mb-0 table-sm">
                <thead>
                <tr><th>#</th><th>Name</th><th>Email</th><th>Joined</th><th>Actions</th></tr>
                </thead>
                <tbody>
                <tr>
                    <td>1</td>
                    <td>Jane User</td>
                    <td>jane@example.com</td>
                    <td>2025-02-15</td>
                    <td>
                        <a class="btn btn-sm btn-outline-primary" href="#"><i class="bi bi-eye me-1"></i>View</a>
                        <form class="d-inline" method="post" action="users_delete.php" onsubmit="return confirm('Delete this user?');">
                            <input type="hidden" name="id" value="1">
                            <button class="btn btn-sm btn-outline-danger" type="submit"><i class="bi bi-trash me-1"></i>Delete</button>
                        </form>
                    </td>
                </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>