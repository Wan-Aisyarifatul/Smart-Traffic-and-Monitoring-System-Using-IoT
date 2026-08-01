<?php

@include 'config.php';

session_start();

if(!isset($_SESSION['staff_name'])){
   header('location:login_form.php');
   exit(); // Add exit() to stop further execution
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Emergency Staff page</title>

   <!-- custom css file link  -->
   <link rel="stylesheet" href="css/style.css">

</head>
<body>
   
<div class="container">

   <div class="content">
      <h3>Hi, <span>staff</span></h3>
      <h1>Welcome <span><?php echo $_SESSION['staff_name'] ?></span></h1>
      <p>This Is A Staff Page</p>
      <a href="store_data.php" class="btn">Junction Database</a>
      <a href="logout.php" class="btn">Logout</a>
   </div>

</div>

</body>
</html>
