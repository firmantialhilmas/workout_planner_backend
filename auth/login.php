<?php
header("Content-Type: application/json");
require_once("../config/database.php");

// ambil data dari Flutter
$email    = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

// validasi input
if ($email === '' || $password === '') {
    echo json_encode([
        "success" => false,
        "message" => "Email dan password wajib diisi"
    ]);
    exit;
}

// query user
$q = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");

if (!$q) {
    echo json_encode([
        "success" => false,
        "message" => "Query error"
    ]);
    exit;
}

$user = mysqli_fetch_assoc($q);

// cek user & password
if (!$user || !password_verify($password, $user['password'])) {
    echo json_encode([
        "success" => false,
        "message" => "Email atau password salah"
    ]);
    exit;
}

// LOGIN BERHASIL (INI YANG DITUNGGU FLUTTER)
echo json_encode([
    "success" => true,
    "message" => "Login berhasil",
    "user" => [
        "id"          => $user['id'],
        "name"        => $user['name'],
        "email"       => $user['email'],
        "birth_date"  => $user['birth_date'],
        "photo"       => $user['photo'],
        "bio"         => $user['bio']
    ]
]);
