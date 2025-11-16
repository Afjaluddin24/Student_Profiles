<?php
   include '../Controller/loginController.php';
   $obj = new loginController();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login Page</title>

  <!-- Bootstrap 5 -->
  <link rel="stylesheet" href="./link/bootstrap.min.css">
  <script src="./link/bootstrap.bundle.min.js"></script>

  <style>
    /* Cricket Ground Background */
    body {
      background-image: url("./Link/Img/Login.jpg");
      background-size: cover;
      background-position: center;
      background-repeat: no-repeat;
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      font-family: Arial, sans-serif;
    }

    /* Colored Card */
    .login-card {
      width: 380px;
      padding: 30px;
      background: #ffffffd9;  
      border-radius: 15px;
      box-shadow: 0px 10px 25px rgba(0,0,0,0.4);
      border: 2px solid #000;
      transition: 0.3s;
    }

    /* Hover Effect */
    .login-card:hover {
      transform: scale(1.02);
      box-shadow: 0px 15px 40px rgba(0,0,0,0.6);
    }

    .login-card h3 {
      font-weight: bold;
      text-align: center;
      margin-bottom: 20px;
      color: #000;
    }

    label {
      font-weight: 600;
      color: #222;
    }

    .login-btn {
      background: #000;
      color: white;
      font-weight: bold;
      border-radius: 10px;
      transition: 0.3s;
    }

    .login-btn:hover {
      background: #ff9900;
      color: #000;
      transform: scale(1.05);
    }
  </style>
</head>

<body>

  <div class="login-card">
    <h3>Login</h3>

    <form method="post">
      <div class="mb-3">
        <label>User Name</label>
        <input type="text" name="Username" class="form-control" placeholder="Enter User Name">
      </div>

      <div class="mb-3">
        <label>Password</label>
        <input type="password" name="Password" class="form-control" placeholder="Enter Password">
      </div>

      <button type="submit" name="Login" class="btn login-btn w-100 mt-3">Login</button>
    </form>
    <?php
     extract($_REQUEST);
     if(isset($Login))
     {
         $obj->postLogin($Username,$Password);
     }
    ?>
  </div>
</body>

</html>