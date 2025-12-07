<?php
// Pastikan session helper selalu tersedia
if (file_exists(__DIR__ . '/../config/session.php')) {
    require_once __DIR__ . '/../config/session.php';
} else {
    require_once '../config/session.php';
}

// Nama file PHP yang sedang dibuka, contoh: "sedang_tayang.php"
$current_page = basename($_SERVER['PHP_SELF']);

function isActive($page) {
    global $current_page;
    return $current_page === $page ? 'active' : '';
}
?>
<nav>
    <div class="logo">BioskopKita</div>

    <ul class="nav-links">
        <li><a href="/bioskop_kita/views/main/index.php">Beranda</a></li>
        <li><a href="/bioskop_kita/views/main/sedang_tayang.php">Sedang Tayang</a></li>
        <li><a href="/bioskop_kita/views/main/akan_datang.php">Akan Datang</a></li>
        <li><a href="/bioskop_kita/views/main/promo.php">Promo</a></li>
        <li><a href="/bioskop_kita/views/main/tentang.php">Tentang</a></li>

        <?php if (isLoggedIn()): ?>
            <!-- Service hanya muncul jika login -->
            <li><a href="/bioskop_kita/views/main/service.php">Service</a></li>
        <?php endif; ?>

        <!-- Search bar di navbar -->
        <li>
            <form class="search-form" action="/bioskop_kita/views/main/pencarian.php" method="get">
                <input type="text" name="q" placeholder="Cari film..." />
                <button type="submit">🔍</button>
            </form>
        </li>

        <?php if (isLoggedIn()): ?>
            <?php
            $navName    = getUserName();
            $navInitial = strtoupper(substr($navName, 0, 1));
            ?>
            <li style="margin-left: auto; display:flex; align-items:center; gap:8px;">
                <a href="/bioskop_kita/views/main/profile.php"
                   style="display:flex; align-items:center; gap:8px; text-decoration:none;">
                    <span style="
                        width:32px;height:32px;border-radius:50%;
                        background:#ffcb05;color:#002349;
                        display:flex;align-items:center;justify-content:center;
                        font-weight:700;font-size:1rem;
                    ">
                        <?= htmlspecialchars($navInitial) ?>
                    </span>
                    <span style="color:#ffcb05; font-weight:600;">
                        <?= htmlspecialchars($navName) ?>
                    </span>
                </a>
            </li>
            <li>
                <a href="/bioskop_kita/views/main/logout.php"
                   style="background:#ffcb05;color:#002349;padding:8px 16px;border-radius:6px;font-weight:700;">
                    Logout
                </a>
            </li>
        <?php else: ?>
            <!-- Menu untuk user yang belum login -->
            <li style="margin-left: auto;">
                <a href="/bioskop_kita/views/main/login.php"
                   style="background:#ffcb05; color:#002349; padding: 8px 16px; border-radius: 6px; font-weight: 700;">
                    Login
                </a>
            </li>
        <?php endif; ?>
    </ul>
</nav>

<style>
/* Style tambahan untuk navbar */
nav .nav-links {
    display: flex;
    align-items: center;
    gap: 20px;
}

nav .nav-links li[style*="margin-left: auto"] {
    margin-left: auto !important;
}

/* Styling search bar */
nav .search-form {
    display: flex;
    align-items: center;
    margin-left: 20px;
}

nav .search-form input {
    padding: 6px 10px;
    border: 1px solid #ccc;
    border-radius: 20px;
    outline: none;
    font-size: 0.9rem;
    width: 180px;
    transition: width 0.3s;
}

nav .search-form input:focus {
    width: 250px;
}

nav .search-form button {
    margin-left: 5px;
    background-color: #fedc00;
    border: none;
    color: #fff;
    padding: 6px 10px;
    border-radius: 20px;
    cursor: pointer;
}
</style>
