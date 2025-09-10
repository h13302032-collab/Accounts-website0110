<?php
session_start();
if (!isset($_SESSION['admin'])) {
    http_response_code(403);
    echo json_encode(["error" => "غير مصرح"]);
    exit;
}

$dir = "uploads/";
$files = array_values(array_diff(scandir($dir), array('..', '.')));
header('Content-Type: application/json');
echo json_encode($files);
?>
