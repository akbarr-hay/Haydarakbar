<?php

const JSON_FILE = __DIR__ . '/data_produk.json'; // ganti jika nama file berbeda
const PER_PAGE  = 15;

function e($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }

$q    = trim($_GET['q'] ?? '');
$page = max(1, (int)($_GET['page'] ?? 1));

$error = null;
$hasil = [];
$total = 0;

if ($q !== '') {
    if (!is_file(JSON_FILE)) {
        $error = 'File JSON tidak ditemukan: ' . basename(JSON_FILE);
    } else {
        $data = json_decode(file_get_contents(JSON_FILE), true);
        if (!is_array($data)) {
            $error = 'File JSON tidak valid.';
        } else {
            // Semua kata harus cocok (AND) pada plu / barcode / deskripsi
            $kata = preg_split('/\s+/', mb_strtolower($q));
            foreach ($data as $row) {
                $hay = mb_strtolower(($row['plu'] ?? '') . ' ' . ($row['barcode'] ?? '') . ' ' . ($row['deskripsi'] ?? ''));
                $ok = true;
                foreach ($kata as $k) {
                    if ($k !== '' && mb_strpos($hay, $k) === false) { $ok = false; break; }
                }
                if ($ok) $hasil[] = $row;
            }
            $total = count($hasil);
        }
    }
}

$totalPages = max(1, (int)ceil($total / PER_PAGE));
$page       = min($page, $totalPages);
$tampil     = array_slice($hasil, ($page - 1) * PER_PAGE, PER_PAGE);

function url(array $over = []): string {
    global $q, $page;
    return '?' . http_build_query(array_merge(['q' => $q, 'page' => $page], $over));
}
function rp($n): string { return number_format((float)$n, 0, ',', '.'); }
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>Cek Harga Produk</title>
<!-- Google Fonts: Inter & Source Serif 4 -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Source+Serif+4:opsz,wght@8..60,400;8..60,500;8..60,600&display=swap" rel="stylesheet">
<!-- html5-qrcode CDN -->
<script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
<style>
:root{
  --bg-color: #faf9f5;
  --card-bg: #ffffff;
  --border: #e8e6dc;
  --border-strong: #d6d3c4;
  --text-main: #29261b;
  --text-sub: #6f6d63;
  --accent: #c96442;
  --accent-hover: #b5573a;
  --accent-soft: #f4e9e2;
  --item-bg: #ffffff;
  --item-hover: #f5f4ee;
  --shadow: 0 1px 2px rgba(41, 38, 27, 0.04), 0 4px 16px rgba(41, 38, 27, 0.05);
  --shadow-hover: 0 8px 24px rgba(41, 38, 27, 0.08);
  --green: #3d7a4f;
  --green-bg: #e8f1ea;
  --red: #b3402a;
  --red-bg: #fbeae5;

  /* Skala responsif & kerapatan UI */
  --radius-lg: 1rem;
  --radius-md: 0.75rem;
  --radius-sm: 0.625rem;
  --space-card: clamp(1rem, 1.8vw, 1.25rem);
  --space-grid: clamp(0.875rem, 1.6vw, 1.125rem);
}

@media (prefers-color-scheme:dark){
  :root{
    --bg-color: #262624;
    --card-bg: #30302e;
    --border: #3d3d3a;
    --border-strong: #52514d;
    --text-main: #f0eee6;
    --text-sub: #a8a69b;
    --accent: #d97757;
    --accent-hover: #e48a6b;
    --accent-soft: #3d332e;
    --item-bg: #30302e;
    --item-hover: #3a3a37;
    --shadow: 0 1px 2px rgba(0, 0, 0, 0.24), 0 4px 16px rgba(0, 0, 0, 0.22);
    --shadow-hover: 0 8px 24px rgba(0, 0, 0, 0.34);
    --green: #8cc79c;
    --green-bg: #2c3a31;
    --red: #f0a28e;
    --red-bg: #43302b;
  }
}

html{
  font-size: clamp(15px, 0.9vw + 11px, 16.5px);
  text-size-adjust: 100%;
  -webkit-text-size-adjust: 100%;
}

*, *::before, *::after{
  box-sizing: border-box;
  margin: 0;
  padding: 0;
}

body{
  background-color: var(--bg-color);
  color: var(--text-main);
  font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
  line-height: 1.5;
  min-height: 100dvh;
  -webkit-font-smoothing: antialiased;
  -moz-osx-font-smoothing: grayscale;
}

.wrap{
  max-width: min(1140px, 100%);
  margin: 0 auto;
  padding: clamp(1.25rem, 3vw, 2.25rem) clamp(0.875rem, 2.5vw, 1.5rem) 4rem;
}

