<?php require __DIR__ . '/../partials/header.php'; ?>
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Specializations</h3>
        <div class="card-tools">
            <a href="index.php?page=specializations&action=create" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Create</a>
        </div>
    </div>
    <div class="card-body table-responsive">
        <table class="table table-bordered table-striped datatable">
            <thead><tr><th>ID</th><th>Name</th><th>Actions</th></tr></thead>
            <tbody>
            <?php foreach ($specializations as $s): ?>
                <tr>
                    <td><?php echo (int) $s['id']; ?></td>
                    <td><?php echo htmlspecialchars($s['name']); ?></td>
                    <td>
                        <a href="index.php?page=specializations&action=edit&id=<?php echo (int) $s['id']; ?>" class="btn btn-info btn-xs">Edit</a>
                        <form method="post" action="index.php?page=specializations&action=delete" class="d-inline">
                            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(CSRF::generateToken()); ?>">
                            <input type="hidden" name="id" value="<?php echo (int) $s['id']; ?>">
                            <button type="submit" class="btn btn-danger btn-xs" onclick="return confirm('Delete this specialization?');">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require __DIR__ . '/../partials/footer.php'; ?>
