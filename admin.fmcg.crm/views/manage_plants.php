<?php

require_once(__DIR__ . '/../config/db.php');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$source = $_GET['source'] ?? '';

/* =====================================================
   ADD PLANT
===================================================== */
if ($source == 'add-plant' && $_SERVER['REQUEST_METHOD'] == 'POST') {

    $plant_name          = trim($_POST['plant_name'] ?? '');
    $city                = trim($_POST['city'] ?? '');
    $state               = trim($_POST['state'] ?? '');
    $full_address        = trim($_POST['full_address'] ?? '');
    $admin_name          = trim($_POST['admin_name'] ?? '');
    $admin_contact       = trim($_POST['contact_number'] ?? '');
    $admin_email         = trim($_POST['email'] ?? '');
    $production_capacity = intval($_POST['capacity'] ?? 0);
    $gst_number          = trim($_POST['gst_number'] ?? '');
    $pan_number          = trim($_POST['pan_number'] ?? '');
    $status              = trim($_POST['status'] ?? 'active');
    $created_by          = $_SESSION['name'] ?? 'system';

    if (empty($plant_name) || empty($city) || empty($state) || empty($admin_name) || empty($admin_contact) || empty($admin_email)) {
        $_SESSION['error_success'] = 'Please fill in all required fields.';
        session_write_close();
        header('Location: /plants');
        exit;
    }

    // Get next ID for plant code
    $result  = $con->query("SELECT id FROM plants ORDER BY id DESC LIMIT 1");
    $new_id  = ($result && $result->num_rows > 0) ? ($result->fetch_assoc()['id'] + 1) : 1;
    $plant_code = 'PLT' . str_pad($new_id, 3, '0', STR_PAD_LEFT);

    // Auto-generate username: pltXXX + first 3 letters of city (lowercase)
    $city_slug      = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', substr($city, 0, 3)));
    $username       = strtolower($plant_code) . $city_slug;

    // Auto-generate plain password: 3 uppercase + 3 digits + 2 lowercase
    $plain_password = strtoupper(substr(str_shuffle('ABCDEFGHJKLMNPQRSTUVWXYZ'), 0, 3))
                    . rand(100, 999)
                    . strtolower(substr(str_shuffle('abcdefghjkmnpqrstuvwxyz'), 0, 2));

    $stmt = $con->prepare("
        INSERT INTO plants 
        (plant_id_code, username, plain_password, plant_name, city, state, full_address, admin_name, admin_contact, admin_email, production_capacity, gst_number, pan_number, status, created_by, total_sales)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 0)
    ");
    $stmt->bind_param(
        'ssssssssssissss',
        $plant_code, $username, $plain_password,
        $plant_name, $city, $state, $full_address,
        $admin_name, $admin_contact, $admin_email,
        $production_capacity, $gst_number, $pan_number,
        $status, $created_by
    );

    if ($stmt->execute()) {
        $_SESSION['saved_success'] = 'Plant added successfully!';
        $new_plant_id = $con->insert_id;
        $stmt->close();
        session_write_close();
        header("Location: /plant/view?plant_id=" . $new_plant_id);
        exit();
    } else {
        $_SESSION['error_success'] = 'Failed to add plant: ' . $con->error;
        $stmt->close();
        session_write_close();
        header('Location: /plants');
        exit();
    }
}

/* =====================================================
   EDIT PLANT
===================================================== */
if ($source == 'edit-plant' && $_SERVER['REQUEST_METHOD'] == 'POST') {

    $plant_id            = intval($_POST['plant_id'] ?? 0);
    $plant_name          = trim($_POST['plant_name'] ?? '');
    $city                = trim($_POST['city'] ?? '');
    $state               = trim($_POST['state'] ?? '');
    $full_address        = trim($_POST['full_address'] ?? '');
    $admin_name          = trim($_POST['admin_name'] ?? '');
    $admin_contact       = trim($_POST['contact_number'] ?? '');
    $admin_email         = trim($_POST['email'] ?? '');
    $production_capacity = intval($_POST['capacity'] ?? 0);
    $gst_number          = trim($_POST['gst_number'] ?? '');
    $pan_number          = trim($_POST['pan_number'] ?? '');
    $status              = trim($_POST['status'] ?? 'active');

    if ($plant_id <= 0) {
        $_SESSION['error_success'] = 'Invalid plant ID.';
        session_write_close();
        header("Location: /plants");
        exit;
    }

    if (empty($plant_name) || empty($city) || empty($state) || empty($admin_name) || empty($admin_contact) || empty($admin_email)) {
        $_SESSION['error_success'] = 'Please fill in all required fields.';
        session_write_close();
        header("Location: /plant/view?plant_id=" . $plant_id);
        exit;
    }

    $stmt = $con->prepare("
        UPDATE plants SET
            plant_name = ?, city = ?, state = ?, full_address = ?,
            admin_name = ?, admin_contact = ?, admin_email = ?,
            production_capacity = ?, gst_number = ?, pan_number = ?, status = ?
        WHERE id = ?
    ");
    $stmt->bind_param(
        'sssssssisssi',
        $plant_name, $city, $state, $full_address,
        $admin_name, $admin_contact, $admin_email,
        $production_capacity, $gst_number, $pan_number, $status,
        $plant_id
    );

    if ($stmt->execute()) {
        $_SESSION['saved_success'] = 'Plant updated successfully!';
    } else {
        $_SESSION['error_success'] = 'Failed to update plant: ' . $con->error;
    }

    $stmt->close();
    session_write_close();
    header("Location: /plant/view?plant_id=" . $plant_id);
    exit;
}

/* =====================================================
   DELETE PLANT
===================================================== */
if ($source == 'delete-plant') {

    $plant_id = intval($_GET['plant_id'] ?? 0);

    if ($plant_id <= 0) {
        $_SESSION['error_success'] = 'Invalid plant ID.';
        session_write_close();
        header('Location: /plants');
        exit;
    }

    $check_stmt = $con->prepare("SELECT COUNT(*) as dealer_count FROM dealers_db WHERE plant_id = ?");
    $check_stmt->bind_param('i', $plant_id);
    $check_stmt->execute();
    $result = $check_stmt->get_result()->fetch_assoc();
    $check_stmt->close();

    if ($result['dealer_count'] > 0) {
        $_SESSION['error_success'] = 'Cannot delete plant. It has ' . $result['dealer_count'] . ' assigned dealer(s).';
        session_write_close();
        header('Location: /plants');
        exit;
    }

    $stmt = $con->prepare("DELETE FROM plants WHERE id = ?");
    $stmt->bind_param('i', $plant_id);

    if ($stmt->execute()) {
        $_SESSION['saved_success'] = 'Plant deleted successfully!';
    } else {
        $_SESSION['error_success'] = 'Failed to delete plant.';
    }

    $stmt->close();
    session_write_close();
    header('Location: /plants');
    exit;
}

/* =====================================================
   FALLBACK
===================================================== */
$_SESSION['error_success'] = 'Invalid request.';
session_write_close();
header('Location: /plants');
exit;
?>