form.search{
  max-width: 46rem;
  margin: 0 auto 1rem;
  background: var(--item-bg);
  border: 1px solid var(--border);
  border-radius: var(--radius-lg);
  padding: 0.45rem 0.5rem 0.45rem 1rem;
  display: flex;
  gap: 0.5rem;
  align-items: center;
  box-shadow: var(--shadow);
  transition: border-color 0.2s ease, box-shadow 0.2s ease;
}

form.search:focus-within{
  border-color: var(--accent);
  box-shadow: 0 0 0 3px var(--accent-soft), var(--shadow);
}

form.search svg.search-icon{
  flex: none;
  width: 1.25rem;
  height: 1.25rem;
  color: var(--text-sub);
}

form.search input{
  flex: 1;
  min-width: 0;
  border: 0;
  outline: 0;
  background: transparent;
  color: var(--text-main);
  font: inherit;
  font-size: 1rem;
  line-height: 1.4;
  padding: 0.5rem 0.25rem;
}

form.search input::placeholder{
  color: var(--text-sub);
  opacity: 0.85;
}

button, .btn{
  font: inherit;
  font-weight: 500;
  cursor: pointer;
  border: 0;
  border-radius: var(--radius-sm);
  min-height: 2.75rem;
  min-width: 2.75rem;
  padding: 0.625rem 0.875rem;
  background: var(--accent);
  color: #fff;
  text-decoration: none;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 0.4rem;
  transition: background-color 0.15s ease, transform 0.12s ease;
  user-select: none;
}

button:hover, .btn:hover{
  background: var(--accent-hover);
}

button:active, .btn:active{
  transform: scale(0.98);
}

.hint{
  text-align: center;
  color: var(--text-sub);
  font-size: 0.875rem;
  line-height: 1.5;
  margin: 0.75rem auto 0;
  max-width: 36rem;
}

.grid{
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(min(100%, 19.5rem), 1fr));
  gap: var(--space-grid);
  margin-top: 1.5rem;
  align-items: stretch;
}

.card{
  background: var(--card-bg);
  border: 1px solid var(--border);
  border-radius: var(--radius-lg);
  padding: var(--space-card);
  display: flex;
  flex-direction: column;
  justify-content: space-between;
  gap: 0.85rem;
  height: 100%;
  text-align: left;
  box-shadow: var(--shadow);
  transition: transform 0.16s ease, box-shadow 0.16s ease, border-color 0.16s ease;
}

.card:hover{
  transform: translateY(-2px);
  box-shadow: var(--shadow-hover);
  border-color: var(--border-strong);
}

.card-body-row{
  display: flex;
  gap: 0.85rem;
  align-items: flex-start;
  justify-content: space-between;
}

.card-content{
  display: flex;
  flex-direction: column;
  gap: 0.375rem;
  text-align: left;
  flex: 1;
  min-width: 0;
}

.product-img{
  width: clamp(4.5rem, 6vw, 5.25rem);
  aspect-ratio: 1 / 1;
  height: auto;
  object-fit: contain;
  border-radius: var(--radius-md);
  background: var(--item-hover);
  flex: none;
  padding: 0.25rem;
  border: 1px solid var(--border);
}

.plu-text{
  color: var(--text-sub);
  font-size: 0.8125rem;
  letter-spacing: 0.02em;
  text-align: left;
  font-weight: 600;
  font-variant-numeric: tabular-nums;
}

.desk-text{
  font-family: 'Source Serif 4', Georgia, serif;
  font-size: clamp(1rem, 1.3vw, 1.125rem);
  font-weight: 500;
  line-height: 1.35;
  margin: 0;
  text-align: left;
  color: var(--text-main);
  overflow-wrap: anywhere;
}

.price-wrap{
  margin-top: 0.25rem;
  display: flex;
  flex-direction: column;
  gap: 0.125rem;
  font-variant-numeric: tabular-nums;
}

.price-normal{
  font-weight: 600;
  font-size: 0.95rem;
  text-align: left;
  color: var(--text-main);
}

.price-normal.has-promo{
  text-decoration: line-through;
  color: var(--text-sub);
  font-weight: 400;
  font-size: 0.8125rem;
}

.price-promo{
  color: var(--green);
  font-weight: 700;
  font-size: 1.0625rem;
  line-height: 1.25;
  text-align: left;
}

.promo-box{
  background: var(--accent-soft);
  border-radius: var(--radius-md);
  padding: 0.65rem 0.8rem;
  font-size: 0.8125rem;
  line-height: 1.45;
  text-align: left;
  border: 1px solid var(--border);
}

.promo-title{
  font-weight: 600;
  color: var(--accent);
  text-align: left;
  cursor: pointer;
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 0.5rem;
  min-height: 1.5rem;
  user-select: none;
}

