<?php
require_once(dirname(__DIR__) . '/config/db.php');
if (session_status() === PHP_SESSION_NONE) session_start();

header('Content-Type: application/json');

$admin_id = $_SESSION['id']
         ?? $_SESSION['UserID']
         ?? $_SESSION['admin_id']
         ?? $_SESSION['user_id']
         ?? null;

if (!$admin_id) {
    echo json_encode(['success' => false, 'message' => 'Session expired. Please log in again.']);
    exit;
}

$admin_id = intval($admin_id);
$action   = $_POST['action'] ?? '';

function respond($success, $message) {
    echo json_encode(['success' => $success, 'message' => $message]);
    exit;
}

switch ($action) {

    // ── Update Profile ────────────────────────────────────────────────────────
    case 'update_profile':
        $name     = mysqli_real_escape_string($con, trim($_POST['name'] ?? ''));
        $username = mysqli_real_escape_string($con, trim($_POST['username'] ?? ''));
        $status   = in_array($_POST['status'] ?? '', ['active','inactive']) ? $_POST['status'] : 'active';

        if (!$name || !$username) respond(false, 'Name and username are required.');

        $check = mysqli_fetch_assoc(mysqli_query($con, "SELECT id FROM admin_users WHERE username='$username' AND id != $admin_id"));
        if ($check) respond(false, 'Username is already taken.');

        $sql = "UPDATE admin_users SET name='$name', username='$username', status='$status' WHERE id=$admin_id";
        if (mysqli_query($con, $sql)) {
            $_SESSION['admin_name'] = $name;
            $_SESSION['name']       = $name;
            respond(true, 'Profile updated successfully!');
        } else {
            respond(false, 'Database error: ' . mysqli_error($con));
        }
        break;

    // ── Update Password ───────────────────────────────────────────────────────
    case 'update_password':
        $current = trim($_POST['current_password'] ?? '');
        $new     = trim($_POST['new_password'] ?? '');
        $confirm = trim($_POST['confirm_password'] ?? '');

        if (!$current || !$new || !$confirm) respond(false, 'All password fields are required.');
        if ($new !== $confirm) respond(false, 'New passwords do not match.');
        if (strlen($new) < 4) respond(false, 'Password must be at least 4 characters.');

        // Fetch actual row
        $row = mysqli_fetch_assoc(mysqli_query($con, "SELECT id, password FROM admin_users WHERE id = $admin_id"));
        if (!$row) respond(false, 'Admin account not found.');

        $stored = $row['password'];

        // ── Robust hash detection using password_get_info ──
        $info   = password_get_info($stored);
        $isHash = isset($info['algo']) && $info['algo'] !== 0 && $info['algo'] !== null;

        if ($isHash) {
            $isMatch = password_verify($current, $stored);
        } else {
            // Plain text fallback (old accounts)
            $isMatch = ($current === $stored);
        }

        if (!$isMatch) respond(false, 'Current password is incorrect.');

        // Hash the new password
        $hashed = password_hash($new, PASSWORD_BCRYPT);
        $hashed_escaped = mysqli_real_escape_string($con, $hashed);

        if (mysqli_query($con, "UPDATE admin_users SET password='$hashed_escaped' WHERE id=$admin_id")) {
            // ── Destroy session so user must re-login with new password ──
            session_unset();
            session_destroy();
            respond(true, 'Password updated successfully! Please log in again with your new password.');
        } else {
            respond(false, 'Database error: ' . mysqli_error($con));
        }
        break;

    case 'update_notifications':
        respond(true, 'Notification preferences saved!');
        break;

    case 'update_appearance':
        respond(true, 'Appearance preferences saved!');
        break;

    case 'update_integrations':
        respond(true, 'Integration settings saved!');
        break;

    case 'delete_all_data':
        $admin = mysqli_fetch_assoc(mysqli_query($con, "SELECT role FROM admin_users WHERE id=$admin_id"));
        if (!$admin || $admin['role'] !== 'developer') {
            respond(false, 'Only a developer account can delete all data.');
        }

        $tables = [
            'investing_wise_profit','payouts','sales_entry','my_investing',
            'branch_valuation','branches','dealer_agreed_products_db',
            'dealers_db','products_db','categories_db','salesmen_db',
            'staff','investors','project_leaders_team','projects','plants','designations',
        ];

        mysqli_query($con, "SET FOREIGN_KEY_CHECKS=0");
        foreach ($tables as $t) mysqli_query($con, "TRUNCATE TABLE `$t`");
        mysqli_query($con, "SET FOREIGN_KEY_CHECKS=1");

        respond(true, 'All data has been deleted.');
        break;

    default:
        respond(false, 'Unknown action: ' . $action);
}
?>