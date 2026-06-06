<?php require __DIR__ . '/../partials/header.php'; ?>
<div class="card">
    <div class="card-header">
        <h3 class="card-title">My Schedule</h3>
        <div class="card-tools">
            <a href="index.php?page=prescriptions&action=create" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Add Prescription</a>
        </div>
    </div>
    <div class="card-body table-responsive">
        <table class="table table-bordered table-striped datatable" data-empty-text="No appointments.">
            <thead><tr><th>Patient</th><th>Date</th><th>Time</th><th>Status</th><th>Notes</th><th>Action</th></tr></thead>
            <tbody>
            <?php foreach ($appointments as $a): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($a['patient_name'] ?? ''); ?></td>
                        <td><?php echo htmlspecialchars(formatDate($a['appt_date'] ?? '')); ?></td>
                        <td><?php echo htmlspecialchars(formatTime($a['appt_time'] ?? '')); ?></td>
                        <td><?php echo statusBadge($a['status'] ?? ''); ?></td>
                        <td><?php echo htmlspecialchars($a['doctor_notes'] ?? ''); ?></td>
                        <td>
                            <form method="post" action="index.php?page=doctors&action=updateStatus" class="form-inline">
                                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(CSRF::generateToken()); ?>">
                                <input type="hidden" name="id" value="<?php echo (int) $a['id']; ?>">
                                <select name="status" class="form-control form-control-sm mr-1">
                                    <?php foreach (['confirmed','completed','cancelled'] as $status): ?>
                                        <option value="<?php echo $status; ?>" <?php echo ($a['status'] === $status) ? 'selected' : ''; ?>><?php echo ucfirst($status); ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <input type="text" name="doctor_notes" class="form-control form-control-sm mr-1" placeholder="Notes" value="<?php echo htmlspecialchars($a['doctor_notes'] ?? ''); ?>">
                                <button type="submit" class="btn btn-primary btn-sm">Update</button>
                            </form>
                            <?php if (($a['status'] ?? '') === 'completed' && empty($a['prescription_id'])): ?>
                                <a href="index.php?page=prescriptions&action=create&appointment_id=<?php echo (int) $a['id']; ?>" class="btn btn-success btn-xs mt-1 d-block">Add Prescription</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require __DIR__ . '/../partials/footer.php'; ?>
