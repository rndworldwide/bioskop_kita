<?php
// confirm_payment.php
include 'koneksi.php';
date_default_timezone_set('Asia/Jakarta');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit();
}

$payment_id = intval($_POST['payment_id'] ?? 0);
if ($payment_id <= 0) {
    die("ID pembayaran tidak valid.");
}

// Ambil data pembayaran
$q = mysqli_query($conn, "SELECT id, status, payment_deadline FROM pembayaran WHERE id = $payment_id LIMIT 1");
if (!$q || mysqli_num_rows($q) === 0) {
    die("Pembayaran tidak ditemukan.");
}
$row = mysqli_fetch_assoc($q);

// Jika sudah confirmed
if ($row['status'] === 'confirmed') {
    header("Location: pembayaran_sukses.php?id=" . $payment_id);
    exit();
}

// Cek deadline (jika ada)
if (!empty($row['payment_deadline']) && strtotime($row['payment_deadline']) < time()) {
    // update status expired (opsional)
    mysqli_query($conn, "UPDATE pembayaran SET status = 'failed' WHERE id = $payment_id");
    die("Waktu pembayaran telah habis. Transaksi dibatalkan.");
}

// Handle optional proof upload
$proof_filename = null;
if (!empty($_FILES['proof']) && $_FILES['proof']['error'] !== UPLOAD_ERR_NO_FILE) {
    $f = $_FILES['proof'];
    // Basic checks
    $allowed = ['image/jpeg','image/png','image/webp'];
    if ($f['error'] !== UPLOAD_ERR_OK) {
        die("Upload bukti gagal (error code {$f['error']}).");
    }
    if ($f['size'] > 3 * 1024 * 1024) { // 3MB limit
        die("File terlalu besar. Maks 3 MB.");
    }
    if (!in_array(mime_content_type($f['tmp_name']), $allowed)) {
        die("Tipe file tidak diperbolehkan. Gunakan JPG/PNG/WEBP.");
    }

    // Prepare folder
    $uploadDir = __DIR__ . '/uploads/payments/';
    if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

    // Safe filename
    $ext = pathinfo($f['name'], PATHINFO_EXTENSION);
    $safe = 'proof_' . $payment_id . '_' . time() . '.' . $ext;
    $target = $uploadDir . $safe;

    if (!move_uploaded_file($f['tmp_name'], $target)) {
        die("Gagal menyimpan bukti pembayaran.");
    }
    $proof_filename = $safe;
}

// Update DB: tandai confirmed (atau awaiting_verification jika perlu)
$now = date('Y-m-d H:i:s');
$proof_sql = $proof_filename ? ", proof_filename = '" . mysqli_real_escape_string($conn,$proof_filename) . "'" : "";
$sql = "UPDATE pembayaran SET status = 'confirmed', confirmed_at = '$now' $proof_sql WHERE id = $payment_id";
$res = mysqli_query($conn, $sql);

if ($res) {
    // optional: update voucher used_count if pembayaran pake voucher
    // $p = mysqli_fetch_assoc(mysqli_query($conn, "SELECT voucher_code FROM pembayaran WHERE id = $payment_id LIMIT 1"));
    // if (!empty($p['voucher_code'])) { mysqli_query($conn, "UPDATE vouchers SET used_count = used_count + 1 WHERE code = '".mysqli_real_escape_string($conn,$p['voucher_code'])."'"); }

    // Redirect ke halaman sukses
    header("Location: pembayaran_sukses.php?id=" . $payment_id);
    exit();
} else {
    die("Gagal mengonfirmasi pembayaran: " . mysqli_error($conn));
}
