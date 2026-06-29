<?php
session_start();
require_once('../config/db.php');

$source    = $_GET['source'] ?? '';
$dealer_id = $_GET['dealer_id'] ?? '';

/* ================= ADD DEALER ================= */
if ($_SERVER["REQUEST_METHOD"] == "POST" && $source == "add-dealer") {

    $dealer_name    = mysqli_real_escape_string($con, $_POST['dealer_name']);
    $username       = mysqli_real_escape_string($con, $_POST['username']);
    $plain_password = $_POST['password'];
    $password       = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $contact_number = mysqli_real_escape_string($con, $_POST['contact_number']);
    $email          = mysqli_real_escape_string($con, $_POST['email']);
    $location       = mysqli_real_escape_string($con, $_POST['location']);
    $credit_limit   = mysqli_real_escape_string($con, $_POST['credit_limit']);
    $full_address   = mysqli_real_escape_string($con, $_POST['full_address']);

    $result = mysqli_query($con, "SELECT id FROM dealers_db ORDER BY id DESC LIMIT 1");
    if (mysqli_num_rows($result) > 0) {
        $row    = mysqli_fetch_assoc($result);
        $new_id = $row['id'] + 1;
    } else {
        $new_id = 1;
    }

    $dealer_code = 'DM' . str_pad($new_id, 3, '0', STR_PAD_LEFT);

    // $insert = "INSERT INTO dealers_db
    //     (username, password, dealer_id, dealer_name, contact_number, email, location, credit_limit, full_address, status)
    //     VALUES
    //     ('$username','$password','$dealer_code','$dealer_name','$contact_number','$email','$location','$credit_limit','$full_address','active')";

    $insert = "INSERT INTO dealers_db
(username, password, plain_password, dealer_id, dealer_name, contact_number, email, location, credit_limit, full_address, status)
VALUES
('$username','$password','$plain_password','$dealer_code','$dealer_name','$contact_number','$email','$location','$credit_limit','$full_address','active')";
    if (mysqli_query($con, $insert)) {
        $new_dealer_id = mysqli_insert_id($con);

        // Insert selected products into dealer_agreed_products_db
        $selected_products = $_POST['products'] ?? [];
        foreach ($selected_products as $product_id) {
            $product_id = intval($product_id);
            mysqli_query($con, "INSERT INTO dealer_agreed_products_db (dealer_id, product_id, status) VALUES ('$new_dealer_id', '$product_id', 'active')");
        }

        $_SESSION['saved_success'] = "Dealer Added Successfully";
    } else {
        $_SESSION['error_success'] = "Error: " . mysqli_error($con);
    }

    session_write_close();
    header("Location: /dealers");
    exit();
}

/* ================= TOGGLE STATUS ================= */
if ($source == "toggle-status") {

    $dealer_id  = intval($dealer_id);
    $result     = mysqli_query($con, "SELECT status FROM dealers_db WHERE id='$dealer_id'");
    $row        = mysqli_fetch_assoc($result);
    $new_status = ($row['status'] == 'active') ? 'inactive' : 'active';

    mysqli_query($con, "UPDATE dealers_db SET status='$new_status' WHERE id='$dealer_id'");
    $_SESSION['saved_success'] = "Dealer Status Updated";

    session_write_close();
    header("Location: /dealers");
    exit();
}

/* ================= UPDATE DEALER ================= */
if ($_SERVER["REQUEST_METHOD"] == "POST" && $source == "update-dealer") {

    $dealer_id      = intval($_POST['dealer_id']);
    $dealer_name    = mysqli_real_escape_string($con, $_POST['dealer_name']);
    $username       = mysqli_real_escape_string($con, $_POST['username']);
    $contact_number = mysqli_real_escape_string($con, $_POST['contact_number']);
    $email          = mysqli_real_escape_string($con, $_POST['email']);
    $location       = mysqli_real_escape_string($con, $_POST['location']);
    $credit_limit   = mysqli_real_escape_string($con, $_POST['credit_limit']);
    $full_address   = mysqli_real_escape_string($con, $_POST['full_address']);
    $status         = mysqli_real_escape_string($con, $_POST['status'] ?? 'active');

    // Only update password if a new one was provided
    $password_sql = "";
    if (!empty($_POST['password'])) {
        $new_password = mysqli_real_escape_string($con, password_hash($_POST['password'], PASSWORD_DEFAULT));
        $password_sql = "password='$new_password',";
    }

    $update = "UPDATE dealers_db SET
        dealer_name='$dealer_name',
        username='$username',
        $password_sql
        contact_number='$contact_number',
        email='$email',
        location='$location',
        credit_limit='$credit_limit',
        full_address='$full_address',
        status='$status'
        WHERE id='$dealer_id'";

    if (mysqli_query($con, $update)) {
        // Delete existing product agreements and re-insert fresh
        mysqli_query($con, "DELETE FROM dealer_agreed_products_db WHERE dealer_id='$dealer_id'");

        $selected_products = $_POST['products'] ?? [];
        foreach ($selected_products as $product_id) {
            $product_id = intval($product_id);
            mysqli_query($con, "INSERT INTO dealer_agreed_products_db (dealer_id, product_id, status) VALUES ('$dealer_id', '$product_id', 'active')");
        }

        $_SESSION['saved_success'] = "Dealer Updated Successfully";
    } else {
        $_SESSION['error_success'] = "Error: " . mysqli_error($con);
    }

    session_write_close();
    header("Location: /dealer/view?dealer_id=" . $dealer_id);
    exit();
}

/* ================= DELETE DEALER ================= */
if ($source == "delete-dealer") {

    $dealer_id = intval($dealer_id);

    // Delete agreed products first (FK constraint)
    mysqli_query($con, "DELETE FROM dealer_agreed_products_db WHERE dealer_id='$dealer_id'");
    mysqli_query($con, "DELETE FROM dealers_db WHERE id='$dealer_id'");

    $_SESSION['saved_success'] = "Dealer Deleted Successfully";

    session_write_close();
    header("Location: /dealers");
    exit();
}

$_SESSION['error_success'] = "Invalid request.";
session_write_close();
header("Location: /dealers");
exit();
?>