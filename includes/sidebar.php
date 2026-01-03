<?php
$current_page = basename($_SERVER['PHP_SELF']);
$path_prefix = "../"; // Assuming included from subdirectories
?>
<div class="sidebar d-flex flex-column flex-shrink-0 p-3 text-white bg-dark">
    <a href="<?php echo $path_prefix; ?>dashboard.php"
        class="d-flex align-items-center mb-3 mb-md-0 me-md-auto text-white text-decoration-none">
        <i class="bi bi-mortarboard-fill fs-4 me-2"></i>
        <span class="fs-4">MyClass</span>
    </a>
    <hr>
    <ul class="nav nav-pills flex-column mb-auto">
        <li class="nav-item">
            <a href="<?php echo $path_prefix; ?>dashboard.php"
                class="nav-link <?php echo ($current_page == 'dashboard.php') ? 'active' : 'text-white'; ?>">
                <i class="bi bi-speedometer2 me-2"></i>
                Dashboard
            </a>
        </li>
        <li>
            <a href="<?php echo $path_prefix; ?>batches/index.php"
                class="nav-link <?php echo (strpos($_SERVER['REQUEST_URI'], '/batches/') !== false) ? 'active' : 'text-white'; ?>">
                <i class="bi bi-collection me-2"></i>
                Batches
            </a>
        </li>
        <li>
            <a href="<?php echo $path_prefix; ?>students/index.php"
                class="nav-link <?php echo (strpos($_SERVER['REQUEST_URI'], '/students/') !== false) ? 'active' : 'text-white'; ?>">
                <i class="bi bi-people me-2"></i>
                Students
            </a>
        </li>
        <li>
            <a href="<?php echo $path_prefix; ?>attendance/index.php"
                class="nav-link <?php echo (strpos($_SERVER['REQUEST_URI'], '/attendance/') !== false) ? 'active' : 'text-white'; ?>">
                <i class="bi bi-calendar-check me-2"></i>
                Attendance
            </a>
        </li>
        <li>
            <a href="<?php echo $path_prefix; ?>fees/index.php"
                class="nav-link <?php echo (strpos($_SERVER['REQUEST_URI'], '/fees/') !== false) ? 'active' : 'text-white'; ?>">
                <i class="bi bi-cash-coin me-2"></i>
                Fees
            </a>
        </li>
        <li>
            <a href="<?php echo $path_prefix; ?>reports/index.php"
                class="nav-link <?php echo (strpos($_SERVER['REQUEST_URI'], '/reports/') !== false) ? 'active' : 'text-white'; ?>">
                <i class="bi bi-file-earmark-bar-graph me-2"></i>
                Reports
            </a>
        </li>
    </ul>
    <hr>
    <div class="dropdown">
        <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle" id="dropdownUser1"
            data-bs-toggle="dropdown" aria-expanded="false">
            <i class="bi bi-person-circle rounded-circle me-2"></i>
            <strong>
                <?php echo htmlspecialchars($_SESSION["username"]); ?>
            </strong>
        </a>
        <ul class="dropdown-menu dropdown-menu-dark text-small shadow" aria-labelledby="dropdownUser1">
            <li><a class="dropdown-item" href="../logout.php">Sign out</a></li>
        </ul>
    </div>
</div>