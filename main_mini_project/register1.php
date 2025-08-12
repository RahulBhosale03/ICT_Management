<?php
require_once("config.php");
include("function.php");
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>register form</title>

    <!-- custom css file link  -->
    <link rel="stylesheet" href="css/style.css">

</head>

<body>
    <?php
    $usernameErr = $idErr = $emailErr = $passwordErr = "";
    $username = $eid = $email = $password = "";
    global $validate;

    if (isset($_POST['submit'])) {

        if (empty($_POST['username'])) {
            $usernameErr = "Please Enter username";
            $validate = false;
        } else {
            $username = mysqli_real_escape_string($conn, $_POST['username']);
            $validate = true;
        }

        if (empty($_POST['eid'])) {
            $idErr = "Please Enter id";
            $validate = false;
        } else {
            $eid = mysqli_real_escape_string($conn, $_POST['eid']);
            $validate = true;
        }

        if (empty($_POST['email'])) {
            $emailErr = "Please Enter Email";
            $validate = false;
        } else {
            $email = mysqli_real_escape_string($conn, $_POST['email']);
            $validate = true;
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $emailErr = "Please Enter valid email";
                $validate = false;
            }
        }

        if (empty($_POST['password'])) {
            $passwordErr = "Please Enter Password";
            $validate = false;
        } else {
            $password = mysqli_real_escape_string($conn, $_POST['password']);
            $validate = true;
        }

        $user_type = $_POST['user_type'];
        $type = 'employee';


        if ($validate) {
            signup($username, $eid, $email, $password, $user_type, $type, $conn);
        }
    }

    ini_set('display_errors', true);
    error_reporting(E_ALL);
    ?>

    <div class="form-container">

        <form action="register_form.php" method="post">
            <h3>register now</h3>
            <?php
            if (isset($error)) {
                foreach ($error as $error) {
                    echo '<span class="error-msg">' . $error . '</span>';
                };
            };
            ?>
            <input type="text" name="username" required placeholder="enter your name">
            <span class="error"><?php echo $usernameErr; ?></span>

            <input type="text" name="eid" required placeholder="enter your id_nos">
            <span class="error"><?php echo $idErr; ?></span>

            <input type="email" name="email" required placeholder="enter your email">
            <span class="error"><?php echo $emailErr; ?></span>

            <input type="password" name="password" required placeholder="enter your password">
            <span class="error"><?php echo $passwordErr; ?></span>

            <select name="user_type">
                <option value="staff">Staff</option>
                <option value="HOD">HOD</option>
                <option value="Principal">Principal</option>
                <option value="admin">admin</option>
            </select>
            <input type="submit" name="submit" value="register now" class="form-btn">
            <p>already have an account? <a href="login_form.php">login now</a></p>
        </form>

    </div>

</body>

</html>