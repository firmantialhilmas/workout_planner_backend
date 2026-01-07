<?php
header("Content-Type: application/json");
require_once("../config/database.php");

// ================= AMBIL DATA =================
$user_id    = $_POST['user_id'] ?? '';
$name       = $_POST['name'] ?? '';
$email      = $_POST['email'] ?? '';
$bio        = $_POST['bio'] ?? '';
$birth_date = $_POST['birth_date'] ?? '';
$password   = $_POST['password'] ?? '';

// ================= VALIDASI =================
if ($user_id == '' || $name == '' || $email == '') {
    echo json_encode([
        "success" => false,
        "message" => "Data wajib tidak lengkap"
    ]);
    exit;
}

// ================= UPLOAD FOTO =================
$photoPath = null;

if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
    $folder = "../uploads/";

    if (!is_dir($folder)) {
        mkdir($folder, 0777, true);
    }

    $ext = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
    $fileName = "profile_" . time() . "." . $ext;
    $target = $folder . $fileName;

    if (move_uploaded_file($_FILES['photo']['tmp_name'], $target)) {
        $photoPath = "uploads/" . $fileName;
    }
}

// ================= QUERY UPDATE =================
$sql = "UPDATE users SET 
        name='$name',
        email='$email',
        bio='$bio',
        birth_date='$birth_date'";

if ($photoPath != null) {
    $sql .= ", photo='$photoPath'";
}

if ($password != '') {
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $sql .= ", password='$hash'";
}

$sql .= " WHERE id='$user_id'";

// ================= EKSEKUSI =================
$update = mysqli_query($conn, $sql);

if (!$update) {
    echo json_encode([
        "success" => false,
        "message" => "Gagal update profil"
    ]);
    exit;
}

// ================= RESPONSE =================
echo json_encode([
    "success" => true,
    "message" => "Profil berhasil diperbarui"
]);
