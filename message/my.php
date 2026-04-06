<?php
require_once __DIR__ . '/../../src/config/config.php';
require_login();

$stmt = db()->prepare("
  SELECT m.id, m.subject, m.status, m.created_at, c.name AS category
  FROM messages m
  JOIN categories c ON c.id = m.category_id
  WHERE m.user_id = ?
  ORDER BY m.created_at DESC
");
$stmt->execute([$_SESSION['user']['id']]);
$items = $stmt->fetchAll();

require_once __DIR__ . '/../../src/includes/header.php';
?>
<div class="container py-5">
  <h1 class="fw-bold">My Messages</h1>
  <div class="text-muted mb-3">Your submitted prayer requests, testimonies, and messages.</div>

  <div class="card shadow-sm">
    <div class="table-responsive">
      <table class="table mb-0 align-middle">
        <thead class="table-light">
          <tr>
            <th>Category</th><th>Subject</th><th>Status</th><th>Date</th>
          </tr>
        </thead>
        <tbody>
          <?php if (!$items): ?>
            <tr><td colspan="4" class="text-center p-4 text-muted">No messages yet.</td></tr>
          <?php endif; ?>
          <?php foreach ($items as $m): ?>
            <tr>
              <td><?= h($m['category']) ?></td>
              <td class="fw-semibold"><?= h($m['subject']) ?></td>
              <td><span class="badge text-bg-secondary"><?= h($m['status']) ?></span></td>
              <td><?= h($m['created_at']) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/../../src/includes/footer.php'; ?>
