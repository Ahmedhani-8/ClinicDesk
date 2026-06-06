<?php require __DIR__ . '/partials/header.php'; ?>

<?php if ($role === 'admin'): ?>
    <div class="row">
        <?php foreach (($data['userCounts'] ?? []) as $row): ?>
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="small-box bg-primary">
                    <div class="inner">
                        <h3><?php echo (int) $row['total']; ?></h3>
                        <p><?php echo htmlspecialchars(ucfirst($row['role'])); ?> Users</p>
                    </div>
                    <div class="icon"><i class="fas fa-users"></i></div>
                </div>
            </div>
        <?php endforeach; ?>
        <div class="col-12 col-sm-6 col-lg-3">
            <div class="small-box bg-success">
                <div class="inner">
                    <h3><?php echo (int) ($data['todayCount'] ?? 0); ?></h3>
                    <p>Appointments Today</p>
                </div>
                <div class="icon"><i class="fas fa-calendar-check"></i></div>
            </div>
        </div>
        <?php foreach (($data['weekStats'] ?? []) as $row): ?>
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="small-box bg-info">
                    <div class="inner">
                        <h3><?php echo (int) $row['total']; ?></h3>
                        <p>This Week: <?php echo htmlspecialchars(ucfirst($row['status'])); ?></p>
                    </div>
                    <div class="icon"><i class="fas fa-chart-bar"></i></div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    <div class="card">
        <div class="card-header"><h3 class="card-title">Recent Appointments</h3></div>
        <div class="card-body table-responsive p-0">
            <table class="table table-striped table-hover mb-0">
                <thead><tr><th>Patient</th><th>Doctor</th><th>Date</th><th>Status</th></tr></thead>
                <tbody>
                <?php foreach (($data['recent'] ?? []) as $a): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($a['patient_name'] ?? ''); ?></td>
                        <td><?php echo htmlspecialchars($a['doctor_name'] ?? ''); ?></td>
                        <td><?php echo htmlspecialchars(formatDate($a['appt_date'] ?? '')); ?></td>
                        <td><?php echo statusBadge($a['status'] ?? ''); ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

<?php elseif ($role === 'doctor'): ?>
    <div class="row">
        <div class="col-12 col-sm-6 col-lg-3">
            <div class="small-box bg-info">
                <div class="inner"><h3><?php echo (int) ($data['todayCount'] ?? 0); ?></h3><p>Today</p></div>
                <div class="icon"><i class="fas fa-calendar-day"></i></div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-lg-3">
            <div class="small-box bg-primary">
                <div class="inner"><h3><?php echo (int) ($data['monthCount'] ?? 0); ?></h3><p>This Month</p></div>
                <div class="icon"><i class="fas fa-calendar"></i></div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-lg-3">
            <div class="small-box bg-warning">
                <div class="inner"><h3><?php echo (int) ($data['pendingCount'] ?? 0); ?></h3><p>Pending</p></div>
                <div class="icon"><i class="fas fa-clock"></i></div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-lg-3">
            <div class="small-box bg-success">
                <div class="inner"><h3><?php echo (int) ($data['completedCount'] ?? 0); ?></h3><p>Completed</p></div>
                <div class="icon"><i class="fas fa-check"></i></div>
            </div>
        </div>
    </div>
    <?php if (!empty($data['todayAppointments'])): ?>
    <div class="card card-outline card-info">
        <div class="card-header"><h3 class="card-title">Today's Appointments</h3></div>
        <div class="card-body table-responsive p-0">
            <table class="table table-striped mb-0">
                <thead><tr><th>Patient</th><th>Time</th><th>Status</th></tr></thead>
                <tbody>
                <?php foreach ($data['todayAppointments'] as $a): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($a['patient_name'] ?? ''); ?></td>
                        <td><?php echo htmlspecialchars(formatTime($a['appt_time'] ?? '')); ?></td>
                        <td><?php echo statusBadge($a['status'] ?? ''); ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php endif; ?>
    <div class="card">
        <div class="card-header"><h3 class="card-title">Upcoming Appointments</h3></div>
        <div class="card-body table-responsive p-0">
            <table class="table table-striped mb-0">
                <thead><tr><th>Patient</th><th>Date</th><th>Time</th><th>Status</th></tr></thead>
                <tbody>
                <?php foreach (($data['upcoming'] ?? []) as $a): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($a['patient_name'] ?? ''); ?></td>
                        <td><?php echo htmlspecialchars(formatDate($a['appt_date'] ?? '')); ?></td>
                        <td><?php echo htmlspecialchars(formatTime($a['appt_time'] ?? '')); ?></td>
                        <td><?php echo statusBadge($a['status'] ?? ''); ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

<?php else: ?>
    <?php if (!empty($data['nextAppointment'])): ?>
    <div class="card card-primary card-outline">
        <div class="card-header"><h3 class="card-title">Next Appointment</h3></div>
        <div class="card-body">
            <p class="mb-1"><strong>Doctor:</strong> <?php echo htmlspecialchars($data['nextAppointment']['doctor_name'] ?? ''); ?></p>
            <p class="mb-1"><strong>Specialization:</strong> <?php echo htmlspecialchars($data['nextAppointment']['specialization'] ?? ''); ?></p>
            <p class="mb-0"><strong>When:</strong> <?php echo htmlspecialchars(formatDate($data['nextAppointment']['appt_date'] ?? '') . ' ' . formatTime($data['nextAppointment']['appt_time'] ?? '')); ?></p>
        </div>
    </div>
    <?php endif; ?>
    <div class="row">
        <div class="col-12 col-sm-4">
            <div class="small-box bg-warning">
                <div class="inner"><h3><?php echo (int) ($data['activeCount'] ?? 0); ?></h3><p>Active Appointments</p></div>
                <div class="icon"><i class="fas fa-calendar"></i></div>
            </div>
        </div>
        <div class="col-12 col-sm-4">
            <div class="small-box bg-success">
                <div class="inner"><h3><?php echo (int) ($data['completedCount'] ?? 0); ?></h3><p>Completed</p></div>
                <div class="icon"><i class="fas fa-check-circle"></i></div>
            </div>
        </div>
        <div class="col-12 col-sm-4">
            <div class="small-box bg-info">
                <div class="inner"><h3><?php echo (int) ($data['prescriptionCount'] ?? 0); ?></h3><p>Prescriptions</p></div>
                <div class="icon"><i class="fas fa-file-prescription"></i></div>
            </div>
        </div>
    </div>
<?php endif; ?>

<?php require __DIR__ . '/partials/footer.php'; ?>
