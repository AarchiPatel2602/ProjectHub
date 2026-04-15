<?php
session_start();
require_once "config.php";

if (!isset($_SESSION['user_id'])) { 
    header("Location: login.php"); 
    exit(); 
}

$project_id = intval($_GET['project_id'] ?? 0);
$user_id = (int)$_SESSION['user_id'];

// Access check: user must be owner OR accepted collaborator
$chk = $conn->prepare("
    SELECT 1 
    FROM projects p 
    LEFT JOIN collaborators c 
        ON c.project_id = p.id 
        AND c.user_id = ? 
        AND c.status = 'accepted'
    WHERE p.id = ?
    AND (p.user_id = ? OR c.user_id IS NOT NULL)
");
$chk->bind_param("iii", $user_id, $project_id, $user_id);
$chk->execute();
if (!$chk->get_result()->fetch_assoc()) {
    die("Access denied.");
}

// Fetch history
$stmt = $conn->prepare("
    SELECT 
        ch.*, 
        COALESCE(s.name, 'System') AS sender_name,
        COALESCE(r.name, 'N/A') AS receiver_name
    FROM collab_history ch
    LEFT JOIN users s ON s.id = ch.sender_id
    LEFT JOIN users r ON r.id = ch.receiver_id
    WHERE ch.project_id = ?
    ORDER BY ch.created_at DESC
");
$stmt->bind_param("i", $project_id);
$stmt->execute();
$hist = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<link rel="stylesheet" href="assets/style.css">
<title>Collaboration History</title>
</head>

<body>
<div class="container">

<h2>Collaboration History</h2>

<a href="project.php?id=<?= $project_id ?>" class="btn ghost">Back to Project</a>

<div class="form-card">
<?php if (empty($hist)): ?>
    <div class="small">No history yet.</div>

<?php else: foreach ($hist as $h): ?>

    <div class="card" style="margin-top:10px;">

        <!-- Human readable action -->
        <div><b>
            <?php
                if ($h['action'] == 'request_sent') echo "Invitation Sent";
                elseif ($h['action'] == 'request_accepted') echo "Invitation Accepted";
                elseif ($h['action'] == 'request_rejected') echo "Invitation Rejected";
                else echo htmlspecialchars($h['action']);
            ?>
        </b></div>

        <div class="small"><?= htmlspecialchars($h['created_at']) ?></div>

        <!-- Sender → Receiver -->
        <div class="small">
            <?= htmlspecialchars($h['sender_name']) ?>
            →
            <?= htmlspecialchars($h['receiver_name']) ?>
        </div>

        <?php if (!empty($h['message'])): ?>
            <div style="margin-top:6px;">
                <?= nl2br(htmlspecialchars($h['message'])) ?>
            </div>
        <?php endif; ?>

    </div>

<?php endforeach; endif; ?>
</div>

</div>
</body>
</html>
