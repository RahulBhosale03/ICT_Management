<?php

// Start the session
session_start();

// Include your database configuration file
@include 'config.php';

// Check if the form is submitted

if ($_SERVER["REQUEST_METHOD"] == "POST") {
   // Get the email and password from the form
   $email = $_POST['email'];
   $password = $_POST['password'];

   // Query the database to check if the email and password exist
   $sql = "SELECT * FROM user_login WHERE email = '$email'";
   $result = $conn->query($sql);

   // If the user exists, start a session and redirect to a different page
   if ($result->num_rows == 1) {

      $row = $result->fetch_assoc();

      if (password_verify($password, $row['password'])) {
         $_SESSION['username'] = $row['username'];
         $_SESSION['user_type'] = $row['user_type'];
         switch ($row['user_type']) {
            case 'admin':
               header("Location:admin_page.php");
               break;
            case 'hod':
               header("Location:HOD_page.php");
               break;
            case 'principal':
               header("Location:Principal.php");
               break;
            case 'staff':
               header("Location:staff_page.php");
               break;
         }
      } else {
         echo "invalid password";
      }
   } else {
      echo "user not found";
   }
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>login form</title>


   <link rel="stylesheet" href="css/style.css">

</head>

<body>

   <div class="form-container">

      <form action="login_form.php" method="post">
         <h3>login now</h3>
         <?php
         if (isset($error)) {
            foreach ($error as $error) {
               echo '<span class="error-msg">' . $error . '</span>';
            };
         };
         ?>
         <input type="email" name="email" required placeholder="enter your email">
         <input type="password" name="password" required placeholder="enter your password">
         <input type="submit" name="submit" value="login now" class="form-btn">
         <p>don't have an account? <a href="register_form.php">register now</a></p>
      </form>

   </div>

</body>

</html>