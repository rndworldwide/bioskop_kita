<?php
// proses_pembayaran.php (perbaikan)
// Tujuan: menerima POST dari form booking, menyimpan pembayaran ke DB,
// menulis ringkasan ke file .txt, dan menampilkan instruksi pembayaran.

// ---------------------- Cari koneksi.php secara robust ----------------------
function find_koneksi_path() {
    // cek beberapa kemungkinan lokasi relatif terhadap file ini
    $candidates = [
        __DIR__ . '/../../config/koneksi.php', // jika file ada di views/main/actions/..
        __DIR__ . '/../config/koneksi.php',    // jika file ada di actions/
        __DIR__ . '/config/koneksi.php',       // jika file ada di root skrip
        __DIR__ . '/../../../config/koneksi.php', // defensive
    ];
    foreach ($candidates as $p) {
        if (file_exists($p)) return $p;
    }
    return null;
}

$koneksi_path = find_koneksi_path();
if (!$koneksi_path) {
    // tidak bisa lanjut tanpa koneksi DB
    http_response_code(500);
    echo "Koneksi DB tidak ditemukan. Periksa lokasi config/koneksi.php";
    exit;
}

require_once $koneksi_path;

// pastikan $conn ada
if (!isset($conn) || !$conn) {
    http_response_code(500);
    echo "Koneksi database tidak tersedia.";
    exit;
}

