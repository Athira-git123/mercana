<?php 

// $host = "localhost:8889";
// $username = "root";
// $password = "root";
// $database = 'fmcg_db';


$host = "127.0.0.1";
$username = "root";
$password = "";
$database = 'fmcg_db';


// $host = "localhost";
// $username = "u706706489_bizla_user_25";
// $password = "q2HJhUw8DT/";
// $database = 'u706706489_bizla_db_2025';



// $host = "localhost";
// $username = "demo_mybizla_2025";
// $password = "H1AomrGv1A[5OCB5";
// $database = "demo_mybizla_db";


 

// Connection
$con = mysqli_connect($host, $username, $password, $database);


$timezone = "Asia/Kolkata";
date_default_timezone_set($timezone); 
$datetime = date("Y-m-d H:i:s");


// Check connection
if (!$con) { 
    header("Location: ../error.php");
    exit; 
} 
// else {
//     echo "Database Connected!";
// }



 




$admin_mail = "anwar@ssdst.in";
 

function sendMail($to, $subject, $message) {
    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-Type: text/html; charset=UTF-8" . "\r\n";
    $headers .= "From: booking@globallimouae.com \r\n";

    if (mail($to, $subject, $message, $headers)) {
        return "Email sent successfully to $to";
    } else {
        return "Email sending failed.";
    }
}

 
 
 

?>
