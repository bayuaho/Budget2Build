<?php include 'koneksi.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="search.css">
  <title>Budget2Build - Cari Budget</title>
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

  <section class="budget-section">
    <div class="budget-card">
      <h2>CARI LAPTOP SESUAI DENGAN KEBUTUHAN DAN BUDGET KAMU!</h2>
      <hr>

      <form class="budget-form" action="/web-tierlist2/result.php" method="POST">
        <div class="form-group">
            <label>Masukkan Budget :</label>
            <input type="number" name="budget" placeholder="Rp." required min="1000000">
        </div>

        <div class="form-group">
          <label>Pilih Kebutuhan :</label>
          <select name="kebutuhan">
            <option value="gaming">Gaming</option>
            <option value="produktivitas">Produktivitas</option>
            <option value="kuliah">Kuliah</option>
            <option value="sekolah">Sekolah</option>
          </select>
        </div>

        <div class="submit">
          <button type="submit">Cari Laptop</button>
        </div>
      </form>
    </div>
  </section>

  <footer>
    <div class="footer-logo">
      <img src="/web-tierlist2/images/icon.png" alt="Logo" style="height:36px;">
      <h1>Budget2Build</h1>
    </div>
    <p>Dibuat oleh Bayu Alamsyah Pabarani &nbsp;·&nbsp; Inready Workgroup</p>
  </footer>

  <script>
    const menu = document.querySelector('#mobile-menu');
    const navBottom = document.querySelector('#nav-links');

    menu.addEventListener('click', function() {
        menu.classList.toggle('is-active');
        navBottom.classList.toggle('active');
    });
  </script>

</body>
</html>