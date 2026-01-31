<footer class="bg-dark text-light border-top mt-5 py-5">
  <div class="container">
    <div class="row g-4 mb-4">
      <!-- About Column -->
      <div class="col-lg-3 col-md-6">
        <h5 class="fw-bold mb-3" style="color: #ff6b6b;">About</h5>
        <p class="text-muted small mb-3">
          <?= e($settings['site_name'] ?? 'Website') ?> is an Independent Leading Legal house in Bangladesh since 2020.
        </p>
        <div class="d-flex gap-3">
          <?php if (!empty($settings['facebook'])): ?>
            <a href="<?= e($settings['facebook']) ?>" target="_blank" rel="noopener" class="text-danger" title="Facebook">
              <i class="bi bi-facebook" style="font-size: 1.3rem;">f</i>
            </a>
          <?php endif; ?>
          <?php if (!empty($settings['linkedin'])): ?>
            <a href="<?= e($settings['linkedin']) ?>" target="_blank" rel="noopener" class="text-danger" title="LinkedIn">
              <i class="bi bi-linkedin" style="font-size: 1.3rem;">in</i>
            </a>
          <?php endif; ?>
          <a href="javascript:void(0)" class="text-danger" title="Twitter">
            <i class="bi bi-twitter" style="font-size: 1.3rem;">𝕏</i>
          </a>
          <a href="javascript:void(0)" class="text-danger" title="Instagram">
            <i class="bi bi-instagram" style="font-size: 1.3rem;">📷</i>
          </a>
        </div>
      </div>

      <!-- Quick Links Column -->
      <div class="col-lg-3 col-md-6">
        <h5 class="fw-bold mb-3" style="color: #ff6b6b;">Quick Links</h5>
        <ul class="list-unstyled">
          <li class="mb-2"><a href="<?= e(route('/')) ?>" class="text-light text-decoration-none">Home</a></li>
          <li class="mb-2"><a href="<?= e(route('/about')) ?>" class="text-light text-decoration-none">About</a></li>
          <li class="mb-2"><a href="<?= e(route('/services')) ?>" class="text-light text-decoration-none">Services</a></li>
          <li class="mb-2"><a href="<?= e(route('/contact')) ?>" class="text-light text-decoration-none">Contact Us</a></li>
        </ul>
      </div>

      <!-- Our Service Column -->
      <div class="col-lg-3 col-md-6">
        <h5 class="fw-bold mb-3" style="color: #ff6b6b;">Our Service</h5>
        <ul class="list-unstyled">
          <li class="mb-2"><a href="<?= e(route('/services')) ?>" class="text-light text-decoration-none">Trade License</a></li>
          <li class="mb-2"><a href="<?= e(route('/services')) ?>" class="text-light text-decoration-none">VAT</a></li>
          <li class="mb-2"><a href="<?= e(route('/services')) ?>" class="text-light text-decoration-none">IRC & ERC</a></li>
          <li class="mb-2"><a href="<?= e(route('/services')) ?>" class="text-light text-decoration-none">Check More</a></li>
        </ul>
      </div>

      <!-- Free Estimate Column -->
      <div class="col-lg-3 col-md-6">
        <h5 class="fw-bold mb-3" style="color: #ff6b6b;">Free Estimate</h5>
        <div class="mb-3">
          <p class="text-danger fw-bold mb-2">Call Us: <?= e($settings['phone'] ?? '+880 1717-862690') ?></p>
          <p class="text-muted small">
            If you need any assistance please feel free to call us at any Time
          </p>
        </div>
      </div>
    </div>

    <!-- Divider -->
    <hr class="bg-secondary opacity-25 my-4">

    <!-- Copyright Section -->
    <div class="row align-items-center">
      <div class="col-md-6">
        <p class="text-muted small mb-0">
          Copyright © <?= date('Y') ?> <?= e($settings['site_name'] ?? 'Website') ?>. All rights reserved.
        </p>
      </div>
      <div class="col-md-6 text-md-end">
        <p class="text-muted small mb-0">
          Developed by <a href="javascript:void(0)" class="text-danger text-decoration-none">CBL Tech</a>
        </p>
      </div>
    </div>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- CountUp (for number counters) -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/countup.js/2.8.0/countUp.umd.min.js"></script>

<!-- GSAP + ScrollTrigger (premium animations) -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>

<!-- App.js (theme toggle, animations, counters) -->
<script src="<?= e(asset('assets/app.js')) ?>"></script>
<script src="<?= e(asset('assets/gsap.js')) ?>"></script>

</body>
</html>
