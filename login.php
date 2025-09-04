<?php

$username = $_REQUEST["username"];
$password = $_REQUEST["password"];

$con = mysqli_connect("localhost", "root", "", "auth");

$query = "select * from users where username = '" . $username . "' and user_password = '" . $password . "'";

$result = mysqli_query($con, $query);

$num_rows = mysqli_num_rows($result);

if ($num_rows > 0) {
    // user authenticated
    $row = mysqli_fetch_array($result);
    $userType = $row[2];
    if ($userType == "admin") {
        // redirect to some page
        header("Location: admin.php");
    } else {
        header("Location: user.php");
        // redirect to some other page
    }
    echo "Welcome To Admin Panel";
} else {
    echo "You are not authorized";
}
?>