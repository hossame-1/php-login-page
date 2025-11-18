<?php
session_start();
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
    <div class="container">
        <?php
        include("header.html");
        ?>
    
        <form action="<?php htmlspecialchars($_SERVER["PHP_SELF"])?>" method= "post">
            <div class="mb-3">
                <label  for="exampleInputEmail1" class="form-label">username :</label><br>
                <input class="form-control" id="exampleInputEmail1" autocomplete= "on" autofocus type="text" name="username" value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>"><br>
            </div>
            <div class="mb-3">
                <label for="exampleInputPassword1" class="form-label">password :</label><br>
                <input class="form-control" id="exampleInputPassword1" type="password" value= "<?php echo isset($_POST["password"]) ? htmlspecialchars($_POST["password"]) : ''; ?>" name="password"><br>
            </div>
                 <button class="btn btn-primary" name="login">submit</button>
        </form>
        <?php 
        include("footer.html");
        ?>
    </div>
</body>
</html>
<?php

if ($_SERVER["REQUEST_METHOD"] == "POST"){
    if(!empty($_POST["username"]) && !empty($_POST["password"])){
       $pattern = "/^[\w._-]{8,}$/";
        if((filter_input(INPUT_POST, "username", FILTER_VALIDATE_EMAIL)) && preg_match($pattern,$_POST["password"])){
        $_SESSION["username"]= $_POST["username"];
        $_SESSION["password"]= password_hash($_POST["password"], PASSWORD_DEFAULT);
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
    include("insert.php");
} ?>