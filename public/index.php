<?php require_once __DIR__ . '/../src/includes/header.php'; ?>

<section class="hero py-5">
  <div class="container">
    <div class="row align-items-center g-4">
      <div class="col-lg-7">
        <h1 class="display-5 fw-bold">A global place for Prayer & Testimonies</h1>
        <p class="lead text-muted">
          Share what God has done, send a prayer request, or ask for support—securely and respectfully.
        </p>

        <div class="d-flex gap-2 flex-wrap">
          <a class="btn btn-primary btn-lg" href="/church-webapp/public/messages/new.php">
            <i class="bi bi-envelope-paper me-1"></i>Send a Message
          </a>
          <?php if (!is_logged_in()): ?>
            <a class="btn btn-outline-dark btn-lg" href="/church-webapp/public/auth/signup.php">
              <i class="bi bi-person-plus me-1"></i>Create Account
            </a>
          <?php endif; ?>
        </div>
      </div>
      <div class="col-lg-5">
        <div class="card shadow-sm card-hover">
          <div class="card-body">
            <h5 class="card-title">Quick options</h5>
            <ul class="list-unstyled mb-0">
              <li class="py-2 border-bottom"><i class="bi bi-heart-pulse me-2"></i>Prayer Requests</li>
              <li class="py-2 border-bottom"><i class="bi bi-megaphone me-2"></i>Testimonies</li>
              <li class="py-2 border-bottom"><i class="bi bi-people me-2"></i>Volunteer & Support</li>
              <li class="py-2"><i class="bi bi-chat-dots me-2"></i>Counseling</li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="py-5">
  <div class="container">
    <div class="row g-3">
      <div class="col-md-4">
        <div class="card shadow-sm h-100 card-hover">
          <div class="card-body">
            <h5><i class="bi bi-shield-check me-1"></i>Secure</h5>
            <p class="text-muted mb-0">Your account uses secure password hashing and protected forms.</p>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card shadow-sm h-100 card-hover">
          <div class="card-body">
            <h5><i class="bi bi-phone me-1"></i>Responsive</h5>
            <p class="text-muted mb-0">Works smoothly on mobile, tablet, and desktop.</p>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card shadow-sm h-100 card-hover">
          <div class="card-body">
            <h5><i class="bi bi-gear me-1"></i>Admin tools</h5>
            <p class="text-muted mb-0">Moderate and manage messages responsibly.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/../src/includes/footer.php'; ?>
