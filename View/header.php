<!DOCTYPE html>
<?php
  $UserId = $_COOKIE["UserId"];
  $Username = $_COOKIE["Username"] ;
?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Login</title>
    <link rel="stylesheet" href="./Link/bootstrap.min.css">
    <script src="bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="./Link/all.min.css">
    <link rel="stylesheet" href="./Link/mycss.css">
</head>
<body>
        <div class="header col-md-12">
           <table class="tables">
              <tr>
                  <th><a class="page" href="">Exucation</a></th>
                  <th><a class="page" href="">Detals</a></th>
                  <th><a class="page" href="Profile.php">Welcome, <?php echo $Username; ?></a></th>
              </tr>
           </table>
        </div>
</body>
</html>