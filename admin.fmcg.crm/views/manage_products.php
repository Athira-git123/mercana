<?php


session_start();
$error_success = "";
$saved_success = "";
require_once('../config/db.php');
require_once '../App.php';


$source = isset($_GET['source']) ? mysqli_real_escape_string($con, $_GET['source']) : '';

$model = isset($_GET['model']) ? mysqli_real_escape_string($con, $_GET['model']) : '';

$product_id = isset($_GET['product_id']) ? mysqli_real_escape_string($con, $_GET['product_id']) : '';

$branch_id = isset($_GET['branch_id']) ? mysqli_real_escape_string($con, $_GET['branch_id']) : '';

$model_id = isset($_GET['model_id']) ? mysqli_real_escape_string($con, $_GET['model_id']) : '';

$cid = isset($_GET['cid']) ? mysqli_real_escape_string($con, $_GET['cid']) : '';

$scid = isset($_GET['scid']) ? mysqli_real_escape_string($con, $_GET['scid']) : '';



if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if ($source === 'add-product') { 
        $product_name = $_POST['product-name'] ?? '';
        $category        = $_POST['category'] ?? '';
        $skuid  = $_POST['skuid'] ?? '';
        $size  = $_POST['size'] ?? '';
        $unit  = $_POST['unit'] ?? '';
        $mrp  = $_POST['mrp'] ?? '';
        $dealer_price  = $_POST['dealer-price'] ?? '';
        $plant_price  = $_POST['plant-price'] ?? '';
        $initial_stock_quantity  = $_POST['initial-stock-quantity'] ?? ''; 

        $query = "SELECT id FROM products_db ORDER BY id DESC LIMIT 1";
        $result = mysqli_query($con, $query);
        if ($result && mysqli_num_rows($result) > 0) {
            $last_row = mysqli_fetch_assoc($result);
            $last_id = $last_row['id'];
            $new_id = $last_id + 1;
            $new_product_id = 'MER' . str_pad($new_id, 3, '0', STR_PAD_LEFT);
        } else { 
            $new_product_id = 'MER001';
        } 
        $query = "INSERT INTO products_db (category_id,product_id, product_name,sku_id,size,unit,mrp,dealer_price,plant_price,stock_quantity,status) 
                VALUES 
                ('$category','$new_product_id','$product_name','$skuid','$size','$unit','$mrp','$dealer_price','$plant_price','$initial_stock_quantity','active')";
        if (mysqli_query($con, $query)) {
            $product_id = mysqli_insert_id($con); 
            $_SESSION['saved_success'] = "Product saved successfully";
            header("Location: /product/view?product_id=".$product_id);
        } else {
            $_SESSION['error_success'] = "Failed to save Product. Error: " . mysqli_error($con);
            header("Location: /products");
        }
        exit();
 
    } elseif ($source === 'edit-product') {
        $product_name = $_POST['product-name'] ?? '';
        $category        = $_POST['category'] ?? '';
        $skuid  = $_POST['skuid'] ?? '';
        $size  = $_POST['size'] ?? '';
        $unit  = $_POST['unit'] ?? '';
        $mrp  = $_POST['mrp'] ?? '';
        $dealer_price  = $_POST['dealer-price'] ?? '';
        $plant_price  = $_POST['plant-price'] ?? '';
        $initial_stock_quantity  = $_POST['initial-stock-quantity'] ?? ''; 
        $status  = $_POST['status'] ?? '';  
        $edit_query = "UPDATE products_db SET  
            category_id='$category',
            product_name='$product_name',
            sku_id='$skuid',
            size = '$size',
            unit = '$unit',
            mrp = '$mrp',
            dealer_price = '$dealer_price',
            plant_price = '$plant_price',
            stock_quantity = '$initial_stock_quantity',
            status = '$status' 
            WHERE id='$product_id'";
        if (mysqli_query($con, $edit_query)) {
            $_SESSION['saved_success'] = "Product updated successfully";
            header("Location: /product/view?product_id=".$product_id);
        } else {
            $_SESSION['error_success'] = "Failed to save Product updated. Please try again later. Error: " . mysqli_error($con);
            header("Location: /product/view?product_id=".$product_id);
        } 
        exit();
    }


}


if ($source === 'delete-product') {

    $delete_query = "DELETE FROM products_db WHERE id='$product_id'";
    if (mysqli_query($con, $delete_query)) {
        $_SESSION['saved_success'] = "Product delete successfully";
    } else {
        $_SESSION['error_success'] = "Failed to delete Product. Please try again later. Error: " . mysqli_error($con);
    }
     header("Location: /products");
    exit();
}
 






 