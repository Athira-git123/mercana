<?php
session_start();
require_once('../config/db.php');

$source = $_GET['source'] ?? '';

/* ================= UPDATE STATUS ================= */
if ($_SERVER['REQUEST_METHOD'] == 'POST' && $source == 'update-status') {

    $order_db_id    = intval($_POST['order_db_id']);
    $order_status   = mysqli_real_escape_string($con, $_POST['order_status']);
    $payment_status = mysqli_real_escape_string($con, $_POST['payment_status']);
    $notes          = mysqli_real_escape_string($con, $_POST['notes'] ?? '');

    $allowed_statuses = ['Pending','Confirmed','Processing','Shipped','Delivered','Cancelled'];
    $allowed_payments = ['Unpaid','Advance','Paid'];

    if (!in_array($order_status, $allowed_statuses) || !in_array($payment_status, $allowed_payments)) {
        $_SESSION['error_success'] = 'Invalid status value.';
        session_write_close();
        header('Location: ' . $_SERVER['HTTP_REFERER']);
        exit;
    }

    $update = "UPDATE orders_db SET
        order_status='$order_status',
        payment_status='$payment_status',
        notes='$notes'
        WHERE id='$order_db_id'";

    if (mysqli_query($con, $update)) {
        $_SESSION['saved_success'] = "Order status updated to $order_status.";
    } else {
        $_SESSION['error_success'] = 'Error: ' . mysqli_error($con);
    }

    session_write_close();
    header("Location: /plant/order/view?order_id=$order_db_id");
    exit;
}

/* ================= DELETE ORDER ================= */
if ($source == 'delete-order') {
    $order_db_id = intval($_GET['order_db_id'] ?? 0);

    // Delete items first
    mysqli_query($con, "DELETE FROM order_items_db WHERE order_id='$order_db_id'");
    mysqli_query($con, "DELETE FROM orders_db WHERE id='$order_db_id'");

    $_SESSION['saved_success'] = 'Order deleted successfully.';
    session_write_close();
    header('Location: plant/order');
    exit;
}

$_SESSION['error_success'] = 'Invalid request.';
session_write_close();
header('Location: plant/order');
exit;
?>