<?php
header("Content-Type: application/json");
require_once("../config/database.php");

// ambil user_id dari Flutter (POST)
$user_id = $_POST['user_id'] ?? '';

// validasi
if ($user_id == '') {
    echo json_encode([
        "success" => false,
        "message" => "User ID tidak valid"
    ]);
    exit;
}

// query user (🔥 WAJIB ADA birth_date)
$q = mysqli_query(
    $conn,
    "SELECT 
        id, 
        name, 
        email, 
        birth_date, 
        photo, 
        bio 
     FROM users 
     WHERE id='$user_id'"
);

$user = mysqli_fetch_assoc($q);

// cek user ditemukan
if (!$user) {
    echo json_encode([
        "success" => false,
        "message" => "User tidak ditemukan"
    ]);
    exit;
}

// sukses
echo json_encode([
    "success" => true,
    "user" => $user
]);
