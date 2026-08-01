<?php

@include 'config.php';

if(isset($_POST['submit'])){

   $name = mysqli_real_escape_string($conn, $_POST['name']);
   $email = mysqli_real_escape_string($conn, $_POST['email']);
   $password = $_POST['password'];
   $cpassword = $_POST['cpassword'];
   $user_type = $_POST['user_type'];

   // Password validation
   $uppercase = preg_match('@[A-Z]@', $password);
   $lowercase = preg_match('@[a-z]@', $password);
   $number = preg_match('@[0-9]@', $password);
   $specialChars = preg_match('@[^\w]@', $password);

   if(!$uppercase || !$lowercase || !$number || !$specialChars || strlen($password) < 8) {
       $error[] = 'Password should be at least 8 characters long and include at least one uppercase letter, one lowercase letter, one number, and one special character.';
   } else {
       $pass = md5($password);
       $cpass = md5($cpassword);

       $select = "SELECT * FROM user_form WHERE email = '$email' && password = '$pass'";

       $result = mysqli_query($conn, $select);

       if(mysqli_num_rows($result) > 0){
           $error[] = 'User already exists!';
       } else {
           if($pass != $cpass){
               $error[] = 'Passwords do not match!';
           } else {
               $insert = "INSERT INTO user_form(name, email, password, user_type) VALUES('$name', '$email', '$pass', '$user_type')";
               mysqli_query($conn, $insert);
               header('location:login_form.php');
           }
       }
   }
};

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Register Form</title>

   <!-- custom css file link  -->
   <link rel="stylesheet" href="css/style.css">

</head>
<body>
   
<div class="form-container">

   <form action="" method="post">
      <h3>Register Now</h3>
      <?php
      if(isset($error)){
         foreach($error as $error){
            echo '<span class="error-msg">'.$error.'</span>';
         };
      };
      ?>
      <input type="text" name="name" required placeholder="Enter Your Name">
      <input type="email" name="email" required placeholder="Enter Your Email">
      <input type="password" name="password" required placeholder="Enter Your Password">
      <input type="password" name="cpassword" required placeholder="Confirm Your Password">
      <select name="user_type">
         <option value="driver">Driver</option>
         <option value="admin">Admin</option>
         <option value="staff">Staff</option>
      </select>
      <input type="submit" name="submit" value="Register Now" class="form-btn">
      <p>Already Have an Account? <a href="login_form.php">Login Now</a></p>
   </form>

</div>

</body>
</html>
