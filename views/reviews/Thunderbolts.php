<?php
require_once __DIR__ . '/../../config/koneksi.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Ulasan Film Thunderbolts - Bioskop Kita</title>
  <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>
<?php include __DIR__ . '/../../includes/navbar.php'; ?>

  <section class="review-section">
    <div class="review-container">
      <div class="review-poster">
        <img src="../../assets/img/thunderbolts.jpg" alt="Thunderbolts*">
      </div>

      <div class="review-content">
        <h2>Thunderbolts*</h2>
        <p class="genre">🎭 Aksi, Drama, Fiksi Ilmiah</p>
        <p class="duration">⏱️ Durasi: 2 jam 12 menit</p>
        <p class="rating">⭐ Rating: 8.5/10</p>

        <h3>Sinopsis</h3>
        <p>
          Film ini menyuguhkan aksi dari tim antihero Marvel yang *edgy* dan penuh luka, 
          terdiri dari Yelena Belova, Bucky Barnes, Red Guardian, Ghost, Taskmaster, 
          dan US Agent. Film ini berfokus pada drama psikologis dan dinamika karakter 
          di tengah misi berbahaya.
        </p>

      </div>
    </div>
  </section>

  <?php
    require_once __DIR__ . '/../../config/koneksi.php';         
    $film_title = 'hunderbolts*';     
    $poster_path = '../../assets/img/thunderbolts.jpg'; 
    include __DIR__ . '/../../views/reviews/review_section.php';
  ?>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
</body>
</html>