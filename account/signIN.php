<!-- Registration form interface; account creation is handled separately from login. -->
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="../css/login/sigin.css" />
    <title>BITE | Sign In</title>
  </head>

  <body>
    <div class="signin-container">
      <h1><span></span>BITE</h1>
      <p class="subtitle">Create your BITE account</p>

      <!-- Send registration fields to the signup handler using POST. -->
      <form action="signup.php" method="POST">
        <div class="content-container">
          <label for="fullname">Full Name</label>
          <input
            type="text"
            id="fullname"
            placeholder="Enter your full name"
            required
          />
        </div>

        <div class="content-container">
          <label for="username">Username</label>
          <input
            type="text"
            id="username"
            placeholder="Choose a username"
            required
          />
        </div>

        <div class="content-container">
          <label for="email">Email Address</label>
          <input
            type="email"
            id="email"
            placeholder="Enter your email"
            required
          />
        </div>

        <div class="content-container">
          <label for="password">Password</label>
          <input
            type="password"
            id="password"
            placeholder="Create a password"
            required
          />
        </div>

        <div class="content-container">
          <label for="confirm-password">Confirm Password</label>
          <input
            type="password"
            id="confirm-password"
            placeholder="Confirm your password"
            required
          />
        </div>

        <button type="submit">Create Account</button>
      </form>

      <div class="divider">
        <span>OR</span>
      </div>

      <div class="microsoft-signin">
        <a href="#">
          <img
            src="https://upload.wikimedia.org/wikipedia/commons/4/44/Microsoft_logo.svg"
            alt="Microsoft"
          />
          Sign up with Microsoft
        </a>
      </div>

      <p class="login-text">
        Already have an account?
        <a href="login.php">Login</a>
      </p>
    </div>
  </body>
</html>
<?php 
include('../config/database.php');

?>