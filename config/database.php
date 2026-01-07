<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "firmanti_workout";

// koneksi database
$conn = mysqli_connect($host, $user, $pass, $db);

// cek koneksi
if (!$conn) {
    header("Content-Type: application/json");
    echo json_encode([
        "status" => false,
        "message" => "Koneksi database gagal"
    ]);
    exit;
}

// set charset (WAJIB)
mysqli_set_charset($conn, "utf8mb4");
