<?php
session_start();
$error = "";
$saved_success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") { 
    require_once('../config/db.php');

    $username = mysqli_real_escape_string($con, $_POST['username']);
    $password = $_POST['password'];

    // ── 1. Try admin_users first ──────────────────────────────────────────────
    $query  = "SELECT * FROM admin_users WHERE username = '$username' AND status = 'active'";
    $result = mysqli_query($con, $query);
     
    if (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);

        $stored  = $row['password'];
        $isMatch = false;

        if (password_get_info($stored)['algo'] !== null && password_get_info($stored)['algo'] !== 0) {
            $isMatch = password_verify($password, $stored);
        } else {
            $isMatch = ($password === $stored);
        }

        if ($isMatch) {
            $_SESSION['username']  = $username;
            $_SESSION['name']      = $row['name']; 
            $_SESSION['UserID']    = $row['id']; 
            $_SESSION['id']        = $row['id'];
            $_SESSION['role']      = $row['role']; 
            $_SESSION['is_logged'] = 1;
            $_SESSION['user_type'] = 'admin';
            $_SESSION['saved_success'] = "Login successfully.";

            if ($row['role'] == 'staff') {
                $staffQuery = "SELECT s.*, d.name AS designation_name 
                               FROM staff s 
                               LEFT JOIN designations d ON s.designation_id = d.id 
                               WHERE s.user_id = " . intval($row['id']) . " 
                               AND s.status = 'active' 
                               LIMIT 1";
                $staffResult = mysqli_query($con, $staffQuery);

                if (mysqli_num_rows($staffResult) == 1) {
                    $staffRow = mysqli_fetch_assoc($staffResult);
                    $_SESSION['staff_id']          = $staffRow['id'];
                    $_SESSION['staff_email']        = $staffRow['email'];
                    $_SESSION['staff_phone']        = $staffRow['phone'];
                    $_SESSION['staff_designation']  = $staffRow['designation_name'];
                    $_SESSION['staff_permissions']  = json_decode($staffRow['permissions'], true);
                }
            }

            header('Location: /dashboard');
            exit();

        } else {
            $_SESSION['error'] = "Invalid username or password";
            header('Location: /');
            exit();
        }
    }

    // ── 2. Not found in admin_users → try plants table ────────────────────────
    $plantQuery  = "SELECT * FROM plants WHERE username = '$username' AND status = 'active'";
    $plantResult = mysqli_query($con, $plantQuery);

    if (mysqli_num_rows($plantResult) == 1) {
        $plant = mysqli_fetch_assoc($plantResult);

        // Plants store plain_password (plain text)
        $isMatch = ($password === $plant['plain_password']);

        if ($isMatch) {
            $_SESSION['is_logged']      = 1;
            $_SESSION['user_type']      = 'plant';
            $_SESSION['username']       = $plant['username'];
            $_SESSION['name']           = $plant['plant_name'];
            $_SESSION['UserID']         = $plant['id'];
            $_SESSION['plant_id']       = $plant['id'];
            $_SESSION['plant_id_code']  = $plant['plant_id_code'];
            $_SESSION['plant_name']     = $plant['plant_name'];
            $_SESSION['plant_city']     = $plant['city'];
            $_SESSION['plant_state']    = $plant['state'];
            $_SESSION['saved_success']  = "Login successfully.";

            header('Location: /plant/dashboard');
            exit();

        } else {
            $_SESSION['error'] = "Invalid username or password";
            header('Location: /');
            exit();
        }
    }

    // ── 3. Username not found anywhere ────────────────────────────────────────
    $_SESSION['error'] = "Invalid username or password";
    header('Location: /');
    exit();
}
?>