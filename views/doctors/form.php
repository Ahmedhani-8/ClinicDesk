<?php require __DIR__ . '/../partials/header.php'; ?>
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card card-primary">
            <div class="card-header"><h3 class="card-title"><?php echo $formAction === 'create' ? 'Create Doctor' : 'Edit Doctor'; ?></h3></div>
            <form method="post" enctype="multipart/form-data" action="index.php?page=doctors&action=<?php echo htmlspecialchars($formAction); ?>">
                <div class="card-body">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(CSRF::generateToken()); ?>">
                    <?php if (!empty($doctor['user_avatar'])): ?>
                        <div class="mb-3">
                            <img src="<?php echo BASE_PATH . htmlspecialchars($doctor['user_avatar']); ?>" alt="Doctor" class="img-circle" style="width:96px;height:96px;object-fit:cover;">
                        </div>
                    <?php endif; ?>
                    <?php if ($formAction === 'create'): ?>
                        <div class="form-group"><label>Name</label><input type="text" name="name" class="form-control" required></div>
                        <div class="form-group"><label>Email</label><input type="email" name="email" class="form-control" required></div>
                        <div class="form-group"><label>Password</label><input type="password" name="password" class="form-control" required></div>
                        <div class="form-group"><label>Phone</label><input type="text" name="phone" class="form-control"></div>
                    <?php endif; ?>
                    <div class="form-group">
                        <label>Specialization</label>
                        <select name="specialization_id" class="form-control" required>
                            <?php foreach ($specializations as $s): ?>
                                <option value="<?php echo $s['id']; ?>" <?php echo (($doctor['specialization_id'] ?? '') == $s['id']) ? 'selected' : ''; ?>><?php echo htmlspecialchars($s['name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Profile Photo (JPEG/PNG, max 1MB)</label>
                        <input type="file" name="photo" class="form-control-file" accept="image/jpeg,image/png">
                    </div>
                    <div class="form-group">
                        <label>Consultation Fee</label>
                        <input type="number" step="0.01" name="consultation_fee" class="form-control" value="<?php echo htmlspecialchars($doctor['consultation_fee'] ?? '0.00'); ?>">
                    </div>
                    <div class="form-group">
                        <label>Bio</label>
                        <textarea name="bio" class="form-control" rows="3"><?php echo htmlspecialchars($doctor['bio'] ?? ''); ?></textarea>
                    </div>
                    <div class="form-group">
                        <label>Available Days</label><br>
                        <?php $days = ['Sun','Mon','Tue','Wed','Thu','Fri','Sat']; $checkedDays = explode(',', $doctor['available_days'] ?? 'Sun,Mon,Tue,Wed,Thu'); ?>
                        <?php foreach ($days as $day): ?>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" name="available_days[]" value="<?php echo $day; ?>" id="day_<?php echo $day; ?>" <?php echo in_array($day, $checkedDays, true) ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="day_<?php echo $day; ?>"><?php echo $day; ?></label>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">Save</button>
                    <a href="index.php?page=doctors&action=list" class="btn btn-default">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
<?php require __DIR__ . '/../partials/footer.php'; ?>
