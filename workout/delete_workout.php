<?php
header("Content-Type: application/json");
require_once("../config/database.php");

// cek parameter
if (!isset($_POST['id']) || $_POST['id'] == '') {
    echo json_encode([
        "status" => false,
        "message" => "ID workout tidak valid"
    ]);
    exit;
}

$id = intval($_POST['id']);

// query delete
$query = mysqli_query(
    $conn,
    "DELETE FROM workouts WHERE id = '$id'"
);

if ($query) {
    echo json_encode([
        "status" => true,
        "message" => "Workout berhasil dihapus"
    ]);
} else {
    echo json_encode([
        "status" => false,
        "message" => "Gagal menghapus workout"
    ]);
}
