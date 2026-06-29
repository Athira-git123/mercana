<?php


session_start();
$error_success = "";
$saved_success = "";
require_once('../config/db.php');
require_once '../App.php';


$source = isset($_GET['source']) ? mysqli_real_escape_string($con, $_GET['source']) : '';

$model = isset($_GET['model']) ? mysqli_real_escape_string($con, $_GET['model']) : '';

$pro_id = isset($_GET['pro_id']) ? mysqli_real_escape_string($con, $_GET['pro_id']) : '';

$branch_id = isset($_GET['branch_id']) ? mysqli_real_escape_string($con, $_GET['branch_id']) : '';

$model_id = isset($_GET['model_id']) ? mysqli_real_escape_string($con, $_GET['model_id']) : '';

$cid = isset($_GET['cid']) ? mysqli_real_escape_string($con, $_GET['cid']) : '';

$scid = isset($_GET['scid']) ? mysqli_real_escape_string($con, $_GET['scid']) : '';



if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if ($source === 'add-category') { 
        $category_name = $_POST['category-name'] ?? '';
        $icons        = $_POST['icons'] ?? '';
        $description  = $_POST['description'] ?? '';
        $status       = $_POST['status'] ?? 'active'; 
        mysqli_set_charset($con, "utf8mb4"); 
        $save_query = "INSERT INTO categories_db (category_name, icon, description, status)
                    VALUES (?, ?, ?, ?)"; 
        $stmt = mysqli_prepare($con, $save_query);
        mysqli_stmt_bind_param($stmt, "ssss", $category_name, $icons, $description, $status);
        if (mysqli_stmt_execute($stmt)) {
            $_SESSION['saved_success'] = "Category saved successfully";
        } else {
            $_SESSION['error_success'] = "Failed to save Category. Error: " . mysqli_error($con);
        }
        mysqli_stmt_close($stmt);
        header("Location: /categories");
        exit();


  
    } elseif ($source === 'edit-category') {
        $category_name = $_POST['category-name'];
        $icons         = $_POST['icons'];
        $description   = $_POST['description'];
        $status        = $_POST['status']; 
        $edit_query = "UPDATE categories_db SET 
            category_name='$category_name',
            icon='$icons',
            description='$description',
            status = '$status'
            WHERE id='$cid'";
        if (mysqli_query($con, $edit_query)) {
            $_SESSION['saved_success'] = "Category saved successfully";
        } else {
            $_SESSION['error_success'] = "Failed to save Category. Please try again later. Error: " . mysqli_error($con);
        }
        header("Location: /categories");
        exit();
    }


}


if ($source === 'delete-category') {

    $delete_query = "DELETE FROM categories_db WHERE id='$cid'";
    if (mysqli_query($con, $delete_query)) {
        $_SESSION['saved_success'] = "Category delete successfully";
    } else {
        $_SESSION['error_success'] = "Failed to delete Category. Please try again later. Error: " . mysqli_error($con);
    }
     header("Location: /categories");
    exit();
}
 






 