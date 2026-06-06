<?php
$page = $_GET['page'] ?? 'dashboard';
$action = $_GET['action'] ?? 'index';
$active = function (string $p, string $a = 'index') use ($page, $action): string {
    return $page === $p && $action === $a ? ' active' : '';
};
?>
<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="index.php?page=dashboard&action=index" class="brand-link">
        <span class="brand-text font-weight-light"><?php echo htmlspecialchars(APP_NAME); ?></span>
    </a>
    <div class="sidebar">
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="info">
                <a href="#" class="d-block"><?php echo htmlspecialchars(Auth::currentUser()['name'] ?? 'Guest'); ?></a>
                <small class="text-muted"><?php echo htmlspecialchars(ucfirst(Auth::role())); ?></small>
            </div>
        </div>
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">
                <li class="nav-item">
                    <a class="nav-link<?php echo $active('dashboard'); ?>" href="index.php?page=dashboard&action=index">
                        <i class="nav-icon fas fa-tachometer-alt"></i><p>Dashboard</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link<?php echo $active('appointments'); ?>" href="index.php?page=appointments&action=index">
                        <i class="nav-icon fas fa-calendar-check"></i><p>Appointments</p>
                    </a>
                </li>
                <?php if (Auth::role() === 'doctor'): ?>
                <li class="nav-item">
                    <a class="nav-link<?php echo $active('doctors', 'dashboardSchedule'); ?>" href="index.php?page=doctors&action=dashboardSchedule">
                        <i class="nav-icon fas fa-user-md"></i><p>My Schedule</p>
                    </a>
                </li>
                <?php endif; ?>
                <li class="nav-item">
                    <a class="nav-link<?php echo $active('prescriptions'); ?>" href="index.php?page=prescriptions&action=index">
                        <i class="nav-icon fas fa-file-prescription"></i><p>Prescriptions</p>
                    </a>
                </li>
                <?php if (Auth::role() === 'admin'): ?>
                    <li class="nav-item">
                        <a class="nav-link<?php echo $active('users', 'list'); ?>" href="index.php?page=users&action=list">
                            <i class="nav-icon fas fa-users"></i><p>Users</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link<?php echo $active('doctors', 'list'); ?>" href="index.php?page=doctors&action=list">
                            <i class="nav-icon fas fa-user-md"></i><p>Doctors</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link<?php echo $active('specializations', 'list'); ?>" href="index.php?page=specializations&action=list">
                            <i class="nav-icon fas fa-notes-medical"></i><p>Specializations</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link<?php echo $active('reports'); ?>" href="index.php?page=reports&action=index">
                            <i class="nav-icon fas fa-chart-bar"></i><p>Reports</p>
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
        </nav>
    </div>
</aside>
