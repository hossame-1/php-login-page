<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    include("header.html");
    ?>
        <form action="<?php htmlspecialchars($_SERVER["PHP_SELF"])?>" method= "post">
        <label>username :</label><br>
        <input autocomplete= "off" autofocus type="text" name="username" value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>"><br>
        <label>password :</label><br>
        <input type="password" value= "<?php echo isset($_POST["password"]) ? htmlspecialchars($_POST["password"]) : ''; ?>" name="password"><br>
        <input type="submit" value= "login" name= "login" >
    </form>
</body>
</html>
<?php

if ($_SERVER["REQUEST_METHOD"] == "POST"){
    if(!empty($_POST["username"]) && !empty($_POST["password"])){
       $pattern = "/^[\w._-]{8,}$/";
        if((filter_input(INPUT_POST, "username", FILTER_VALIDATE_EMAIL)) && preg_match($pattern,$_POST["password"])){
        $_SESSION["username"]= $_POST["username"];
        $_SESSION["password"]= $_POST["password"];
        header("Location: logout.php");
        }
        else{
            echo"username : example@gmail.com <br>";
            echo"password must have : '0-9' / '_' / '-' / '.'";
        }
    }
    else{
        echo"miss of username/password !!";
    }
}
include("footer.html");
?>
