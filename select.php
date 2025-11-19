<?php
include("connection.php");
$query = "SELECT *FROM utilisateur";
$results = mysqli_query($connect, $query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Document</title>
</head>
<body>
<div class="container">
    <table class="table">
  <thead>
    <tr>
      <th scope="col">id </th>
      <th scope="col">Username</th>
      <th scope="col">Password</th>
    </tr>
  </thead>
  <tbody>
    <?php 
    if(mysqli_num_rows($results) > 0){ 
      while($rows = mysqli_fetch_assoc($results)){
        echo "<tr>
                <td>" . $rows["id"] . "</td>
                <td>" . $rows["username"] . "</td>
                <td>" . $rows["password"] . "</td>
              </tr>";
    }
}
    ?>
  </tbody>
</table>
</div>
</body>
</html>
