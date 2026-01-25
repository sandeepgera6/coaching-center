<?php
$current_page = basename($_SERVER['PHP_SELF']);
$current_dir = basename(dirname($_SERVER['PHP_SELF']));
$base_url = get_base_url();
?>
<div class="sidebar d-flex flex-column" id="sidebar">
    <div class="sidebar-header">
        <a href="<?php echo $base_url; ?>/dashboard.php" class="d-flex align-items-center text-white text-decoration-none">
            <i class="bi bi-mortarboard-fill fs-3 me-2"></i>
            <span class="fs-5 fw-semibold"><?php echo APP_NAME; ?></span>
        </a>
    </div>

    <ul class="nav nav-pills flex-column flex-grow-1 pt-3">
        <li class="nav-item">
            <a href="<?php echo $base_url; ?>/dashboard.php"
                class="nav-link <?php echo ($current_page == 'dashboard.php') ? 'active' : ''; ?>">
                <i class="bi bi-speedometer2"></i>
                Dashboard
            </a>
        </li>
        <li class="nav-item">
            <a href="<?php echo $base_url; ?>/batches/index.php"
                class="nav-link <?php echo ($current_dir == 'batches') ? 'active' : ''; ?>">
                <i class="bi bi-collection"></i>
                Batches
            </a>
        </li>
        <li class="nav-item">
            <a href="<?php echo $base_url; ?>/students/index.php"
                class="nav-link <?php echo ($current_dir == 'students') ? 'active' : ''; ?>">
                <i class="bi bi-people"></i>
                Students
            </a>
        </li>
        <li class="nav-item">
            <a href="<?php echo $base_url; ?>/attendance/index.php"
                class="nav-link <?php echo ($current_dir == 'attendance') ? 'active' : ''; ?>">
                <i class="bi bi-calendar-check"></i>
                Attendance
            </a>
        </li>
        <li class="nav-item">
            <a href="<?php echo $base_url; ?>/fees/index.php"
                class="nav-link <?php echo ($current_dir == 'fees') ? 'active' : ''; ?>">
                <i class="bi bi-cash-coin"></i>
                Fees
            </a>
        </li>
        <li class="nav-item">
            <a href="<?php echo $base_url; ?>/reports/index.php"
                class="nav-link <?php echo ($current_dir == 'reports') ? 'active' : ''; ?>">
                <i class="bi bi-file-earmark-bar-graph"></i>
                Reports
            </a>
        </li>

        <?php if (is_admin()): ?>
            <li class="nav-item mt-3">
                <small class="text-white-50 px-3 text-uppercase" style="font-size: 0.75rem;">Administration</small>
            </li>
            <li class="nav-item">
                <a href="<?php echo $base_url; ?>/users/index.php"
                    class="nav-link <?php echo ($current_dir == 'users') ? 'active' : ''; ?>">
                    <i class="bi bi-person-gear"></i>
                    User Management
                </a>
            </li>
        <?php endif; ?>
    </ul>

    <div class="mt-auto p-3 border-top border-light border-opacity-25">
        <div class="dropdown">
            <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle"
                id="dropdownUser" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="bi bi-person-circle fs-5 me-2"></i>
                <div class="d-flex flex-column">
                    <strong style="font-size: 0.9rem;"><?php echo htmlspecialchars($_SESSION["username"]); ?></strong>
                    <small class="text-white-50"><?php echo ucfirst($_SESSION["role"]); ?></small>
                </div>
            </a>
            <ul class="dropdown-menu dropdown-menu-dark text-small shadow" aria-labelledby="dropdownUser">
                <li>
                    <a class="dropdown-item" href="<?php echo $base_url; ?>/users/change_password.php">
                        <i class="bi bi-key me-2"></i>Change Password
                    </a>
                </li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <a class="dropdown-item" href="<?php echo $base_url; ?>/logout.php">
                        <i class="bi bi-box-arrow-right me-2"></i>Sign out
                    </a>
                </li>
            </ul>
        </div>
    </div>
</div>
