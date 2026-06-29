<?php
header('Content-Type: text/html; charset=UTF-8');

require_once __DIR__ . '/../config/db.php';

// session_start();
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['username'])) {
    $_SESSION['error'] = "<b>Session expired</b><br> Your session has timed out due to inactivity. Please log in again to continue.";
    header('Location: /admin');
    exit();
}

if (!isset($_SESSION['UserID'])) {
    $_SESSION['error'] = "<b>Session expired</b><br> Your session has timed out due to inactivity. Please log in again to continue.";
    header('Location: /admin');
    exit();
}

require_once 'App.php';

$profile_id = $_SESSION['UserID'];

$admin_query = "SELECT * FROM admin_users WHERE id = $profile_id";
$admins = mysqli_query($con, $admin_query);
$isadmin = mysqli_fetch_assoc($admins);
if (!$isadmin) {
    header("Location: /admin");
    die('Error: ' . mysqli_error($con));
}

if ($isadmin['status'] == 'inactive') {

    $saved_success = "";
    $_SESSION = array();

    // header("Location: /admin");
    $_SESSION['saved_success'] = "Logout successfully.";
    $_SESSION['username'] = '';
    $_SESSION['is_logged'] = 0;
    header("Location: /admin");
    exit();
}



// $queryq = "SELECT * FROM projects";
// $projects = mysqli_query($con, $queryq);

