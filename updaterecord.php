<?php
session_start();
$conn = mysqli_connect('localhost', 'root', '', 'apnadata');


if (isset($_POST['update_data'])) {
    $result = intval($_POST['personal_id']);
    $fname = $_POST['fname'];
    $lname = $_POST['lname'];
    $gmail = $_POST['gmail'];
    $password = $_POST['password'];
    $phone = $_POST['pnumber'];
    $postcode = $_POST['pcode'];

    $update_data = "UPDATE apnitable 
                    SET First_Name = '$fname',
                        Last_Name  = '$lname',
                        Gmail      = '$gmail',
                        Password   = '$password',
                        Phone_number = '$phone',
                        Post_code  = '$postcode'
                    WHERE id = $result";

    $query = mysqli_query($conn, $update_data);

    if ($query) {
        $_SESSION['status'] = "Data Update successfully!";
$_SESSION['status_code'] = "success";


        header("Location: index.php");
    } else {
        //echo "Update failed: " . mysqli_error($conn);
        $_SESSION['status'] = "Data inserted successfully!";
$_SESSION['status_code'] = "error";

    }
}






?>