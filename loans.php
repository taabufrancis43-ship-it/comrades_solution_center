<?php $pageTitle = "Collateral Loans"; require __DIR__ . "/includes/header.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>loan page</title>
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
    <span style ="color: white;">COLLATERAL-BACKED LOANS</span>
    <h1 style="color: white;">Understand the process before you apply.</h1>
    <p style="color: white;">Send an enquiry to learn about eligibility, acceptable collateral, assessment and repayment terms.</p>
  </div>
 </section>

  <!-- <section class="page-hero container">
    
  </section> -->

  <section class="container section two-column">
    <div class="content-card"><span class="eyebrow">HOW IT WORKS</span><h2>A clear assessment process</h2><ol class="number-list"><li>Submit an enquiry and the amount you wish to borrow.</li><li>Provide details of the proposed collateral.</li><li>The company assesses the item and your application.</li><li>Review all written terms before accepting an offer.</li><li>If approved and accepted, disbursement and repayment are recorded.</li></ol></div>
    <div class="content-card form-card"><h2>Loan enquiry</h2>
      <form class="demo-form">
        <label>Full name<input required name="name" placeholder="Your full name">
        </label><label>Phone number<input required name="phone" type="tel" placeholder="+256..."></label>
        <label>Amount requested (UGX)<input required name="amount" type="number" min="1" placeholder="e.g. 500000"></label>
        <label>Proposed collateral<textarea required name="collateral" rows="3" placeholder="Describe the item you may pledge"></textarea></label>
        <button class="btn btn-primary" type="submit">Send demo enquiry</button>
        <p class="form-feedback" aria-live="polite"></p>
    </form>
    </div>
  </section>
  <section class="container"><div class="notice"><strong>Important:</strong> Submitting an enquiry is not loan approval. Any real loan product must have clear written terms, transparent fees and interest calculations, fair collateral valuation, secure custody and release procedures, and appropriate legal and regulatory review in Uganda.</div></section>
</main>
</body>
</html>

<?php require __DIR__ . "/includes/footer.php"; ?>