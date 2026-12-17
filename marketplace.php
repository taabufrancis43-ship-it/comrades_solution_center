<?php $pageTitle = "Marketplace"; require __DIR__ . "/includes/header.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Marketplace page</title>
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
    <span class="eyebrow">SECOND-HAND MARKETPLACE</span>
    <h1>Find useful items. Give items a second life.</h1>
    <p>Browse pre-owned items and connect with sellers. Product listings below are sample interface content.</p>
  </div>
 </section>

  <!-- the standing statement for the user to understand more about the platform -->
  <section class="container section">
    <div class="market-toolbar">
      <div>
        <h2>Featured listings</h2>
        <p class="muted">Sample products — no real orders can be placed yet.</p>
      </div>
      <input class="search-input" id="productSearch" type="search" placeholder="Search sample items..." aria-label="Search products">
    </div>

<!--  card for the products in the market -->

    <div class="product-grid" id="productGrid">
      <article class="product-card" data-name="Laptop electronics">
        <div class="product-art product-laptop">
          <img style="width: 100px; height: 100px;" src="images/CSC1.png" alt="">
        </div>
        <div class="product-info"><span class="tag">Electronics</span>
          <h3>Pre-owned laptop</h3>
          <p>Good working condition · Seller listing</p>
          <strong>UGX 650,000</strong>
        </div>
      </article>

      <!-- second card for the products in the market -->

      <article class="product-card" data-name="Study desk furniture">
        <div class="product-art product-desk">
          <img style="width: 100px; height: 100px;" src="images/CSC1.png" alt="">
        </div>
        <div class="product-info">
          <span class="tag">Furniture</span>
          <h3>Study desk</h3>
          <p>Used · Good condition</p>
          <strong>UGX 120,000</strong>
        </div>
    
      </article>

<!--  the third card for the product -->

      <article class="product-card" data-name="Smartphone electronics">
        <div class="product-art product-phone">
          <img style="width: 100px; height: 100px;" src="images/CSC1.png" alt="">
        </div>
        <div class="product-info">
          <span class="tag">Electronics</span>
          <h3>Smartphone</h3><p>Pre-owned · Condition to be verified</p>
          <strong>UGX 280,000</strong>
        </div>
      </article>
    </div>
    <div class="empty-state" id="noProducts" hidden>No sample items match your search.</div>

    <div class="notice">Before purchasing, inspect the item, verify the seller and agree on safe payment and collection arrangements. Product verification and order processing will be implemented in a later development stage.</div>

  </section>
</main>
</body>
</html>
<?php require __DIR__ . "/includes/footer.php"; ?>