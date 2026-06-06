<?php require __DIR__ . '/../partials/header.php'; ?>
<div class="card">
    <div class="card-header"><h3 class="card-title">Appointment Reports</h3></div>
    <div class="card-body">
        <form method="get" action="index.php" class="mb-4">
            <input type="hidden" name="page" value="reports">
            <input type="hidden" name="action" value="index">
            <div class="form-row">
                <div class="form-group col-md-2">
                    <label>Start Date</label>
                    <input type="date" name="start_date" class="form-control" value="<?php echo htmlspecialchars($from ?? ''); ?>" required>
                </div>
                <div class="form-group col-md-2">
                    <label>End Date</label>
                    <input type="date" name="end_date" class="form-control" value="<?php echo htmlspecialchars($to ?? ''); ?>" required>
                </div>
                <div class="form-group col-md-2">
                    <label>Status</label>
                    <select name="status" class="form-control">
                        <option value="">All</option>
                        <?php foreach (['pending','confirmed','completed','cancelled'] as $st): ?>
                            <option value="<?php echo $st; ?>" <?php echo (($status ?? '') === $st) ? 'selected' : ''; ?>><?php echo ucfirst($st); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group col-md-3">
                    <label>Doctor</label>
                    <select name="doctor_id" class="form-control">
                        <option value="">All</option>
                        <?php foreach ($doctors as $d): ?>
                            <option value="<?php echo $d['id']; ?>" <?php echo (($doctorId ?? '') == $d['id']) ? 'selected' : ''; ?>><?php echo htmlspecialchars($d['name']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group col-md-3 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary mr-2">Filter</button>
                    <a class="btn btn-success" href="index.php?page=reports&action=export&start_date=<?php echo urlencode($from ?? ''); ?>&end_date=<?php echo urlencode($to ?? ''); ?>&status=<?php echo urlencode($status ?? ''); ?>&doctor_id=<?php echo urlencode((string)($doctorId ?? '')); ?>">Export CSV</a>
                </div>
            </div>
        </form>

        <div class="alert alert-info">
            <strong>Summary:</strong>
            Total shown: <?php echo count($appointments); ?>
            <?php foreach ($summary as $k => $v): ?> | <?php echo htmlspecialchars(ucfirst($k)); ?>: <?php echo (int) $v; ?><?php endforeach; ?>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-striped datatable">
                <thead>
                    <tr><th>Patient</th><th>Doctor</th><th>Specialization</th><th>Date</th><th>Time</th><th>Status</th><th>Reason</th></tr>
                </thead>
                <tbody>
                <?php foreach ($appointments as $a): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($a['patient_name'] ?? ''); ?></td>
                        <td><?php echo htmlspecialchars($a['doctor_name'] ?? ''); ?></td>
                        <td><?php echo htmlspecialchars($a['specialization'] ?? ''); ?></td>
                        <td><?php echo htmlspecialchars(formatDate($a['appt_date'] ?? '')); ?></td>
                        <td><?php echo htmlspecialchars(formatTime($a['appt_time'] ?? '')); ?></td>
                        <td><?php echo statusBadge($a['status'] ?? ''); ?></td>
                        <td><?php echo htmlspecialchars($a['reason'] ?? ''); ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr class="font-weight-bold">
                        <td colspan="7">Total: <?php echo count($appointments); ?> appointments</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
<?php require __DIR__ . '/../partials/footer.php'; ?>
