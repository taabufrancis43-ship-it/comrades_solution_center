<?php $pageTitle = "Customer Dashboard"; require __DIR__ . "/includes/header.php"; ?>
<main class="page-main">
  <section class="container page-hero">
    <span class="eyebrow">CUSTOMER AREA · PREVIEW</span><h1>Your dashboard</h1><p>A future home for your service requests, marketplace activity and loan information.</p>
  </section>
 <section class="container section">
    <div class="dashboard-grid">
      <article class="dash-card"><span class="dash-icon icon-blue">✎</span><h3>Academic requests</h3><p>Track requests and service progress.</p><span class="status-pill">No requests yet</span></article>
      <article class="dash-card"><span class="dash-icon icon-green">▣</span><h3>Marketplace activity</h3><p>Manage your listings and purchases.</p><span class="status-pill">No activity yet</span></article>
      <article class="dash-card"><span class="dash-icon icon-gold">↗</span><h3>Loan applications</h3><p>Review application and repayment status.</p><span class="status-pill">No applications yet</span></article>
    </div>
    <div class="notice">This dashboard currently displays sample interface content. Login sessions, customer-specific data and database connections will be added during backend development.</div>
  </section>
</main>
<?php require __DIR__ . "/includes/footer.php"; ?>