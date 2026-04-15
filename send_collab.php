<?php
session_start();
require_once "config.php";
header("Content-Type: application/json");

if (!isset($_SESSION['user_id'])) { 
    echo json_encode(['status'=>'error','message'=>'Unauthorized']); 
    exit(); 
}

$sender_id  = (int)$_SESSION['user_id'];
$project_id = intval($_POST['project_id'] ?? 0);
$email      = trim($_POST['email'] ?? "");
$message    = trim($_POST['message'] ?? "");

if ($project_id <= 0 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['status'=>'error','message'=>'Invalid input']); 
    exit();
}

$stmt = $conn->prepare("SELECT user_id FROM projects WHERE id=? LIMIT 1");
$stmt->bind_param("i", $project_id);
$stmt->execute();
$p = $stmt->get_result()->fetch_assoc();

if (!$p || (int)$p['user_id'] !== $sender_id) {
    echo json_encode(['status'=>'error','message'=>'Only owner can invite']);
    exit();
}

$stmt = $conn->prepare("SELECT id,name,email FROM users WHERE email=? LIMIT 1");
$stmt->bind_param("s", $email);
$stmt->execute();
$rec = $stmt->get_result()->fetch_assoc();

if (!$rec) {
    echo json_encode(['status'=>'error','message'=>'User not found']);
    exit();
}

$receiver_id = (int)$rec['id'];

$stmt = $conn->prepare("
    SELECT id FROM collab_requests 
    WHERE project_id=? AND receiver_id=? AND status='pending'
");
$stmt->bind_param("ii", $project_id, $receiver_id);
$stmt->execute();

if ($stmt->get_result()->fetch_assoc()) {
    echo json_encode(['status'=>'error','message'=>'Request already pending']);
    exit();
}

$stmt = $conn->prepare("
    INSERT INTO collab_requests (project_id,sender_id,receiver_id,status,created_at)
    VALUES (?, ?, ?, 'pending', NOW())
");
$stmt->bind_param("iii", $project_id, $sender_id, $receiver_id);
$stmt->execute();

$stmt = $conn->prepare("
    INSERT INTO collaborators (project_id, owner_id, email, status, created_at, user_id)
    VALUES (?, ?, ?, 'pending', NOW(), ?)
");
$stmt->bind_param("iisi", $project_id, $sender_id, $email, $receiver_id);
$stmt->execute();

@$h = $conn->prepare("
    INSERT INTO collab_history (project_id, action, sender_id, receiver_id, message)
    VALUES (?, 'request_sent', ?, ?, ?)
");
if ($h) { 
    $h->bind_param("iiis", $project_id, $sender_id, $receiver_id, $message);
    $h->execute(); 
}

echo json_encode(['status'=>'success','message'=>'Collaboration request sent']);
exit();
