<?php
require_once __DIR__ . '/../../config/koneksi.php';


// Ambil kata kunci pencarian dari URL (?q=...)
$q = isset($_GET['q']) ? mysqli_real_escape_string($conn, $_GET['q']) : '';

$result = mysqli_query($conn, "
  SELECT * FROM film 
  WHERE judul LIKE '%$q%' 
     OR genre LIKE '%$q%' 
     OR deskripsi LIKE '%$q%'
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Hasil Pencarian - Bioskop Kita</title>
  <link rel="stylesheet" href="../../assets/css/style.css">
  <style>
    .search-result {
      padding: 80px 10%;
      background-color: #00152c;
      text-align: center;
    }

    .search-result h2 {
      color: #ffcb05;
      font-size: 1.8rem;
      margin-bottom: 40px;
    }

    .search-result .film-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
    gap: 25px;
    justify-items: center;
    }

    /* Kartu film sama seperti di halaman lain */
    .search-result .film-card {
        width: 260px;
        background: #002349;
        border-radius: 16px;
        box-shadow: 0 8px 24px rgba(0,0,0,0.4);
        overflow: hidden;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .search-result .film-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 12px 32px rgba(0,0,0,0.6);
    }

    .search-result .film-card img {
        width: 100%;
        height: 320px;
        object-fit: cover;
        border-bottom: 3px solid #ffcb05;   /* garis kuning */
    }

    /* Info di dalam kartu */
    .search-result .film-info {
        padding: 16px 18px 20px;
        text-align: left;
    }

    .search-result .film-info h3 {
        color: #ffffff;
        margin-bottom: 8px;
        font-size: 1.1rem;
    }

    .search-result .film-info p {
        color: #d0d0d0;
        margin: 4px 0;
        font-size: 0.95rem;
    }

    /* Teks ketika tidak ada hasil */
    .search-result .no-result {
        font-size: 1.2rem;
        color: #ffffff;
        margin-top: 40px;
    }
  </style>
</head>
<body>
  <?php include __DIR__ . '/../../includes/navbar.php'; ?>

  <section class="search-result">
    <h2>🔍 Hasil Pencarian untuk: "<?php echo htmlspecialchars($q); ?>"</h2>

    <div class="film-grid">
      <?php
      if (mysqli_num_rows($result) > 0) {
        while ($film = mysqli_fetch_assoc($result)) {
          echo "
          <div class='film-card'>
            <img src='../../assets/img/{$film['poster']}' alt='{$film['judul']}'>
            <div class='film-info'>
              <h3>{$film['judul']}</h3>
              <p><strong>Genre:</strong> {$film['genre']}</p>
              <p><strong>Durasi:</strong> {$film['durasi']} menit</p>
            </div>
          </div>";
        }
      } else {
        echo '<p class="no-result">Tidak ada film ditemukan.</p>';
      }
      ?>
    </div>
  </section>

  <?php include __DIR__ . '/../../includes/footer.php'; ?>
</body>
</html>
