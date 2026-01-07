<?php
header("Content-Type: application/json");
require_once("../config/database.php");

// ambil data dari Flutter
$user_id       = $_POST['user_id'] ?? '';
$title         = $_POST['title'] ?? '';
$category      = $_POST['category'] ?? '';
$duration      = $_POST['duration'] ?? '';
$calories      = $_POST['calories'] ?? '';
$workout_date  = $_POST['workout_date'] ?? '';
$notes         = $_POST['notes'] ?? '';

// validasi wajib
if (
    $user_id == '' ||
    $title == '' ||
    $category == '' ||
    $duration == '' ||
    $calories == '' ||
    $workout_date == ''
) {
    echo json_encode([
        "status" => false,
        "message" => "Data workout tidak lengkap"
    ]);
    exit;
}

// insert workout
$insert = mysqli_query(
    $conn,
    "INSERT INTO workouts 
    (user_id, title, category, duration, calories, workout_date, notes)
    VALUES
    ('$user_id', '$title', '$category', '$duration', '$calories', '$workout_date', '$notes')"
);

// gagal insert
if (!$insert) {
    echo json_encode([
        "status" => false,
        "message" => "Gagal menambahkan workout"
    ]);
    exit;
}

// ambil data workout yang baru ditambahkan
$workout_id = mysqli_insert_id($conn);

$q = mysqli_query(
    $conn,
    "SELECT id, user_id, title, category, duration, calories, workout_date, notes
     FROM workouts 
     WHERE id='$workout_id'"
);

$workout = mysqli_fetch_assoc($q);

// sukses
echo json_encode([
    "status" => true,
    "message" => "Workout berhasil ditambahkan",
    "data" => $workout
]);
