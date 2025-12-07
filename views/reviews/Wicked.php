<?php
require_once __DIR__ . '/../../config/koneksi.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Ulasan Film Wicked - Bioskop Kita</title>
  <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>
<?php include __DIR__ . '/../../includes/navbar.php'; ?>

  <section class="review-section">
    <div class="review-container">
      <div class="review-poster">
        <img src="../../assets/img/wicked.jpg" alt="Wicked">
      </div>

      <div class="review-content">
        <h2>Wicked</h2>
        <p class="genre">🎭 Fantasi, Musikal, Keluarga</p>
        <p class="duration">⏱️ Durasi: 2 jam 25 menit</p>
        <p class="rating">⭐ Rating: 9.0/10</p>

        <h3>Sinopsis</h3>
        <p>
          Film adaptasi dari musikal Broadway yang populer ini menceritakan kisah yang belum 
          terungkap dari persahabatan dan persaingan yang intens antara dua penyihir: 
          Elphaba, si penyihir hijau yang akhirnya dikenal sebagai Penyihir Jahat dari Barat, 
          dan Glinda, si penyihir baik. Kisah ini adalah prekuel yang mengubah segalanya 
          tentang Negeri Oz.
        </p>

      </div>
    </div>
  </section>

  <?php
    require_once __DIR__ . '/../../config/koneksi.php';         
    $film_title = 'Wicked';     
    $poster_path = '../../assets/img/wicked.jpg'; 
    include __DIR__ . '/../../views/reviews/review_section.php';
  ?>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
</body>
</html>