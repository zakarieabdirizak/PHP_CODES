
<?php

header("Content-Type: application/json; charset=UTF-8");

// =====================================
// DATABASE CONNECTION
// =====================================

$conn = new mysqli("localhost", "root", "", "school");

if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode([
        "status" => false,
        "message" => "Database connection failed!"
    ]);
    exit;
}

$conn->set_charset("utf8mb4");

// =====================================
// ACTION
// =====================================

$action = $_POST['action'] ?? 'list';

// =====================================
// LOAD STUDENTS
// =====================================

if ($action === 'list') {

    $sql = "SELECT * FROM students ORDER BY id ASC";
    $result = $conn->query($sql);
    if (!$result) {
        http_response_code(500);
        echo json_encode([
            "status" => false,
            "message" => $conn->error
        ]);
        exit;
    }

    $students = [];

    while ($row = $result->fetch_assoc()) {
        $students[] = $row;
    }
    echo json_encode([
        "status" => true,
        "message" => count($students) > 0
            ? "Students Found"
            : "No Students Found",
        "data" => $students
    ]);

}

// =====================================
// ADD STUDENTS
// =====================================

elseif ($action === 'add') {

    // GET FORM DATA

    $Fullname = trim($_POST['fullname'] ?? '');
    $Email = trim($_POST['email'] ?? '');
    $Place_of_Birth = trim($_POST['place_of_birth'] ?? '');
    $gender = trim($_POST['gender'] ?? '');
    $Faculty = trim($_POST['faculty'] ?? '');
    $Comment = trim($_POST['comment'] ?? '');

    // VALIDATION

    if (
        $Fullname === '' ||
        $Email === '' ||
        $gender === '' ||
        $Faculty === ''
    ) {

        http_response_code(400);
        echo json_encode([
            "status" => false,
            "message" => "Please fill all required fields!"
        ]);
        exit;
    }

    // EMAIL VALIDATION

    if (!filter_var($Email, FILTER_VALIDATE_EMAIL)) {
        http_response_code(400);
        echo json_encode([
            "status" => false,
            "message" => "Invalid Email Address!"
        ]);
        exit;
    }

    // GENDER VALIDATION
    if (!in_array($gender, ['Male', 'Female'], true)) {
        http_response_code(400);
        echo json_encode([
            "status" => false,
            "message" => "Invalid Gender!"
        ]);
        exit;
    }
    // DATE VALIDATION
    if ($Place_of_Birth !== '') {
        $date = DateTime::createFromFormat(
            'Y-m-d',
            $Place_of_Birth
        );
        if (
            !$date ||
            $date->format('Y-m-d') !== $Place_of_Birth
        ) {
            http_response_code(400);
            echo json_encode([
                "status" => false,
                "message" => "Invalid Date of Birth!"
            ]);
            exit;
        }
    } else {
        $Place_of_Birth = null;
    }
    // INSERT QUERY
    $sql = "INSERT INTO students
    (Fullname, Email, gender, place_of_birth, Faculty, Comment)
    VALUES (?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        http_response_code(500);
        echo json_encode([
            "status" => false,
            "message" => "SQL Error: " . $conn->error
        ]);
        exit;
    }
    // BIND PARAMETERS
    $stmt->bind_param(
        "ssssss",
        $Fullname,
        $Email,
        $gender,
        $Place_of_Birth,
        $Faculty,
        $Comment
    );
    // EXECUTE
    if ($stmt->execute()) {
        echo json_encode([
            "status" => true,
            "message" => "Student saved successfully!",
            "id" => $stmt->insert_id
        ]);
    } else {
        http_response_code(500);
        echo json_encode([
            "status" => false,
            "message" => "Insert Error: " . $stmt->error
        ]);
    }
    $stmt->close();
}

// =====================================
// INVALID ACTION
// =====================================

else {
    http_response_code(400);
    echo json_encode([
        "status" => false,
        "message" => "Invalid Action!"
    ]);
}

// =====================================
// CLOSE CONNECTION
// =====================================

$conn->close();

?>
