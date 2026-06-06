<?php require __DIR__ . '/../partials/header.php'; ?>

<div class="row justify-content-center">

    <div class="col-md-8">

        <div class="card card-primary">

            <div class="card-header"><h3 class="card-title">Add Prescription</h3></div>

            <?php if (!empty($noEligibleAppointments)): ?>
                <div class="card-body">
                    <div class="alert alert-warning mb-0">
                        <p class="mb-2"><strong>No eligible appointments.</strong></p>
                        <p class="mb-2">A prescription can only be added for an appointment that is:</p>
                        <ul class="mb-2">
                            <li>Assigned to you</li>
                            <li>Marked as <strong>Completed</strong></li>
                            <li>Does not already have a prescription</li>
                        </ul>
                        <p class="mb-0">Go to <a href="index.php?page=doctors&action=dashboardSchedule">My Schedule</a> or <a href="index.php?page=appointments&action=index">Appointments</a> to confirm and complete appointments first.</p>
                    </div>
                </div>
                <div class="card-footer">
                    <a href="index.php?page=doctors&action=dashboardSchedule" class="btn btn-primary">My Schedule</a>
                    <a href="index.php?page=prescriptions&action=index" class="btn btn-default">Back</a>
                </div>
            <?php else: ?>
            <form method="post" enctype="multipart/form-data" action="index.php?page=prescriptions&action=create<?php echo !empty($lockedAppointment) ? '&appointment_id=' . (int) $lockedAppointment['id'] : ''; ?>">

                <div class="card-body">

                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(CSRF::generateToken()); ?>">

                    <div class="form-group">

                        <label>Appointment</label>

                        <?php if (!empty($lockedAppointment)): ?>

                            <input type="hidden" name="appointment_id" value="<?php echo (int) $lockedAppointment['id']; ?>">

                            <p class="form-control-plaintext mb-0">

                                <?php echo htmlspecialchars(($lockedAppointment['patient_name'] ?? 'Patient') . ' - ' . formatDate($lockedAppointment['appt_date'] ?? '') . ' ' . formatTime($lockedAppointment['appt_time'] ?? '')); ?>

                            </p>

                        <?php else: ?>

                            <select name="appointment_id" class="form-control" required>

                                <?php foreach ($appointments as $a): ?>

                                    <option value="<?php echo (int) $a['id']; ?>" <?php echo ((int) ($selectedAppointmentId ?? 0) === (int) $a['id']) ? 'selected' : ''; ?>>

                                        <?php echo htmlspecialchars(($a['patient_name'] ?? 'Patient') . ' - ' . formatDate($a['appt_date'] ?? '') . ' ' . formatTime($a['appt_time'] ?? '')); ?>

                                    </option>

                                <?php endforeach; ?>

                            </select>

                        <?php endif; ?>

                    </div>

                    <div class="form-group">

                        <label>Diagnosis</label>

                        <textarea name="diagnosis" class="form-control" rows="3" required><?php echo htmlspecialchars($_POST['diagnosis'] ?? ''); ?></textarea>

                    </div>

                    <div class="form-group">

                        <label>Medications</label>

                        <textarea name="medications" class="form-control" rows="3" required><?php echo htmlspecialchars($_POST['medications'] ?? ''); ?></textarea>

                    </div>

                    <div class="form-group">

                        <label>Notes <span class="text-muted">(optional)</span></label>

                        <textarea name="notes" class="form-control" rows="2"><?php echo htmlspecialchars($_POST['notes'] ?? ''); ?></textarea>

                    </div>

                    <div class="form-group">

                        <label>Prescription File <span class="text-muted">(optional, PDF only, max 3MB)</span></label>

                        <input type="file" name="prescription_file" class="form-control-file" accept="application/pdf,.pdf">

                    </div>

                </div>

                <div class="card-footer">

                    <button type="submit" class="btn btn-primary">Save</button>

                    <a href="<?php echo !empty($lockedAppointment) ? 'index.php?page=appointments&action=index' : 'index.php?page=prescriptions&action=index'; ?>" class="btn btn-default">Cancel</a>

                </div>

            </form>
            <?php endif; ?>

        </div>

    </div>

</div>

<?php require __DIR__ . '/../partials/footer.php'; ?>

