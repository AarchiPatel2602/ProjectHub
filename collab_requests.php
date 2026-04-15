<?php
session_start();
require_once "config.php";
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }
$user_id = (int)$_SESSION['user_id'];

// fetch pending incoming requests
$sql = "SELECT cr.*, p.name AS project_name, p.folder_name, u.name AS sender_name, u.email AS sender_email
        FROM collab_requests cr
        JOIN projects p ON p.id = cr.project_id
        JOIN users u ON u.id = cr.sender_id
        WHERE cr.receiver_id = ? AND cr.status = 'pending'
        ORDER BY cr.created_at DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i",$user_id);
$stmt->execute();
$requests = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Collaboration Requests</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
  <div class="container">
    <div style="display:flex;justify-content:space-between;align-items:center">
      <h3>Incoming Collaboration Requests</h3>
      <a class="btn ghost" href="dashboard.php">Back</a>
    </div>

    <?php if (empty($requests)): ?>
      <div class="form-card">No pending requests.</div>
    <?php else: foreach ($requests as $r): ?>
      <div class="card" style="margin-top:12px">
        <div style="display:flex;justify-content:space-between;align-items:center">
          <div>
            <div style="font-weight:700"><?php echo htmlspecialchars($r['sender_name']); ?> (<?php echo htmlspecialchars($r['sender_email']); ?>)</div>
            <div class="small">invited you to collaborate on</div>
            <div style="margin-top:6px;font-weight:700"><?php echo htmlspecialchars($r['project_name'] ?: $r['folder_name']); ?></div>
          </div>
          <div style="display:flex;gap:8px">
            <a class="btn primary" href="accept_collab.php?id=<?php echo (int)$r['id']; ?>">Accept</a>
            <a class="btn warn" href="reject_collab.php?id=<?php echo (int)$r['id']; ?>">Reject</a>
          </div>
        </div>

        <div style="margin-top:10px;color:var(--muted)" class="small"><?php echo nl2br(htmlspecialchars($r['message'] ?? '')); ?></div>
        <div style="margin-top:8px;color:var(--muted);font-size:13px">Sent: <?php echo htmlspecialchars($r['created_at']); ?></div>
      </div>
    <?php endforeach; endif; ?>

  </div>
</body>
</html>
