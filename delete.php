<?php

global $conn;
include "mysql_connect.php";

$nic = $_GET['nic'];

$sql = "DELETE FROM customer WHERE nic='$nic'";

if($conn->query($sql)){
    header("Location: customer.php?msg=deleted");
} else {
    echo "Error : " . $conn->error;
}

?>