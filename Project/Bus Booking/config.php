<?php
    $servernme="localhost";
    $username="root";
    $password="";
    $dbname="bus_booking";

// create connection 
$conn = new mysqli($servernme,$username,$password,$dbname);
//
if($conn->connect_error)
{
    die("CONNECTION FAILED".$conn_error);
}
?>