<?php
session_start();

$lockout_time = 600; 

// check if the user is logged in by checking if user_id exists in session
if (isset($_SESSION["user_id"])) {

        // check if the session time exceeded the allowed lockout time
        if (time() - $_SESSION['login_time'] > $lockout_time) {
            session_unset();
            session_destroy();
            header("Location: secure_login.php");
            exit();

        } 
        $_SESSION['login_time'] = time(); 

    }else {

        // if user_id is not set, it means the user is not logged in, redirect them to login page
        header("Location: secure_login.php");
        exit();
    }

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
    <link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&display=swap" rel="stylesheet">
    <link href="../shared/style.css" rel="stylesheet">
    <style>
        h2 {
            text-align: center;
            padding-top: 40px;
            font-size: 20px;
            color: rgb(145, 18, 81);
            font-family: 'press start 2p', cursive;
            animation: glow 1s ease-in-out infinite alternate;
        }

        @-webkit-keyframes glow {
            from {
                text-shadow: 0 0 10px #ffffff, 0 0 10px #ffffffd3, 0 0 20px #ffffff, 0 0 40px #ffffff, 0 0 50px #ffffff, 0 0 60px #ffffff, 0 0 70px #ffffff;
            }

            to {
                text-shadow: 0 0 20px #fff, 0 0 30px #ffffff, 0 0 40px #ffffff, 0 0 50px #ffffff, 0 0 60px #ffffff, 0 0 70px #ffffff, 0 0 80px #ffffff;
            }
        }
    </style>
</head>
<body>

    <section class="happy_cats">
        <img id="lights" src="https://artwork.neocities.org/photos/christmas/lights14.gif" alt="lights">
        <br>
        <h2>You've Logged In Successfully and Securly!</h2>   
        <br><br>
        <img src="https://artwork.neocities.org/dividers/jump.gif" alt="dance" width = "300px" height=auto> 
</section>
</body>
</html>