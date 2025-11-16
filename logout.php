<?php
session_start();
include("header.html");

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
    <title>Document</title>
</head>
<body>
   <h2>you're logged in !</h2>  
   <form action="<?php htmlspecialchars($_SERVER["PHP_SELF"])?>" method= "post">
    <div class="mb-3">
    <button class="btn btn-primary" name="logout">Logout</button><br>
    </div>
   </form>
</body>

<?php
echo"your username is : {$_SESSION["username"]} <br> your  password is :   {$_SESSION["password"]}";
if (isset($_POST["logout"])){
    session_destroy();
    header("Location: login.php");
}
include("footer.html");
?>