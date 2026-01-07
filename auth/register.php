<?php
header("Content-Type: application/json");
require_once("../config/database.php");

$name       = $_POST['name'] ?? '';
$email      = $_POST['email'] ?? '';
$password   = $_POST['password'] ?? '';
$birth_date = $_POST['birth_date'] ?? '';

if ($name === '' || $email === '' || $password === '' || $birth_date === '') {
    echo json_encode([
        "success" => false,
        "message" => "Semua field wajib diisi"
    ]);
    exit;
}

// cek email
$check = mysqli_query($conn, "SELECT id FROM users WHERE email='$email'");
if (mysqli_num_rows($check) > 0) {
    echo json_encode([
        "success" => false,
        "message" => "Email sudah terdaftar"
    ]);
    exit;
}

// hash password
$hash = password_hash($password, PASSWORD_DEFAULT);

// insert user
$insert = mysqli_query(
    $conn,
    "INSERT INTO users (name, email, password, birth_date)
     VALUES ('$name', '$email', '$hash', '$birth_date')"
);

if (!$insert) {
    echo json_encode([
        "success" => false,
        "message" => "Registrasi gagal"
    ]);
    exit;
}

// ambil user
$user_id = mysqli_insert_id($conn);
$q = mysqli_query(
    $conn,
    "SELECT id, name, email, birth_date, photo, bio
     FROM users WHERE id=$user_id"
);
$user = mysqli_fetch_assoc($q);

// SUCCESS
echo json_encode([
    "success" => true,
    "message" => "Registrasi berhasil",
    "user" => $user
]);
