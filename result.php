<?php
include 'koneksi.php';

if (!isset($_POST['budget'])) {
    header("Location: caribudget.php");
    exit;
}

$budget = (int) $_POST['budget'];

// Validasi JavaScript untuk budget maksimal 100 Juta
if ($budget > 199999999) {
    echo "<script>
            alert('Waduh!, budget maksimal hanya sampai 100 Juta aja!');
            window.location.href='caribudget.php';
          </script>";
    exit;
}

date_default_timezone_set('Asia/Jakarta');

// Logika Penentuan Judul & Gambar berdasarkan Budget
if ($budget >= 1000000 && $budget < 3000000) { // 1 - 2.99jt
    $judul = "TIERLIST LAPTOP 1–2 JUTAAN";
    $gambarTierlist = "/web-tierlist2/images/tierlist-1-2jutaan.png";
    $budget_category = "1-2";
} elseif ($budget >= 3000000 && $budget < 6000000) { // 3 - 5.99jt
    $judul = "TIERLIST LAPTOP 3–5 JUTAAN";
    $gambarTierlist = "/web-tierlist2/images/tierlist-3-5jutaan.png";
    $budget_category = "3-5";
} elseif ($budget >= 6000000 && $budget <= 10500000) { // Kasih toleransi sampai 10.5jt
    $judul = "TIERLIST LAPTOP 6–10 JUTAAN";
    $gambarTierlist = "/web-tierlist2/images/tierlist-6-10jutaan.png";
    $budget_category = "6-10";
} elseif ($budget >= 10600000 && $budget <= 20500000) { // Start dari 10.6jt biar nyambung
    $judul = "TIERLIST LAPTOP 11–20 JUTAAN";
    $gambarTierlist = "/web-tierlist2/images/tierlist-11-20jutaan.png";
    $budget_category = "11-20";
} elseif ($budget > 20500000 && $budget <= 50000000) {
    $judul = "TIERLIST LAPTOP 21–50 JUTAAN (Belum Tersedia)";
    $gambarTierlist = "/web-tierlist/Assets/tierlist-example.png";
    $budget_category = "21-50";
} elseif ($budget > 50000000 && $budget <= 100000000) {
    $judul = "TIERLIST LAPTOP 51–100 JUTAAN (Belum Tersedia)";
    $gambarTierlist = "/web-tierlist/Assets/tierlist-example.png";
    $budget_category = "51-100";

} else {
    echo "<script>alert('Budget minimal adalah 1 Juta.'); window.location.href='caribudget.php';</script>";
    exit;
}

$subjudul = "Rangking the best laptop for you.";
$pembuat = "Bayu Alamsyah";
$tanggal = date("F d, Y");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $judul ?></title>
    <link rel="stylesheet" href="restyle.css">
</head>

