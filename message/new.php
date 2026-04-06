<?php
require_once __DIR__ . '/../../src/config/config.php';
require_login();

$pdo = db();
$cats = $pdo->query("SELECT id, name FROM categories ORDER BY name")->fetchAll();

$ok = false;
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  csrf_check($_POST['csrf'] ?? null);

  $category_id = (int)($_POST['category_id'] ?? 0);
  $subject = trim($_POST['subject'] ?? '');
  $body = trim($_POST['body'] ?? '');
  $phone = trim($_POST['phone'] ?? '');

  if ($category_id <= 0) $errors[] = "Choose a category.";
  if (strlen($subject) < 3) $errors[] = "Subject is too short.";
  if (strlen($body) < 20) $errors[] = "Message should be at least 20 characters.";

  if (!$errors) {
    $stmt = $pdo->prepare("INSERT INTO messages (user_id, category_id, subject, body, phone) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$_SESSION['user']['id'], $category_id, $subject, $body, $phone ?: null]);
    $ok = true;
  }
}

require_once __DIR__ . '/../../src/includes/header.php';
?>
<div class="container py-5" style="max-width:900px;">
  <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
    <h1 class="fw-bold mb-0">Send a Message</h1>
    <a class="btn btn-outline-secondary" href="/church-webapp/public/messages/my.php">
      <i class="bi bi-inbox me-1"></i>My Messages
    </a>
  </div>

  <p class="text-muted mt-2">
    Select a category like <strong>Prayer Request</strong> or <strong>Testimony</strong>, then share your message.
  </p>

  <?php if ($ok): ?>
    <div class="alert alert-success">Message sent. Thank you — the team will review it.</div>
  <?php endif; ?>

  <?php if ($errors): ?>
    <div class="alert alert-danger">
      <ul class="mb-0"><?php foreach ($errors as $er): ?><li><?= h($er) ?></li><?php endforeach; ?></ul>
    </div>
  <?php endif; ?>

  <div class="card shadow-sm">
    <div class="card-body p-4">
      <form method="post" class="row g-3">
        <input type="hidden" name="csrf" value="<?= h(csrf_token()) ?>" />

        <div class="col-md-6">
          <label class="form-label">Your name</label>
          <input class="form-control" value="<?= h($_SESSION['user']['full_name']) ?>" disabled />
        </div>

        <div class="col-md-6">
          <label class="form-label">Email</label>
          <input class="form-control" value="<?= h($_SESSION['user']['email']) ?>" disabled />
        </div>

        <div class="col-md-6">
          <label class="form-label">Category</label>
          <select name="category_id" class="form-select" required>
            <option value="">Select…</option>
            <?php foreach ($cats as $c): ?>
              <option value="<?= (int)$c['id'] ?>"><?= h($c['name']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="col-md-6">
          <label class="form-label">Phone (optional)</label>
          <input name="phone" class="form-control" placeholder="+44..." />
        </div>

        <div class="col-12">
          <label class="form-label">Subject</label>
          <input name="subject" class="form-control" required placeholder="e.g. Prayer for my family" />
        </div>

        <div class="col-12">
          <label class="form-label">Message</label>
          <textarea name="body" class="form-control" rows="7" required
            placeholder="Write your prayer request, testimony, or message here…"></textarea>
          <div class="form-text">Please be respectful and avoid sharing private info you don’t want stored.</div>
        </div>

        <div class="col-12 d-flex gap-2">
          <button class="btn btn-primary btn-lg">
            <i class="bi bi-send me-1"></i>Submit
          </button>
          <a class="btn btn-outline-dark btn-lg" href="/church-webapp/public/index.php">Cancel</a>
        </div>
      </form>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/../../src/includes/footer.php'; ?>
