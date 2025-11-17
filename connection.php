<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname= "connection";
$connect = mysqli_connect($servername,$username,$password,$dbname)
if (!$connect){
    die("connection faileds" . mysqli_connect_error())
}
echo "connected succesfully";
?>