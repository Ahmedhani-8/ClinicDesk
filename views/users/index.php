<?php require __DIR__ . '/../partials/header.php'; ?>
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Users</h3>
        <div class="card-tools">
            <a href="index.php?page=users&action=create" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Create User</a>
        </div>
    </div>
    <div class="card-body">
        <form method="get" action="index.php" class="mb-3">
            <input type="hidden" name="page" value="users">
            <input type="hidden" name="action" value="list">
            <div class="form-row">
                <div class="form-group col-md-4">
                    <input type="text" name="q" class="form-control" placeholder="Search name/email" value="<?php echo htmlspecialchars($_GET['q'] ?? ''); ?>">
                </div>
                <div class="form-group col-md-3">
                    <select name="role" class="form-control">
                        <option value="">All roles</option>
                        <?php foreach (['admin','doctor','patient'] as $role): ?>
                            <option value="<?php echo $role; ?>" <?php echo (($_GET['role'] ?? '') === $role) ? 'selected' : ''; ?>><?php echo ucfirst($role); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group col-md-2">
                    <button type="submit" class="btn btn-secondary btn-block">Filter</button>
                </div>
            </div>
        </form>
        <div class="table-responsive">
            <table class="table table-bordered table-striped datatable">
                <thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Active</th><th>Actions</th></tr></thead>
                <tbody>
                <?php foreach ($users as $u): ?>
                    <tr>
                        <td><?php echo (int) $u['id']; ?></td>
                        <td><?php echo htmlspecialchars($u['name']); ?></td>
                        <td><?php echo htmlspecialchars($u['email']); ?></td>
                        <td><span class="badge badge-secondary"><?php echo htmlspecialchars($u['role']); ?></span></td>
                        <td><?php echo $u['is_active'] ? '<span class="badge badge-success">Yes</span>' : '<span class="badge badge-danger">No</span>'; ?></td>
                        <td>
                            <a href="index.php?page=users&action=edit&id=<?php echo (int) $u['id']; ?>" class="btn btn-info btn-xs">Edit</a>
                            <form method="post" action="index.php?page=users&action=toggle" class="d-inline">
                                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(CSRF::generateToken()); ?>">
                                <input type="hidden" name="id" value="<?php echo (int) $u['id']; ?>">
                                <button type="submit" class="btn btn-warning btn-xs"><?php echo $u['is_active'] ? 'Deactivate' : 'Activate'; ?></button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php require __DIR__ . '/../partials/pagination.php'; ?>
    </div>
</div>
<?php require __DIR__ . '/../partials/footer.php'; ?>
