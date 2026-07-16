<?php
// ── Koneksi Database 
$host    = 'localhost';
$db_name = 'laptop_tier_db';
$db_user = 'root';
$db_pass = '';

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$db_name;charset=utf8mb4",
        $db_user, $db_pass,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
         PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
    );
} catch (PDOException $e) {
    die('<p style="color:red;font-family:monospace;padding:20px">Koneksi DB gagal: ' . $e->getMessage() . '</p>');
}

// ── Ambil semua komponen per kategori
$categories = ['motherboard','processor','ram','gpu','storage','psu','fan_cooler'];
$components = [];
foreach ($categories as $cat) {
    $stmt = $pdo->prepare("SELECT * FROM components WHERE category = ? ORDER BY price ASC");
    $stmt->execute([$cat]);
    $components[$cat] = $stmt->fetchAll();
}

// ── Ambil semua software
$softwares = $pdo->query("SELECT * FROM softwares ORDER BY category, score_recommended ASC")->fetchAll();

// ── Label UI per kategori 
$cat_labels = [
    'motherboard' => ['label' => 'Motherboard',      'icon' => '🔲'],
    'processor'   => ['label' => 'Processor',         'icon' => '⚡'],
    'ram'         => ['label' => 'RAM',               'icon' => '📊'],
    'gpu'         => ['label' => 'Graphic Card / VGA','icon' => '🎮'],
    'storage'     => ['label' => 'Storage',           'icon' => '💾'],
    'psu'         => ['label' => 'Power Supply',      'icon' => '🔌'],
    'fan_cooler'  => ['label' => 'Fan Cooler',        'icon' => '❄️'],
];

