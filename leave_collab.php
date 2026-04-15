<?php
session_start();
require_once "config.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = (int)$_SESSION['user_id'];
$project_id = intval($_GET['project_id'] ?? 0);

if ($project_id <= 0) {
    die("Invalid Project");
}

/* --- Verify user is actually a collaborator --- */
$stmt = $conn->prepare("
    SELECT * FROM collaborators 
    WHERE project_id=? AND user_id=? AND status='accepted'
    LIMIT 1
");
$stmt->bind_param("ii", $project_id, $user_id);
$stmt->execute();
$collab = $stmt->get_result()->fetch_assoc();

if (!$collab) {
    echo "<script>alert('You are not a collaborator of this project'); window.location='dashboard.php';</script>";
    exit();
}

/* --- Cannot leave if you are the owner --- */
$q = $conn->prepare("SELECT user_id FROM projects WHERE id=? LIMIT 1");
$q->bind_param("i", $project_id);
$q->execute();
$proj = $q->get_result()->fetch_assoc();

if ($proj && (int)$proj['user_id'] === $user_id) {
    echo "<script>alert('Owner cannot leave their own project'); window.location='project.php?id=$project_id';</script>";
    exit();
}

/* --- Delete collaboration record --- */
$del = $conn->prepare("
    DELETE FROM collaborators WHERE project_id=? AND user_id=?
");
$del->bind_param("ii", $project_id, $user_id);
$del->execute();

/* --- Add to history --- */
$h = $conn->prepare("
    INSERT INTO collab_history (project_id, action, sender_id, message, created_at)
    VALUES (?, 'collab_left', ?, 'Collaborator left the project', NOW())
");
$h->bind_param("ii", $project_id, $user_id);
$h->execute();

echo "<script>
alert('You have left this collaboration');
window.location='dashboard.php';
</script>";
exit();
