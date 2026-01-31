<?php
$meta_title = "About — " . ($settings['site_name'] ?? 'Website');
$meta_desc  = "Learn about our team, mission, and how we work.";
require __DIR__ . '/../partials/head.php';
require __DIR__ . '/../partials/nav.php';
?>
<div class="container py-5">
  <h1 class="fw-bold mb-3">About Us</h1>
  <p class="lead text-muted">We help individuals and businesses navigate tax, compliance, licensing, and corporate documentation—fast and correctly.</p>

  <div class="row g-4 mt-1">
    <div class="col-lg-7">
      <div class="card">
        <div class="card-body">
          <h2 class="h5 fw-bold">What we do</h2>
          <p class="text-muted mb-0">
            End-to-end support for company registration (RJSC), trade license, tax planning, VAT support, and ongoing corporate compliance—backed by practical experience.
          </p>
        </div>
      </div>

      <div class="card mt-3">
        <div class="card-body">
          <h2 class="h5 fw-bold">How we work</h2>
          <ul class="mb-0">
            <li>Quick requirement check</li>
            <li>Transparent documentation & steps</li>
            <li>Timely submission and follow-up</li>
            <li>Clear delivery + after-support</li>
          </ul>
        </div>
      </div>
    </div>

    <div class="col-lg-5">
      <div class="card shadow-sm">
        <div class="card-body">
          <h2 class="h5 fw-bold">Contact</h2>
          <div class="text-muted small">Reach us anytime.</div>
          <hr>
          <div><?= e($settings['address'] ?? '') ?></div>
          <div class="mt-1"><?= e($settings['phone'] ?? '') ?></div>
          <div class="mt-1"><a href="mailto:<?= e($settings['email'] ?? '') ?>"><?= e($settings['email'] ?? '') ?></a></div>
          <a class="btn btn-primary mt-3" href="<?= e(route('/contact')) ?>">Send a message</a>
        </div>
      </div>
    </div>
  </div>
</div>
<?php require __DIR__ . '/../partials/footer.php'; ?>