// if (!$projects) {
//     die('Error: ' . mysqli_error($con));
// }
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Dashboard</title>
    <script type="text/javascript" crossorigin="anonymous" async="" src="<?= $base_url ?>assets/js/array.js"></script>

    <link rel="icon" href="<?= $base_url ?>assets/images/favicon.ico" type="image/x-icon">
    <link rel="shortcut icon" href="<?= $base_url ?>assets/images/favicon.ico" type="image/x-icon">
    <link href="<?= $base_url ?>assets/css/jsvectormap.css" rel="stylesheet">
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
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/animate.css@4.1.1/animate.min.css">
</head>
<body>
    <!-- BEGIN GLOBAL THEME SCRIPT -->
    <script src="<?= $base_url ?>assets/js/tabler-theme.min.js"></script>
    <!-- END GLOBAL THEME SCRIPT -->
    <div class="page">
        <!-- BEGIN NAVBAR  -->
        <header class="navbar navbar-expand-md d-print-none">
            <div class="container-xl">
                <!-- BEGIN NAVBAR TOGGLER -->
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbar-menu"
                    aria-controls="navbar-menu" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <!-- END NAVBAR TOGGLER -->
                <!-- BEGIN NAVBAR LOGO -->
                <div class="navbar-brand navbar-brand-autodark d-none-navbar-horizontal pe-0 pe-md-3">
                    <a href="." aria-label="Tabler">
                        <img src="<?= $base_url ?>assets/images/mercana-logo.png" class="w-10" alt="">
                    </a>
                </div>
                <!-- END NAVBAR LOGO -->
                <div class="navbar-nav flex-row order-md-last">
                    <div class="nav-item d-none d-md-flex me-3">
                        <div class="btn-list">
                            
                        </div>
                    </div>
                    <div class="d-none d-md-flex">
                        <div class="nav-item">
                            <a href="?theme=dark" class="nav-link px-0 hide-theme-dark" title="Enable dark mode"
                                data-bs-toggle="tooltip" data-bs-placement="bottom">
                                <!-- Download SVG icon from http://tabler.io/icons/icon/moon -->
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" class="icon icon-1">
                                    <path
                                        d="M12 3c.132 0 .263 0 .393 0a7.5 7.5 0 0 0 7.92 12.446a9 9 0 1 1 -8.313 -12.454z">
                                    </path>
                                </svg>
                            </a>
                            <a href="?theme=light" class="nav-link px-0 hide-theme-light" title="Enable light mode"
                                data-bs-toggle="tooltip" data-bs-placement="bottom">
                                <!-- Download SVG icon from http://tabler.io/icons/icon/sun -->
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" class="icon icon-1">
                                    <path d="M12 12m-4 0a4 4 0 1 0 8 0a4 4 0 1 0 -8 0"></path>
                                    <path
                                        d="M3 12h1m8 -9v1m8 8h1m-9 8v1m-6.4 -15.4l.7 .7m12.1 -.7l-.7 .7m0 11.4l.7 .7m-12.1 -.7l-.7 .7">
                                    </path>
                                </svg>
                            </a>
                        </div>
                        <div class="nav-item dropdown d-none d-md-flex">

                            <div class="dropdown-menu dropdown-menu-arrow dropdown-menu-end dropdown-menu-card">
                                <div class="card">
                                    <div class="card-header d-flex">
                                        <h3 class="card-title">Notifications</h3>
                                        <div class="btn-close ms-auto" data-bs-dismiss="dropdown"></div>
                                    </div>
                                    <div class="list-group list-group-flush list-group-hoverable">
                                        <div class="list-group-item">
                                            <div class="row align-items-center">
                                                <div class="col-auto"><span
                                                        class="status-dot status-dot-animated bg-red d-block"></span>
                                                </div>
                                                <div class="col text-truncate">
                                                    <a href="#" class="text-body d-block">Example 1</a>
                                                    <div class="d-block text-secondary text-truncate mt-n1">Change
                                                        deprecated html tags to text decoration classes (#29604)</div>
                                                </div>
                                                <div class="col-auto">
                                                    <a href="#" class="list-group-item-actions">
                                                        <!-- Download SVG icon from http://tabler.io/icons/icon/star -->
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                            viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                            stroke-width="2" stroke-linecap="round"
                                                            stroke-linejoin="round" class="icon text-muted icon-2">
                                                            <path
                                                                d="M12 17.75l-6.172 3.245l1.179 -6.873l-5 -4.867l6.9 -1l3.086 -6.253l3.086 6.253l6.9 1l-5 4.867l1.179 6.873z">
                                                            </path>
                                                        </svg>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="list-group-item">
                                            <div class="row align-items-center">
                                                <div class="col-auto"><span class="status-dot d-block"></span></div>
                                                <div class="col text-truncate">
                                                    <a href="#" class="text-body d-block">Example 2</a>
                                                    <div class="d-block text-secondary text-truncate mt-n1">
                                                        justify-content:between ⇒ justify-content:space-between (#29734)
                                                    </div>
                                                </div>
                                                <div class="col-auto">

                                                </div>
                                            </div>
                                        </div>
                                        <div class="list-group-item">
                                            <div class="row align-items-center">
                                                <div class="col-auto"><span class="status-dot d-block"></span></div>
                                                <div class="col text-truncate">
                                                    <a href="#" class="text-body d-block">Example 3</a>
                                                    <div class="d-block text-secondary text-truncate mt-n1">Update
                                                        change-version.js (#29736)</div>
                                                </div>
                                                <div class="col-auto">
                                                    <a href="#" class="list-group-item-actions">
                                                        <!-- Download SVG icon from http://tabler.io/icons/icon/star -->
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                            viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                            stroke-width="2" stroke-linecap="round"
                                                            stroke-linejoin="round" class="icon text-muted icon-2">
                                                            <path
                                                                d="M12 17.75l-6.172 3.245l1.179 -6.873l-5 -4.867l6.9 -1l3.086 -6.253l3.086 6.253l6.9 1l-5 4.867l1.179 6.873z">
                                                            </path>
                                                        </svg>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="list-group-item">
                                            <div class="row align-items-center">
                                                <div class="col-auto"><span
                                                        class="status-dot status-dot-animated bg-green d-block"></span>
                                                </div>
                                                <div class="col text-truncate">
                                                    <a href="#" class="text-body d-block">Example 4</a>
                                                    <div class="d-block text-secondary text-truncate mt-n1">Regenerate
                                                        package-lock.json (#29730)</div>
                                                </div>
                                                <div class="col-auto">
                                                    <a href="#" class="list-group-item-actions">
                                                        <!-- Download SVG icon from http://tabler.io/icons/icon/star -->
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                            viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                            stroke-width="2" stroke-linecap="round"
                                                            stroke-linejoin="round" class="icon text-muted icon-2">
                                                            <path
                                                                d="M12 17.75l-6.172 3.245l1.179 -6.873l-5 -4.867l6.9 -1l3.086 -6.253l3.086 6.253l6.9 1l-5 4.867l1.179 6.873z">
                                                            </path>
                                                        </svg>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col">
                                                <a href="#" class="btn btn-2 w-100"> Archive all </a>
                                            </div>
                                            <div class="col">
                                                <a href="#" class="btn btn-2 w-100"> Mark all as read </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="nav-item dropdown d-none d-md-flex me-3">

                            <div class="dropdown-menu dropdown-menu-arrow dropdown-menu-end dropdown-menu-card">
                                <div class="card">
                                    <div class="card-header">
                                        <div class="card-title">My Apps</div>
                                        <div class="card-actions btn-actions">
                                            <a href="#" class="btn-action">
                                                <!-- Download SVG icon from http://tabler.io/icons/icon/settings -->
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                    class="icon icon-1">
                                                    <path
                                                        d="M10.325 4.317c.426 -1.756 2.924 -1.756 3.35 0a1.724 1.724 0 0 0 2.573 1.066c1.543 -.94 3.31 .826 2.37 2.37a1.724 1.724 0 0 0 1.065 2.572c1.756 .426 1.756 2.924 0 3.35a1.724 1.724 0 0 0 -1.066 2.573c.94 1.543 -.826 3.31 -2.37 2.37a1.724 1.724 0 0 0 -2.572 1.065c-.426 1.756 -2.924 1.756 -3.35 0a1.724 1.724 0 0 0 -2.573 -1.066c-1.543 .94 -3.31 -.826 -2.37 -2.37a1.724 1.724 0 0 0 -1.065 -2.572c-1.756 -.426 -1.756 -2.924 0 -3.35a1.724 1.724 0 0 0 1.066 -2.573c-.94 -1.543 .826 -3.31 2.37 -2.37c1 .608 2.296 .07 2.572 -1.065z">
                                                    </path>
                                                    <path d="M9 12a3 3 0 1 0 6 0a3 3 0 0 0 -6 0"></path>
                                                </svg>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="card-body scroll-y p-2" style="max-height: 50vh">
                                        <div class="row g-0">
                                            <div class="col-4">
                                                <a href="#"
                                                    class="d-flex flex-column flex-center text-center text-secondary py-2 px-2 link-hoverable">
                                                    <img src="<?= $base_url ?>assets/images/amazon.svg"
                                                        class="w-6 h-6 mx-auto mb-2" width="24" height="24" alt="">
                                                    <span class="h5">Amazon</span>
                                                </a>
                                            </div>
                                            <div class="col-4">
                                                <a href="#"
                                                    class="d-flex flex-column flex-center text-center text-secondary py-2 px-2 link-hoverable">
                                                    <img src="<?= $base_url ?>assets/images/android.svg"
                                                        class="w-6 h-6 mx-auto mb-2" width="24" height="24" alt="">
                                                    <span class="h5">Android</span>
                                                </a>
                                            </div>
                                            <div class="col-4">
                                                <a href="#"
                                                    class="d-flex flex-column flex-center text-center text-secondary py-2 px-2 link-hoverable">
                                                    <img src="<?= $base_url ?>assets/images/app-store.svg"
                                                        class="w-6 h-6 mx-auto mb-2" width="24" height="24" alt="">
                                                    <span class="h5">Apple App Store</span>
                                                </a>
                                            </div>
                                            <div class="col-4">
                                                <a href="#"
                                                    class="d-flex flex-column flex-center text-center text-secondary py-2 px-2 link-hoverable">
                                                    <img src="<?= $base_url ?>assets/images/apple-podcast.svg"
                                                        class="w-6 h-6 mx-auto mb-2" width="24" height="24" alt="">
                                                    <span class="h5">Apple Podcast</span>
                                                </a>
                                            </div>
                                            <div class="col-4">
                                                <a href="#"
                                                    class="d-flex flex-column flex-center text-center text-secondary py-2 px-2 link-hoverable">
                                                    <img src="<?= $base_url ?>assets/images/apple.svg"
                                                        class="w-6 h-6 mx-auto mb-2" width="24" height="24" alt="">
                                                    <span class="h5">Apple</span>
                                                </a>
                                            </div>
                                            <div class="col-4">
                                                <a href="#"
                                                    class="d-flex flex-column flex-center text-center text-secondary py-2 px-2 link-hoverable">
                                                    <img src="<?= $base_url ?>assets/images/behance.svg"
                                                        class="w-6 h-6 mx-auto mb-2" width="24" height="24" alt="">
                                                    <span class="h5">Behance</span>
                                                </a>
                                            </div>
                                            <div class="col-4">
                                                <a href="#"
                                                    class="d-flex flex-column flex-center text-center text-secondary py-2 px-2 link-hoverable">
                                                    <img src="<?= $base_url ?>assets/images/discord.svg"
                                                        class="w-6 h-6 mx-auto mb-2" width="24" height="24" alt="">
                                                    <span class="h5">Discord</span>
                                                </a>
                                            </div>
                                            <div class="col-4">
                                                <a href="#"
                                                    class="d-flex flex-column flex-center text-center text-secondary py-2 px-2 link-hoverable">
                                                    <img src="<?= $base_url ?>assets/images/dribbble.svg"
                                                        class="w-6 h-6 mx-auto mb-2" width="24" height="24" alt="">
                                                    <span class="h5">Dribbble</span>
                                                </a>
                                            </div>
                                            <div class="col-4">
                                                <a href="#"
                                                    class="d-flex flex-column flex-center text-center text-secondary py-2 px-2 link-hoverable">
                                                    <img src="<?= $base_url ?>assets/images/dropbox.svg"
                                                        class="w-6 h-6 mx-auto mb-2" width="24" height="24" alt="">
                                                    <span class="h5">Dropbox</span>
                                                </a>
                                            </div>
                                            <div class="col-4">
                                                <a href="#"
                                                    class="d-flex flex-column flex-center text-center text-secondary py-2 px-2 link-hoverable">
                                                    <img src="<?= $base_url ?>assets/images/ever-green.svg"
                                                        class="w-6 h-6 mx-auto mb-2" width="24" height="24" alt="">
                                                    <span class="h5">Ever Green</span>
                                                </a>
                                            </div>
                                            <div class="col-4">
                                                <a href="#"
                                                    class="d-flex flex-column flex-center text-center text-secondary py-2 px-2 link-hoverable">
                                                    <img src="<?= $base_url ?>assets/images/facebook.svg"
                                                        class="w-6 h-6 mx-auto mb-2" width="24" height="24" alt="">
                                                    <span class="h5">Facebook</span>
                                                </a>
                                            </div>
                                            <div class="col-4">
                                                <a href="#"
                                                    class="d-flex flex-column flex-center text-center text-secondary py-2 px-2 link-hoverable">
                                                    <img src="<?= $base_url ?>assets/images/figma.svg"
                                                        class="w-6 h-6 mx-auto mb-2" width="24" height="24" alt="">
                                                    <span class="h5">Figma</span>
                                                </a>
                                            </div>
                                            <div class="col-4">
                                                <a href="#"
                                                    class="d-flex flex-column flex-center text-center text-secondary py-2 px-2 link-hoverable">
                                                    <img src="<?= $base_url ?>assets/images/github.svg"
                                                        class="w-6 h-6 mx-auto mb-2" width="24" height="24" alt="">
                                                    <span class="h5">GitHub</span>
                                                </a>
                                            </div>
                                            <div class="col-4">
                                                <a href="#"
                                                    class="d-flex flex-column flex-center text-center text-secondary py-2 px-2 link-hoverable">
                                                    <img src="<?= $base_url ?>assets/images/gitlab.svg"
                                                        class="w-6 h-6 mx-auto mb-2" width="24" height="24" alt="">
                                                    <span class="h5">GitLab</span>
                                                </a>
                                            </div>
                                            <div class="col-4">
                                                <a href="#"
                                                    class="d-flex flex-column flex-center text-center text-secondary py-2 px-2 link-hoverable">
                                                    <img src="<?= $base_url ?>assets/images/google-ads.svg"
                                                        class="w-6 h-6 mx-auto mb-2" width="24" height="24" alt="">
                                                    <span class="h5">Google Ads</span>
                                                </a>
                                            </div>
                                            <div class="col-4">
                                                <a href="#"
                                                    class="d-flex flex-column flex-center text-center text-secondary py-2 px-2 link-hoverable">
                                                    <img src="<?= $base_url ?>assets/images/google-adsense.svg"
                                                        class="w-6 h-6 mx-auto mb-2" width="24" height="24" alt="">
                                                    <span class="h5">Google AdSense</span>
                                                </a>
                                            </div>
                                            <div class="col-4">
                                                <a href="#"
                                                    class="d-flex flex-column flex-center text-center text-secondary py-2 px-2 link-hoverable">
                                                    <img src="<?= $base_url ?>assets/images/google-analytics.svg"
                                                        class="w-6 h-6 mx-auto mb-2" width="24" height="24" alt="">
                                                    <span class="h5">Google Analytics</span>
                                                </a>
                                            </div>
                                            <div class="col-4">
                                                <a href="#"
                                                    class="d-flex flex-column flex-center text-center text-secondary py-2 px-2 link-hoverable">
                                                    <img src="<?= $base_url ?>assets/images/google-cloud.svg"
                                                        class="w-6 h-6 mx-auto mb-2" width="24" height="24" alt="">
                                                    <span class="h5">Google Cloud</span>
                                                </a>
                                            </div>
                                            <div class="col-4">
                                                <a href="#"
                                                    class="d-flex flex-column flex-center text-center text-secondary py-2 px-2 link-hoverable">
                                                    <img src="<?= $base_url ?>assets/images/google-drive.svg"
                                                        class="w-6 h-6 mx-auto mb-2" width="24" height="24" alt="">
                                                    <span class="h5">Google Drive</span>
                                                </a>
                                            </div>
                                            <div class="col-4">
                                                <a href="#"
                                                    class="d-flex flex-column flex-center text-center text-secondary py-2 px-2 link-hoverable">
                                                    <img src="<?= $base_url ?>assets/images/google-fit.svg"
                                                        class="w-6 h-6 mx-auto mb-2" width="24" height="24" alt="">
                                                    <span class="h5">Google Fit</span>
                                                </a>
                                            </div>
                                            <div class="col-4">
                                                <a href="#"
                                                    class="d-flex flex-column flex-center text-center text-secondary py-2 px-2 link-hoverable">
                                                    <img src="<?= $base_url ?>assets/images/google-home.svg"
                                                        class="w-6 h-6 mx-auto mb-2" width="24" height="24" alt="">
                                                    <span class="h5">Google Home</span>
                                                </a>
                                            </div>
                                            <div class="col-4">
                                                <a href="#"
                                                    class="d-flex flex-column flex-center text-center text-secondary py-2 px-2 link-hoverable">
                                                    <img src="<?= $base_url ?>assets/images/google-maps.svg"
                                                        class="w-6 h-6 mx-auto mb-2" width="24" height="24" alt="">
                                                    <span class="h5">Google Maps</span>
                                                </a>
                                            </div>
                                            <div class="col-4">
                                                <a href="#"
                                                    class="d-flex flex-column flex-center text-center text-secondary py-2 px-2 link-hoverable">
                                                    <img src="<?= $base_url ?>assets/images/google-meet.svg"
                                                        class="w-6 h-6 mx-auto mb-2" width="24" height="24" alt="">
                                                    <span class="h5">Google Meet</span>
                                                </a>
                                            </div>
                                            <div class="col-4">
                                                <a href="#"
                                                    class="d-flex flex-column flex-center text-center text-secondary py-2 px-2 link-hoverable">
                                                    <img src="<?= $base_url ?>assets/images/google-photos.svg"
                                                        class="w-6 h-6 mx-auto mb-2" width="24" height="24" alt="">
                                                    <span class="h5">Google Photos</span>
                                                </a>
                                            </div>
                                            <div class="col-4">
                                                <a href="#"
                                                    class="d-flex flex-column flex-center text-center text-secondary py-2 px-2 link-hoverable">
                                                    <img src="<?= $base_url ?>assets/images/google-play.svg"
                                                        class="w-6 h-6 mx-auto mb-2" width="24" height="24" alt="">
                                                    <span class="h5">Google Play</span>
                                                </a>
                                            </div>
                                            <div class="col-4">
                                                <a href="#"
                                                    class="d-flex flex-column flex-center text-center text-secondary py-2 px-2 link-hoverable">
                                                    <img src="<?= $base_url ?>assets/images/google-shopping.svg"
                                                        class="w-6 h-6 mx-auto mb-2" width="24" height="24" alt="">
                                                    <span class="h5">Google Shopping</span>
                                                </a>
                                            </div>
                                            <div class="col-4">
                                                <a href="#"
                                                    class="d-flex flex-column flex-center text-center text-secondary py-2 px-2 link-hoverable">
                                                    <img src="<?= $base_url ?>assets/images/google-teams.svg"
                                                        class="w-6 h-6 mx-auto mb-2" width="24" height="24" alt="">
                                                    <span class="h5">Google Teams</span>
                                                </a>
                                            </div>
                                            <div class="col-4">
                                                <a href="#"
                                                    class="d-flex flex-column flex-center text-center text-secondary py-2 px-2 link-hoverable">
                                                    <img src="<?= $base_url ?>assets/images/google.svg"
                                                        class="w-6 h-6 mx-auto mb-2" width="24" height="24" alt="">
                                                    <span class="h5">Google</span>
                                                </a>
                                            </div>
                                            <div class="col-4">
                                                <a href="#"
                                                    class="d-flex flex-column flex-center text-center text-secondary py-2 px-2 link-hoverable">
                                                    <img src="<?= $base_url ?>assets/images/instagram.svg"
                                                        class="w-6 h-6 mx-auto mb-2" width="24" height="24" alt="">
                                                    <span class="h5">Instagram</span>
                                                </a>
                                            </div>
                                            <div class="col-4">
                                                <a href="#"
                                                    class="d-flex flex-column flex-center text-center text-secondary py-2 px-2 link-hoverable">
                                                    <img src="<?= $base_url ?>assets/images/klarna.svg"
                                                        class="w-6 h-6 mx-auto mb-2" width="24" height="24" alt="">
                                                    <span class="h5">Klarna</span>
                                                </a>
                                            </div>
                                            <div class="col-4">
                                                <a href="#"
                                                    class="d-flex flex-column flex-center text-center text-secondary py-2 px-2 link-hoverable">
                                                    <img src="<?= $base_url ?>assets/images/linkedin.svg"
                                                        class="w-6 h-6 mx-auto mb-2" width="24" height="24" alt="">
                                                    <span class="h5">LinkedIn</span>
                                                </a>
                                            </div>
                                            <div class="col-4">
                                                <a href="#"
                                                    class="d-flex flex-column flex-center text-center text-secondary py-2 px-2 link-hoverable">
                                                    <img src="<?= $base_url ?>assets/images/mailchimp.svg"
                                                        class="w-6 h-6 mx-auto mb-2" width="24" height="24" alt="">
                                                    <span class="h5">Mailchimp</span>
                                                </a>
                                            </div>
                                            <div class="col-4">
                                                <a href="#"
                                                    class="d-flex flex-column flex-center text-center text-secondary py-2 px-2 link-hoverable">
                                                    <img src="<?= $base_url ?>assets/images/medium.svg"
                                                        class="w-6 h-6 mx-auto mb-2" width="24" height="24" alt="">
                                                    <span class="h5">Medium</span>
                                                </a>
                                            </div>
                                            <div class="col-4">
                                                <a href="#"
                                                    class="d-flex flex-column flex-center text-center text-secondary py-2 px-2 link-hoverable">
                                                    <img src="<?= $base_url ?>assets/images/messenger.svg"
                                                        class="w-6 h-6 mx-auto mb-2" width="24" height="24" alt="">
                                                    <span class="h5">Messenger</span>
                                                </a>
                                            </div>
                                            <div class="col-4">
                                                <a href="#"
                                                    class="d-flex flex-column flex-center text-center text-secondary py-2 px-2 link-hoverable">
                                                    <img src="<?= $base_url ?>assets/images/meta.svg"
                                                        class="w-6 h-6 mx-auto mb-2" width="24" height="24" alt="">
                                                    <span class="h5">Meta</span>
                                                </a>
                                            </div>
                                            <div class="col-4">
                                                <a href="#"
                                                    class="d-flex flex-column flex-center text-center text-secondary py-2 px-2 link-hoverable">
                                                    <img src="<?= $base_url ?>assets/images/monday.svg"
                                                        class="w-6 h-6 mx-auto mb-2" width="24" height="24" alt="">
                                                    <span class="h5">Monday</span>
                                                </a>
                                            </div>
                                            <div class="col-4">
                                                <a href="#"
                                                    class="d-flex flex-column flex-center text-center text-secondary py-2 px-2 link-hoverable">
                                                    <img src="<?= $base_url ?>assets/images/netflix.svg"
                                                        class="w-6 h-6 mx-auto mb-2" width="24" height="24" alt="">
                                                    <span class="h5">Netflix</span>
                                                </a>
                                            </div>
                                            <div class="col-4">
                                                <a href="#"
                                                    class="d-flex flex-column flex-center text-center text-secondary py-2 px-2 link-hoverable">
                                                    <img src="<?= $base_url ?>assets/images/notion.svg"
                                                        class="w-6 h-6 mx-auto mb-2" width="24" height="24" alt="">
                                                    <span class="h5">Notion</span>
                                                </a>
                                            </div>
                                            <div class="col-4">
                                                <a href="#"
                                                    class="d-flex flex-column flex-center text-center text-secondary py-2 px-2 link-hoverable">
                                                    <img src="<?= $base_url ?>assets/images/office-365.svg"
                                                        class="w-6 h-6 mx-auto mb-2" width="24" height="24" alt="">
                                                    <span class="h5">Office 365</span>
                                                </a>
                                            </div>
                                            <div class="col-4">
                                                <a href="#"
                                                    class="d-flex flex-column flex-center text-center text-secondary py-2 px-2 link-hoverable">
                                                    <img src="<?= $base_url ?>assets/images/opera.svg"
                                                        class="w-6 h-6 mx-auto mb-2" width="24" height="24" alt="">
                                                    <span class="h5">Opera</span>
                                                </a>
                                            </div>
                                            <div class="col-4">
                                                <a href="#"
                                                    class="d-flex flex-column flex-center text-center text-secondary py-2 px-2 link-hoverable">
                                                    <img src="<?= $base_url ?>assets/images/paypal.svg"
                                                        class="w-6 h-6 mx-auto mb-2" width="24" height="24" alt="">
                                                    <span class="h5">PayPal</span>
                                                </a>
                                            </div>
                                            <div class="col-4">
                                                <a href="#"
                                                    class="d-flex flex-column flex-center text-center text-secondary py-2 px-2 link-hoverable">
                                                    <img src="<?= $base_url ?>assets/images/petreon.svg"
                                                        class="w-6 h-6 mx-auto mb-2" width="24" height="24" alt="">
                                                    <span class="h5">Patreon</span>
                                                </a>
                                            </div>
                                            <div class="col-4">
                                                <a href="#"
                                                    class="d-flex flex-column flex-center text-center text-secondary py-2 px-2 link-hoverable">
                                                    <img src="<?= $base_url ?>assets/images/pinterest.svg"
                                                        class="w-6 h-6 mx-auto mb-2" width="24" height="24" alt="">
                                                    <span class="h5">Pinterest</span>
                                                </a>
                                            </div>
                                            <div class="col-4">
                                                <a href="#"
                                                    class="d-flex flex-column flex-center text-center text-secondary py-2 px-2 link-hoverable">
                                                    <img src="<?= $base_url ?>assets/images/play-store.svg"
                                                        class="w-6 h-6 mx-auto mb-2" width="24" height="24" alt="">
                                                    <span class="h5">Play Store</span>
                                                </a>
                                            </div>
                                            <div class="col-4">
                                                <a href="#"
                                                    class="d-flex flex-column flex-center text-center text-secondary py-2 px-2 link-hoverable">
                                                    <img src="<?= $base_url ?>assets/images/quora.svg"
                                                        class="w-6 h-6 mx-auto mb-2" width="24" height="24" alt="">
                                                    <span class="h5">Quora</span>
                                                </a>
                                            </div>
                                            <div class="col-4">
                                                <a href="#"
                                                    class="d-flex flex-column flex-center text-center text-secondary py-2 px-2 link-hoverable">
                                                    <img src="<?= $base_url ?>assets/images/reddit.svg"
                                                        class="w-6 h-6 mx-auto mb-2" width="24" height="24" alt="">
                                                    <span class="h5">Reddit</span>
                                                </a>
                                            </div>
                                            <div class="col-4">
                                                <a href="#"
                                                    class="d-flex flex-column flex-center text-center text-secondary py-2 px-2 link-hoverable">
                                                    <img src="<?= $base_url ?>assets/images/shopify.svg"
                                                        class="w-6 h-6 mx-auto mb-2" width="24" height="24" alt="">
                                                    <span class="h5">Shopify</span>
                                                </a>
                                            </div>
                                            <div class="col-4">
                                                <a href="#"
                                                    class="d-flex flex-column flex-center text-center text-secondary py-2 px-2 link-hoverable">
                                                    <img src="<?= $base_url ?>assets/images/skype.svg"
                                                        class="w-6 h-6 mx-auto mb-2" width="24" height="24" alt="">
                                                    <span class="h5">Skype</span>
                                                </a>
                                            </div>
                                            <div class="col-4">
                                                <a href="#"
                                                    class="d-flex flex-column flex-center text-center text-secondary py-2 px-2 link-hoverable">
                                                    <img src="<?= $base_url ?>assets/images/slack.svg"
                                                        class="w-6 h-6 mx-auto mb-2" width="24" height="24" alt="">
                                                    <span class="h5">Slack</span>
                                                </a>
                                            </div>
                                            <div class="col-4">
                                                <a href="#"
                                                    class="d-flex flex-column flex-center text-center text-secondary py-2 px-2 link-hoverable">
                                                    <img src="<?= $base_url ?>assets/images/snapchat.svg"
                                                        class="w-6 h-6 mx-auto mb-2" width="24" height="24" alt="">
                                                    <span class="h5">Snapchat</span>
                                                </a>
                                            </div>
                                            <div class="col-4">
                                                <a href="#"
                                                    class="d-flex flex-column flex-center text-center text-secondary py-2 px-2 link-hoverable">
                                                    <img src="<?= $base_url ?>assets/images/soundcloud.svg"
                                                        class="w-6 h-6 mx-auto mb-2" width="24" height="24" alt="">
                                                    <span class="h5">SoundCloud</span>
                                                </a>
                                            </div>
                                            <div class="col-4">
                                                <a href="#"
                                                    class="d-flex flex-column flex-center text-center text-secondary py-2 px-2 link-hoverable">
                                                    <img src="<?= $base_url ?>assets/images/spotify.svg"
                                                        class="w-6 h-6 mx-auto mb-2" width="24" height="24" alt="">
                                                    <span class="h5">Spotify</span>
                                                </a>
                                            </div>
                                            <div class="col-4">
                                                <a href="#"
                                                    class="d-flex flex-column flex-center text-center text-secondary py-2 px-2 link-hoverable">
                                                    <img src="<?= $base_url ?>assets/images/stripe.svg"
                                                        class="w-6 h-6 mx-auto mb-2" width="24" height="24" alt="">
                                                    <span class="h5">Stripe</span>
                                                </a>
                                            </div>
                                            <div class="col-4">
                                                <a href="#"
                                                    class="d-flex flex-column flex-center text-center text-secondary py-2 px-2 link-hoverable">
                                                    <img src="<?= $base_url ?>assets/images/telegram.svg"
                                                        class="w-6 h-6 mx-auto mb-2" width="24" height="24" alt="">
                                                    <span class="h5">Telegram</span>
                                                </a>
                                            </div>
                                            <div class="col-4">
                                                <a href="#"
                                                    class="d-flex flex-column flex-center text-center text-secondary py-2 px-2 link-hoverable">
                                                    <img src="<?= $base_url ?>assets/images/tiktok.svg"
                                                        class="w-6 h-6 mx-auto mb-2" width="24" height="24" alt="">
                                                    <span class="h5">TikTok</span>
                                                </a>
                                            </div>
                                            <div class="col-4">
                                                <a href="#"
                                                    class="d-flex flex-column flex-center text-center text-secondary py-2 px-2 link-hoverable">
                                                    <img src="<?= $base_url ?>assets/images/tinder.svg"
                                                        class="w-6 h-6 mx-auto mb-2" width="24" height="24" alt="">
                                                    <span class="h5">Tinder</span>
                                                </a>
                                            </div>
                                            <div class="col-4">
                                                <a href="#"
                                                    class="d-flex flex-column flex-center text-center text-secondary py-2 px-2 link-hoverable">
                                                    <img src="<?= $base_url ?>assets/images/trello.svg"
                                                        class="w-6 h-6 mx-auto mb-2" width="24" height="24" alt="">
                                                    <span class="h5">Trello</span>
                                                </a>
                                            </div>
                                            <div class="col-4">
                                                <a href="#"
                                                    class="d-flex flex-column flex-center text-center text-secondary py-2 px-2 link-hoverable">
                                                    <img src="<?= $base_url ?>assets/images/truth.svg"
                                                        class="w-6 h-6 mx-auto mb-2" width="24" height="24" alt="">
                                                    <span class="h5">Truth</span>
                                                </a>
                                            </div>
                                            <div class="col-4">
                                                <a href="#"
                                                    class="d-flex flex-column flex-center text-center text-secondary py-2 px-2 link-hoverable">
                                                    <img src="<?= $base_url ?>assets/images/tumblr.svg"
                                                        class="w-6 h-6 mx-auto mb-2" width="24" height="24" alt="">
                                                    <span class="h5">Tumblr</span>
                                                </a>
                                            </div>
                                            <div class="col-4">
                                                <a href="#"
                                                    class="d-flex flex-column flex-center text-center text-secondary py-2 px-2 link-hoverable">
                                                    <img src="<?= $base_url ?>assets/images/twitch.svg"
                                                        class="w-6 h-6 mx-auto mb-2" width="24" height="24" alt="">
                                                    <span class="h5">Twitch</span>
                                                </a>
                                            </div>
                                            <div class="col-4">
                                                <a href="#"
                                                    class="d-flex flex-column flex-center text-center text-secondary py-2 px-2 link-hoverable">
                                                    <img src="<?= $base_url ?>assets/images/twitter.svg"
                                                        class="w-6 h-6 mx-auto mb-2" width="24" height="24" alt="">
                                                    <span class="h5">Twitter</span>
                                                </a>
                                            </div>
                                            <div class="col-4">
                                                <a href="#"
                                                    class="d-flex flex-column flex-center text-center text-secondary py-2 px-2 link-hoverable">
                                                    <img src="<?= $base_url ?>assets/images/vimeo.svg"
                                                        class="w-6 h-6 mx-auto mb-2" width="24" height="24" alt="">
                                                    <span class="h5">Vimeo</span>
                                                </a>
                                            </div>
                                            <div class="col-4">
                                                <a href="#"
                                                    class="d-flex flex-column flex-center text-center text-secondary py-2 px-2 link-hoverable">
                                                    <img src="<?= $base_url ?>assets/images/vk.svg"
                                                        class="w-6 h-6 mx-auto mb-2" width="24" height="24" alt="">
                                                    <span class="h5">VK</span>
                                                </a>
                                            </div>
                                            <div class="col-4">
                                                <a href="#"
                                                    class="d-flex flex-column flex-center text-center text-secondary py-2 px-2 link-hoverable">
                                                    <img src="<?= $base_url ?>assets/images/watppad.svg"
                                                        class="w-6 h-6 mx-auto mb-2" width="24" height="24" alt="">
                                                    <span class="h5">Wattpad</span>
                                                </a>
                                            </div>
                                            <div class="col-4">
                                                <a href="#"
                                                    class="d-flex flex-column flex-center text-center text-secondary py-2 px-2 link-hoverable">
                                                    <img src="<?= $base_url ?>assets/images/webflow.svg"
                                                        class="w-6 h-6 mx-auto mb-2" width="24" height="24" alt="">
                                                    <span class="h5">Webflow</span>
                                                </a>
                                            </div>
                                            <div class="col-4">
                                                <a href="#"
                                                    class="d-flex flex-column flex-center text-center text-secondary py-2 px-2 link-hoverable">
                                                    <img src="<?= $base_url ?>assets/images/whatsapp.svg"
                                                        class="w-6 h-6 mx-auto mb-2" width="24" height="24" alt="">
                                                    <span class="h5">WhatsApp</span>
                                                </a>
                                            </div>
                                            <div class="col-4">
                                                <a href="#"
                                                    class="d-flex flex-column flex-center text-center text-secondary py-2 px-2 link-hoverable">
                                                    <img src="<?= $base_url ?>assets/images/wordpress.svg"
                                                        class="w-6 h-6 mx-auto mb-2" width="24" height="24" alt="">
                                                    <span class="h5">WordPress</span>
                                                </a>
                                            </div>
                                            <div class="col-4">
                                                <a href="#"
                                                    class="d-flex flex-column flex-center text-center text-secondary py-2 px-2 link-hoverable">
                                                    <img src="<?= $base_url ?>assets/images/xing.svg"
                                                        class="w-6 h-6 mx-auto mb-2" width="24" height="24" alt="">
                                                    <span class="h5">Xing</span>
                                                </a>
                                            </div>
                                            <div class="col-4">
                                                <a href="#"
                                                    class="d-flex flex-column flex-center text-center text-secondary py-2 px-2 link-hoverable">
                                                    <img src="<?= $base_url ?>assets/images/yelp.svg"
                                                        class="w-6 h-6 mx-auto mb-2" width="24" height="24" alt="">
                                                    <span class="h5">Yelp</span>
                                                </a>
                                            </div>
                                            <div class="col-4">
                                                <a href="#"
                                                    class="d-flex flex-column flex-center text-center text-secondary py-2 px-2 link-hoverable">
                                                    <img src="<?= $base_url ?>assets/images/youtube.svg"
                                                        class="w-6 h-6 mx-auto mb-2" width="24" height="24" alt="">
                                                    <span class="h5">YouTube</span>
                                                </a>
                                            </div>
                                            <div class="col-4">
                                                <a href="#"
                                                    class="d-flex flex-column flex-center text-center text-secondary py-2 px-2 link-hoverable">
                                                    <img src="<?= $base_url ?>assets/images/zapier.svg"
                                                        class="w-6 h-6 mx-auto mb-2" width="24" height="24" alt="">
                                                    <span class="h5">Zapier</span>
                                                </a>
                                            </div>
                                            <div class="col-4">
                                                <a href="#"
                                                    class="d-flex flex-column flex-center text-center text-secondary py-2 px-2 link-hoverable">
                                                    <img src="<?= $base_url ?>assets/images/zendesk.svg"
                                                        class="w-6 h-6 mx-auto mb-2" width="24" height="24" alt="">
                                                    <span class="h5">Zendesk</span>
                                                </a>
                                            </div>
                                            <div class="col-4">
                                                <a href="#"
                                                    class="d-flex flex-column flex-center text-center text-secondary py-2 px-2 link-hoverable">
                                                    <img src="<?= $base_url ?>assets/images/zoom.svg"
                                                        class="w-6 h-6 mx-auto mb-2" width="24" height="24" alt="">
                                                    <span class="h5">Zoom</span>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link d-flex lh-1 p-0 px-2" data-bs-toggle="dropdown"
                            aria-label="Open user menu">
                            <span class="avatar avatar-sm"
                                style="background-image: url(<?= $base_url ?>assets/images/000m.jpg)"> </span>
                            <div class="d-none d-xl-block ps-2">
                                <div><?= $isadmin['name'] ?></div>
                                <div class="mt-1 small text-secondary"><?= $isadmin['role'] ?></div>
                            </div>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                            <a href="/settings" class="dropdown-item">
                                <i class="ti ti-settings me-2"></i> Settings
                            </a>
                            <a href="<?= $base_url ?>views/admin_logout.php" class="dropdown-item text-danger">
                                <i class="ti ti-logout me-2"></i> Logout
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </header>
        <header class="navbar-expand-md">
            <div class="collapse navbar-collapse" id="navbar-menu">
                <div class="navbar">
                    <div class="container-xl">
                        <div class="row flex-column flex-md-row flex-fill align-items-center">
                            <div class="col">
                                <!-- BEGIN NAVBAR MENU -->
                                <ul class="navbar-nav">

                                    <li id="nav1" class="nav-item">
                                        <a class="nav-link" href="<?= $base_url ?>dashboard">
                                            <span class="nav-link-icon d-md-none d-lg-inline-block">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                    class="icon icon-1">
                                                    <path d="M5 12l-2 0l9 -9l9 9l-2 0"></path>
                                                    <path d="M5 12v7a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-7"></path>
                                                    <path d="M9 21v-6a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v6"></path>
                                                </svg></span>
                                            <span class="nav-link-title">Home</span>
                                        </a>
                                    </li>

                                    <li id="nav2" class="nav-item">
                                        <a class="nav-link" href="<?= $base_url ?>products">
                                            <span class="nav-link-icon d-md-none d-lg-inline-block">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                    class="icon icon-tabler icons-tabler-outline icon-tabler-package">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                    <path d="M12 3l8 4.5l0 9l-8 4.5l-8 -4.5l0 -9l8 -4.5" />
                                                    <path d="M12 12l8 -4.5" />
                                                    <path d="M12 12l0 9" />
                                                    <path d="M12 12l-8 -4.5" />
                                                    <path d="M16 5.25l-8 4.5" />
                                                </svg></span>
                                            <span class="nav-link-title">Products</span>
                                        </a>
                                    </li>

                                    <li id="nav3" class="nav-item">
                                        <a class="nav-link" href="<?= $base_url ?>categories">
                                            <span class="nav-link-icon d-md-none d-lg-inline-block">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                    class="icon icon-tabler icons-tabler-outline icon-tabler-category">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                    <path d="M4 4h6v6h-6l0 -6" />
                                                    <path d="M14 4h6v6h-6l0 -6" />
                                                    <path d="M4 14h6v6h-6l0 -6" />
                                                    <path d="M14 17a3 3 0 1 0 6 0a3 3 0 1 0 -6 0" />
                                                </svg></span>
                                            <span class="nav-link-title">Categories</span>
                                        </a>
                                    </li>

                                    <li id="nav4" class="nav-item">
                                        <a class="nav-link" href="<?= $base_url ?>pricing">
                                            <span class="nav-link-icon d-md-none d-lg-inline-block">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                    class="icon icon-tabler icons-tabler-outline icon-tabler-currency-rupee">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                    <path d="M18 5h-11h3a4 4 0 0 1 0 8h-3l6 6" />
                                                    <path d="M7 9l11 0" />
                                                </svg>
                                            </span> <span class="nav-link-title">Pricing</span>
                                        </a>
                                    </li>

                                    <li id="nav5" class="nav-item">
                                        <a class="nav-link" href="<?= $base_url ?>dealers">
                                            <span class="nav-link-icon d-md-none d-lg-inline-block">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                    class="icon icon-tabler icons-tabler-outline icon-tabler-tie">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                    <path
                                                        d="M12 22l4 -4l-2.5 -11l.993 -2.649a1 1 0 0 0 -.936 -1.351h-3.114a1 1 0 0 0 -.936 1.351l.993 2.649l-2.5 11l4 4" />
                                                    <path d="M10.5 7h3l5 5.5" />
                                                </svg>
                                                </svg>
                                            </span> <span class="nav-link-title">Dealers</span>
                                        </a>
                                    </li>

                                    <li id="nav6" class="nav-item">
                                        <a class="nav-link" href="<?= $base_url ?>salesmen">
                                            <span class="nav-link-icon d-md-none d-lg-inline-block">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                    class="icon icon-tabler icons-tabler-outline icon-tabler-truck">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                    <path d="M5 17a2 2 0 1 0 4 0a2 2 0 1 0 -4 0" />
                                                    <path d="M15 17a2 2 0 1 0 4 0a2 2 0 1 0 -4 0" />
                                                    <path
                                                        d="M5 17h-2v-11a1 1 0 0 1 1 -1h9v12m-4 0h6m4 0h2v-6h-8m0 -5h5l3 5" />
                                                </svg>
                                                </svg>
                                            </span> <span class="nav-link-title">Salesmans</span>
                                        </a>
                                    </li>

                                    <li id="nav7" class="nav-item">
                                        <a class="nav-link" href="<?= $base_url ?>plants">
                                            <span class="nav-link-icon d-md-none d-lg-inline-block">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                    class="icon icon-tabler icons-tabler-outline icon-tabler-building-factory-2">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                    <path d="M3 21h18" />
                                                    <path d="M5 21v-12l5 4v-4l5 4h4" />
                                                    <path
                                                        d="M19 21v-8l-1.436 -9.574a.5 .5 0 0 0 -.495 -.426h-1.145a.5 .5 0 0 0 -.494 .418l-1.43 8.582" />
                                                    <path d="M9 17h1" />
                                                    <path d="M14 17h1" />
                                                </svg>
                                                </svg>
                                            </span> <span class="nav-link-title">Plants</span>
                                        </a>
                                    </li>

                                    <li id="nav8" class="nav-item">
                                        <a class="nav-link" href="<?= $base_url ?>orders">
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
                                                </svg>
                                            </span> <span class="nav-link-title">Orders</span>
                                        </a>
                                    </li>

                                    <li id="nav9" class="nav-item">
                                        <a class="nav-link" href="<?= $base_url ?>stock">
                                            <span class="nav-link-icon d-md-none d-lg-inline-block">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                    class="icon icon-tabler icons-tabler-outline icon-tabler-stack-3">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                    <path d="M12 2l-8 4l8 4l8 -4l-8 -4" />
                                                    <path d="M4 10l8 4l8 -4" />
                                                    <path d="M4 18l8 4l8 -4" />
                                                    <path d="M4 14l8 4l8 -4" />
                                                </svg>
                                                </svg>
                                            </span> <span class="nav-link-title">Stock</span>
                                        </a>
                                    </li>

                                    <li id="nav10" class="nav-item">
                                        <a class="nav-link" href="<?= $base_url ?>returns">
                                            <span class="nav-link-icon d-md-none d-lg-inline-block">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                    class="icon icon-tabler icons-tabler-outline icon-tabler-restore">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                    <path d="M3.06 13a9 9 0 1 0 .49 -4.087" />
                                                    <path d="M3 4.001v5h5" />
                                                    <path d="M11 12a1 1 0 1 0 2 0a1 1 0 1 0 -2 0" />
                                                </svg>
                                                </svg>
                                            </span> <span class="nav-link-title">Returns</span>
                                        </a>
                                    </li>

                                    <li id="nav11" class="nav-item">
                                        <a class="nav-link" href="<?= $base_url ?>reports">
                                            <span class="nav-link-icon d-md-none d-lg-inline-block">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                    class="icon icon-tabler icons-tabler-outline icon-tabler-report-analytics">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                    <path
                                                        d="M9 5h-2a2 2 0 0 0 -2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-12a2 2 0 0 0 -2 -2h-2" />
                                                    <path
                                                        d="M9 5a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2a2 2 0 0 1 -2 2h-2a2 2 0 0 1 -2 -2" />
                                                    <path d="M9 17v-5" />
                                                    <path d="M12 17v-1" />
                                                    <path d="M15 17v-3" />
                                                </svg>
                                                </svg>
                                            </span> <span class="nav-link-title">Reports</span>
                                        </a>
                                    </li>

                                    <li id="nav12" class="nav-item">
                                        <a class="nav-link" href="<?= $base_url ?>settings">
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
                                <!-- END NAVBAR MENU -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </header>
        <!-- END NAVBAR  -->
        <div class="page-wrapper">