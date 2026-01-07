<?php
header("Content-Type: application/json");
require_once("../config/database.php");

// ambil workout_id dari Flutter (POST)
$workout_id = $_POST['workout_id'] ?? '';

// validasi
if ($workout_id == '') {
    echo json_encode([
        "status" => false,
        "message" => "Workout ID tidak valid"
    ]);
    exit;
}

// query detail workout
$q = mysqli_query(
    $conn,
    "SELECT id, user_id, title, category, duration, calories, workout_date, notes
     FROM workouts
     WHERE id='$workout_id'"
);

$workout = mysqli_fetch_assoc($q);

// cek data ditemukan
if (!$workout) {
    echo json_encode([
        "status" => false,
        "message" => "Workout tidak ditemukan"
    ]);
    exit;
}

// sukses
echo json_encode([
    "status" => true,
    "message" => "Detail workout berhasil diambil",
    "data" => $workout
]);
