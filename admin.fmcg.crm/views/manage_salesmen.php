<?php
session_start();
require_once('../config/db.php');

$source = $_GET['source'] ?? '';
$salesman_id = $_GET['salesman_id'] ?? '';

/* ================= ADD SALESMAN ================= */
if ($_SERVER["REQUEST_METHOD"] == "POST" && $source == "add-salesman") {

    $salesman_name = mysqli_real_escape_string($con, $_POST['salesman_name']);
    $username = mysqli_real_escape_string($con, $_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $employee_id = mysqli_real_escape_string($con, $_POST['employee_id']);
    $contact_number = mysqli_real_escape_string($con, $_POST['contact_number']);
    $email = mysqli_real_escape_string($con, $_POST['email']);
    $location = mysqli_real_escape_string($con, $_POST['location']);
    $joining_date = mysqli_real_escape_string($con, $_POST['joining_date']);
    $target_amount = mysqli_real_escape_string($con, $_POST['target_amount']);
    $full_address = mysqli_real_escape_string($con, $_POST['full_address']);

    // Generate salesman_id
    $result = mysqli_query($con, "SELECT id FROM salesmen_db ORDER BY id DESC LIMIT 1");

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $new_id = $row['id'] + 1;
    } else {
        $new_id = 1;
    }

    $salesman_code = 'SM' . str_pad($new_id, 3, '0', STR_PAD_LEFT);

    $insert = "INSERT INTO salesmen_db
    (username, password, salesman_id, salesman_name, employee_id, contact_number, email, location, joining_date, target_amount, full_address, status)
    VALUES
    ('$username', '$password', '$salesman_code', '$salesman_name', '$employee_id', '$contact_number', '$email', '$location', '$joining_date', '$target_amount', '$full_address', 'active')";

    if (mysqli_query($con, $insert)) {
        $_SESSION['saved_success'] = "Salesman Added Successfully";
    } else {
        $_SESSION['error_success'] = "Error: " . mysqli_error($con);
    }

    header("Location: /salesmen");
    exit();
}

/* ================= TOGGLE STATUS ================= */
if ($source == "toggle-status") {

    $result = mysqli_query($con, "SELECT status FROM salesmen_db WHERE id='$salesman_id'");
    $row = mysqli_fetch_assoc($result);

    $new_status = ($row['status'] == 'active') ? 'inactive' : 'active';

    mysqli_query($con, "UPDATE salesmen_db SET status='$new_status' WHERE id='$salesman_id'");

    $_SESSION['saved_success'] = "Salesman Status Updated";

    header("Location: /salesmen");
    exit();
}

/* ================= UPDATE SALESMAN ================= */
if ($_SERVER["REQUEST_METHOD"] == "POST" && $source == "update-salesman") {

    $salesman_id = $_POST['salesman_id'];

    $salesman_name = mysqli_real_escape_string($con, $_POST['salesman_name']);
    $username = mysqli_real_escape_string($con, $_POST['username']);
    $employee_id = mysqli_real_escape_string($con, $_POST['employee_id']);
    $contact_number = mysqli_real_escape_string($con, $_POST['contact_number']);
    $email = mysqli_real_escape_string($con, $_POST['email']);
    $location = mysqli_real_escape_string($con, $_POST['location']);
    $joining_date = mysqli_real_escape_string($con, $_POST['joining_date']);
    $target_amount = mysqli_real_escape_string($con, $_POST['target_amount']);
    $full_address = mysqli_real_escape_string($con, $_POST['full_address']);

    // Update password only if provided
    if (!empty($_POST['password'])) {
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $update = "UPDATE salesmen_db SET 
            salesman_name='$salesman_name',
            username='$username',
            password='$password',
            employee_id='$employee_id',
            contact_number='$contact_number',
            email='$email',
            location='$location',
            joining_date='$joining_date',
            target_amount='$target_amount',
            full_address='$full_address'
            WHERE id='$salesman_id'";
    } else {
        $update = "UPDATE salesmen_db SET 
            salesman_name='$salesman_name',
            username='$username',
            employee_id='$employee_id',
            contact_number='$contact_number',
            email='$email',
            location='$location',
            joining_date='$joining_date',
            target_amount='$target_amount',
            full_address='$full_address'
            WHERE id='$salesman_id'";
    }

    if (mysqli_query($con, $update)) {
        $_SESSION['saved_success'] = "Salesman Updated Successfully";
    } else {
        $_SESSION['error_success'] = "Error: " . mysqli_error($con);
    }

    header("Location: /salesmen");
    exit();
}

/* ================= DELETE SALESMAN ================= */
if ($source == "delete-salesman") {

    mysqli_query($con, "DELETE FROM salesmen_db WHERE id='$salesman_id'");

    $_SESSION['saved_success'] = "Salesman Deleted Successfully";

    header("Location: /salesmen");
    exit();
}
?>