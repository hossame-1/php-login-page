<?php 
include("connection.php");

$query = "INSERT INTO utilisateur(username, password)
          VALUES ('{$_SESSION['username']}', '{$_SESSION['password']}')";
if(mysqli_query($connect, $query)){
    echo"values inerted succesfully";
}else{
    echo "faileds insertion". mysqli_error($connect);
}
mysqli_close($connect);
?>