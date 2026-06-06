<?php require __DIR__ . '/../partials/header.php'; ?>
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card card-primary">
            <div class="card-header"><h3 class="card-title"><?php echo $formAction === 'create' ? 'Create Specialization' : 'Edit Specialization'; ?></h3></div>
            <form method="post" action="index.php?page=specializations&action=<?php echo htmlspecialchars($formAction); ?>">
                <div class="card-body">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(CSRF::generateToken()); ?>">
                    <div class="form-group">
                        <label>Name</label>
                        <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($specialization['name'] ?? ''); ?>" required>
                    </div>
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">Save</button>
                    <a href="index.php?page=specializations&action=list" class="btn btn-default">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
<?php require __DIR__ . '/../partials/footer.php'; ?>
