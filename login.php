<?php $pageTitle = "Log in"; require __DIR__ . "/includes/header.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>login page</title>
  <style>
    .imageone{
      border-radius: 100px;
      height: 50px;
      width: 50px;
      align-items: center;
      margin-left: 160px;
    }
    
  </style>
</head>
<body>
  <main class="auth-wrap">
  <section class="auth-card">
    <img class="imageone" src="images/CSC1.png" alt=""><br><br>
    <h1>Log in to Comrades</h1>
    <p class="muted">Access your requests, listings and account information.</p>
    <form class="demo-form">
      <label>Email address<input type="email" name="email" required placeholder="you@example.com"></label>
      <label>Password<input type="password" name="password" required placeholder="Enter your password"></label>
      <button class="btn btn-primary btn-full" type="submit">Log in</button>
      <p class="form-feedback" aria-live="polite"></p>
    </form>
    <p class="auth-switch">New here?  <a href="register.php"> Create an account</a></p>
  </section>
</main>
</body>
</html>

<?php require __DIR__ . "/includes/footer.php"; ?> 