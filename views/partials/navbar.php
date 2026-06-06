<nav class="main-header navbar navbar-expand navbar-light navbar-white">
    <ul class="navbar-nav">
        <li class="nav-item">
            <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
        </li>
        <li class="nav-item d-none d-sm-inline-block">
            <a href="index.php?page=dashboard&action=index" class="nav-link">Home</a>
        </li>
    </ul>

    <ul class="navbar-nav ml-auto">
        <?php if (Auth::check()): ?>
            <li class="nav-item d-none d-sm-inline-block">
                <span class="nav-link text-muted"><?php echo htmlspecialchars(Auth::currentUser()['name'] ?? ''); ?></span>
            </li>
            <li class="nav-item">
                <form method="post" action="index.php?page=auth&action=logout" class="d-inline">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(CSRF::generateToken()); ?>">
                    <button type="submit" class="btn btn-link nav-link p-0">Logout</button>
                </form>
            </li>
        <?php else: ?>
            <li class="nav-item d-none d-sm-inline-block">
                <a href="index.php?page=auth&action=login" class="nav-link">Login</a>
            </li>
        <?php endif; ?>
    </ul>
</nav>
