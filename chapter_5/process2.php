
<?php

header("Content-Type: application/json");

$name = trim($_POST['name'] ?? '');
if ($name == "") {
    http_response_code(400);
    echo json_encode([
        "status" => "error",
        "message" => "Name is required"
    ]);
    exit;
}

echo json_encode([
    "status" => "success",
    "message" => "Welcome " . htmlspecialchars($name)
]);
http_response_code(200);
?>
