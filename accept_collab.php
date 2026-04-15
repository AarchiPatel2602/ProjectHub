<?php
session_start();
require_once "config.php";

if (!isset($_SESSION['user_id'])) { 
    header("Location: login.php");
    exit();
}

$user_id = (int)$_SESSION['user_id'];
$request_id = intval($_GET['id'] ?? 0);
if ($request_id <= 0) die("Invalid request");

$stmt = $conn->prepare("
    SELECT * FROM collab_requests WHERE id=? LIMIT 1
");
$stmt->bind_param("i", $request_id);
$stmt->execute();
$req = $stmt->get_result()->fetch_assoc();

if (!$req) die("Request not found");
if ((int)$req['receiver_id'] !== $user_id) die("Unauthorized");

$u = $conn->prepare("
    UPDATE collab_requests SET status='accepted' WHERE id=?
");
$u->bind_param("i", $request_id);
$u->execute();

$d = $conn->prepare("
    DELETE FROM collaborators WHERE project_id=? AND user_id=?
");
$d->bind_param("ii", $req['project_id'], $user_id);
$d->execute();

$q = $conn->prepare("SELECT email FROM users WHERE id=? LIMIT 1");
$q->bind_param("i", $user_id);
$q->execute();
$e = $q->get_result()->fetch_assoc();
$email = $e['email'] ?? "";

$ins = $conn->prepare("
    INSERT INTO collaborators (project_id, owner_id, email, status, created_at, user_id)
    VALUES (?, ?, ?, 'accepted', NOW(), ?)
");
$ins->bind_param("iisi", $req['project_id'], $req['sender_id'], $email, $user_id);
$ins->execute();

@$h = $conn->prepare("
    INSERT INTO collab_history (project_id, action, sender_id, receiver_id, message, created_at)
    VALUES (?, 'request_accepted', ?, ?, 'Accepted via UI', NOW())
");
if ($h) {
    $h->bind_param("iii", $req['project_id'], $req['sender_id'], $user_id);
    $h->execute();
}

echo "<script>
alert('Collaboration accepted!');
window.location='dashboard.php';
</script>";
exit();
