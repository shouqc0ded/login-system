<?php
// 4. Absence of Session Management 
session_start();

// Insecure Database Configuration 
try {
    $servername = "localhost";
    $username_db = "root";
    $password_db = "";
    $dbname = "insecure_db";
    $pdo = new PDO ("mysql:host=$servername;dbname=$dbname", $username_db, $password_db);


    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $user = $_POST['username'];
        $pass = $_POST['password'];

        // 1. Lack of Input Validation (SQL Injection Vulnerability) 
        $sql = "SELECT * FROM users WHERE username = '$user' and PASSWORD = '$pass'";
        $result = $pdo->query($sql);

        // 2. No Weak Password policy 

        // 3. Lack of Account Lockout 
        $user = $result->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user'] = $_POST['username'];
            echo "Login successful!";

            header("Location: home.php");
            exit();
            
        } else {
            echo "Login failed!";
        }
    }
}
catch (PDOException $e){
    die( $e->getMessage());
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Insecure Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../shared/style.css">
    <style>
        main {
            background-image: url("../shared/login_img.png");
        }

    </style>
</head>
<body>
    <h1>Vulnerable Login System</h1>
    <br>
    <main>
        <form method="post" action="">
            Username: <input type="text" name="username"><br><br>
            Password: <input type="password" name="password"><br><br>
            <input type="submit" value="Login">
        </form>

        <section>
            <a id= "secure-link" href="../secure/secure_login.php">╰┈➤ˎˊ˗ Try Secure Login System</a>
            <a id="home-link" href="../index.php">╰┈➤ˎˊ˗ Home</a>
        </section>
    </main>

</body>
</html>
