<?php require __DIR__ . '/../partials/header.php'; ?>
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Appointments</h3>
        <?php if (Auth::role() === 'patient'): ?>
            <div class="card-tools">
                <a href="index.php?page=appointments&action=create" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Book Appointment</a>
            </div>
        <?php elseif (Auth::role() === 'doctor'): ?>
            <div class="card-tools">
                <a href="index.php?page=prescriptions&action=create" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Add Prescription</a>
            </div>
        <?php endif; ?>
    </div>
    <div class="card-body">
        <form method="get" action="index.php" class="mb-3">
            <input type="hidden" name="page" value="appointments">
            <input type="hidden" name="action" value="index">
            <div class="form-row">
                <?php if (Auth::role() === 'admin'): ?>
                    <div class="form-group col-md-3">
                        <label>Doctor</label>
                        <select name="doctor_id" class="form-control">
                            <option value="">All</option>
                            <?php foreach ($doctors as $d): ?>
                                <option value="<?php echo $d['id']; ?>" <?php echo (($_GET['doctor_id'] ?? '') == $d['id']) ? 'selected' : ''; ?>><?php echo htmlspecialchars($d['name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group col-md-3">
                        <label>Patient</label>
                        <input type="text" name="patient_name" class="form-control" value="<?php echo htmlspecialchars($_GET['patient_name'] ?? ''); ?>" placeholder="Name or email">
                    </div>
                <?php endif; ?>
                <div class="form-group col-md-2">
                    <label>Status</label>
                    <select name="status" class="form-control">
                        <option value="">All</option>
                        <?php foreach (['pending','confirmed','completed','cancelled'] as $st): ?>
                            <option value="<?php echo $st; ?>" <?php echo (($_GET['status'] ?? '') === $st) ? 'selected' : ''; ?>><?php echo ucfirst($st); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group col-md-2">
                    <label>From</label>
                    <input type="date" name="start_date" class="form-control" value="<?php echo htmlspecialchars($_GET['start_date'] ?? ''); ?>">
                </div>
                <div class="form-group col-md-2">
                    <label>To</label>
                    <input type="date" name="end_date" class="form-control" value="<?php echo htmlspecialchars($_GET['end_date'] ?? ''); ?>">
                </div>
                <div class="form-group col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-secondary btn-block">Filter</button>
                </div>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-bordered table-striped datatable" data-empty-text="No appointments found.">
                <thead>
                    <tr>
                        <?php if (Auth::role() !== 'patient'): ?><th>Patient</th><?php endif; ?>
                        <?php if (Auth::role() !== 'doctor'): ?><th>Doctor</th><?php endif; ?>
                        <?php if (Auth::role() === 'patient'): ?><th>Specialization</th><?php endif; ?>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Status</th>
                        <th>Reason</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($appointments as $a): ?>
                        <tr>
                            <?php if (Auth::role() !== 'patient'): ?><td><?php echo htmlspecialchars($a['patient_name'] ?? ''); ?></td><?php endif; ?>
                            <?php if (Auth::role() !== 'doctor'): ?><td><?php echo htmlspecialchars($a['doctor_name'] ?? ''); ?></td><?php endif; ?>
                            <?php if (Auth::role() === 'patient'): ?><td><?php echo htmlspecialchars($a['specialization'] ?? ''); ?></td><?php endif; ?>
                            <td><?php echo htmlspecialchars(formatDate($a['appt_date'] ?? '')); ?></td>
                            <td><?php echo htmlspecialchars(formatTime($a['appt_time'] ?? '')); ?></td>
                            <td><?php echo statusBadge($a['status'] ?? ''); ?></td>
                            <td><?php echo htmlspecialchars($a['reason'] ?? ''); ?></td>
                            <td>
                                <?php if (Auth::role() === 'patient' && $a['status'] === 'pending'): ?>
                                    <form method="post" action="index.php?page=appointments&action=cancel" class="d-inline">
                                        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(CSRF::generateToken()); ?>">
                                        <input type="hidden" name="id" value="<?php echo (int) $a['id']; ?>">
                                        <button type="submit" class="btn btn-danger btn-xs">Cancel</button>
                                    </form>
                                <?php endif; ?>
                                <?php if (Auth::role() === 'doctor'): ?>
                                    <?php if ($a['status'] === 'pending'): ?>
                                        <form method="post" action="index.php?page=appointments&action=updateStatus" class="d-inline">
                                            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(CSRF::generateToken()); ?>">
                                            <input type="hidden" name="id" value="<?php echo (int) $a['id']; ?>">
                                            <input type="hidden" name="status" value="confirmed">
                                            <button type="submit" class="btn btn-info btn-xs">Confirm</button>
                                        </form>
                                    <?php endif; ?>
                                    <?php if ($a['status'] === 'confirmed'): ?>
                                        <form method="post" action="index.php?page=appointments&action=updateStatus" class="d-inline">
                                            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(CSRF::generateToken()); ?>">
                                            <input type="hidden" name="id" value="<?php echo (int) $a['id']; ?>">
                                            <input type="hidden" name="status" value="completed">
                                            <button type="submit" class="btn btn-success btn-xs">Complete</button>
                                        </form>
                                    <?php endif; ?>
                                    <?php if (in_array($a['status'], ['pending','confirmed'], true)): ?>
                                        <form method="post" action="index.php?page=appointments&action=cancel" class="d-inline">
                                            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(CSRF::generateToken()); ?>">
                                            <input type="hidden" name="id" value="<?php echo (int) $a['id']; ?>">
                                            <button type="submit" class="btn btn-danger btn-xs">Cancel</button>
                                        </form>
                                    <?php endif; ?>
                                    <?php if ($a['status'] === 'completed' && empty($a['prescription_id'])): ?>
                                        <a href="index.php?page=prescriptions&action=create&appointment_id=<?php echo (int) $a['id']; ?>" class="btn btn-primary btn-xs">Add Prescription</a>
                                    <?php endif; ?>
                                <?php endif; ?>
                                <?php if (Auth::role() === 'patient' && $a['status'] === 'completed' && !empty($a['prescription_id'])): ?>
                                    <a href="index.php?page=file&action=prescription&id=<?php echo (int) $a['id']; ?>" class="btn btn-secondary btn-xs">View Prescription</a>
                                <?php endif; ?>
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
