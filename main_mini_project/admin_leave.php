<?php

@include 'config.php';

session_start();

if (isset($_SESSION['username']) && $_SESSION['user_type'] == 'admin') {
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
            <span class="text">Admin: <?php echo $username; ?></span>
        </a>
        <ul class="side-menu top">
            <li>
                <a href="admin_page.php">
                    <i class='bx bxs-dashboard'></i>
                    <span class="text">Dashboard</span>
                </a>
            </li>

            <li>
                <a href="#">
                    <i class='bx bxs-shopping-bag-alt'></i>
                    <span class="text">Search profile</span>
                </a>
            </li>
            <li>
                <a href="#">
                    <i class='bx bxs-doughnut-chart'></i>
                    <span class="text">Edit profile</span>
                </a>
            </li>
            <li class="active">
                <a href="#">
                    <i class='bx bxs-message-dots'></i>
                    <span class="text">See leave Application</span>
                </a>
            </li>
            <li>
                <a href="#">
                    <i class='bx bxs-group'></i>
                    <span class="text">Reliveling Certificate</span>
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
                    <div class="mycontainer">

                        <div class="table-responsive">
                            <table class="table table-bordered table-hover table-striped">
                                <thead>
                                    <th>Employee</th>
                                    <th>Leave Application</th>
                                    <th>Days</th>
                                    <th>From-Date</th>
                                    <th>To-Date</th>
                                    <th>Status</th>
                                </thead>
                                <tbody>
                                    <!-- loading all leave applications of the user -->
                                    <?php
                                    $leaves = mysqli_query($conn, "SELECT * FROM leaves");
                                    if ($leaves) {
                                        $numrow = mysqli_num_rows($leaves);
                                        if ($numrow != 0) {
                                            $cnt = 1;
                                            while ($row1 = mysqli_fetch_array($leaves)) {
                                                $datetime1 = new DateTime($row1['fromdate']);
                                                $datetime2 = new DateTime($row1['todate']);
                                                $interval = $datetime1->diff($datetime2);
                                                echo "<tr>
                                        <td>{$row1['ename']}</td>
                                        <td>{$row1['descr']}</td>
                                        <td>{$interval->format('%a Day/s')}</td>
                                        <td>{$datetime1->format('Y/m/d')}</td>
                                        <td>{$datetime2->format('Y/m/d')}</td>
                                        <td><b>{$row1['status']}</b></td>
                                      </tr>";
                                                $cnt++;
                                            }
                                        } else {
                                            echo "<tr class='text-center'><td colspan='12'>YOU DON'T HAVE ANY LEAVE HISTORY! PLEASE APPLY TO VIEW YOUR STATUS HERE!</td></tr>";
                                        }
                                    } else {
                                        echo "Query Error : " . "SELECT descr,status FROM leaves WHERE eid='" . $_SESSION['sess_eid'] . "'" . "<br>" . mysqli_error($conn);;
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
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