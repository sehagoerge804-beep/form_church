<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json; charset=UTF-8");

$host = "localhost";
$user = "root";
$pass = "";
$db   = "church_db";

$conn = new mysqli($host, $user, $pass, $db);
$conn->set_charset("utf8mb4");

if ($conn->connect_error) {
    die(json_encode(["status" => "error", "message" => "Connection failed"]));
}

$json = file_get_contents('php://input');
$data = json_decode($json, true);

if ($data) {
    $fullName  = $conn->real_escape_string($data['fullName']);
    $phone     = $conn->real_escape_string($data['phone']);
    $confessor = $conn->real_escape_string($data['confessor']);
    $status    = $conn->real_escape_string($data['status']);
    $diseases  = $conn->real_escape_string($data['diseases']);
    $address   = $conn->real_escape_string($data['address']);
    $lat       = $conn->real_escape_string($data['lat']); // دي القيمة اللي جاية من الفورم
    $lng       = $conn->real_escape_string($data['lng']); // دي القيمة اللي جاية من الفورم
    $family    = json_encode($data['familyMembers'], JSON_UNESCAPED_UNICODE);

    // تأكد أن الأسماء هنا (latitude, longitude) تطابق الصورة بالظبط
    $sql = "INSERT INTO users (full_name, phone, confessor, status, diseases, address, latitude, longitude, family_members) 
            VALUES ('$fullName', '$phone', '$confessor', '$status', '$diseases', '$address', '$lat', '$lng', '$family')";

    if ($conn->query($sql) === TRUE) {
        echo json_encode(["status" => "success"]);
    } else {
        echo json_encode(["status" => "error", "message" => $conn->error]);
    }
}
$conn->close();
?>