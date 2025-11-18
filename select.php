<?php
include("connection.php");
$query = "SELECT *FROM utilisateur";
$results = mysqli_query($connect, $query);
if(mysqli_num_rows($results) > 0){
    while($row = mysqli_fetch_assoc($results)){
        echo "id: " . $row["id"]. " - username: " . $row["username"]. " " . $row["password"] ."<br>";
    }
}else {
    echo" no data";
}
?>