<?php $pageTitle = "Create account"; require __DIR__ . "/includes/header.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register page</title>
  <style>
    .imagetwo{
     height: 50px;
     width: 50px;
     border-radius: 100px;
     margin-left: 150px;
  }
  </style>
</head>
<body>
  <main class="auth-wrap">
  <section class="auth-card">

  <img class="imagetwo" src="images/CSC1.png" alt=""><br><br>

  <h1>Create your account</h1><p class="muted">Register to access the company's services.</p><form class="demo-form"><label>Full name<input required name="name" autocomplete="name" placeholder="Your full name"></label><label>Email address<input required type="email" name="email" autocomplete="email" placeholder="you@example.com"></label><label>Phone number<input required type="tel" name="phone" autocomplete="tel" placeholder="+256..."></label><label>Create password<input required type="password" name="password" minlength="8" placeholder="At least 8 characters"></label><button class="btn btn-primary btn-full" type="submit">Create account</button><p class="form-feedback" aria-live="polite"></p></form><p class="auth-switch">Already registered? <a href="login.php">Log in</a></p>
  </section>
</main>
</body>
</html>

<?php require __DIR__ . "/includes/footer.php"; ?>