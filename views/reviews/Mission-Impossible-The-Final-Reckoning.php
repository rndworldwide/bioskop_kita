<?php
require_once __DIR__ . '/../../config/koneksi.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Ulasan Film Mission Impossible - The Final Reckoning - Bioskop Kita</title>
  <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>
<?php include __DIR__ . '/../../includes/navbar.php'; ?>

  <section class="review-section">
    <div class="review-container">
      <div class="review-poster">
        <img src="../../assets/img/mission-impossible-reckoning.jpg" alt="Mission: Impossible - The Final Reckoning">
      </div>

      <div class="review-content">
        <h2>Mission: Impossible - The Final Reckoning</h2>
        <p class="genre">🎭 Aksi, Petualangan, Thriller</p>
        <p class="duration">⏱️ Durasi: 2 jam 45 menit</p>
        <p class="rating">⭐ Rating: 8.8/10</p>

        <h3>Sinopsis</h3>
        <p>
          Ethan Hunt kembali dalam puncak aksinya. Ia dan tim IMF harus berhadapan dengan 
          ancaman yang sangat ekstrem, melakukan berbagai aksi tanpa CGI yang mencengangkan, 
          sekaligus menghadapi bobot emosional dari misi terakhir mereka.
        </p>

      </div>
    </div>
  </section>

  <?php
    require_once __DIR__ . '/../../config/koneksi.php';         
    $film_title = 'Mission: Impossible - The Final Reckoning';     
    $poster_path = '../../assets/img/mission-impossible-reckoning.jpg'; 
    include __DIR__ . '/../../views/reviews/review_section.php';
  ?>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
</body>
</html>