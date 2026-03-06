<?php
session_start();

// include database configuration file
require_once '../protected/config/database.php';

$message = "";


    try {
         // connect to database using PDO
        $pdo = new PDO(DBCONNSTRING, DB_USER, DB_PASS);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        // check if form submitted
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $user = trim($_POST['username']);
            $pass = trim($_POST['pass1']);
            $confirm_pass = trim($_POST['pass2']);
            // check if any field is empty
            if (empty($user) || empty($pass) || empty($confirm_pass)) {
                $message = "All fields are required.";
            }
            // validate username format -> letters, numbers, underscore only
            elseif (!preg_match("/^[a-zA-Z0-9_]+$/", $user)) {
                $message = "Username can only contain letters, numbers, and underscores.";
            }
            // check if passwords match
            elseif ($pass !== $confirm_pass) {
                $message = "Passwords do not match.";
            } // check password strength requirements
            elseif (strlen($pass) < 8 ||
                !preg_match("/[A-Z]/", $pass)||
                !preg_match("/[a-z]/", $pass)||
                !preg_match("/[0-9]/", $pass)||
                !preg_match("/[^a-zA-Z0-9]/", $pass)) {
                $message = "Your password is weak. Please follow the requirements.";
            }
            else {
                // Check if username already exists
                $stmt1 = $pdo->prepare("SELECT * FROM users WHERE username = ?");
                $stmt1->execute([$user]);
                if ($stmt1->fetch()) {
                    $message = "Username already exists. Please choose another one.";
                }
                else {
                // $isWeakPass = false;
                $hashedPass = password_hash($pass, PASSWORD_DEFAULT);

                // Prepared Statements
                $stmt = $pdo->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
                $stmt->bindValue(1, $user);
                $stmt->bindValue(2, $hashedPass); // Store the hashed password
                $stmt->execute();

                $message = "Registration successful! You can now log in.";
                sleep(2); // Simulate processing time
                header("Location: secure_login.php");
                exit();
                }
            }
        }
    }
    catch (PDOException $e){
        error_log($e->getMessage());
        die("Something went wrong. Please try again later.");
    }

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Signup</title>
    <link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../shared/style.css">
    <style>
          main {
            background-image: url("../shared/signup_image.jpg");
        }
    </style>
</head>
<body>
    <h1>Secure Sign Up</h1>
    <main>
    <form method="post" >
        Username: <input id="user" type="text" name="username" required><br><br>
        Password: <input id="pass1" type="password" name="pass1" required><br><br>
        Confirm Password: <input id="pass2" type="password" name="pass2" required><br><br>         
        <input type="button" id="togglePassword" value="Show Password">
        
        <?php if (!empty($message)): ?>
            <div class="msg">
                <?php echo htmlspecialchars($message); ?>
            </div><br>
        <?php endif; ?>
         
        <p id="uname_feedback"></p> 
        <p id="pass_strength"></p>
        <p id="pass_feedback"></p>
        <br>
        <div class="signup-btn-fix"> 
        <input type="submit" value="Sign Up">
       </div>

    </form>
        <section class="section-signup">
            <a id="home-link" href="../index.php">╰┈➤ˎˊ˗ Home</a>
        </section>
    </main>
    <script>
        const uname = document.getElementById("user");
        const pass1 = document.getElementById("pass1");
        const pass2 = document.getElementById("pass2");
        const pass_strength = document.getElementById("pass_strength");
        const pass_feedback = document.getElementById("pass_feedback");
        const uname_feedback = document.getElementById("uname_feedback");

        // live password strength checkup
        pass1.addEventListener("input", updatePasswordFeedback);
        pass2.addEventListener("input", updatePasswordFeedback);
        
        // function to check password strength live
        // check different strength conditions also check if passwords match
        function updatePasswordFeedback() {
            let feedback = [];
            let strength = 5;

            const value = pass1.value;
            if (value.length < 8) {
                feedback.push("Make it at least 8 characters long.");
                strength--;
            }
            if (!/[A-Z]/.test(value)) {
                feedback.push("Add at least one uppercase letter.");
                strength--;
            }
            if (!/[a-z]/.test(value)) {
                feedback.push("Add at least one lowercase letter.");
                strength--;
            }
            if (!/[0-9]/.test(value)) {
                feedback.push("Add at least one number.");
                strength--;
            }
            if (!/[^A-Za-z0-9]/.test(value)) {
                feedback.push("Add at least one special character.");
                strength--;
            }

            // Check password match
            if (pass1.value !== pass2.value) {
                feedback.push("Passwords do not match.");
            }

            // Update strength label
            if (strength <= 2) {
                pass_strength.textContent = "🔴 Weak Password";
            } else if (strength < 5) {
                pass_strength.textContent = "🟡 Medium Password";
            } else {
                pass_strength.textContent = "🟢 Strong Password";
            }

            // Display feedback
            pass_feedback.innerHTML = feedback.length
                ? feedback.map(item => `<div>${item}</div>`).join("")
                : "<div>You're ready to go!</div>";
        }

        // show/hide passwords
        let visibilityBtn = document.getElementById("togglePassword");

        visibilityBtn.addEventListener("click", function () {
        if (pass1.type == "password" && pass2.type == "password") {
            pass1.type = "text";
            pass2.type = "text";
            visibilityBtn.textContent = "hide password";
        } else {
            pass1.type = "password";
            pass2.type = "password";
            visibilityBtn.textContent = "show password";
        }
        });
    </script>
</body>
</html>