<body>

    <nav>
        <div class="nav-top">
            <div class="logo">
                <img src="/web-tierlist2/images/icon.png" alt="icon">
                <h1>Budget2Build</h1>
            </div>
            <div class="menu-toggle" id="mobile-menu">
                <span class="bar"></span>
                <span class="bar"></span>
                <span class="bar"></span>
            </div>
        </div>

        <div class="nav-bottom" id="nav-links">
            <ul>
                <li><a href="index.html"><img src="/web-tierlist2/images/Home.png" alt="home">Home</a></li>
                <li><a href="caribudget.php"><img src="/web-tierlist2/images/Cpu.png" alt="search">Cari Budget</a></li>
                <li><a href="build.php"><img src="/web-tierlist2/images/Monitor.png" alt="pc">Build PC</a></li>
                <li><a href="about.html"><img src="/web-tierlist2/images/Info.png" alt="about">About</a></li>
            </ul>
        </div>
    </nav>

    <div class="container-result">
        <div class="header-wrapper">
            <div class="breadcrumb">
                <a href="index.html">Home</a> <span>•</span> <a href="caribudget.php">Cari Budget</a>
            </div>

            <h1 class="page-title"><?= $judul ?></h1>
            <p class="subjudul"><?= $subjudul ?></p>
            <p class="meta"><?= $pembuat ?> | <?= $tanggal ?></p>
        </div>

        <div class="tier-legend-box">
            <h3>Keterangan Tier :</h3>
            <div class="legend-items">
                <div class="l-item"><span class="b s">S</span>
                    <p><b>Tier S (Biru):</b> God Tier. Paling recommended.</p>
                </div>
                <div class="l-item"><span class="b a">A</span>
                    <p><b>Tier A (Hijau Muda):</b> Sangat Bagus.</p>
                </div>
                <div class="l-item"><span class="b b-tua">B</span>
                    <p><b>Tier B (Hijau Tua):</b> Bagus/Worth it.</p>
                </div>
                <div class="l-item"><span class="b c">C</span>
                    <p><b>Tier C (Kuning):</b> Standar/Cukup.</p>
                </div>
                <div class="l-item"><span class="b d">D</span>
                    <p><b>Tier D (Merah):</b> Entry Level/Mepet.</p>
                </div>
            </div>
        </div>

        <div class="tierlist-image-container">
            <img src="<?= $gambarTierlist ?>" class="tierlist-img" alt="Tierlist Laptop">
        </div>
    </div>

    <div class="peringatan">
        <h1>Peringatan!</h1>
        <p>Tier rekomendasi laptop/PC di website ini dibuat sebagai panduan untuk membantu memilih perangkat sesuai
            budget dan kebutuhan. Data disusun dari berbagai sumber spesifikasi dan harga pasar terbaru, namun harga,
            stok, dan pengalaman penggunaan bisa berbeda tergantung tempat pembelian serta kondisi masing-masing unit.
            Gunakan daftar ini sebagai referensi, bukan keputusan akhir — pastikan tetap mengecek spesifikasi dan
            penawaran terbaru sebelum membeli.</p>
    </div>

    <div class="quick-access">
        <h2>Quick Access :</h2>
        <div class="quick-buttons">
            <a href="#tier-s" class="tier-btn">Tier S</a>
            <a href="#tier-a" class="tier-btn">Tier A</a>
            <a href="#tier-b" class="tier-btn">Tier B</a>
            <a href="#tier-c" class="tier-btn">Tier C</a>
            <a href="#tier-d" class="tier-btn">Tier D</a>
        </div>
    </div>

    <div class="tier-section">
        <?php
        $tiers = ['S', 'A', 'B', 'C', 'D'];
        foreach ($tiers as $tier) {
            $query = "SELECT laptops.*, specifications.* FROM laptops 
                      JOIN specifications ON laptops.id = specifications.laptop_id
                      WHERE laptops.tier = '$tier' AND laptops.budget_category = '$budget_category'
                      ORDER BY laptops.tier_rank ASC";
            $result = mysqli_query($conn, $query);
            if (mysqli_num_rows($result) > 0) {
                ?>
                <h2 id="tier-<?= strtolower($tier) ?>">Laptop Tier <?= $tier ?></h2>
                <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                    <div class="laptop-card">
                        <div class="rank-title">Rank #<?= $row['tier_rank']; ?> (<?= $row['name']; ?>)</div>
                        <div class="laptop-body">
                            <div class="laptop-left">
                                <img src="images/<?= $row['image']; ?>" class="laptop-img-fix">
                                <div class="laptop-info">
                                    <p><b>NAMA :</b> <?= $row['name']; ?></p>
                                    <p><b>ESTIMASI HARGA :</b> Rp<?= $row['price_range']; ?></p>
                                    <p><b>PENGELUARAN :</b> <?= $row['release_year']; ?></p>
                                    <p><b>BERAT :</b> <?= $row['weight']; ?></p>
                                </div>
                            </div>
                            <div class="laptop-right">
                                <h3>Spesifikasi :</h3>
                                <p><b>Processor :</b> <?= nl2br($row['processor']); ?></p>
                                <p><b>Graphics :</b> <?= nl2br($row['graphics']); ?></p>
                                <p><b>RAM :</b> <?= nl2br($row['ram']); ?></p>
                                <p><b>Storage :</b> <?= nl2br($row['storage']); ?></p>
                                <p><b>Display :</b> <?= nl2br($row['display']); ?></p>
                                <p><b>Battery :</b> <?= nl2br($row['battery']); ?></p>
                                <p><b>Port :</b> <?= nl2br($row['port']); ?></p>
                            </div>
                        </div>
                        <div class="description">
                            <h3>Deskripsi :</h3>
                            <p><?= $row['description']; ?></p>
                        </div>
                    </div>
                <?php }
            }
        } ?>
    </div>

    <footer>
        <div class="footer-logo">
            <img src="images/icon.png" alt="Logo" style="height:36px;">
            <h1>Budget2Build</h1>
        </div>
        <p>Dibuat oleh Bayu Alamsyah Pabarani &nbsp;·&nbsp; Inready Workgroup</p>
    </footer>

    <script>
        const menu = document.querySelector('#mobile-menu');
        const navBottom = document.querySelector('#nav-links');

        menu.addEventListener('click', function () {
            menu.classList.toggle('is-active');
            navBottom.classList.toggle('active');
        });
    </script>
</body>

</html>