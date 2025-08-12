<?php

@include 'config.php';

session_start();

if (isset($_SESSION['username']) && $_SESSION['user_type'] == 'hod') {
   $username = $_SESSION['username'];
} else {
   header("Location: login_form.php");
   exit();
}

?>

<html lang="en">

<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css">
   <link rel="stylesheet" href="css/style1.css">
   <title>Document</title>
</head>

<body>
   <nav>
      <img src="images/logo_w.png" alt="">
      <div class="navigation">
         <ul>
            <h6><?php echo "$username"; ?></h6>
            <a href="logout.php"> <button type='button' onclick="popup('login-popup')">LOGOUT</button>
            </a>
         </ul>
         <img id="setting_icon" src="images/settings.png" alt="">
      </div>
   </nav>
   <section id="home">
      <div class="module">
         <div class="icons">
            <a href="#">
               <img src="images/user.png" alt="">
               <div class="name">
                  <h2>Profile</h2>
               </div>
            </a>

         </div>
         <div class="icons">
            <a href="leave.html">
               <img src="images/resume.png" alt="">
               <div class="name">
                  <h2>Leave Application</h2>
               </div>
            </a>

         </div>
         <div class="icons">
            <a href="#">
               <img src="images/certificate.png" alt="">
               <div class="name">
                  <h2>Relieving Certificate</h2>
               </div>
            </a>

         </div>
      </div>

   </section>
</body>

</html>