<?php
header("Content-Type: application/json");
require_once("../config/database.php");

// ambil data dari Flutter
$step  = $_POST['step'] ?? '';
$email = $_POST['email'] ?? '';
$birth = $_POST['birth_date'] ?? '';

// validasi dasar
if ($email == '' || $birth == '') {
    echo json_encode([
        "success" => false,
        "message" => "Email dan tanggal lahir wajib diisi"
    ]);
    exit;
}

/* =========================================================
   STEP 1 — VERIFIKASI EMAIL + TANGGAL LAHIR
   ========================================================= */
if ($step === 'verify') {

    $query = mysqli_query(
        $conn,
        "SELECT id FROM users 
         WHERE email='$email' AND birth_date='$birth'"
    );

    if (mysqli_num_rows($query) > 0) {
        echo json_encode([
            "success" => true,
            "message" => "Verifikasi berhasil"
        ]);
    } else {
        echo json_encode([
            "success" => false,
            "message" => "Email atau tanggal lahir tidak cocok"
        ]);
    }
    exit;
}

/* =========================================================
   STEP 2 — RESET PASSWORD
   ========================================================= */
if ($step === 'reset') {

    $newPassword = $_POST['new_password'] ?? '';

    if ($newPassword == '') {
        echo json_encode([
            "success" => false,
            "message" => "Password baru wajib diisi"
        ]);
        exit;
    }

    // hash password baru
    $hash = password_hash($newPassword, PASSWORD_DEFAULT);

    $update = mysqli_query(
        $conn,
        "UPDATE users 
         SET password='$hash' 
         WHERE email='$email' AND birth_date='$birth'"
    );

    if ($update && mysqli_affected_rows($conn) > 0) {
        echo json_encode([
            "success" => true,
            "message" => "Password berhasil diperbarui"
        ]);
    } else {
        echo json_encode([
            "success" => false,
            "message" => "Gagal memperbarui password"
        ]);
    }
    exit;
}

/* =========================================================
   STEP TIDAK VALID
   ========================================================= */
echo json_encode([
    "success" => false,
    "message" => "Step tidak valid"
]);
