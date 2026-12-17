<?php $pageTitle = "Academic Services"; require __DIR__ . "/includes/header.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Academic page</title>
  <style>
         .bannerdiv{
    padding: 80px 20px;
    } 

    /* this is the banner css */
     .bannersection{
      position: relative;
      width: 100%;
      padding: 100px 20px;
      text-align: center;
      overflow: hidden;
    }

    .bannersection ::before{
      content:  "";
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;

      /* background picture */

      background-image: url(images/20260611_170121.jpg);
      background-size: cover;
      background-position: center;
      
 /* works with the transparency level */
      opacity: 0.5;

      z-index: -1;
 } 
  
  </style>
</head>
<body>
  <main class="page-main">

    <!-- banner section  -->
 <section class="bannersection">
  <div class="bannerdiv">
    <span class="eyebrow">ACADEMIC SERVICES</span><h1>Support for your academic journey.</h1><p>Explore research guidance and document support services. All work should comply with your institution's academic integrity requirements.</p>
  </div>
 </section>
  
 <!-- the main section begins from here -->
  <section class="container section">
    <div class="service-grid">
      <article class="service-card"><div class="service-icon icon-blue">⌕</div><h3>Research guidance</h3><p>Support with refining research questions, planning methodology and understanding research processes.</p><a class="text-link" href="register.php">Request information →</a></article>
      <article class="service-card"><div class="service-icon icon-green">✎</div><h3>Editing and proofreading</h3><p>Language, clarity, structure and proofreading support for your own academic work.</p><a class="text-link" href="register.php">Request information →</a></article>
      <article class="service-card"><div class="service-icon icon-gold">▤</div><h3>Formatting support</h3><p>Document layout, referencing style guidance, presentation and formatting assistance.</p><a class="text-link" href="register.php">Request information →</a></article>
    </div>
    <div class="notice"><strong>Academic integrity:</strong> Services are intended to support learning and improve work prepared by students. Customers remain responsible for their own submissions and compliance with institutional rules.</div>
  </section>
</main>
  
</body>
</html>
<?php require __DIR__ . "/includes/footer.php"; ?>