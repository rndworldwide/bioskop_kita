<?php
require_once '../../config/session.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Film Sedang Tayang - Bioskop Kita</title>
    <link rel="stylesheet" href="/bioskop_kita/assets/css/style.css">
</head>

<body>
    <?php include __DIR__ . '/../../includes/navbar.php'; ?>

    <section class="now-section">
        <div class="now-container">
            <h2>🎬 Film yang Sedang Tayang</h2>
            <p class="desc">Nikmati film-film terbaik yang sedang tayang minggu ini di Bioskop Kita!</p>

            <div class="film-grid">
                <?php
                function title_to_review_filename($title) {
                    $s = trim($title);
                    $s = str_replace([':', '?', '*', '&', '/', '\\'], '', $s);
                    $s = preg_replace('/\s*[-–—]\s*/u', '-', $s);
                    $s = preg_replace('/\s+/u', '-', $s);
                    $s = preg_replace('/[^A-Za-z0-9\-\._]/', '', $s);
                    $s = preg_replace('/-+/', '-', $s);
                    return $s . '.php';
                }

                $films = [
                    ["Venom 3", "Venom 3.jpg"],
                    ["Inside Out 2", "Inside Out 2.jpg"],
                    ["Avatar 2", "Avatar 2.jpg"],
                    ["Bad Boys 4", "badboy.webp"],
                    ["Mission: Impossible - The Final Reckoning", "mission-impossible-reckoning.jpg"],
                    ["Wicked", "Wicked.jpg"],
                    ["Thunderbolts*", "Thunderbolts.jpg"],
                    ["The Fantastic Four: First Steps", "fantastic-four.jpg"],
                    ["The Substance", "the-substance.jpg"],
                    ["Beetlejuice Beetlejuice", "beetlejuice-beetlejuice.jpg"],
                    ["Civil War", "civil-war.jpg"],
                    ["Detective Conan: The Million-Dollar Pentagram", "detective-conan.jpg"]
                ];

                foreach ($films as $film) {
                    $title     = $film[0];
                    $imageFile = $film[1];

                    $imgUrl = '/bioskop_kita/assets/img/' . rawurlencode($imageFile);

                    $reviewFileName   = title_to_review_filename($title);
                    $reviewServerPath = __DIR__ . '/../reviews/' . $reviewFileName;
                    $reviewUrl        = '../reviews/' . $reviewFileName;

                    if (file_exists($reviewServerPath)) {
                        $detailLink = $reviewUrl;
                    } else {
                        $detailLink = '../reviews/review_section.php?title=' . urlencode($title);
                    }

                    $safeTitle = htmlspecialchars($title, ENT_QUOTES);
                    ?>
                    <div class="film-card">
                        <img src="<?= $imgUrl ?>" alt="<?= $safeTitle ?>">
                        <div class="film-info">
                            <h3><?= $safeTitle ?></h3>
                            <div class="film-buttons">
                                <a href="<?= $detailLink ?>" class="btn btn-secondary">Detail</a>

                                <!-- Tombol Pesan: cek login dulu -->
                                <a href="javascript:void(0)"
                                   class="btn"
                                   onclick="checkLoginAndBook('<?= $safeTitle ?>')">
                                    Pesan
                                </a>
                            </div>
                        </div>
                    </div>
                    <?php
                }
                ?>
            </div>
        </div>
    </section>

    <?php include __DIR__ . '/../../includes/footer.php'; ?>

    <!-- Pakai src untuk script utama, lalu fungsi tambahan di bawahnya -->
    <script src="/bioskop_kita/assets/js/script.js?v=1"></script>
    <script>
        function checkLoginAndBook(filmTitle) {
            <?php if (isLoggedIn()): ?>
                // Sudah login → langsung ke halaman booking (ABSOLUT path)
                window.location.href = '/bioskop_kita/views/booking/booking.php?film=' + encodeURIComponent(filmTitle);
            <?php else: ?>
                // Belum login → simpan film, redirect ke login
                localStorage.setItem('selected_film', filmTitle);
                alert('Silakan login terlebih dahulu untuk memesan tiket!');
                window.location.href = '/bioskop_kita/views/main/login.php';
            <?php endif; ?>
        }
    </script>
</body>
</html>
