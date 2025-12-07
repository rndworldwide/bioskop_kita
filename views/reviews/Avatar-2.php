<?php
require_once __DIR__ . '/../../config/koneksi.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Ulasan Film Avatar 2 - Bioskop Kita</title>
  <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>
  <?php include __DIR__ . '/../../includes/navbar.php'; ?>

  <section class="review-section">
    <div class="review-container">
      <div class="review-poster">
        <img src="../../assets/img/Avatar 2.jpg" alt="Avatar 2">
      </div>

      <div class="review-content">
        <h2>Avatar 2: The Way of Water</h2>
        <p class="genre">🎭 Petualangan, Fantasi, Fiksi Ilmiah</p>
        <p class="duration">⏱️ Durasi: 3 jam 10 menit</p>
        <p class="rating">⭐ Rating: 8.9/10</p>

        <h3>Sinopsis</h3>
        <p>
          Jake Sully dan Neytiri kini hidup damai bersama keluarga mereka di Pandora. Namun kedamaian itu 
          terganggu ketika manusia kembali datang untuk mengeksploitasi planet mereka. Keluarga Sully harus 
          melarikan diri ke wilayah laut dan belajar cara hidup bersama suku Metkayina.
        </p>

      </div>
    </div>
  </section>

  <?php
    require_once __DIR__ . '/../../config/koneksi.php';         
    $film_title = 'Avatar 2';     
    $poster_path = '../../assets/img/Avatar 2.jpg'; 
    include __DIR__ . '/../../views/reviews/review_section.php';
  ?>

  <?php include __DIR__ . '/../../includes/footer.php'; ?>
</body>
</html>

