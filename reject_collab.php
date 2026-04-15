<?php
session_start();
require_once "config.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = (int)$_SESSION['user_id'];
$request_id = intval($_GET['id'] ?? 0);
if ($request_id <= 0) die("Invalid request ID");

$stmt = $conn->prepare("SELECT * FROM collab_requests WHERE id=? LIMIT 1");
$stmt->bind_param("i", $request_id);
$stmt->execute();
$req = $stmt->get_result()->fetch_assoc();

if (!$req) die("Request not found");
if ((int)$req['receiver_id'] !== $user_id) die("Unauthorized");

$u = $conn->prepare("
    UPDATE collab_requests SET status='rejected' WHERE id=?
");
$u->bind_param("i", $request_id);
$u->execute();

$d = $conn->prepare("
    DELETE FROM collaborators WHERE project_id=? AND user_id=?
");
$d->bind_param("ii", $req['project_id'], $user_id);
$d->execute();

@$h = $conn->prepare("
    INSERT INTO collab_history (project_id, action, sender_id, receiver_id, message, created_at)
    VALUES (?, 'request_rejected', ?, ?, 'Rejected via UI', NOW())
");
if ($h) {
    $h->bind_param("iii", $req['project_id'], $req['sender_id'], $user_id);
    $h->execute();
}

echo "<script>
alert('Request rejected — project removed.');
window.location='dashboard.php';
</script>";
exit();
