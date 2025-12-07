<?php
header('Content-Type: application/json; charset=utf-8');
include 'koneksi.php';

$code = isset($_GET['code']) ? trim($_GET['code']) : '';
$total = isset($_GET['total']) ? floatval($_GET['total']) : 0.0;
$metode = isset($_GET['metode']) ? trim($_GET['metode']) : ''; // optional, e.g. "Pembayaran Instan"

if ($code === '') {
    echo json_encode(['ok'=>false, 'msg'=>'Kode kosong']);
    exit();
}

$code_safe = mysqli_real_escape_string($conn, $code);
$q = "SELECT * FROM vouchers WHERE code = '$code_safe' AND active = 1 LIMIT 1";
$res = mysqli_query($conn, $q);
if (!$res || mysqli_num_rows($res) === 0) {
    echo json_encode(['ok'=>false, 'msg'=>'Kode voucher tidak ditemukan']);
    exit();
}

$row = mysqli_fetch_assoc($res);

// expire
if (!empty($row['expire_at']) && strtotime($row['expire_at']) < time()) {
    echo json_encode(['ok'=>false, 'msg'=>'Voucher sudah kadaluarsa']);
    exit();
}

// usage limit
if (!is_null($row['usage_limit']) && $row['used_count'] >= $row['usage_limit']) {
    echo json_encode(['ok'=>false, 'msg'=>'Voucher sudah tidak tersedia lagi']);
    exit();
}

// min total
if ($total < floatval($row['min_total'])) {
    echo json_encode(['ok'=>false, 'msg'=>'Transaksi minimal Rp' . number_format($row['min_total'],0,',','.')]);
    exit();
}

// RULES KHUSUS: contoh "QR50" hanya untuk QRIS (Pembayaran Instan)
if (strtoupper($row['code']) === 'QR50') {
    if (strtolower($metode) !== strtolower('Pembayaran Instan')) {
        echo json_encode(['ok'=>false, 'msg'=>'Voucher QR50 hanya dapat digunakan untuk Pembayaran Instan (QRIS).']);
        exit();
    }
}

// calculate discount
$discount = 0.0;
if ($row['type'] === 'percent') {
    $discount = ($row['value'] / 100.0) * $total;
} else {
    $discount = floatval($row['value']);
}
if ($discount > $total) $discount = $total;

echo json_encode([
    'ok'=>true,
    'code'=> $row['code'],
    'type'=> $row['type'],
    'value'=> floatval($row['value']),
    'discount' => round($discount,2),
    'min_total' => floatval($row['min_total']),
    'msg' => 'Voucher valid'
]);
