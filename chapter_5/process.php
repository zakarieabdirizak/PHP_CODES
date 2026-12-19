
<?php
$name = $_POST['name'] ?? '';
if ($name != "") {
    $response = [
        "status" => "success",
        "message" => "Welcome " . $name
    ];
} else {
    $response = [
        "status" => "error",
        "message" => "Name is required"
    ];
}
header("Content-Type: application/json");
echo json_encode($response);
?>
