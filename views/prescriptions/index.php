<?php require __DIR__ . '/../partials/header.php'; ?>
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Prescriptions</h3>
        <?php if (Auth::role() === 'doctor'): ?>
            <div class="card-tools">
                <a href="index.php?page=prescriptions&action=create" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Add Prescription</a>
            </div>
        <?php endif; ?>
    </div>
    <div class="card-body table-responsive">
        <table class="table table-bordered table-striped datatable" data-empty-text="No prescriptions available.">
            <thead>
                <tr>
                    <th>Doctor</th>
                    <th>Date</th>
                    <th>Diagnosis</th>
                    <th>Download</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($prescriptions as $p): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($p['doctor_name'] ?? ''); ?></td>
                        <td><?php echo htmlspecialchars(formatDate($p['appt_date'] ?? '')); ?></td>
                        <td><?php echo htmlspecialchars(mb_strimwidth($p['diagnosis'] ?? '', 0, 80, '...')); ?></td>
                        <td>
                            <?php if (!empty($p['file_path'])): ?>
                                <a href="index.php?page=file&action=prescription&id=<?php echo (int) $p['appointment_id']; ?>" class="btn btn-secondary btn-xs"><i class="fas fa-download"></i> PDF</a>
                            <?php else: ?>-<?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require __DIR__ . '/../partials/footer.php'; ?>
