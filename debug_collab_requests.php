<?php
session_start();
require "config.php";

if (!isset($_SESSION['user_id'])) {
    die("Please login first.");
}

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT * FROM collab_requests WHERE receiver_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$res = $stmt->get_result();

echo "<h2>Pending Collaboration Requests</h2>";
if ($res->num_rows === 0) {
    echo "No pending requests.";
} else {
    while ($row = $res->fetch_assoc()) {
        echo "<div style='border:1px solid #ccc;padding:10px;margin:10px;'>";
        echo "Request ID: " . htmlspecialchars($row['id']) . "<br>";
        echo "Project ID: " . htmlspecialchars($row['project_id']) . "<br>";
        echo "Sender ID: " . htmlspecialchars($row['sender_id']) . "<br>";
        echo "Status: " . htmlspecialchars($row['status']) . "<br>";
        echo "<a href='accept_collab.php?id=" . $row['id'] . "'>Accept</a> | ";
        echo "<a href='reject_collab.php?id=" . $row['id'] . "'>Reject</a>";
        echo "</div>";
    }
}
