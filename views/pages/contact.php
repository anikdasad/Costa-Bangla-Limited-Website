<?php
$meta_title = "Contact — " . ($settings['site_name'] ?? 'Website');
$meta_desc  = "Send a message. We’ll reply soon.";
require __DIR__ . '/../partials/head.php';
require __DIR__ . '/../partials/nav.php';
?>
<div class="container py-5">
  <h1 class="fw-bold mb-3">Contact Us</h1>

  <?php if (!empty($flash)): ?>
    <div class="alert alert-<?= e($flash['type']) ?>"><?= e($flash['msg']) ?></div>
  <?php endif; ?>

  <div class="row g-4">
    <div class="col-lg-7">
      <form method="post" action="<?= e(route('/contact')) ?>" class="card">
        <div class="card-body">
          <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
          <input type="text" name="company" value="" class="d-none" tabindex="-1" autocomplete="off">

          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Name</label>
              <input class="form-control" name="name" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Email</label>
              <input class="form-control" name="email" type="email" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Phone</label>
              <input class="form-control" name="phone">
            </div>
            <div class="col-md-6">
              <label class="form-label">Subject</label>
              <input class="form-control" name="subject" required>
            </div>
            <div class="col-12">
              <label class="form-label">Message</label>
              <textarea class="form-control" name="message" rows="5" required></textarea>
            </div>
          </div>

          <button class="btn btn-primary mt-3">Send Message</button>
        </div>
      </form>
    </div>

    <div class="col-lg-5">
      <div class="row g-3">
        <!-- Main Office Card -->
        <div class="col-12">
          <div class="card h-100" style="background: #2a2a2a; border: none; color: #e0e0e0;">
            <div class="card-body">
              <div class="d-flex align-items-start gap-3 mb-3">
                <span style="font-size: 1.5rem;">📍</span>
                <div>
                  <h5 class="fw-bold mb-2" style="color: #fff;">Main Office</h5>
                  <p class="mb-0 small"><?= e($settings['address'] ?? 'Haji Asraf Ali Market, 888/1(2nd Floor), East Sewrapara, Agargoan, Dhaka') ?></p>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Make a Call Card -->
        <div class="col-12">
          <div class="card h-100" style="background: #2a2a2a; border: none; color: #e0e0e0;">
            <div class="card-body">
              <div class="d-flex align-items-start gap-3 mb-3">
                <span style="font-size: 1.5rem;">📞</span>
                <div>
                  <h5 class="fw-bold mb-2" style="color: #fff;">Make a Call</h5>
                  <p class="mb-2 small"><?= e($settings['phone'] ?? '+880 1717-862690') ?></p>
                  <p class="mb-0 small text-muted">Sun - Thu: 09am - 08pm</p>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Send a Mail Card -->
        <div class="col-12">
          <div class="card h-100" style="background: #2a2a2a; border: none; color: #e0e0e0;">
            <div class="card-body">
              <div class="d-flex align-items-start gap-3">
                <span style="font-size: 1.5rem;">✉️</span>
                <div>
                  <h5 class="fw-bold mb-2" style="color: #fff;">Send a Mail</h5>
                  <p class="mb-1 small"><a href="mailto:<?= e($settings['email'] ?? '') ?>" class="text-decoration-none" style="color: #e0e0e0;"><?= e($settings['email'] ?? 'info@example.com') ?></a></p>
                  <p class="mb-0 small"><a href="mailto:ceo@cbl.com.bd" class="text-decoration-none" style="color: #e0e0e0;">ceo@cbl.com.bd</a></p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

  </div>
</div>
<?php require __DIR__ . '/../partials/footer.php'; ?>
