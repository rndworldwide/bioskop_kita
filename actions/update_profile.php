<?php
require_once __DIR__ . '/../config/session.php';
requireLogin();


$userId = $_SESSION['user']['id'] ?? null;
if (!$userId) {
    header('Location: /bioskop_kita/views/main/login.php');
    exit();
}

$nama     = trim($_POST['namalengkap'] ?? '');
$email    = trim($_POST['email'] ?? '');
$phone    = trim($_POST['phone'] ?? '');
$passBaru = $_POST['passwordbaru'] ?? '';
$passKonf = $_POST['passwordkonfirmasi'] ?? '';

if (!$nama || !$email) {
    echo "<script>alert('Nama lengkap dan email wajib diisi');history.back()</script>";
    exit;
}

if ($passBaru !== '' && $passBaru !== $passKonf) {
    echo "<script>alert('Konfirmasi password baru tidak sama');history.back();</script>";
    exit();
}

// Cek duplikasi email utk user lain
$cek = $koneksi->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
$cek->bind_param("si", $email, $userId);
$cek->execute();
$cek->store_result();
if ($cek->num_rows > 0) {
    echo "<script>alert('Email sudah digunakan pengguna lain');history.back()</script>";
    exit;
}
$cek->close();

// Update data dasar (tanpa username)
$stmt = $koneksi->prepare("UPDATE users SET nama = ?, email = ?, phone = ? WHERE id = ?");
$stmt->bind_param("sssi", $nama, $email, $phone, $userId);
$stmt->execute();
$stmt->close();

// Update password jika diisi
if (!empty($passBaru)) {
    if ($passBaru !== $passKonf) {
        echo "<script>alert('Konfirmasi password baru tidak sama');history.back()</script>";
        exit;
    }
    $hash = password_hash($passBaru, PASSWORD_DEFAULT);
    $stmt2 = $koneksi->prepare("UPDATE users SET password = ? WHERE id = ?");
    $stmt2->bind_param("si", $hash, $userId);
    $stmt2->execute();
    $stmt2->close();
}

// Update session
$_SESSION['user']['nama']  = $nama;
$_SESSION['user']['email'] = $email;
$_SESSION['user']['phone'] = $phone;

echo "<script>
  alert('Profil berhasil diperbarui');
  window.location.href = '/bioskop_kita/views/main/profile.php';
</script>";
exit;

