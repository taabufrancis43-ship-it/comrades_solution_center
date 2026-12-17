<?php
$pageTitle = "Home";
require __DIR__ . "/includes/header.php";
?>
<head>
  <style>
    .rightsideclass{
  background-color: rgb(239, 108, 60);
  border:9px solid blue;
  border-bottom-right-radius: 150px;
  border-top-right-radius: 150px;
}
.panel-label, .hero-mark, .mini-stats, h2, p{
  margin-left: 20px;

}
.panel-label{
  margin-top: 18px;
}
.panel-status{
  margin-right: 120px;
  margin-top: 18px;
}
.mini-stats{
  margin-bottom: 13px;

}

.mainbanner{
  background-color: transparent;
  padding: 80px 20px;
  text-align: center;
  color: #ffffff;
}
.bannerdiv{
  border-radius: 5px;
}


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
<main>
<!-- this is main header banner in the main page -->

<!-- banner section  -->
 <section class="bannersection">
  <div class="container hero-grid">
      <!-- This is the first left side section of the home page or index page -->
      <div class="hero-copy">
        <span class="eyebrow" style="color: #ffffff;">WELCOME TO COMRADES SOLUTION CENTRE</span>
        <h1 style="color: #ffffff;">Practical solutions for your <span>next step.</span></h1>
        <p style="color: #ffffff;">Access academic support, discover quality pre-owned items, and explore collateral-backed financing through one trusted centre.</p>
        <div class="hero-actions">
          <a class="btn btn-primary" href="services.php">Explore our services</a>
          <a class="btn btn-outline" href="register.php">Create an account</a>
        </div>
        <div class="trust-line"><span class="trust-dot"></span style="color: #ffffff;"> One centre. Three practical services.</div>
      </div>
<!-- this is the right side section of the home page section with the marquee staffs and some design to float in -->

      <marquee behavior="slide" direction="left" scrollamount="12">
        <div class="rightsideclass">
        <div class="panel-top">
          <span class="panel-label">COMRADES</span><span class="panel-status">YOUR PARTNER</span></div>
        <!-- <div class="hero-mark">C</div> -->
         <img style="width: 50px; height: 50px;  margin-left: 150px;
  border-radius: 30px;" src="images/CSC1.png" alt="">
        <h2>Ideas. Opportunity. Progress.</h2>
        <p>Bringing useful services and opportunities closer to you.</p>
        <div class="mini-stats">
          <div><strong>01</strong><small>Academic support</small></div>
          <div><strong>02</strong><small>Pre-owned market</small></div>
          <div><strong>03</strong><small>Loan services</small></div>
        </div> 
      </div>
      </marquee>
    </div>
 </section>


  <section class="section container">
    <div class="section-heading">
      <div><span class="eyebrow">WHAT WE OFFER</span>
      <h2>Services built around your needs</h2></div>
      <p>Explore the services available through Comrades Solution Centre Limited.</p>
    </div>
    <div class="service-grid">
      <article class="service-card">
        <div class="service-icon icon-blue">✎</div><span class="card-kicker">ACADEMIC SERVICES</span>
        <h3>Academic project support</h3>
        <p>Get assistance with research guidance, project planning, editing, formatting and related academic services.</p>
        <a class="text-link" href="services.php">Explore academic services <span>→</span></a>
      </article>
      <article class="service-card">
        <div class="service-icon icon-green">▣</div><span class="card-kicker">MARKETPLACE</span>
        <h3>Second-hand items</h3>
        <p>Browse pre-owned products, compare listings and connect with sellers.</p>
        <a class="text-link" href="marketplace.php">Visit marketplace <span>→</span></a>
      </article>
      <article class="service-card">
        <div class="service-icon icon-gold">↗</div><span class="card-kicker">FINANCIAL SERVICES</span>
        <h3>Loans on collateral</h3>
        <p>Submit an enquiry and learn about the company's collateral assessment and loan application process.</p>
        <a class="text-link" href="loans.php">Learn about loans <span>→</span></a>
      </article>
    </div>
  </section>

  <section class="cta-band">
    <div class="container cta-content"><div><span class="eyebrow eyebrow-light">GET STARTED</span><h2>Make your next move with confidence.</h2><p>Create an account to access customer services and manage your requests.</p></div><a class="btn btn-light" href="register.php">Join Comrades <span>→</span></a></div>
  </section>
</main>
<?php require __DIR__ . "/includes/footer.php"; ?>