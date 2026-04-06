<?php
require_once __DIR__ . '/../../src/config/config.php';

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  csrf_check($_POST['csrf'] ?? null);

  $name = trim($_POST['full_name'] ?? '');
  $email = trim($_POST['email'] ?? '');
  $pass = $_POST['password'] ?? '';

  if (strlen($name) < 2) $errors[] = "Full name is too short.";
  if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Enter a valid email.";
  if (strlen($pass) < 8) $errors[] = "Password must be at least 8 characters.";

  if (!$errors) {
    $pdo = db();
    $stmt = $pdo->prepare("INSERT INTO users (full_name, email, password_hash) VALUES (?, ?, ?)");
    try {
      $stmt->execute([$name, $email, password_hash($pass, PASSWORD_DEFAULT)]);
      header('Location: /church-webapp/public/auth/login.php?new=1');
      exit;
    } catch (PDOException $e) {
      if (str_contains($e->getMessage(), 'Duplicate')) $errors[] = "Email already registered.";
      else $errors[] = "Signup failed.";
    }
  }
}

require_once __DIR__ . '/../../src/includes/header.php';
?>
<div class="container py-5" style="max-width:720px;">
  <h1 class="fw-bold">Create account</h1>

  <?php if ($errors): ?>
    <div class="alert alert-danger">
      <ul class="mb-0"><?php foreach ($errors as $er): ?><li><?= h($er) ?></li><?php endforeach; ?></ul>
    </div>
  <?php endif; ?>

  <form method="post" class="card shadow-sm p-4">
    <input type="hidden" name="csrf" value="<?= h(csrf_token()) ?>" />

    <div class="mb-3">
      <label class="form-label">Full name</label>
      <input class="form-control" name="full_name" required />
    </div>

    <div class="mb-3">
      <label class="form-label">Email</label>
      <input class="form-control" name="email" type="email" required />
    </div>

    <div class="mb-3">
      <label class="form-label">Password</label>
      <input class="form-control" name="password" type="password" minlength="8" required />
      <div class="form-text">At least 8 characters.</div>
    </div>

    <button class="btn btn-primary w-100">Sign up</button>
    <div class="text-center mt-3">
      <a href="/church-webapp/public/auth/login.php">Already have an account? Login</a>
    </div>
  </form>
</div>
<?php require_once __DIR__ . '/../../src/includes/footer.php'; ?>
