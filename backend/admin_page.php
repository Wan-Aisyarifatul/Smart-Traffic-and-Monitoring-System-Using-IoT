<?php

@include 'config.php';

session_start();

if(!isset($_SESSION['admin_name'])){
   header('location:login_form.php');
   exit(); // Add exit() to stop further execution
}

// Handle Add User form submission
if(isset($_POST['add_user'])){
   $name = $_POST['name'];
   $email = $_POST['email'];
   $user_type = $_POST['user_type'];
   $password = $_POST['password'];

   $sql = "INSERT INTO user_form (name, email, user_type, password) VALUES ('$name', '$email', '$user_type', '$password')";
   mysqli_query($conn, $sql);
}

// Handle Delete User action
if(isset($_GET['delete'])){
   $id = $_GET['delete'];

   $sql = "DELETE FROM user_form WHERE id=$id";
   mysqli_query($conn, $sql);
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Admin page</title>

   <!-- custom css file link  -->
   <link rel="stylesheet" href="css/style.css">

   <style>
      table {
         width: 100%;
         border-collapse: collapse;
         margin-top: 20px;
      }
      th, td {
         padding: 8px;
         text-align: left;
         border-bottom: 1px solid #ddd;
      }
      th {
         background-color: #f2f2f2;
      }
   </style>
</head>
<body>
   
<div class="container">

   <div class="content">
      <h3>Hi, <span>admin</span></h3>
      <h1>Welcome <span><?php echo $_SESSION['admin_name'] ?></span></h1>
      <p>This Is An Admin Page</p>
      <a href ="admin_control.php" class="btn">Junction Database</a>
      <a href ="userdb.php" class="btn">User Database</a>
      <a href ="logout.php" class="btn">Logout</a>

      

   
   </div>

</div>

</body>
</html>