.promo-arrow{
  font-size: 0.7rem;
  transition: transform 0.2s ease;
  display: inline-block;
}

.promo-title[aria-expanded="true"] .promo-arrow{
  transform: rotate(180deg);
}

.promo-content{
  display: none;
  margin-top: 0.5rem;
  padding-top: 0.5rem;
  border-top: 1px dashed var(--border-strong);
  color: var(--text-main);
}

.promo-content.show{
  display: block;
}

.empty{
  text-align: center;
  color: var(--text-sub);
  font-size: 0.95rem;
  padding: 3.5rem 1rem;
}

.error{
  max-width: 46rem;
  margin: 1.5rem auto;
  background: var(--red-bg);
  color: var(--red);
  font-size: 0.9rem;
  padding: 0.85rem 1rem;
  border-radius: var(--radius-md);
  border: 1px solid var(--border);
}

nav.pager{
  display: flex;
  flex-wrap: wrap;
  gap: 0.75rem;
  justify-content: center;
  align-items: center;
  margin-top: 2rem;
}

nav.pager a, nav.pager span.pager-btn{
  min-width: 5.5rem;
  min-height: 2.625rem;
  padding: 0 1rem;
  border-radius: var(--radius-sm);
  border: 1px solid var(--border);
  background: var(--card-bg);
  color: var(--text-main);
  text-decoration: none;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  font-size: 0.875rem;
  font-weight: 500;
  box-shadow: var(--shadow);
  transition: border-color 0.15s ease, color 0.15s ease;
}

nav.pager a:hover{
  border-color: var(--accent);
  color: var(--accent);
}

nav.pager .off{
  opacity: 0.4;
  pointer-events: none;
}

.pager-info{
  font-size: 0.875rem;
  color: var(--text-sub);
  padding: 0 0.25rem;
  font-variant-numeric: tabular-nums;
}

/* Scanner Modal Styling */
#scanner-container{
  display: none;
  position: fixed;
  inset: 0;
  width: 100%;
  height: 100dvh;
  background: rgba(24, 22, 16, 0.78);
  backdrop-filter: blur(4px);
  z-index: 9999;
  justify-content: center;
  align-items: center;
  flex-direction: column;
  gap: 0.875rem;
  padding: max(1rem, env(safe-area-inset-top)) max(1rem, env(safe-area-inset-right)) max(1rem, env(safe-area-inset-bottom)) max(1rem, env(safe-area-inset-left));
}

#reader{
  width: 100%;
  max-width: min(26rem, 94vw);
  background: var(--card-bg);
  border-radius: var(--radius-lg);
  overflow: hidden;
  border: 1px solid var(--border);
  box-shadow: var(--shadow-hover);
}

.scanner-close{
  background: var(--red);
  padding: 0.65rem 1.25rem;
}

