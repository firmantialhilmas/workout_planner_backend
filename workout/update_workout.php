<?php
header("Content-Type: application/json");
require_once("../config/database.php");

$id       = $_POST['id'] ?? '';
$title    = $_POST['title'] ?? '';
$category = $_POST['category'] ?? '';
$duration = $_POST['duration'] ?? '';
$calories = $_POST['calories'] ?? '';
$notes    = $_POST['notes'] ?? '';

// VALIDASI
if (
    $id === '' ||
    $title === '' ||
    $category === '' ||
    $duration === '' ||
    $calories === ''
) {
    echo json_encode([
        "status" => false,
        "message" => "Data tidak lengkap"
    ]);
    exit;
}

// AMANKAN DATA
$id       = (int)$id;
$duration = (int)$duration;
$calories = (int)$calories;

$title    = mysqli_real_escape_string($conn, $title);
$category = mysqli_real_escape_string($conn, $category);
$notes    = mysqli_real_escape_string($conn, $notes);

// QUERY UPDATE
$query = "
    UPDATE workouts SET
        title = '$title',
        category = '$category',
        duration = $duration,
        calories = $calories,
        notes = '$notes'
    WHERE id = $id
";

$result = mysqli_query($conn, $query);

if ($result) {
    echo json_encode([
        "status" => true,
        "message" => "Workout berhasil diupdate"
    ]);
} else {
    echo json_encode([
        "status" => false,
        "message" => "Gagal update workout"
    ]);
}
