<?php require __DIR__ . '/../partials/header.php'; ?>
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card card-primary">
            <div class="card-header"><h3 class="card-title">Book Appointment</h3></div>
            <form method="post" action="index.php?page=appointments&action=create">
                <div class="card-body">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(CSRF::generateToken()); ?>">
                    <div class="form-group">
                        <label>Doctor</label>
                        <select name="doctor_id" class="form-control" onchange="location.href='index.php?page=appointments&action=create&doctor_id='+this.value">
                            <?php foreach ($doctors as $d): ?>
                                <option value="<?php echo $d['id']; ?>" <?php echo ($selectedDoctorId == $d['id']) ? 'selected' : ''; ?>><?php echo htmlspecialchars($d['name'] . ' - ' . $d['specialization']); ?></option>
                            <?php endforeach; ?>
                        </select>
                        <?php if ($availableDays): ?>
                            <small class="form-text text-muted">Available days: <?php echo htmlspecialchars(implode(', ', $availableDays)); ?></small>
                        <?php endif; ?>
                    </div>
                    <div class="form-group">
                        <label>Date</label>
                        <input type="date" name="appt_date" class="form-control" min="<?php echo date('Y-m-d'); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Time Slot</label>
                        <select name="appt_time" class="form-control" required>
                            <?php foreach (appointmentTimeSlots() as $slot): ?>
                                <option value="<?php echo $slot; ?>"><?php echo formatTime($slot); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Reason</label>
                        <input type="text" name="reason" class="form-control" maxlength="255">
                    </div>
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">Book</button>
                    <a href="index.php?page=appointments&action=index" class="btn btn-default">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
<?php require __DIR__ . '/../partials/footer.php'; ?>
