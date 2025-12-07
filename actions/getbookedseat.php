<?php
require_once __DIR__ . '/../config/koneksi.php';
header('Content-Type: application/json');

if (!$conn) {
    echo json_encode(['ok' => false, 'film' => null, 'taken' => [], 'msg' => 'No DB']);
    exit;
}

$film = isset($_GET['film']) ? trim($_GET['film']) : '';
if ($film === '') {
    echo json_encode(['ok' => false, 'film' => $film, 'taken' => [], 'msg' => 'No film']);
    exit;
}

// >>> penting: pakai nama tabel & kolom persis seperti di phpMyAdmin
$sql  = "SELECT kursi FROM riwayatbooking WHERE film = ?";
$stmt = mysqli_prepare($conn, $sql);
if (!$stmt) {
    echo json_encode(['ok' => false, 'film' => $film, 'taken' => [], 'msg' => 'Prepare fail']);
    exit;
}

mysqli_stmt_bind_param($stmt, 's', $film);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$takenSeats = [];
while ($row = mysqli_fetch_assoc($result)) {
    $kursiString = trim($row['kursi']);
    if ($kursiString === '') continue;

    // contoh: "A1, B2, C3"
    $kursiArray = preg_split('/,/', $kursiString);
    foreach ($kursiArray as $k) {
        $k = strtoupper(trim($k));
        if ($k !== '' && !in_array($k, $takenSeats)) {
            $takenSeats[] = $k;
        }
    }
}
mysqli_stmt_close($stmt);

echo json_encode([
    'ok'    => true,
    'film'  => $film,
    'taken' => $takenSeats
]);
