<?php
// views/plant_settings_handler.php
if (session_status() === PHP_SESSION_NONE) session_start();

header('Content-Type: application/json');

if (!isset($_SESSION['is_logged']) || $_SESSION['is_logged'] != 1 || ($_SESSION['user_type'] ?? '') !== 'plant') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized.']);
    exit();
}

require_once '../config/db.php';

$plant_id = intval($_SESSION['plant_id']);
$action   = $_POST['action'] ?? '';

// ── Update Profile ────────────────────────────────────────────────────────────
if ($action === 'update_profile') {

    $plant_name    = mysqli_real_escape_string($con, trim($_POST['plant_name']    ?? ''));
    $username      = mysqli_real_escape_string($con, trim($_POST['username']      ?? ''));
    $admin_name    = mysqli_real_escape_string($con, trim($_POST['admin_name']    ?? ''));
    $admin_contact = mysqli_real_escape_string($con, trim($_POST['admin_contact'] ?? ''));
    $admin_email   = mysqli_real_escape_string($con, trim($_POST['admin_email']   ?? ''));
    $gst_number    = mysqli_real_escape_string($con, trim($_POST['gst_number']    ?? ''));
    $pan_number    = mysqli_real_escape_string($con, trim($_POST['pan_number']    ?? ''));
    $city          = mysqli_real_escape_string($con, trim($_POST['city']          ?? ''));
    $state         = mysqli_real_escape_string($con, trim($_POST['state']         ?? ''));
    $full_address  = mysqli_real_escape_string($con, trim($_POST['full_address']  ?? ''));

    if (!$plant_name || !$username) {
        echo json_encode(['success' => false, 'message' => 'Plant name and username are required.']);
        exit();
    }

    // Check username not taken by another plant
    $check = mysqli_fetch_assoc(mysqli_query($con,
        "SELECT id FROM plants WHERE username = '$username' AND id != $plant_id LIMIT 1"
    ));
    if ($check) {
        echo json_encode(['success' => false, 'message' => 'Username already taken by another plant.']);
        exit();
    }

    $sql = "UPDATE plants SET
                plant_name    = '$plant_name',
                username      = '$username',
                admin_name    = '$admin_name',
                admin_contact = '$admin_contact',
                admin_email   = '$admin_email',
                gst_number    = '$gst_number',
                pan_number    = '$pan_number',
                city          = '$city',
                state         = '$state',
                full_address  = '$full_address',
                updated_at    = NOW()
            WHERE id = $plant_id";

    if (mysqli_query($con, $sql)) {
        $_SESSION['plant_name'] = $plant_name;
        $_SESSION['plant_city'] = $city;
        $_SESSION['plant_state'] = $state;
        echo json_encode(['success' => true, 'message' => 'Profile updated successfully.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . mysqli_error($con)]);
    }
    exit();
}

// ── Update Password ───────────────────────────────────────────────────────────
if ($action === 'update_password') {

    $current_password = $_POST['current_password'] ?? '';
    $new_password     = $_POST['new_password']     ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if (!$current_password || !$new_password || !$confirm_password) {
        echo json_encode(['success' => false, 'message' => 'All password fields are required.']);
        exit();
    }

    if ($new_password !== $confirm_password) {
        echo json_encode(['success' => false, 'message' => 'New passwords do not match.']);
        exit();
    }

    if (strlen($new_password) < 6) {
        echo json_encode(['success' => false, 'message' => 'Password must be at least 6 characters.']);
        exit();
    }

    // Get current stored password (plain_password column)
    $row = mysqli_fetch_assoc(mysqli_query($con,
        "SELECT plain_password FROM plants WHERE id = $plant_id"
    ));

    if (!$row || $current_password !== $row['plain_password']) {
        echo json_encode(['success' => false, 'message' => 'Current password is incorrect.']);
        exit();
    }

    $escaped = mysqli_real_escape_string($con, $new_password);

    // Plants use plain_password column (as per your DB structure)
    $sql = "UPDATE plants SET plain_password = '$escaped', updated_at = NOW() WHERE id = $plant_id";

    if (mysqli_query($con, $sql)) {
        echo json_encode(['success' => true, 'message' => 'Password updated successfully.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . mysqli_error($con)]);
    }
    exit();
}

echo json_encode(['success' => false, 'message' => 'Invalid action.']);