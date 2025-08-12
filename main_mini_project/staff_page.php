<?php
require_once("config.php");
include("function.php");

session_start();

if (isset($_SESSION['username']) && $_SESSION['user_type'] == 'staff') {
   $username = $_SESSION['username'];
} else {
   header("Location: login_form.php");
   exit();
}

?>


<!DOCTYPE html>
<html lang="en">

<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">

   <!-- Boxicons -->
   <link href='https://unpkg.com/boxicons@2.0.9/css/boxicons.min.css' rel='stylesheet'>
   <link rel="preconnect" href="https://fonts.gstatic.com">
   <link href="https://fonts.googleapis.com/css2?family=Source+Sans+Pro:wght@300&display=swap" rel="stylesheet">
   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-BmbxuPwQa2lc/FVzBcNJ7UAyJxM6wuqIj61tLrc4wSX0szH/Ev+nYRRuWlolflfl" crossorigin="anonymous">
   <script src="https://cdnjs.cloudflare.com/ajax/libs/axios/0.21.1/axios.min.js"></script>
   <!-- My CSS -->
   <link rel="stylesheet" href="css/dec.css">
   <link rel="stylesheet" href="css/style.css">

   <title>AdminHub</title>
</head>

<body>


   <!-- SIDEBAR -->
   <section id="sidebar">
      <a href="#" class="brand">
         <i class='bx bxs-smile'></i>
         <span class="text">Staff: <?php echo $username; ?></span>
      </a>
      <ul class="side-menu top">
         <li class="active">
            <a href="#">
               <i class='bx bxs-dashboard'></i>
               <span class="text">Dashboard</span>
            </a>
         </li>
         <li>
            <a href="#">
               <i class='bx bxs-doughnut-chart'></i>
               <span class="text">Edit profile</span>
            </a>
         </li>
         <li>
            <a href="apply_leave.php">
               <i class='bx bxs-message-dots'></i>
               <span class="text">Apply for leave</span>
            </a>
         </li>
         <li>
            <a href="#">
               <i class='bx bxs-group'></i>
               <span class="text">Apply for Reliveling Certificate</span>
            </a>
         </li>
      </ul>
      <ul class="side-menu">
         <li>
            <a href="#">
               <i class='bx bxs-cog'></i>
               <span class="text">Settings</span>
            </a>
         </li>
         <li>
            <a href="logout.php" class="logout">
               <i class='bx bxs-log-out-circle'></i>
               <span class="text">Logout</span>
            </a>
         </li>
      </ul>
   </section>
   <!-- SIDEBAR -->



   <!-- CONTENT -->
   <section id="content">
      <!-- NAVBAR -->
      <nav>
         <i class='bx bx-menu'></i>
         <a href="#" class="nav-link">Categories</a>
         <form action="#">
            <div class="form-input">
               <input type="search" placeholder="Search...">
               <button type="submit" class="search-btn"><i class='bx bx-search'></i></button>
            </div>
         </form>
         <input type="checkbox" id="switch-mode" hidden>
         <label for="switch-mode" class="switch-mode"></label>
         <!-- <a href="#" class="notification">
				<i class='bx bxs-bell'></i>
				<span class="num">8</span>
			</a> -->
         <a href="#" class="profile">
            <img src="img/people.png">
         </a>
      </nav>
      <!-- NAVBAR -->

      <!-- MAIN -->
      <main>


         <div class="table-data">
            <div class="order">
               <div class="head">
                  <h3>Recent Orders</h3>
                  <i class='bx bx-search'></i>
                  <i class='bx bx-filter'></i>
               </div>

            </div>
         </div>
      </main>
      <!-- MAIN -->
   </section>
   <!-- CONTENT -->


   <script src="script.js"></script>
</body>

</html>