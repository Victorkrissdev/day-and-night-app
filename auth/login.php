<?php
require_once __DIR__ . '/../../src/config/config.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  csrf_check($_POST['csrf'] ?? null);

  $email = trim($_POST['email'] ?? '');
  $pass = $_POST['password'] ?? '';

  $stmt = db()->prepare("SELECT id, full_name, email, password_hash, role FROM users WHERE email = ?");
  $stmt->execute([$email]);
  $u = $stmt->fetch();

  if ($u && password_verify($pass, $u['password_hash'])) {
    unset($u['password_hash']);
    $_SESSION['user'] = $u;
    header('Location: /church-webapp/public/index.php');
    exit;
  } else {
    $error = "Invalid email or password.";
  }
}

require_once __DIR__ . '/../../src/includes/header.php';
?>
<div class="container py-5" style="max-width:720px;">
  <h1 class="fw-bold">Login</h1>

  <?php if (isset($_GET['new'])): ?>
    <div class="alert alert-success">Account created. Please log in.</div>
  <?php endif; ?>

  <?php if ($error): ?>
    <div class="alert alert-danger"><?= h($error) ?></div>
  <?php endif; ?>

  <form method="post" class="card shadow-sm p-4">
    <input type="hidden" name="csrf" value="<?= h(csrf_token()) ?>" />

    <div class="mb-3">
      <label class="form-label">Email</label>
      <input class="form-control" name="email" type="email" required />
    </div>

    <div class="mb-3">
      <label class="form-label">Password</label>
      <input class="form-control" name="password" type="password" required />
    </div>

    <button class="btn btn-dark w-100">Login</button>

    <div class="text-center mt-3">
      <a href="/church-webapp/public/auth/signup.php">No account? Sign up</a>
    </div>
  </form>
</div>
<?php require_once __DIR__ . '/../../src/includes/footer.php'; ?>