// ---------------------- variabel awal ----------------------
$payment_saved = false;
$insert_id = 0;
$payment_info = [];
$confirmed = false;
$confirmed_id = 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // jika user menekan tombol konfirmasi pembayaran (setelah mendapat instruksi)
    if (isset($_POST['action']) && $_POST['action'] === 'confirm' && isset($_POST['payment_id'])) {
        $payment_id = intval($_POST['payment_id']);
        $confirmed = true;
        $confirmed_id = $payment_id;

        // Di sini kamu bisa menambahkan logic untuk menandai payment sebagai "confirmed" di DB
        // Contoh:
        // $upd = mysqli_query($conn, "UPDATE pembayaran SET status='confirmed', confirmed_at=NOW() WHERE id={$payment_id}");

    } else {
        // Simpan transaksi baru

        // Gunakan mysqli_real_escape_string untuk keamanan
        $nama   = mysqli_real_escape_string($conn, $_POST['nama'] ?? '');
        $film   = mysqli_real_escape_string($conn, $_POST['film'] ?? '');
        $jumlah = intval($_POST['jumlah'] ?? 0);
        $kursi  = mysqli_real_escape_string($conn, $_POST['kursi'] ?? '');
        $total  = floatval($_POST['total'] ?? 0);
        $metode = mysqli_real_escape_string($conn, $_POST['metode'] ?? '');

        $nomor_kartu_raw = $_POST['nomor_kartu'] ?? '';
        $nomor_kartu = preg_replace('/\D/', '', $nomor_kartu_raw);
        $exp_date = mysqli_real_escape_string($conn, $_POST['exp_date'] ?? '');
        $cvv = mysqli_real_escape_string($conn, $_POST['cvv'] ?? '');
        $bank = mysqli_real_escape_string($conn, $_POST['bank'] ?? '');
        $instan = mysqli_real_escape_string($conn, $_POST['instan'] ?? '');
        $ewallet = mysqli_real_escape_string($conn, $_POST['ewallet'] ?? '');
        $ewallet_phone = preg_replace('/\D/', '', $_POST['ewallet_phone'] ?? '');

        // ===== Voucher handling (server-side validation) =====
        $voucher_code = isset($_POST['voucher_code']) ? trim($_POST['voucher_code']) : null;
        $voucher_discount_client = isset($_POST['voucher_discount']) ? floatval($_POST['voucher_discount']) : 0.0;
        $discount_to_apply = 0.0;

        if (!empty($voucher_code)) {
            $vc = mysqli_real_escape_string($conn, $voucher_code);
            $vq = mysqli_query($conn, "SELECT * FROM vouchers WHERE code = '$vc' AND active = 1 LIMIT 1");
            if ($vq && mysqli_num_rows($vq) > 0) {
                $vrow = mysqli_fetch_assoc($vq);
                $valid = true;
                if (!empty($vrow['expire_at']) && strtotime($vrow['expire_at']) < time()) $valid = false;
                if (!is_null($vrow['usage_limit']) && $vrow['used_count'] >= $vrow['usage_limit']) $valid = false;
                if ($total < floatval($vrow['min_total'])) $valid = false;
                if (strtoupper($vrow['code']) === 'QR50' && $metode !== 'Pembayaran Instan') $valid = false;

                if ($valid) {
                    if ($vrow['type'] === 'percent') {
                        $discount_to_apply = ($vrow['value'] / 100.0) * $total;
                    } else {
                        $discount_to_apply = floatval($vrow['value']);
                    }
                    if ($discount_to_apply > $total) $discount_to_apply = $total;
                } else {
                    $voucher_code = null;
                    $discount_to_apply = 0.0;
                }
            } else {
                $voucher_code = null;
                $discount_to_apply = 0.0;
            }
        }
        $final_total = $total - $discount_to_apply;
        if ($final_total < 0) $final_total = 0.0;
        // =====================================================

        // deadline pembayaran: 8 jam dari sekarang
        $deadline_ts = time() + (8 * 3600);
        $deadline = date('Y-m-d H:i:s', $deadline_ts);

        // Simpan ke DB (menggunakan prepared statement agar aman)
        $stmt = mysqli_prepare($conn, "INSERT INTO pembayaran (nama, film, jumlah, kursi, total, metode, nomor_kartu, exp_date, cvv, bank, instan, ewallet, ewallet_phone, tanggal, payment_deadline) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), ?)");
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "ssisdsssssssss", $nama, $film, $jumlah, $kursi, $total, $metode, $nomor_kartu, $exp_date, $cvv, $bank, $instan, $ewallet, $ewallet_phone, $deadline);
            $exec = mysqli_stmt_execute($stmt);
            if ($exec) {
                $insert_id = mysqli_insert_id($conn);
                $payment_saved = true;
            } else {
                $payment_saved = false;
            }
            if ($payment_saved && $insert_id) {
                $nomor_pesanan = "BK" . str_pad($insert_id, 6, "0", STR_PAD_LEFT);
                
                $stmt_riw = mysqli_prepare($conn, 
                    "INSERT INTO riwayatbooking (nama, film, jumlah, kursi, nomor_pesanan, tanggal) 
                    VALUES (?, ?, ?, ?, ?, NOW())"
                );
                
                if ($stmt_riw) {
                    mysqli_stmt_bind_param($stmt_riw, "ssiss", $nama, $film, $jumlah, $kursi, $nomor_pesanan);
                    mysqli_stmt_execute($stmt_riw);
                    mysqli_stmt_close($stmt_riw);
                }
            }
            mysqli_stmt_close($stmt);
        } else {
            // fallback: gunakan query langsung (jika tidak memungkinkan prepared)
            $sql = "INSERT INTO pembayaran (nama, film, jumlah, kursi, total, metode, nomor_kartu, exp_date, cvv, bank, instan, ewallet, ewallet_phone, tanggal, payment_deadline) VALUES ('$nama', '$film', '$jumlah', '$kursi', '$total', '$metode', '$nomor_kartu', '$exp_date', '$cvv', '$bank', '$instan', '$ewallet', '$ewallet_phone', NOW(), '$deadline')";
            $res = mysqli_query($conn, $sql);
            $insert_id = mysqli_insert_id($conn);
            $payment_saved = $res ? true : false;
        }

        // generate instruksi tambahan
        $va_number = '';
        if ($metode === 'Bank Virtual Account') {
            for ($i = 0; $i < 20; $i++) $va_number .= mt_rand(0, 9);
        }
        $qris_img = '';
        if ($metode === 'Pembayaran Instan') {
            $qris_data = "BioskopKita|$insert_id|$nama|$film|$total";
            $qris_img = 'https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=' . urlencode($qris_data);
        }

        $payment_info = [
            'id' => $insert_id,
            'nama' => $nama,
            'film' => $film,
            'jumlah' => $jumlah,
            'kursi' => $kursi,
            'total' => $total,
            'final_total' => $final_total,
            'metode' => $metode,
            'va_number' => $va_number,
            'qris_img' => $qris_img,
            'ewallet' => $ewallet,
            'ewallet_phone' => $ewallet_phone,
            'deadline' => $deadline,
            'deadline_ts' => $deadline_ts
        ];

        // ------------------ Simpan ringkasan pembayaran ke file .txt ------------------
        if ($payment_saved) {
            // tentukan folder data relatif ke project root (cari beberapa kemungkinan)
            $candidates = [
                __DIR__ . '/data',
                __DIR__ . '/../data',
                __DIR__ . '/../../data',
            ];
            $data_dir = null;
            foreach ($candidates as $c) {
                if (is_dir($c) && is_writable($c)) { $data_dir = $c; break; }
            }
            if ($data_dir === null) {
                // coba buat folder paling "melekat" ke file ini
                $try = __DIR__ . '/data';
                if (!is_dir($try)) @mkdir($try, 0755, true);
                if (is_dir($try) && is_writable($try)) $data_dir = $try;
            }

            if ($data_dir) {
                $txt_file = $data_dir . '/pembayaran.txt';
                $err_log = $data_dir . '/pembayaran_error.log';
                $voucher_used = isset($voucher_code) && $voucher_code ? $voucher_code : '-';
                $discount_applied = isset($discount_to_apply) ? floatval($discount_to_apply) : 0.0;

                $line = sprintf(
                    "ID: %s | Nama: %s | Film: %s | Jumlah: %d | Kursi: %s | Metode: %s | Total (sebelum): %s | Diskon: %s | Total (final): %s | Voucher: %s | Tanggal: %s\n",
                    $payment_info['id'],
                    str_replace(["\r", "\n", "|"], ['', '', '-'], $payment_info['nama']),
                    str_replace(["\r", "\n", "|"], ['', '', '-'], $payment_info['film']),
                    intval($payment_info['jumlah']),
                    str_replace(["\r", "\n", "|"], ['', '', '-'], $payment_info['kursi']),
                    str_replace(["\r", "\n", "|"], ['', '', '-'], $payment_info['metode']),
                    number_format($payment_info['total'], 0, ',', '.'),
                    number_format($discount_applied, 0, ',', '.'),
                    number_format($payment_info['final_total'], 0, ',', '.'),
                    $voucher_used,
                    date('Y-m-d H:i:s')
                );

                // try write
                $written = @file_put_contents($txt_file, $line, FILE_APPEND | LOCK_EX);
                if ($written === false) {
                    // fallback write with fopen+flock
                    $fh = @fopen($txt_file, 'a');
                    if ($fh) {
                        if (flock($fh, LOCK_EX)) {
                            fwrite($fh, $line);
                            flock($fh, LOCK_UN);
                        }
                        fclose($fh);
                    } else {
                        // log fallback
                        error_log("[".date('Y-m-d H:i:s')."] Gagal menulis $txt_file\n", 3, $err_log);
                    }
                }
            } else {
                // tidak ada folder data writable
                error_log("[".date('Y-m-d H:i:s')."] Folder data tidak tersedia atau tidak writable\n");
            }

            // ----- tambahan: simpan ke uploads/riwayatbooking.txt juga -----
            $uploads_dir_candidates = [
                __DIR__ . '/data/uploads',
                __DIR__ . '/../data/uploads',
                __DIR__ . '/../../data/uploads'
            ];
            $uploads_dir = null;
            foreach ($uploads_dir_candidates as $c) { if (is_dir($c) && is_writable($c)) { $uploads_dir = $c; break; } }
            if (!$uploads_dir) {
                $tryu = __DIR__ . '/data/uploads';
                if (!is_dir($tryu)) @mkdir($tryu, 0755, true);
                if (is_dir($tryu) && is_writable($tryu)) $uploads_dir = $tryu;
            }

            if ($uploads_dir) {
                $riw_file = $uploads_dir . '/riwayatbooking.txt';
                $entry  = "Tanggal: " . date('d-m-Y H:i:s') . "\n";
                $entry .= "Nama: " . str_replace(["\r","\n","|"],['','','-'], $nama) . "\n";
                $entry .= "Film: " . str_replace(["\r","\n","|"],['','','-'], $film) . "\n";
                $entry .= "Jumlah Tiket: " . intval($jumlah) . "\n";
                $entry .= "Kursi: " . str_replace(["\r","\n","|"],['','','-'], $kursi) . "\n";
                $entry .= "Nomor Pesanan: " . ($insert_id ? $insert_id : '-') . "\n";
                $entry .= "==============================\n\n";
                @file_put_contents($riw_file, $entry, FILE_APPEND | LOCK_EX);
            }
        }

    } // end else (new payment)
} else {
    // jika bukan POST -> redirect ke halaman booking (safe relative)
    header("Location: ../../views/booking/booking.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Pembayaran - Bioskop Kita</title>
  <link rel="stylesheet" href="/bioskop_kita/assets/css/style.css">
  <style>
    .pay-instruction { max-width:700px; margin: 20px auto; background:#fff9f9; padding:20px; border-radius:10px; border:1px solid #f4cccc; }
    .va-box { font-family: monospace; font-size: 1.1rem; background:#fff; padding:12px; border-radius:8px; border:1px solid #eee; display:inline-block; }
    .countdown { font-weight:bold; color:#d32f2f; margin-top:6px; font-size:1.05rem; }
    .btn[disabled] { background:#ccc; cursor:not-allowed; }
  </style>
</head>
<body>
<?php
// include navbar/footer secara robust: coba beberapa path relatif
function safe_include($rel_paths = []) {
    foreach ($rel_paths as $p) {
        if (file_exists($p)) {
            include $p;
            return true;
        }
    }
    return false;
}
$nav_paths = [
    __DIR__ . '/../../includes/navbar.php',
    __DIR__ . '/../includes/navbar.php',
    __DIR__ . '/includes/navbar.php'
];
safe_include($nav_paths);
?>

<section class="payment-section">
  <div class="payment-container">
    <?php if ($confirmed): ?>
      <h2>✅ Pembayaran Dikonfirmasi</h2>
      <p>Terima kasih! Pembayaran Anda dengan ID <strong>#<?= htmlspecialchars($confirmed_id) ?></strong> telah dikonfirmasi.</p>
      <a href="/bioskop_kita/views/main/index.php" class="btn">Kembali ke Beranda</a>

    <?php elseif (!$payment_saved): ?>
      <h3>⚠️ Terjadi kesalahan menyimpan data pembayaran.</h3>
      <p><?= htmlspecialchars(mysqli_error($conn)) ?></p>
      <a href="/bioskop_kita/views/booking/booking.php" class="btn">Kembali</a>

    <?php else: ?>
      <h2>Instruksi Pembayaran</h2>

      <table class="payment-details-table">
        <tr><th>Nama</th><td><?= htmlspecialchars($payment_info['nama']) ?></td></tr>
        <tr><th>Film</th><td><?= htmlspecialchars($payment_info['film']) ?></td></tr>
        <tr><th>Jumlah</th><td><?= intval($payment_info['jumlah']) ?></td></tr>
        <tr><th>Kursi</th><td><?= htmlspecialchars($payment_info['kursi']) ?></td></tr>
        <tr><th>Metode</th><td><?= htmlspecialchars($payment_info['metode']) ?></td></tr>
        <tr class="total-row"><th>Total</th><td>Rp<?= number_format($payment_info['total'],0,',','.') ?></td></tr>
        <tr><th>Batas Waktu Pembayaran</th><td><?= date('d M Y H:i', $payment_info['deadline_ts']) ?> WIB</td></tr>
      </table>

      <div class="pay-instruction">
        <?php if ($payment_info['metode'] === 'Bank Virtual Account'): ?>
          <h3>Transfer Virtual Account</h3>
          <p>Transfer ke nomor rekening berikut sebelum batas waktu:</p>
          <div class="va-box"><?= htmlspecialchars($payment_info['va_number']) ?></div>

        <?php elseif ($payment_info['metode'] === 'Pembayaran Instan'): ?>
          <h3>QRIS — Scan untuk Bayar</h3>
          <img src="<?= htmlspecialchars($payment_info['qris_img']) ?>" alt="QRIS" style="max-width:250px;border-radius:8px;">
          <p>Gunakan aplikasi bank atau e-wallet untuk scan QR di atas.</p>

        <?php elseif ($payment_info['metode'] === 'E-wallet'): ?>
          <h3>Pembayaran E-wallet</h3>
          <p>Bayar ke nomor:</p>
          <div class="va-box"><?= htmlspecialchars($payment_info['ewallet_phone']) ?></div>
          <p><strong>Via:</strong> <?= htmlspecialchars($payment_info['ewallet']) ?></p>
        <?php endif; ?>

        <p class="countdown">Sisa waktu: <span id="countdown"></span></p>

        <form method="post" id="confirmForm">
          <input type="hidden" name="action" value="confirm">
          <input type="hidden" name="payment_id" value="<?= intval($payment_info['id'] ?? 0) ?>">
          <button type="submit" class="btn" id="confirmBtn">Saya Sudah Membayar</button>
        </form>
      </div>
    <?php endif; ?>
  </div>
</section>

<?php
$foot_paths = [
    __DIR__ . '/../../includes/footer.php',
    __DIR__ . '/../includes/footer.php',
    __DIR__ . '/includes/footer.php'
];
safe_include($foot_paths);
?>

<script>
(function(){
  const countdownEl = document.getElementById('countdown');
  const confirmBtn = document.getElementById('confirmBtn');
  const deadlineTs = <?= json_encode($payment_info['deadline_ts'] ?? time()) ?>;
  const deadline = new Date(deadlineTs * 1000).getTime();

  if (!countdownEl) return;

  function updateCountdown() {
    const now = new Date().getTime();
    const diff = deadline - now;
    if (diff <= 0) {
      countdownEl.textContent = "Waktu pembayaran telah habis.";
      if (confirmBtn) {
        confirmBtn.disabled = true;
        confirmBtn.textContent = "Waktu Habis";
      }
      return;
    }
    const hrs = Math.floor(diff / (1000*60*60));
    const mins = Math.floor((diff % (1000*60*60)) / (1000*60));
    const secs = Math.floor((diff % (1000*60)) / 1000);
    countdownEl.textContent = hrs + " jam " + mins + " menit " + secs + " detik";
  }

  updateCountdown();
  setInterval(updateCountdown, 1000);
})();
</script>
</body>
</html>
