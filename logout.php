<?php
session_start();
include("header.html");

?>
<body>
   <h2>you're logged in !</h2>  
   <form action="<?php htmlspecialchars($_SERVER["PHP_SELF"])?>" method= "post">
    <input type="submit" value= "logout" name= "logout" ><br>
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