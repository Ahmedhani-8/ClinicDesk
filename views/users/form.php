<?php require __DIR__ . '/../partials/header.php'; ?>
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card card-primary">
            <div class="card-header"><h3 class="card-title"><?php echo $formAction === 'create' ? 'Create User' : 'Edit User'; ?></h3></div>
            <form method="post" action="index.php?page=users&action=<?php echo htmlspecialchars($formAction); ?>">
                <div class="card-body">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(CSRF::generateToken()); ?>">
                    <div class="form-group"><label>Name</label><input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($user['name'] ?? ''); ?>" required></div>
                    <div class="form-group"><label>Email</label><input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($user['email'] ?? ''); ?>" required></div>
                    <div class="form-group">
                        <label>Role</label>
                        <select name="role" class="form-control">
                            <?php foreach (['admin','doctor','patient'] as $role): ?>
                                <option value="<?php echo $role; ?>" <?php echo (($user['role'] ?? 'patient') === $role) ? 'selected' : ''; ?>><?php echo ucfirst($role); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group"><label>Phone</label><input type="text" name="phone" class="form-control" value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>"></div>
                    <div class="form-group"><label><?php echo $formAction === 'create' ? 'Password' : 'New Password (optional)'; ?></label><input type="password" name="password" class="form-control" <?php echo $formAction === 'create' ? 'required' : ''; ?>></div>
                    <div class="form-group form-check">
                        <input type="checkbox" name="is_active" class="form-check-input" id="is_active" <?php echo empty($user) || (int)($user['is_active'] ?? 1) === 1 ? 'checked' : ''; ?>>
                        <label class="form-check-label" for="is_active">Active</label>
                    </div>
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">Save</button>
                    <a href="index.php?page=users&action=list" class="btn btn-default">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
<?php require __DIR__ . '/../partials/footer.php'; ?>
