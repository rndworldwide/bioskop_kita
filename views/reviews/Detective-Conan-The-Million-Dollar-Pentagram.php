<?php
require_once __DIR__ . '/../../config/koneksi.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Ulasan Film Detective Conan The Million-Dollar Pentagram - Bioskop Kita</title>
  <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>
  <?php include __DIR__ . '/../../includes/navbar.php'; ?>

  <section class="review-section">
    <div class="review-container">
      <div class="review-poster">
        <img src="../../assets/img/detective-conan.jpg" alt="Detective Conan: The Million-Dollar Pentagram">
      </div>

      <div class="review-content">
        <h2>Detective Conan: The Million-Dollar Pentagram</h2>
        <p class="genre">🎭 Anime, Aksi, Misteri</p>
        <p class="duration">⏱️ Durasi: 1 jam 50 menit</p>
        <p class="rating">⭐ Rating: 8.4/10</p>

        <h3>Sinopsis</h3>
        <p>
          Conan Edogawa dan Kaito Kid kembali berhadapan dalam sebuah kasus 
          pencurian yang melibatkan sebuah pedang Jepang kuno di Hakodate. 
          Kasus ini berubah menjadi sebuah misteri berlapis yang melibatkan 
          sebuah pentagram dan harta karun tersembunyi.
        </p>

      </div>
    </div>
  </section>

  <?php
    require_once __DIR__ . '/../../config/koneksi.php';         
    $film_title = 'Detective Conan: The Million-Dollar Pentagram';     
    $poster_path = '../../assets/img/civil-war.jpg'; 
    include __DIR__ . '/../../views/reviews/review_section.php';
  ?>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
</body>
</html>