<?php
header("Content-Type: application/json");
require_once("../config/database.php");

// =========================
// AMBIL INPUT SECARA AMAN
// =========================
$user_id  = $_POST['user_id'] ?? '';
$category = $_POST['category'] ?? '';
$search   = $_POST['search'] ?? '';
$page     = isset($_POST['page']) ? (int)$_POST['page'] : 1;
$limit    = 20; // jumlah data per halaman
$offset   = ($page - 1) * $limit;

// =========================
// VALIDASI WAJIB
// =========================
if ($user_id === '' || !is_numeric($user_id)) {
    echo json_encode([
        "status" => false,
        "message" => "User ID tidak valid",
        "data" => []
    ]);
    exit;
}

// =========================
// BASE QUERY
// =========================
$sql = "
    SELECT 
        id,
        user_id,
        title,
        category,
        duration,
        calories,
        workout_date,
        notes
    FROM workouts
    WHERE user_id = ?
";

// =========================
// PARAM & TYPE BIND
// =========================
$params = [$user_id];
$types  = "i"; // i = integer

// =========================
// FILTER CATEGORY (OPSIONAL)
// =========================
if ($category !== '') {
    $sql .= " AND category = ?";
    $params[] = $category;
    $types .= "s"; // s = string
}

// =========================
// SEARCH KEYWORD (OPSIONAL)
// =========================
if ($search !== '') {
    $sql .= " AND (title LIKE ? OR notes LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $types .= "ss";
}

// =========================
// ORDER & PAGINATION
// =========================
$sql .= " ORDER BY workout_date DESC LIMIT ? OFFSET ?";
$params[] = $limit;
$params[] = $offset;
$types .= "ii";

// =========================
// PREPARED STATEMENT
// =========================
$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    echo json_encode([
        "status" => false,
        "message" => "Query error: " . mysqli_error($conn),
        "data" => []
    ]);
    exit;
}

// BIND PARAMETER DINAMIS
mysqli_stmt_bind_param($stmt, $types, ...$params);

// EKSEKUSI
mysqli_stmt_execute($stmt);

// AMBIL HASIL
$result = mysqli_stmt_get_result($stmt);

$data = [];
while ($row = mysqli_fetch_assoc($result)) {
    $data[] = $row;
}

// =========================
// KIRIM RESPON JSON
// =========================
echo json_encode([
    "status" => true,
    "message" => "Data workout berhasil diambil",
    "page" => $page,
    "count" => count($data),
    "data" => $data
]);
