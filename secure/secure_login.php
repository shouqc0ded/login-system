<?php
//make session cookie secure
ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_secure', isset($_SERVER['HTTPS']));
ini_set('session.use_strict_mode', 1);
ini_set('session.cookie_samesite', 'Strict');

session_start();

//include DB configuration file
require_once __DIR__ . '/../protected/config/database.php';
    
    $message = ""; 
    $lockUntil = 0;

try {
    // Connect to database using PDO
    $pdo = new PDO(DBCONNSTRING, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
     // Check if form was submitted
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $user = trim($_POST['username'] ?? '');
        $pass = trim($_POST['password'] ?? '');

        if (empty($user) || empty($pass)) {
            $message = "All fields are required.";
        }
        //validate username
        elseif (!preg_match("/^[a-zA-Z0-9_]+$/", $user)) {
            $message = "Username can only contain letters, numbers, and underscores.";
        }else{

        $failedMsg = "username or password is wrong!";
        //Prepare secure for SQL query to prevent SQL injection
        $stmt = $pdo->prepare("SELECT id, PASSWORD, failed_attempts, lockoutCounter, lockout_time
                       FROM users WHERE username = ?");
         $stmt->execute([$user]);
         $result = $stmt->fetch(PDO::FETCH_ASSOC);


        //user not found
        if (!$result) {
            $message = $failedMsg;

        } else {
            //check if account already locked
            if (!empty($result['lockout_time']) && strtotime($result['lockout_time']) > time()) {
                 $lockUntil = strtotime($result['lockout_time']);
                 $message = "Account locked for many failed attempts.";
          
            } else {
                // Verify password using hashed pass
                if (password_verify($pass, $result['PASSWORD'])) {
                        $message = "Login Successful! Welcome, " . htmlspecialchars($user);

                        $_SESSION['login_time'] = time();
                        session_regenerate_id(true); // Regenerate session ID


                    //reset failed attempts after successful login
                      $upd = $pdo->prepare("UPDATE users 
                      SET failed_attempts = 0, lockout_time = NULL, lockoutCounter = 0 
                      WHERE id = ?");
                      $upd->execute([$result['id']]);

                        $_SESSION['user_id'] = $result['id'];
                        $_SESSION['username'] = $user;

                        header("Location: ../secure/home.php");
                        exit();

                } else {
                    // Increase failed attempts counter
                    $new_fails = (int)$result['failed_attempts'] + 1;
             // If failed attempts reach 4 lock account
            if ($new_fails >= 4) {
             $lock_Count = (int)$result['lockoutCounter'] + 1;
            // Lock increases each time, max 120 minutes
             $lockoutMin = min(120, 2 * $lock_Count);                   
             $lockout_time = date('Y-m-d H:i:s', strtotime("+$lockoutMin minutes"));
             $upd = $pdo->prepare("UPDATE users SET failed_attempts = 0, lockout_time = ?, lockoutCounter = ?
                          WHERE id = ?");
             $upd->execute([$lockout_time, $lock_Count, $result['id']]);

             $lockUntil = strtotime($lockout_time);
             $message = "Account locked for many failed attempts, try again later..";
            
} else {
     // Update failed attempts in database
    $upd = $pdo->prepare("UPDATE users SET failed_attempts = ? WHERE id = ?");
    $upd->execute([$new_fails, $result['id']]);
    sleep(min(5, $new_fails));  //delay to prevent brute force
    $message = $failedMsg;
                       }
                    }
                }
            }
        }
    }
}catch (PDOException $e) {
   error_log($e->getMessage());
   die("Something went wrong. Please try again later.");
}
$isLocked = ($lockUntil > time());
?>


<!DOCTYPE html>
<html>
<head>
    <title>Secure Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../shared/style.css">
    <style>
        main {
            background-image: url("../shared/login_img.png");
        }
        
    </style>
</head>
<body>
<h1>Secure Login</h1>
<main>


<form method="POST" action="">
    Username: <input type="text" name="username" required class="lockable" 
    <?=$isLocked? 'disabled' : ''?>><br><br>

    Password: <input type="password" name="password" required class="lockable" 
    <?=$isLocked? 'disabled' : ''?>><br><br>

    <input type="submit" value="Login" id="loginBtn"
           <?= $isLocked ? 'disabled' : '' ?>>
</form> 

<?php if (!empty($message)): ?>
    <div class="msg">
        <?php echo htmlspecialchars($message); ?>
        <div id="countdown"></div>
    </div><br>
<?php endif; ?>

        <section>
            <a id= "insecure-link" href="../insecure/insecure-login.php">╰┈➤ˎˊ˗ Try Vulnerable Login System</a>
            <a id="home-link" href="../index.php">╰┈➤ˎˊ˗ Home</a>
        </section>
        
       

</main>
<script>

       let lockUntil = <?php echo (int)$lockUntil * 1000; ?>; 
       // function to update the countdown timer.
        function updateTimer() {
       if (!lockUntil) return;

        const el = document.getElementById("countdown");
          if (!el) return;

    // calculate how many seconds remain until unlock
      let diff = Math.floor((lockUntil - Date.now()) / 1000);
       if (diff <= 0) {
        el.textContent = "You can try again now.";

         // enable input fields and log in btn that were disabled
        document.querySelectorAll(".lockable").forEach(i => i.disabled = false);
        const btn = document.getElementById("loginBtn");
         if (btn) btn.disabled = false;
           lockUntil = 0;   
       return;
  }
       // calculate remaining minutes and seconds
       let m = Math.floor(diff / 60);
       let s = diff % 60;

   el.innerHTML = "⊹˖🕰️୭˚<span class='remaining'>Remaining:</span> " + m + "m " + String(s).padStart(2, "0") + "s";
   setTimeout(updateTimer, 1000);
}
updateTimer();


</script>

</body>
</html>
