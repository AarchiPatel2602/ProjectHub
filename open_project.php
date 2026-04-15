<?php
require_once 'functions.php';
require_login();

$project_id = (int)($_GET['project_id'] ?? 0);
if (!$project_id) { header("Location: dashboard.php"); exit; }

header("Location: project_view.php?pid=" . $project_id);
exit;
