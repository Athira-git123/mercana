<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Guard
if (!isset($_SESSION['is_logged']) || $_SESSION['is_logged'] != 1 || ($_SESSION['user_type'] ?? '') !== 'plant') {
    $_SESSION['error'] = "<b>Session expired</b><br> Your session has timed out due to inactivity. Please log in again to continue.";
    header('Location: /');
    exit();
}

require_once __DIR__ . '/../config/db.php';
require_once 'App.php'; // for $base_url

$plant_id = $_SESSION['plant_id'];

$plant_query  = "SELECT * FROM plants WHERE id = " . intval($plant_id);
$plant_result = mysqli_query($con, $plant_query);
$plant        = mysqli_fetch_assoc($plant_result);

if (!$plant) {
    header("Location: /");
    exit();
}

if ($plant['status'] == 'inactive') {
    $_SESSION = array();
    session_destroy();
    session_start();
    $_SESSION['error'] = "Your account has been deactivated. Please contact the administrator.";
    header("Location: /");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Plant Dashboard</title>

    <link rel="icon" href="<?= $base_url ?>assets/images/favicon.ico" type="image/x-icon">
    <link rel="shortcut icon" href="<?= $base_url ?>assets/images/favicon.ico" type="image/x-icon">
    <link href="<?= $base_url ?>assets/css/tabler.min.css" rel="stylesheet">
    <link href="<?= $base_url ?>assets/css/tabler-flags.min.css" rel="stylesheet">
    <link href="<?= $base_url ?>assets/css/tabler-socials.min.css" rel="stylesheet">
    <link href="<?= $base_url ?>assets/css/tabler-payments.min.css" rel="stylesheet">
    <link href="<?= $base_url ?>assets/css/tabler-vendors.min.css" rel="stylesheet">
    <link href="<?= $base_url ?>assets/css/tabler-marketing.min.css" rel="stylesheet">
    <link href="<?= $base_url ?>assets/css/tabler-themes.min.css" rel="stylesheet">
    <link href="<?= $base_url ?>assets/css/demo.min.css" rel="stylesheet">
    <style>
        @import url("<?= $base_url ?>assets/css/inter.css");
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/animate.css@4.1.1/animate.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/dist/tabler-icons.min.css" />
</head>

<body>
    <!-- BEGIN GLOBAL THEME SCRIPT -->
    <script src="<?= $base_url ?>assets/js/tabler-theme.min.js"></script>
    <!-- END GLOBAL THEME SCRIPT -->

    <div class="">
        <!-- BEGIN NAVBAR -->
        <header class="navbar navbar-expand-md d-print-none">
            <div class="container-xl">
                <!-- BEGIN NAVBAR TOGGLER -->
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbar-menu" aria-controls="navbar-menu"
                    aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <!-- END NAVBAR TOGGLER -->

                <!-- BEGIN NAVBAR LOGO -->
                <div class="navbar-brand navbar-brand-autodark d-none-navbar-horizontal pe-0 pe-md-3">
                    <a href="/plant/dashboard">
                        <img src="<?= $base_url ?>assets/images/mercana-logo.png" class="w-10" alt="">
                    </a>
                </div>
                <!-- END NAVBAR LOGO -->

                <div class="navbar-nav flex-row order-md-last">
                    <div class="d-none d-md-flex">
                        <!-- Dark/Light toggle -->
                        <div class="nav-item">
                            <a href="?theme=dark" class="nav-link px-0 hide-theme-dark"
                                title="Enable dark mode" data-bs-toggle="tooltip" data-bs-placement="bottom">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" class="icon icon-1">
                                    <path d="M12 3c.132 0 .263 0 .393 0a7.5 7.5 0 0 0 7.92 12.446a9 9 0 1 1 -8.313 -12.454z"></path>
                                </svg>
                            </a>
                            <a href="?theme=light" class="nav-link px-0 hide-theme-light"
                                title="Enable light mode" data-bs-toggle="tooltip" data-bs-placement="bottom">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" class="icon icon-1">
                                    <path d="M12 12m-4 0a4 4 0 1 0 8 0a4 4 0 1 0 -8 0"></path>
                                    <path d="M3 12h1m8 -9v1m8 8h1m-9 8v1m-6.4 -15.4l.7 .7m12.1 -.7l-.7 .7m0 11.4l.7 .7m-12.1 -.7l-.7 .7"></path>
                                </svg>
                            </a>
                        </div>
                    </div>

                    <!-- User Dropdown -->
                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link d-flex lh-1 p-0 px-2" data-bs-toggle="dropdown"
                            aria-label="Open user menu">
                            <span class="avatar avatar-sm"
                                style="background-color:#206bc4; color:#fff; font-weight:700; font-size:.85rem;">
                                <?= strtoupper(substr($plant['plant_name'], 0, 2)) ?>
                            </span>
                            <div class="d-none d-xl-block ps-2">
                                <div><?= htmlspecialchars($plant['plant_name']) ?></div>
                                <div class="mt-1 small text-secondary"><?= htmlspecialchars($plant['plant_id_code']) ?></div>
                            </div>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                            <a href="/plant/settings" class="dropdown-item">
                                <i class="ti ti-building-factory-2 me-2"></i> Profile
                            </a>
                            <a href="<?= $base_url ?>views/plant_logout.php" class="dropdown-item text-danger">
                                <i class="ti ti-logout me-2"></i> Logout
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <!-- BEGIN SECOND NAVBAR (nav links) -->
        <header class="navbar-expand-md">
            <div class="collapse navbar-collapse" id="navbar-menu">
                <div class="navbar">
                    <div class="container-xl">
                        <div class="row flex-column flex-md-row flex-fill align-items-center">
                            <div class="col">
                                <ul class="navbar-nav">

                                    <li id="nav1" class="nav-item">
                                        <a class="nav-link" href="<?= $base_url ?>plant/dashboard">
                                            <span class="nav-link-icon d-md-none d-lg-inline-block">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                    class="icon icon-1">
                                                    <path d="M5 12l-2 0l9 -9l9 9l-2 0"></path>
                                                    <path d="M5 12v7a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-7"></path>
                                                    <path d="M9 21v-6a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v6"></path>
                                                </svg>
                                            </span>
                                            <span class="nav-link-title">Home</span>
                                        </a>
                                    </li>

                                    <li id="nav2" class="nav-item">
                                        <a class="nav-link" href="<?= $base_url ?>plant/order">
                                            <span class="nav-link-icon d-md-none d-lg-inline-block">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                    class="icon icon-tabler icons-tabler-outline icon-tabler-shopping-cart">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                    <path d="M4 19a2 2 0 1 0 4 0a2 2 0 1 0 -4 0" />
                                                    <path d="M15 19a2 2 0 1 0 4 0a2 2 0 1 0 -4 0" />
                                                    <path d="M17 17h-11v-14h-2" />
                                                    <path d="M6 5l14 1l-1 7h-13" />
                                                </svg>
                                            </span>
                                            <span class="nav-link-title">Orders</span>
                                        </a>
                                    </li>

                                    <li id="nav12" class="nav-item">
                                        <a class="nav-link" href="<?= $base_url ?>plant/settings">
                                            <span class="nav-link-icon d-md-none d-lg-inline-block">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                    class="icon icon-tabler icons-tabler-outline icon-tabler-settings">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                    <path
                                                        d="M10.325 4.317c.426 -1.756 2.924 -1.756 3.35 0a1.724 1.724 0 0 0 2.573 1.066c1.543 -.94 3.31 .826 2.37 2.37a1.724 1.724 0 0 0 1.065 2.572c1.756 .426 1.756 2.924 0 3.35a1.724 1.724 0 0 0 -1.066 2.573c.94 1.543 -.826 3.31 -2.37 2.37a1.724 1.724 0 0 0 -2.572 1.065c-.426 1.756 -2.924 1.756 -3.35 0a1.724 1.724 0 0 0 -2.573 -1.066c-1.543 .94 -3.31 -.826 -2.37 -2.37a1.724 1.724 0 0 0 -1.065 -2.572c-1.756 -.426 -1.756 -2.924 0 -3.35a1.724 1.724 0 0 0 1.066 -2.573c-.94 -1.543 .826 -3.31 2.37 -2.37c1 .608 2.296 .07 2.572 -1.065" />
                                                    <path d="M9 12a3 3 0 1 0 6 0a3 3 0 0 0 -6 0" />
                                                </svg>
                                                </svg>
                                            </span> <span class="nav-link-title">Settings</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </header>
        <!-- END NAVBAR -->
    </div>
    <script src="<?= $base_url ?>assets/js/tabler.min.js" defer></script>
    <script src="<?= $base_url ?>assets/js/demo.min.js" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>