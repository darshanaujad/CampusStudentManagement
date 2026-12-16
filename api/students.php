<?php
header("Content-Type: application/json; charset=UTF-8");

$dataFile = __DIR__ . "/../data/students.json";

function sendResponse($statusCode, $success, $message, $data = null) {
    http_response_code($statusCode);
    $response = ["success" => $success, "message" => $message];
    if ($data !== null) {
        $response["data"] = $data;
    }
    echo json_encode($response, JSON_PRETTY_PRINT);
    exit;
}

function readStudents($file) {
    if (!file_exists($file)) {
        file_put_contents($file, "[]");
    }
    $content = file_get_contents($file);
    $students = json_decode($content, true);
    return is_array($students) ? $students : [];
}

function saveStudents($file, $students) {
    $json = json_encode(array_values($students), JSON_PRETTY_PRINT);
    if (file_put_contents($file, $json, LOCK_EX) === false) {
        sendResponse(500, false, "Unable to save student data.");
    }
}

$method = $_SERVER["REQUEST_METHOD"];
$students = readStudents($dataFile);

if ($method === "GET") {
    sendResponse(200, true, "Students retrieved successfully.", $students);
}

if ($method === "POST") {
    $input = json_decode(file_get_contents("php://input"), true);

    if (!is_array($input)) {
        sendResponse(400, false, "Invalid JSON request body.");
    }

    $name = trim($input["name"] ?? "");
    $email = trim($input["email"] ?? "");
    $course = trim($input["course"] ?? "");

    if ($name === "" || $email === "" || $course === "") {
        sendResponse(422, false, "Name, email and course are required.");
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        sendResponse(422, false, "Please provide a valid email address.");
    }

    foreach ($students as $existing) {
        if (strtolower($existing["email"]) === strtolower($email)) {
            sendResponse(409, false, "A student with this email already exists.");
        }
    }

    $nextId = 1;
    foreach ($students as $existing) {
        $nextId = max($nextId, ((int)$existing["id"]) + 1);
    }

    $newStudent = [
        "id" => $nextId,
        "name" => $name,
        "email" => $email,
        "course" => $course
    ];

    $students[] = $newStudent;
    saveStudents($dataFile, $students);
    sendResponse(201, true, "Student created successfully.", $newStudent);
}

if ($method === "DELETE") {
    $id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
    if (!$id) {
        sendResponse(400, false, "A valid student ID is required.");
    }

    $found = false;
    $updatedStudents = [];
    foreach ($students as $student) {
        if ((int)$student["id"] === $id) {
            $found = true;
        } else {
            $updatedStudents[] = $student;
        }
    }

    if (!$found) {
        sendResponse(404, false, "Student not found.");
    }

    saveStudents($dataFile, $updatedStudents);
    sendResponse(200, true, "Student deleted successfully.");
}

header("Allow: GET, POST, DELETE");
sendResponse(405, false, "Method not allowed.");
?>
