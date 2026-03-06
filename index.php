<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome Page !</title>
    <link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../LoginSystemWebsite/shared/style.css">
</head>
<body>
    <h1>Welcome to Our Login System Simulation !</h1>
    <div class="intro">
        <img class="intro-img" src="https://rachychel.neocities.org/gifs/kao/tomato%20monitor.gif" alt="intro mage" />
    <p class="description">This website is designed to help users understand how login systems can be vulnerable to web application attacks such as SQL Injection, Password Cracking and Session Hijacking.
        Then it shows a secure login and signup systems which prevent against these attacks. <br>
        - Validate and sanitize user inputs to prevent SQL Injection. <br>
        - guide users to create secure accounts and login securely by enforcing a strong password policy. <br>
        - resricte the login attempts to prevent brute-force attacks. <br>
        - implement session management to protect against session hijacking. <br>
    </p>
</div>
<section class="home-buttons"> 
    <button class="btn-card"  onclick="window.location.href='../LoginSystemWebsite/insecure/insecure-login.php'">Want to try the Vulnerable Login first?</button>
    <br>
    <br>
    <section class="two-btn">
        <div class="cards">
        <img class="img-card" src="https://rachychel.neocities.org/gifs/kao/tomato%2019.gif" alt="log in" />
        <button class="btn-card" onclick="window.location.href='../LoginSystemWebsite/secure/secure_login.php'">Secure Login</button>
         </div>

         <div class="cards">
         <img class="img-card" src="https://rachychel.neocities.org/gifs/kao/tomato%2019.gif" alt="sign up" />
         <button class="btn-card" onclick="window.location.href='../LoginSystemWebsite/secure/signup.php'">Secure Signup</button>
         </div>
</section>
</section>
</body>
</html>