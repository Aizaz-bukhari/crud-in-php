<?php
session_start();
$conn = mysqli_connect('localhost', 'root', '', 'apnadata');



$firstname = $_POST['fname'];
$lastname = $_POST['lname'];
$gmail = $_POST['gmail'];
$password = $_POST['password'];
$number = $_POST['pnumber'];
$postcode = $_POST['pcode'];

$query = "INSERT INTO apnitable(First_Name, Last_Name, Gmail, Password, Phone_Number, Post_Code) 
          VALUES('$firstname','$lastname','$gmail','$password','$number','$postcode')";

$data = mysqli_query($conn, $query);

if ($data) {
    
    $_SESSION['status'] = "Data inserted successfully!";
    $_SESSION['status_code'] = "success";
header("Location: index.php");
} else {
    //echo "Try again";
    $_SESSION['status'] = "Data inserted successfully!";
    $_SESSION['status_code'] = "error";
}
//<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>

?>