.scanner-close:hover{
  filter: brightness(1.08);
  background: var(--red);
}
</style>
</head>
<body class="<?= $q !== '' ? 'has-q' : '' ?>">
<div class="wrap">
  <form class="search" id="searchForm" method="get" action="">
    <svg class="search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg>
    <input type="search" id="searchInput" name="q" value="<?= e($q) ?>" placeholder="Ketik PLU, Barcode, atau Nama Produk" autofocus autocomplete="off">
    <!-- Tombol Kamera untuk Scan Barcode -->
    <button type="button" id="btnScan" title="Scan Barcode" aria-label="Scan Barcode">
      <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/><circle cx="12" cy="13" r="4"/></svg>
    </button>
  </form>
  <?php if ($q === ''): ?>
    <p class="hint">Hasil akan tampil setelah melakukan pencarian atau scan barcode.</p>
  <?php endif; ?>

  <?php if ($error): ?>
    <div class="error"><?= e($error) ?></div>

  <?php elseif ($q !== ''): ?>
    <?php if ($total === 0): ?>
      <div class="empty">Tidak ada data yang cocok dengan “<?= e($q) ?>”.</div>
    <?php else: ?>
      <div class="grid">
      <?php foreach ($tampil as $r): ?>
        <?php 
          $plu         = $r['plu'] ?? '';
          $hargaNormal = (float)($r['harga_normal'] ?? 0);
          $hargaPromo  = isset($r['harga_promo']) ? (float)$r['harga_promo'] : $hargaNormal;
          $adaPromo    = ($hargaPromo > 0 && $hargaPromo != $hargaNormal);
          $dp          = $r['detail_promosi'] ?? [];
        ?>
        <article class="card">
          <div class="card-body-row">
            <div class="card-content">
              <div class="plu-text"><?= e($plu) ?></div>
              <h2 class="desk-text"><?= e($r['deskripsi'] ?? '') ?></h2>
              
              <div class="price-wrap">
                <div class="price-normal <?= $adaPromo ? 'has-promo' : '' ?>">
                  Rp <?= rp($hargaNormal) ?>
                </div>
                <?php if ($adaPromo): ?>
                  <div class="price-promo">
                    Rp <?= rp($hargaPromo) ?>
                  </div>
                <?php endif; ?>
              </div>
            </div>

            <!-- Gambar Produk (mengikuti PLU secara dinamis dengan referrerpolicy) -->
            <?php if (!empty($plu)): ?>
              <img src="https://cdn-klik.klikindomaret.com/klik-catalog/product/<?= e($plu) ?>_1.jpg" 
                   alt="<?= e($r['deskripsi'] ?? '') ?>" 
                   class="product-img" 
                   referrerpolicy="no-referrer"
                   onerror="this.style.display='none'">
            <?php endif; ?>
          </div>

          <?php if (!empty($dp)): ?>
            <div class="promo-box">
              <div class="promo-title" role="button" tabindex="0" aria-expanded="false" onclick="togglePromo(this)" onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();togglePromo(this);}">
                <span>Detail Promosi</span>
                <span class="promo-arrow">▼</span>
              </div>
              <div class="promo-content">
                <?php foreach ($dp as $p): ?>
                  <div style="text-align: left; margin-bottom: 0.35rem;">
                    <?= e($p['mekanisme'] ?? '') ?> 
                    <?php if (!empty($p['tanggal_awal']) && !empty($p['tanggal_akhir'])): ?>
                      <br><small style="color:var(--text-sub);">(<?= e($p['tanggal_awal']) ?> s.d. <?= e($p['tanggal_akhir']) ?>)</small>
                    <?php endif; ?>
                  </div>
                <?php endforeach; ?>
              </div>
            </div>
          <?php endif; ?>
        </article>
      <?php endforeach; ?>
      </div>

      <?php if ($totalPages > 1): ?>
      <nav class="pager" aria-label="Navigasi halaman">
        <?php if ($page > 1): ?>
          <a href="<?= e(url(['page' => $page - 1])) ?>">Prev</a>
        <?php else: ?>
          <span class="pager-btn off">Prev</span>
        <?php endif; ?>

        <span class="pager-info">
          Hal <?= $page ?> dari <?= $totalPages ?>
        </span>

        <?php if ($page < $totalPages): ?>
          <a href="<?= e(url(['page' => $page + 1])) ?>">Next</a>
        <?php else: ?>
          <span class="pager-btn off">Next</span>
        <?php endif; ?>
      </nav>
      <?php endif; ?>
    <?php endif; ?>
  <?php endif; ?>
</div>

<!-- Modal untuk Scanner Kamera (html5-qrcode) -->
<div id="scanner-container">
  <div id="reader"></div>
  <button type="button" class="scanner-close" id="btnCloseScanner">Tutup Kamera</button>
</div>

<script>
// Fungsi Toggle untuk Collapse/Tampilkan Detail Promosi
function togglePromo(element) {
  const content = element.nextElementSibling;
  const isOpen = content.classList.toggle('show');
  element.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
}

// Auto clear kotak pencarian setelah hasil muncul di halaman
window.addEventListener('DOMContentLoaded', () => {
  const searchInput = document.getElementById('searchInput');
  if (searchInput && searchInput.value !== '') {
    setTimeout(() => {
      searchInput.value = '';
    }, 200);
  }
});

// Integrasi html5-qrcode untuk Scan Barcode via Kamera
const btnScan = document.getElementById('btnScan');
const scannerContainer = document.getElementById('scanner-container');
const btnCloseScanner = document.getElementById('btnCloseScanner');
let html5QrCode = null;

btnScan.addEventListener('click', function() {
  scannerContainer.style.display = 'flex';
  html5QrCode = new Html5Qrcode("reader");
  
  html5QrCode.start(
    { facingMode: "environment" },
    {
      fps: 10,
      qrbox: { width: 250, height: 150 }
    },
    (decodedText) => {
      html5QrCode.stop().then(() => {
        scannerContainer.style.display = 'none';
        document.getElementById('searchInput').value = decodedText;
        document.getElementById('searchForm').submit();
      }).catch(err => {
        console.error("Gagal menghentikan scanner", err);
      });
    },
    () => {}
  ).catch(err => {
    console.error("Gagal memulai kamera:", err);
    alert("Gagal mengaktifkan kamera. Pastikan izin kamera diberikan.");
    scannerContainer.style.display = 'none';
  });
});

btnCloseScanner.addEventListener('click', function() {
  if (html5QrCode) {
    html5QrCode.stop().then(() => {
      scannerContainer.style.display = 'none';
    }).catch(() => {
      scannerContainer.style.display = 'none';
    });
  } else {
    scannerContainer.style.display = 'none';
  }
});
</script>
</body>
</html>