<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Film Akan Datang - Bioskop Kita</title>
  <link rel="stylesheet" href="../../assets/css/style.css?v=5">
</head>
<body>
  <?php include __DIR__ . '/../../includes/navbar.php'; ?>

  <section class="now-section">
    <div class="now-container">
      <h2>🎞️ Film yang Akan Datang</h2>
      <p class="desc">Film seru yang akan segera tayang di Bioskop Kita — jangan sampai ketinggalan!</p>

      <div class="film-grid">
        <?php
          $upcoming = [
            ["Deadpool & Wolverine", "../../assets/img/Deadpool%20%26%20Wolverine.webp"],
            ["Moana 2", "../../assets/img/moana%202.jpg"],
            ["Dune: Part Two", "../../assets/img/dune%20part2.jpg"],
            ["Spider-Man: Brand New Day", "../../assets/img/spiderman-brand-new-day.jpg"],
            ["Oppenheimer", "../../assets/img/oppenheimer.jpg"],
            ["Alien: Romulus", "../../assets/img/alien-romulus.jpg"],
            ["Borderlands", "../../assets/img/borderlands.jpg"],
            ["Challengers", "../../assets/img/challengers.jpg"]
          ];

          foreach ($upcoming as $film) {
            echo "
            <div class='film-card'>
              <img src='{$film[1]}' alt='{$film[0]}'>
              <div class='film-info'>
                <h3>{$film[0]}</h3>
                <span class='btn-disabled'>Segera Hadir</span>
              </div>
            </div>";
          }
        ?>
      </div>
    </div>
  </section>

  <?php include __DIR__ . '/../../includes/footer.php'; ?>
</body>
</html>
