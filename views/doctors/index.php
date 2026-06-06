<?php require __DIR__ . '/../partials/header.php'; ?>
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Doctors</h3>
        <div class="card-tools">
            <a href="index.php?page=doctors&action=create" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Create Doctor</a>
        </div>
    </div>
    <div class="card-body table-responsive">
        <table class="table table-bordered table-striped datatable">
            <thead><tr><th>ID</th><th>Photo</th><th>Name</th><th>Specialization</th><th>Fee</th><th>Available Days</th><th>Actions</th></tr></thead>
            <tbody>
            <?php foreach ($doctors as $d): ?>
                <tr>
                    <td><?php echo (int) $d['id']; ?></td>
                    <td>
                        <?php if (!empty($d['user_avatar'])): ?>
                            <img src="<?php echo BASE_PATH . htmlspecialchars($d['user_avatar']); ?>" alt="Doctor" class="img-circle" style="width:48px;height:48px;object-fit:cover;">
                        <?php else: ?>-<?php endif; ?>
                    </td>
                    <td><?php echo htmlspecialchars($d['user_name']); ?></td>
                    <td><?php echo htmlspecialchars($d['specialization']); ?></td>
                    <td><?php echo htmlspecialchars(number_format((float) $d['consultation_fee'], 2)); ?></td>
                    <td><?php echo htmlspecialchars($d['available_days'] ?? ''); ?></td>
                    <td><a href="index.php?page=doctors&action=edit&id=<?php echo (int) $d['id']; ?>" class="btn btn-info btn-xs">Edit</a></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require __DIR__ . '/../partials/footer.php'; ?>
