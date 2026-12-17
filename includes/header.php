<?php
if (!isset($pageTitle)) { $pageTitle = "Comrades Solution Centre"; }
$currentPage = basename($_SERVER["PHP_SELF"]);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="theme-color" content="#0929f8">
  <meta name="description" content="Comrades Solution Centre Limited — academic support, second-hand marketplace and collateral-backed loan services.">
  <title><?= htmlspecialchars($pageTitle) ?> | Comrades Solution Centre Limited</title>
  <link rel="manifest" href="manifest.webmanifest">
  <link rel="stylesheet" href="assets/css/style.css">
  <script src="assets/js/app.js" defer></script>
</head>
<body>
<header class="site-header">
  <div class="container nav-wrap">
    
    <a class="brand" href="index.php" aria-label="Comrades Solution Centre home">
      <img class="image1" src="images/CSC1.png" alt="" style="width: 70px; height: 70px;">
      <span class="brand-name" style="color: #f70202;">COMRADES<small style="color: #022ff7;">SOLUTION <strong style="color: #f7a902;">CENTER</strong></small></span>
    </a>
    <button class="menu-toggle" type="button" aria-label="Open navigation" aria-expanded="false">☰</button>
    <nav class="main-nav" aria-label="Main navigation">
      <a class="<?= $currentPage === 'index.php' ? 'active' : '' ?>" href="index.php">Home</a>
      <a class="<?= $currentPage === 'services.php' ? 'active' : '' ?>" href="services.php">Academic</a>
      <a class="<?= $currentPage === 'marketplace.php' ? 'active' : '' ?>" href="marketplace.php">Marketplace</a>
      <a class="<?= $currentPage === 'loans.php' ? 'active' : '' ?>" href="loans.php">Loans</a>
    </nav>
    <div class="nav-actions">
      <a class="login-link" href="login.php">Log in</a>
      <a class="btn btn-small btn-primary" href="register.php">Get started</a>
    </div>
  </div>
</header>