// ── Format Rupiah 
function rupiah(int $n): string {
    return 'Rp ' . number_format($n, 0, ',', '.');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Budget2Build - BuildPC</title>
  <link rel="stylesheet" href="buildstyle.css">
</head>
<body>

<!-- NAVIGASI -->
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

<div class="page-wrapper">

  <div class="main-grid">

    <!-- KOLOM KIRI: Component Selector -->
    <div>
      <div class="panel">
        <div class="panel-header">
          <div class="icon">🖥️</div>
          <h2>Component Selector</h2>
        </div>
        <div class="panel-body">
          <div class="selector-grid">
            <?php foreach ($categories as $cat): ?>
            <div class="component-field">
              <label for="sel_<?= $cat ?>"><?= $cat_labels[$cat]['label'] ?></label>
              <select id="sel_<?= $cat ?>" name="<?= $cat ?>" onchange="updateBuild()">
                <option value="">Pilih <?= $cat_labels[$cat]['label'] ?></option>
                <?php foreach ($components[$cat] as $comp): ?>
                <option
                  value="<?= $comp['id'] ?>"
                  data-name="<?= htmlspecialchars($comp['brand'] . ' ' . $comp['name']) ?>"
                  data-price="<?= $comp['price'] ?>"
                  data-cpu="<?= $comp['cpu_score'] ?>"
                  data-gpu="<?= $comp['gpu_score'] ?>"
                  data-ram="<?= $comp['ram_score'] ?>"
                  data-storage="<?= $comp['storage_score'] ?>"
                  data-tdp="<?= $comp['tdp_watt'] ?>"
                  data-psu="<?= $comp['psu_watt'] ?>"
                  data-vram="<?= $comp['vram_gb'] ?? 0 ?>"
                  data-cat="<?= $cat ?>">
                  <?= htmlspecialchars($comp['brand'] . ' ' . $comp['name']) ?>
                  — <?= rupiah($comp['price']) ?>
                </option>
                <?php endforeach; ?>
              </select>
            </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>

      <!-- ── Bottleneck Alert ─── -->
      <div class="bottleneck-alert" id="bottleneckAlert">
        <div class="alert-title">⚠ Bottleneck Terdeteksi</div>
        <div class="alert-body" id="bottleneckMsg"></div>
      </div>

      <!-- ── Performance Test ─── -->
      <div class="performance-section">
        <div class="panel" id="perfPanel">
          <div class="panel-header">
            <div class="icon">🎯</div>
            <h2>Performance Test</h2>
          </div>

          <div class="perf-tabs" id="perfTabs" style="display:none;">
            <button class="tab-btn active" onclick="filterPerf('all',this)">Semua</button>
            <button class="tab-btn" onclick="filterPerf('gaming',this)">Gaming</button>
            <button class="tab-btn" onclick="filterPerf('editing',this)">Editing</button>
            <button class="tab-btn" onclick="filterPerf('3d_render',this)">3D / Render</button>
            <button class="tab-btn" onclick="filterPerf('productivity',this)">Produktivitas</button>
            <button class="tab-btn" onclick="filterPerf('ai_ml',this)">AI / ML</button>
          </div>

          <!-- Empty state sebelum submit -->
          <div class="perf-empty" id="perfEmpty">
            <div class="empty-icon">🔧</div>
            <p>Pilih komponen dan klik <strong>Submit Build</strong><br>untuk melihat hasil performa test.</p>
          </div>

          <!-- List hasil performa (diisi oleh JS) -->
          <div class="perf-list" id="perfList"></div>
        </div>

        <!-- Keterangan Status -->
        <div class="panel" style="margin-top:16px;" id="legendPanel">
          <div class="panel-header">
            <div class="icon">📋</div>
            <h2>Keterangan Status</h2>
          </div>
          <div class="panel-body">
            <div class="legend-grid">
              <div class="legend-item">
                <span class="badge badge-ultra">Ultra</span>
                <span>Build score jauh melampaui kebutuhan software</span>
              </div>
              <div class="legend-item">
                <span class="badge badge-layak">Layak</span>
                <span>Score mencapai recommended — berjalan lancar</span>
              </div>
              <div class="legend-item">
                <span class="badge badge-mungkin">Mungkin Bisa</span>
                <span>Score di antara min & recommended — mungkin ada kendala</span>
              </div>
              <div class="legend-item">
                <span class="badge badge-tidak">Tidak Layak</span>
                <span>Score di bawah minimum — software tidak bisa berjalan</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div><!-- /kolom kiri -->

    <!-- KOLOM KANAN: Build List & Score -->
    <div>
      <!-- Build List -->
      <div class="panel">
        <div class="panel-header">
          <div class="icon">📋</div>
          <h2>Build List</h2>
        </div>
        <div class="panel-body">
          <div class="build-list-items" id="buildListItems">
            <p class="no-component-msg">Belum ada komponen dipilih</p>
          </div>

          <div class="price-row">
            <span class="label">Estimasi Harga Total</span>
            <span class="amount" id="totalPrice">Rp 0</span>
          </div>

          <button class="btn-submit" id="btnSubmit" onclick="submitBuild()" disabled>
            Submit Build
          </button>
        </div>
      </div>

      <!-- Total Build Score (muncul setelah submit) -->
      <div class="panel" style="margin-top:16px; display:none;" id="scorePanel">
        <div class="panel-header">
          <div class="icon">⭐</div>
          <h2>Total Build Score</h2>
        </div>
        <div class="panel-body">
          <div class="build-score-panel">
            <div class="score-label">Total Build Score</div>
            <div class="score-number" id="scoreDisplay">0 <span class="score-max">/ ~38.000</span></div>
            <div class="score-bars">
              <div class="score-bar-row">
                <span class="bar-label">CPU</span>
                <div class="bar-track"><div class="bar-fill bar-cpu" id="barCpu" style="width:0%"></div></div>
                <span class="bar-value" id="valCpu">0</span>
              </div>
              <div class="score-bar-row">
                <span class="bar-label">GPU</span>
                <div class="bar-track"><div class="bar-fill bar-gpu" id="barGpu" style="width:0%"></div></div>
                <span class="bar-value" id="valGpu">0</span>
              </div>
              <div class="score-bar-row">
                <span class="bar-label">RAM</span>
                <div class="bar-track"><div class="bar-fill bar-ram" id="barRam" style="width:0%"></div></div>
                <span class="bar-value" id="valRam">0</span>
              </div>
              <div class="score-bar-row">
                <span class="bar-label">Storage</span>
                <div class="bar-track"><div class="bar-fill bar-storage" id="barStorage" style="width:0%"></div></div>
                <span class="bar-value" id="valStorage">0</span>
              </div>
            </div>
          </div>
        </div>
      </div>

    </div><!-- /kolom kanan -->
  </div><!-- /main-grid -->
</div><!-- /page-wrapper -->


<!-- DATA SOFTWARE dari PHP → JavaScript -->
<script>
const SOFTWARE_DATA = <?= json_encode($softwares, JSON_UNESCAPED_UNICODE) ?>;

// ── State build saat ini
let buildState = {
    totalPrice: 0,
    cpu: 0, gpu: 0, ram: 0, storage: 0,
    tdp: 0, psuWatt: 0, vram: 0,
    components: {}
};

// ── updateBuild: dipanggil setiap kali dropdown berubah
function updateBuild() {
    buildState = {
        totalPrice: 0,
        cpu: 0, gpu: 0, ram: 0, storage: 0,
        tdp: 0, psuWatt: 0, vram: 0,
        components: {}
    };

    const cats = ['motherboard','processor','ram','gpu','storage','psu','fan_cooler'];
    cats.forEach(cat => {
        const sel = document.getElementById('sel_' + cat);
        const opt = sel.options[sel.selectedIndex];
        if (!opt || !opt.value) return;

        const item = {
            id:      opt.value,
            name:    opt.dataset.name,
            price:   parseInt(opt.dataset.price)  || 0,
            cpu:     parseInt(opt.dataset.cpu)     || 0,
            gpu:     parseInt(opt.dataset.gpu)     || 0,
            ram:     parseInt(opt.dataset.ram)     || 0,
            storage: parseInt(opt.dataset.storage) || 0,
            tdp:     parseInt(opt.dataset.tdp)     || 0,
            psu:     parseInt(opt.dataset.psu)     || 0,
            vram:    parseInt(opt.dataset.vram)    || 0,
            cat:     cat
        };

        buildState.components[cat] = item;
        buildState.totalPrice += item.price;
        buildState.cpu        += item.cpu;
        buildState.gpu        += item.gpu;
        buildState.ram        += item.ram;
        buildState.storage    += item.storage;
        buildState.tdp        += item.tdp;
        if (cat === 'psu') buildState.psuWatt = item.psu;
        if (cat === 'gpu') buildState.vram    = item.vram;
    });

    renderBuildList();
    updateTotalPrice();
    checkSubmitReady();
}

// ── Render daftar komponen terpilih di Build List
function renderBuildList() {
    const container = document.getElementById('buildListItems');
    const items     = Object.values(buildState.components);

    if (!items.length) {
        container.innerHTML = '<p class="no-component-msg">Belum ada komponen dipilih</p>';
        return;
    }

    const catMap = {
        motherboard:'MB', processor:'CPU', ram:'RAM',
        gpu:'GPU', storage:'SSD/HDD', psu:'PSU', fan_cooler:'Cooler'
    };

    container.innerHTML = items.map(c => `
        <div class="build-item">
            <span class="cat-tag">${catMap[c.cat] || c.cat}</span>
            <span class="comp-name" title="${c.name}">${c.name}</span>
            <span class="comp-price">${rupiahJS(c.price)}</span>
        </div>
    `).join('');
}

function updateTotalPrice() {
    document.getElementById('totalPrice').textContent = rupiahJS(buildState.totalPrice);
}

// ── Aktifkan submit jika minimal ada processor + gpu
function checkSubmitReady() {
    const ready = buildState.components['processor'] && buildState.components['gpu'];
    document.getElementById('btnSubmit').disabled = !ready;
}

// ── Submit Build
function submitBuild() {
    const buildScore = buildState.cpu + buildState.gpu + buildState.ram + buildState.storage;

    document.getElementById('scorePanel').style.display = 'block';

    document.getElementById('scoreDisplay').innerHTML =
        buildScore.toLocaleString('id') + ' <span class="score-max">/ ~38.000</span>';

    setBar('barCpu',     'valCpu',     buildState.cpu,     9800);
    setBar('barGpu',     'valGpu',     buildState.gpu,     9900);
    setBar('barRam',     'valRam',     buildState.ram,     9500);
    setBar('barStorage', 'valStorage', buildState.storage, 9500);

    detectBottleneck(buildScore);
    runPerformanceTest(buildScore);
}

function setBar(barId, valId, score, max) {
    const pct = Math.min(Math.round((score / max) * 100), 100);
    document.getElementById(barId).style.width = pct + '%';
    document.getElementById(valId).textContent = score.toLocaleString('id');
}

// ── Deteksi Bottleneck
function detectBottleneck(buildScore) {
    const alert = document.getElementById('bottleneckAlert');
    const msg   = document.getElementById('bottleneckMsg');
    const { cpu, gpu, ram, storage, psuWatt, tdp } = buildState;
    const issues = [];

    // 1. CPU vs GPU imbalance
    if (gpu > 0 && cpu > 0) {
        const diff  = Math.abs(cpu - gpu);
        const ratio = diff / Math.max(cpu, gpu);
        if (ratio > 0.35) {
            if (cpu < gpu) issues.push('CPU kamu lebih lemah dibanding GPU — performa gaming bisa terbatas karena CPU bottleneck.');
            else            issues.push('GPU kamu lebih lemah dibanding CPU — upgrade GPU untuk memaksimalkan performa gaming & rendering.');
        }
    }

    // 2. Storage lambat vs komponen lain kencang
    if (storage > 0 && (cpu + gpu) > 14000 && storage < 6000) {
        issues.push('Storage kamu lambat (HDD/SATA SSD) dibanding CPU & GPU yang high-end — load time software seperti Blender dan Premiere Pro bisa melambat 2–3×. Disarankan upgrade ke SSD NVMe.');
    }

    // 3. RAM terlalu kecil
    if (ram > 0 && ram < 4000 && (cpu + gpu) > 12000) {
        issues.push('RAM kamu terlalu kecil untuk PC high-end — multitasking dan editing video akan terasa berat.');
    }

    // 4. PSU tidak cukup
    if (psuWatt > 0 && tdp > 0 && tdp > psuWatt * 0.8) {
        issues.push(`Daya PSU (${psuWatt}W) mungkin tidak cukup untuk total konsumsi komponen (~${tdp}W). Risiko PC tidak stabil atau mati mendadak.`);
    }

    if (issues.length) {
        alert.classList.add('visible');
        msg.innerHTML = issues.map(i => `• ${i}`).join('<br>');
    } else {
        alert.classList.remove('visible');
    }
}

// ── Performance Test
function runPerformanceTest(buildScore) {
    document.getElementById('perfEmpty').style.display = 'none';
    document.getElementById('perfTabs').style.display  = 'flex';

    const list = document.getElementById('perfList');
    list.innerHTML = '';

    SOFTWARE_DATA.forEach(sw => {
        let status, badgeClass, barClass, noteText, pct;

        // ── Cek VRAM pakai data asli dari database
        const userVram = buildState.vram;
        const vramOk   = sw.req_vram_gb <= 0 || userVram >= sw.req_vram_gb;

        if (!vramOk) {
            status     = 'tidak';
            badgeClass = 'badge-tidak';
            barClass   = 'bar-tidak';
            noteText   = `VRAM tidak mencukupi — GPU kamu ${userVram}GB, butuh minimal ${sw.req_vram_gb}GB VRAM.`;
            pct        = Math.round((buildScore / sw.score_ultra) * 100);
        } else if (buildScore >= sw.score_ultra) {
            status     = 'ultra';
            badgeClass = 'badge-ultra';
            barClass   = 'bar-ultra';
            noteText   = buildOutputNote(sw, buildScore, 'ultra');
            pct        = 100;
        } else if (buildScore >= sw.score_recommended) {
            status     = 'layak';
            badgeClass = 'badge-layak';
            barClass   = 'bar-layak';
            noteText   = buildOutputNote(sw, buildScore, 'recommended');
            pct        = Math.round((buildScore / sw.score_ultra) * 100);
        } else if (buildScore >= sw.score_minimum) {
            status     = 'mungkin';
            badgeClass = 'badge-mungkin';
            barClass   = 'bar-mungkin';
            noteText   = buildOutputNote(sw, buildScore, 'minimum');
            pct        = Math.round((buildScore / sw.score_ultra) * 100);
        } else {
            status     = 'tidak';
            badgeClass = 'badge-tidak';
            barClass   = 'bar-tidak';
            noteText   = `Score tidak mencukupi. Minimal dibutuhkan: ${sw.score_minimum.toLocaleString('id')}`;
            pct        = Math.round((buildScore / sw.score_minimum) * 100);
        }

        pct = Math.min(pct, 100);

        const item = document.createElement('div');
        item.className   = 'perf-item visible';
        item.dataset.cat = sw.category;
        item.innerHTML   = `
            <div class="perf-item-header">
                <span class="perf-item-name">${escHtml(sw.name)}</span>
                <span class="badge ${badgeClass}">${statusLabel(status)}</span>
            </div>
            <div class="perf-score-info">
                Build score: ${buildScore.toLocaleString('id')}
                &nbsp;·&nbsp; Req. Recommended: ${sw.score_recommended.toLocaleString('id')}
            </div>
            <div class="perf-bar-wrap">
                <div class="perf-bar ${barClass}" style="width:${pct}%"></div>
            </div>
            <span class="perf-note">${noteText}</span>
        `;
        list.appendChild(item);
    });
}

// ── Estimasi output per software
function buildOutputNote(sw, score, tier) {
    if (!sw.unit_output) return tierDesc(tier);

    const unit  = sw.unit_output;
    const ratio = score / sw.score_ultra;

    if (unit === 'fps') {
        const baseFps = { ultra: 144, recommended: 85, minimum: 40 };
        const fps = Math.round(baseFps[tier] * (ratio * 1.2));
        if (tier === 'ultra')       return `Est. ${Math.min(fps,300)}+ FPS @ 1440p Ultra`;
        if (tier === 'recommended') return `Est. ${fps}–${fps+20} FPS @ 1080p High`;
        return `Est. ${fps}–${fps+15} FPS @ 1080p Low/Medium`;
    }
    if (unit === 'detik/frame') {
        const base = { ultra: 2, recommended: 5, minimum: 12 };
        const sec  = (base[tier] / ratio).toFixed(1);
        return `Est. render/frame: ~${sec} detik`;
    }
    if (unit === 'menit/render') {
        const base = { ultra: 3, recommended: 8, minimum: 20 };
        const min  = Math.round(base[tier] / ratio);
        return `Est. waktu render 1 menit video: ~${min} menit`;
    }
    if (unit === 'menit/tugas') {
        return tier === 'ultra' ? 'Sangat responsif, tidak ada lag' :
               tier === 'recommended' ? 'Berjalan lancar untuk semua tugas' :
               'Bisa digunakan, mungkin ada delay pada file besar';
    }
    if (unit === 'detik/gambar') {
        const base = { ultra: 3, recommended: 10, minimum: 30 };
        const sec  = Math.round(base[tier] / ratio);
        return `Est. generasi per gambar: ~${sec} detik`;
    }
    if (unit === 'token/detik') {
        const base = { ultra: 50, recommended: 20, minimum: 8 };
        const tok  = Math.round(base[tier] * ratio);
        return `Est. kecepatan: ~${tok} token/detik`;
    }

    return tierDesc(tier);
}

function tierDesc(tier) {
    if (tier === 'ultra')       return 'Berjalan maksimal, semua fitur aktif';
    if (tier === 'recommended') return 'Berjalan lancar tanpa kendala';
    return 'Bisa berjalan, namun mungkin ada kendala performa';
}

function statusLabel(s) {
    return { ultra:'Ultra', layak:'Layak · Recommended', mungkin:'Mungkin Bisa', tidak:'Tidak Layak' }[s] || s;
}

// ── Filter tab performa
function filterPerf(cat, btn) {
    document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    document.querySelectorAll('.perf-item').forEach(item => {
        item.classList.toggle('visible', cat === 'all' || item.dataset.cat === cat);
    });
}

// ── Helpers
function rupiahJS(n) {
    return 'Rp ' + parseInt(n).toLocaleString('id-ID');
}

function escHtml(str) {
    return str.replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;');
}
</script>

<script>
    const menu = document.querySelector('#mobile-menu');
    const navLinks = document.querySelector('#nav-links');

    menu.addEventListener('click', function() {
        menu.classList.toggle('is-active');
        navLinks.classList.toggle('active');
    });
</script>

<!-- FOOTER -->
<footer>
  <div class="footer-logo">
    <img src="/web-tierlist2/images/icon.png" alt="Logo" style="height:36px;">
    <h1>Budget2Build</h1>
  </div>
  <p>Dibuat oleh Bayu Alamsyah Pabarani &nbsp;·&nbsp; Inready Workgroup</p>
</footer>

</body>
</html>