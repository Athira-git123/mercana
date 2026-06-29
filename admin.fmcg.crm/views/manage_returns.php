<?php
require_once('../config/db.php');
if (session_status() === PHP_SESSION_NONE) session_start();

$source = $_GET['source'] ?? '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $source == 'update-status') {
    $id          = intval($_POST['return_db_id']);
    $status      = mysqli_real_escape_string($con, $_POST['status']);
    $reviewed_by = mysqli_real_escape_string($con, $_POST['reviewed_by'] ?? '');
    $note        = mysqli_real_escape_string($con, $_POST['note'] ?? '');

    mysqli_query($con, "
        UPDATE returns_db SET
            status = '$status',
            reviewed_by = '$reviewed_by',
            reviewed_at = NOW(),
            note = '$note'
        WHERE id = '$id'
    ");

    $_SESSION['saved_success'] = 'Return status updated successfully!';
    session_write_close();
    header("Location: /return/view?return_id=$id");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $source == 'approve') {
    $id = intval($_POST['return_db_id']);
    mysqli_query($con, "UPDATE returns_db SET status='Approved', reviewed_at=NOW() WHERE id='$id'");
    $_SESSION['saved_success'] = 'Return approved successfully!';
    session_write_close();
    header("Location: /return/view?return_id=$id");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $source == 'reject') {
    $id = intval($_POST['return_db_id']);
    mysqli_query($con, "UPDATE returns_db SET status='Rejected', reviewed_at=NOW() WHERE id='$id'");
    $_SESSION['saved_success'] = 'Return rejected.';
    session_write_close();
    header("Location: /return/view?return_id=$id");
    exit;
}

$_SESSION['error_success'] = 'Invalid request.';
session_write_close();
header('Location: /returns');
exit;
?>