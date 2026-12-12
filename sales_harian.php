<?php 
$host = 'db.fr-roub1.bengt.wasmernet.com';
$port = '20184';
$dbname = 'db_dd989921';
$dbuser = 'user_2c44bd11';
$dbpass = 'pw_ZWDW5LkJVI1o1t14W7WV8svagYpsPgqV';

$pdo = null;
$db_error = null;
try {
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4", $dbuser, $dbpass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    $db_error = "Koneksi database gagal: " . $e->getMessage();
}

$bulan_names = [
    1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
    5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
    9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
];

$current_day = (int) date('j');
$current_month = (int) date('n');
$current_year = (int) date('Y');

$selected_bulan = isset($_REQUEST['bulan']) ? intval($_REQUEST['bulan']) : $current_month;
$selected_tahun = isset($_REQUEST['tahun']) ? intval($_REQUEST['tahun']) : $current_year;

$prev_bulan = $selected_bulan - 1;
$prev_tahun = $selected_tahun;
if ($prev_bulan < 1) {
    $prev_bulan = 12;
    $prev_tahun--;
}

if ($pdo && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'save_sales') {
    $target_spd = floatval(str_replace('.', '', $_POST['target_spd']));
    $target_akm_sales = floatval(str_replace('.', '', $_POST['target_akm_sales']));

    $stmt = $pdo->prepare("INSERT INTO sales_target (bulan, tahun, target_spd, target_akm_sales) 
                           VALUES (?, ?, ?, ?) 
                           ON DUPLICATE KEY UPDATE target_spd=?, target_akm_sales=?");
    $stmt->execute([$selected_bulan, $selected_tahun, $target_spd, $target_akm_sales, $target_spd, $target_akm_sales]);

    $stmt_daily = $pdo->prepare("INSERT INTO sales_daily (bulan, tahun, tgl, sales_harian, struk) 
                                 VALUES (?, ?, ?, ?, ?) 
                                 ON DUPLICATE KEY UPDATE sales_harian=?, struk=?");

    if (isset($_POST['daily']) && is_array($_POST['daily'])) {
        foreach ($_POST['daily'] as $tgl => $row) {
            $sales_raw = trim($row['sales']);
            $struk_raw = trim($row['struk']);

            if ($sales_raw !== '' || $struk_raw !== '') {
                $sales = floatval(str_replace('.', '', $sales_raw));
                $struk = floatval(str_replace('.', '', $struk_raw));
                $stmt_daily->execute([$selected_bulan, $selected_tahun, $tgl, $sales, $struk, $sales, $struk]);
            } else {
                $stmt_del = $pdo->prepare("DELETE FROM sales_daily WHERE bulan=? AND tahun=? AND tgl=?");
                $stmt_del->execute([$selected_bulan, $selected_tahun, $tgl]);
            }
        }
    }
}

$target_spd = 0;
$target_akm_sales = 0;
$current_daily = [];
$prev_daily_raw = [];

if ($pdo) {
    $stmt_target = $pdo->prepare("SELECT target_spd, target_akm_sales FROM sales_target WHERE bulan=? AND tahun=?");
    $stmt_target->execute([$selected_bulan, $selected_tahun]);
    $target = $stmt_target->fetch(PDO::FETCH_ASSOC);

    $target_spd = $target ? $target['target_spd'] : 0;
    $target_akm_sales = $target ? $target['target_akm_sales'] : 0;

    $stmt_daily_curr = $pdo->prepare("SELECT tgl, sales_harian, struk FROM sales_daily WHERE bulan=? AND tahun=?");
    $stmt_daily_curr->execute([$selected_bulan, $selected_tahun]);
    $current_daily = $stmt_daily_curr->fetchAll(PDO::FETCH_UNIQUE | PDO::FETCH_ASSOC);

    $stmt_prev = $pdo->prepare("SELECT tgl, sales_harian, struk FROM sales_daily WHERE bulan=? AND tahun=? ORDER BY tgl ASC");
    $stmt_prev->execute([$prev_bulan, $prev_tahun]);
    $prev_daily_raw = $stmt_prev->fetchAll(PDO::FETCH_UNIQUE | PDO::FETCH_ASSOC);
}

$data_prev = [];
$prev_akm_sales = 0;
$prev_akm_struk = 0;
for ($t = 1; $t <= 31; $t++) {
    if (isset($prev_daily_raw[$t])) {
        $prev_akm_sales += $prev_daily_raw[$t]['sales_harian'];
        $prev_akm_struk += $prev_daily_raw[$t]['struk'];
        $spd_p = $prev_akm_sales / $t;
        $std_p = $prev_akm_struk / $t;
        $apc2_p = ($std_p > 0) ? ($spd_p / $std_p) : 0;
        $data_prev[$t] = ['spd' => $spd_p, 'std' => $std_p, 'apc2' => $apc2_p];
    } else {
        $data_prev[$t] = ['spd' => 0, 'std' => 0, 'apc2' => 0];
    }
}

$num_days = (int) date('t', mktime(0, 0, 0, $selected_bulan, 1, $selected_tahun));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
    <title>Laporan Sales Harian</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Source+Serif+4:opsz,wght@8..60,400;8..60,500;8..60,600&display=swap" rel="stylesheet">

    <style>
        :root {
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
            --shadow: 0 1px 2px rgba(41, 38, 27, 0.04), 0 4px 16px rgba(41, 38, 27, 0.04);
        }

        @media (prefers-color-scheme: dark) {
            :root {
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
                --shadow: 0 1px 2px rgba(0, 0, 0, 0.2), 0 4px 16px rgba(0, 0, 0, 0.2);
            }
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            -webkit-tap-highlight-color: transparent;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background-color: var(--bg-color);
            min-height: 100vh;
            color: var(--text-main);
            -webkit-font-smoothing: antialiased;
            padding: 24px 16px;
        }

        .container {
            max-width: 1440px;
            width: 100%;
            margin: 0 auto;
        }

        .search-input {
            padding: 10px 14px;
            border: 1px solid var(--border-strong);
            border-radius: 10px;
            font-size: 14px;
            font-family: inherit;
            background-color: var(--item-bg);
            color: var(--text-main);
            box-sizing: border-box;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .search-input:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px var(--accent-soft);
        }

        .custom-select-wrapper {
            position: relative;
            display: inline-block;
        }

        .custom-select-wrapper select {
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
            background-color: var(--item-bg);
            border: 1px solid var(--border-strong);
            border-radius: 10px;
            padding: 9px 36px 9px 14px;
            font-size: 14px;
            font-weight: 500;
            font-family: inherit;
            color: var(--text-main);
            cursor: pointer;
            outline: none;
            box-shadow: var(--shadow);
            transition: all 0.2s ease;
        }

        .custom-select-wrapper select:focus,
        .custom-select-wrapper select:hover {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px var(--accent-soft);
        }

        .custom-select-wrapper::after {
            content: '';
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            width: 0;
            height: 0;
            border-left: 5px solid transparent;
            border-right: 5px solid transparent;
            border-top: 5px solid var(--text-sub);
            pointer-events: none;
        }

        .btn-submit {
            background-color: var(--accent);
            color: #ffffff;
            border: none;
            border-radius: 10px;
            padding: 11px 24px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            box-shadow: var(--shadow);
            transition: background 0.2s ease, transform 0.2s ease;
        }

        .btn-submit:hover {
            background-color: var(--accent-hover);
        }

        .btn-submit:active {
            transform: scale(0.99);
        }

        .btn-collapse {
            background-color: var(--item-bg);
            color: var(--text-sub);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 6px 12px;
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .btn-collapse:hover {
            background-color: var(--item-hover);
            color: var(--text-main);
            border-color: var(--border-strong);
        }

        .error {
            color: #e5534b;
            font-weight: 500;
            padding: 12px;
            background-color: rgba(229, 83, 75, 0.1);
            border: 1px solid rgba(229, 83, 75, 0.2);
            border-radius: 10px;
            text-align: center;
            font-size: 14px;
        }

        .sales-header-container {
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 24px;
        }

        .sales-title-header {
            font-family: 'Source Serif 4', Georgia, serif;
            font-size: 24px;
            font-weight: 500;
            color: var(--text-main);
            letter-spacing: -0.4px;
            text-align: center;
        }

        .target-section-sales {
            display: flex;
            flex-direction: column;
            gap: 16px;
            background-color: var(--card-bg);
            border-radius: 16px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: var(--shadow);
            border: 1px solid var(--border);
            transition: all 0.3s ease;
        }

        .target-section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .target-section-title {
            font-family: 'Source Serif 4', Georgia, serif;
            font-size: 18px;
            font-weight: 500;
            color: var(--text-main);
        }

        .target-section-content {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .target-section-sales.collapsed .target-section-content {
            display: none;
        }

        .target-inputs-sales {
            display: flex;
            flex-direction: column;
            gap: 12px;
            width: 100%;
        }

        @media (min-width: 640px) {
            .target-inputs-sales {
                flex-direction: row;
                width: 100%;
                align-items: center;
                gap: 16px;
            }
        }

        .form-group-sales {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            width: 100%;
            font-size: 14px;
            color: var(--text-sub);
        }

        @media (min-width: 640px) {
            .form-group-sales {
                width: auto;
                justify-content: start;
            }
        }

        .input-currency-sales {
            text-align: right !important;
            font-weight: 600;
            width: 160px;
        }

        .btn-sales-actions {
            display: flex;
            gap: 8px;
            align-items: center;
            justify-content: center;
            width: 100%;
            margin-bottom: 20px;
        }

        .table-container-sales {
            background-color: var(--card-bg);
            border-radius: 16px;
            overflow: auto;
            max-height: 70vh;
            -webkit-overflow-scrolling: touch;
            box-shadow: var(--shadow);
            border: 1px solid var(--border);
            width: 100%;
        }

        table.main-table-sales { 
            border-collapse: separate; 
            border-spacing: 0;
            width: 100%; 
            white-space: nowrap;
            font-size: 13px;
        }

        table.main-table-sales th, table.main-table-sales td { 
            border-right: 1px solid var(--border); 
            border-bottom: 1px solid var(--border); 
            padding: 10px 12px; 
            text-align: center; 
            vertical-align: middle;
        }

        table.main-table-sales tbody td.clickable-cell {
            cursor: pointer;
        }

        table.main-table-sales th { 
            background-color: var(--item-hover); 
            color: var(--text-main);
            font-weight: 600;
            font-size: 12px;
            letter-spacing: 0.3px;
            cursor: default;
            position: sticky;
            z-index: 10;
        }

        table.main-table-sales thead tr:nth-child(1) th {
            top: 0;
        }

        table.main-table-sales thead tr:nth-child(2) th {
            top: 38px;
        }

        table.main-table-sales tbody tr:hover {
            background-color: var(--item-hover);
        }

        table.main-table-sales tbody tr.row-hari-h {
            background-color: var(--accent-soft) !important;
        }

        table.main-table-sales td.tgl-col { 
            font-weight: 600;
            color: var(--text-main);
            background-color: var(--item-bg);
            cursor: pointer;
        }

        table.main-table-sales tr.row-hari-h td.tgl-col {
            background-color: var(--accent-soft) !important;
            color: var(--accent) !important;
        }

        .input-table-sales {
            width: 110px;
            padding: 6px 8px;
            border: 1px solid var(--border-strong);
            background-color: var(--item-bg);
            color: var(--text-main);
            border-radius: 6px;
            text-align: right;
            font-family: inherit;
            font-size: 13px;
        }

        .input-table-struk-sales {
            width: 70px;
            padding: 6px 8px;
            border: 1px solid var(--border-strong);
            background-color: var(--item-bg);
            color: var(--text-main);
            border-radius: 6px;
            text-align: right;
            font-family: inherit;
            font-size: 13px;
        }

        .col-struk-sales {
            width: 75px;
        }

        .badge-positive-sales { color: #2e8b57; font-weight: 600; }
        .badge-negative-sales { color: #e5534b; font-weight: 600; }

        .modal-overlay-sales {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(41, 38, 27, 0.45);
            backdrop-filter: blur(4px);
            -webkit-backdrop-filter: blur(4px);
            z-index: 9999;
            align-items: center;
            justify-content: center;
            padding: 16px;
        }

        .modal-overlay-sales.active {
            display: flex;
        }

        .modal-card-sales {
            background: var(--card-bg);
            border-radius: 20px;
            width: 100%;
            max-width: 340px;
            padding: 24px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
            border: 1px solid var(--border);
            transform: scale(0.95);
            transition: transform 0.2s ease;
            position: relative;
        }

        .modal-overlay-sales.active .modal-card-sales {
            transform: scale(1);
        }

        .btn-modal-close-x-sales {
            position: absolute;
            top: 16px;
            right: 16px;
            background: transparent;
            border: none;
            color: var(--text-sub);
            font-size: 20px;
            font-weight: 600;
            cursor: pointer;
            width: 32px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            transition: all 0.15s ease;
        }

        .btn-modal-close-x-sales:hover {
            background-color: var(--item-hover);
            color: var(--text-main);
        }

        .modal-body-sales {
            display: flex;
            flex-direction: column;
            gap: 16px;
            margin-top: 4px;
        }

        .modal-info-group-sales {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .modal-date-sales {
            font-family: 'Source Serif 4', Georgia, serif;
            font-size: 18px;
            font-weight: 500;
            color: var(--text-main);
        }

        .modal-col-name-sales {
            font-size: 12px;
            font-weight: 600;
            color: var(--accent);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .modal-value-display-sales {
            width: 100%;
            font-size: 22px;
            font-weight: 600;
            text-align: center;
            padding: 16px;
            background-color: var(--item-hover);
            border-radius: 12px;
            border: 1px solid var(--border);
            color: var(--text-main);
            word-break: break-all;
        }

        .modal-nav-sales {
            display: flex;
            gap: 8px;
        }

        .nav-btn-sales {
            flex: 1;
            background-color: var(--item-bg);
            color: var(--text-main);
            border: 1px solid var(--border-strong);
            height: 40px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.15s ease;
        }

        .nav-btn-sales:hover {
            background-color: var(--item-hover);
            border-color: var(--accent);
        }

        .toast-copy {
            position: fixed;
            bottom: 24px;
            left: 50%;
            transform: translateX(-50%);
            background: var(--text-main);
            color: var(--bg-color);
            padding: 10px 20px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 500;
            z-index: 10000;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.3s ease;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }

        .toast-copy.show {
            opacity: 1;
        }

        .loading-overlay-sales {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(41, 38, 27, 0.45);
            backdrop-filter: blur(4px);
            -webkit-backdrop-filter: blur(4px);
            z-index: 10001;
            align-items: center;
            justify-content: center;
            padding: 16px;
        }

        .loading-overlay-sales.active {
            display: flex;
        }

        .loading-card-sales {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 14px;
            min-width: 200px;
            padding: 28px 32px;
            background: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
            font-size: 14px;
            font-weight: 500;
            color: var(--text-main);
        }

        .spinner-sales {
            width: 44px;
            height: 44px;
            border: 4px solid var(--accent-soft);
            border-top-color: var(--accent);
            border-radius: 50%;
            animation: spin-sales 0.8s linear infinite;
        }

        @keyframes spin-sales {
            to { transform: rotate(360deg); }
        }

        .btn-submit:disabled {
            opacity: 0.7;
            cursor: wait;
        }
    </style>
</head>
<body>

    <div class="container">
        <?php if ($db_error): ?>
            <p class="error"><?= htmlspecialchars($db_error) ?></p>
        <?php else: ?>
            <div class="sales-header-container">
                <div class="sales-title-header">SALES BULAN <?= strtoupper($bulan_names[$selected_bulan]) . " " . $selected_tahun ?></div>
            </div>

            <form method="POST" action="" id="formSaveSales">
                <input type="hidden" name="action" value="save_sales">
                <input type="hidden" name="bulan" value="<?= $selected_bulan ?>">
                <input type="hidden" name="tahun" value="<?= $selected_tahun ?>">
                
                <div class="target-section-sales collapsed" id="targetContainerSales">
                    <div class="target-section-header">
                        <span class="target-section-title">Pengaturan Periode & Target</span>
                        <button type="button" class="btn-collapse" id="btnToggleCollapse">
                            <span id="collapseIcon">&#9660;</span>
                            <span id="collapseText">Tampilkan</span>
                        </button>
                    </div>

                    <div class="target-section-content">
                        <div class="form-group-sales">
                            <label>Pilih Periode:</label>
                            <div style="display: flex; gap: 8px;">
                                <div class="custom-select-wrapper">
                                    <select name="bulan" form="form_filter_sales" onchange="document.getElementById('form_filter_sales').submit();">
                                        <?php foreach ($bulan_names as $m_num => $m_name): ?>
                                            <option value="<?= $m_num ?>" <?= $m_num === $selected_bulan ? 'selected' : '' ?>><?= $m_name ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="custom-select-wrapper">
                                    <select name="tahun" form="form_filter_sales" onchange="document.getElementById('form_filter_sales').submit();">
                                        <?php for ($y = 2025; $y <= 2030; $y++): ?>
                                            <option value="<?= $y ?>" <?= $y === $selected_tahun ? 'selected' : '' ?>><?= $y ?></option>
                                        <?php endfor; ?>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="target-inputs-sales">
                            <div class="form-group-sales">
                                <label>Target SPD:</label>
                                <input type="text" id="target_spd_input" class="input-currency-sales number-only-sales search-input" name="target_spd" value="<?= number_format($target_spd, 0, ',', '.') ?>">
                            </div>
                            <div class="form-group-sales">
                                <label>Target Akm Sales:</label>
                                <input type="text" id="target_akm_sales_input" class="input-currency-sales number-only-sales search-input" name="target_akm_sales" value="<?= number_format($target_akm_sales, 0, ',', '.') ?>">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="btn-sales-actions">
                    <button type="submit" class="btn-submit" id="btnSaveSales">Simpan Data</button>
                </div>

                <div class="table-container-sales" id="tableContainerSales">
                    <table class="main-table-sales" id="dataTableSales" data-bulan="<?= htmlspecialchars($bulan_names[$selected_bulan]) ?>" data-tahun="<?= $selected_tahun ?>">
                        <thead>
                            <tr>
                                <th rowspan="2">TGL</th>
                                <th rowspan="2">SALES HARIAN</th>
                                <th rowspan="2" class="col-struk-sales">STRUK</th>
                                <th rowspan="2">APC 1</th>
                                <th rowspan="2">AKM SALES</th>
                                <th rowspan="2">AKM STRUK</th>
                                <th rowspan="2">SPD</th>
                                <th rowspan="2">STD</th>
                                <th rowspan="2">APC 2</th>
                                <th colspan="2">% ACHIEVEMENT</th>
                                <th colspan="3">GROWTH (%) vs <?= strtoupper($bulan_names[$prev_bulan]) ?></th>
                            </tr>
                            <tr>
                                <th>% ACH AKM SALES</th>
                                <th>% ACH SPD</th>
                                <th>GROWTH SPD</th>
                                <th>GROWTH STD</th>
                                <th>GROWTH APC</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $akm_sales = 0;
                            $akm_struk = 0;

                            for ($tgl = 1; $tgl <= $num_days; $tgl++): 
                                $is_today = ($tgl === $current_day && $selected_bulan === $current_month && $selected_tahun === $current_year);
                                $has_data = isset($current_daily[$tgl]);
                                $sales_harian = $has_data ? floatval($current_daily[$tgl]['sales_harian']) : 0;
                                $struk = $has_data ? floatval($current_daily[$tgl]['struk']) : 0;

                                if ($has_data) {
                                    $akm_sales += $sales_harian;
                                    $akm_struk += $struk;

                                    $apc1 = ($struk > 0) ? ($sales_harian / $struk) : 0;
                                    $spd  = $akm_sales / $tgl;
                                    $std  = $akm_struk / $tgl;
                                    $apc2 = ($std > 0) ? ($spd / $std) : 0;

                                    $pct_akm_sales = ($target_akm_sales > 0) ? (100 / $target_akm_sales * $akm_sales) : 0;
                                    $pct_spd       = ($target_spd > 0) ? (100 / $target_spd * $spd) : 0;

                                    $prev_spd  = $data_prev[$tgl]['spd'];
                                    $prev_std  = $data_prev[$tgl]['std'];
                                    $prev_apc2 = $data_prev[$tgl]['apc2'];

                                    $growth_spd = ($prev_spd > 0) ? (($spd - $prev_spd) / $prev_spd * 100) : 0;
                                    $growth_std = ($prev_std > 0) ? (($std - $prev_std) / $prev_std * 100) : 0;
                                    $growth_apc = ($prev_apc2 > 0) ? (($apc2 - $prev_apc2) / $prev_apc2 * 100) : 0;
                                }
                            ?>
                            <tr data-tgl="<?= $tgl ?>" <?= $is_today ? 'id="rowHariH" class="row-hari-h"' : '' ?>>
                                <td class="tgl-col" onclick="copySalesRowData(<?= $tgl ?>)"><?= $tgl ?></td>
                                <td>
                                    <input type="text" class="input-table-sales number-only-sales" name="daily[<?= $tgl ?>][sales]" value="<?= $has_data ? number_format($sales_harian, 0, ',', '.') : '' ?>">
                                </td>
                                <td class="col-struk-sales">
                                    <input type="text" class="input-table-struk-sales number-only-sales" name="daily[<?= $tgl ?>][struk]" value="<?= $has_data ? number_format($struk, 0, ',', '.') : '' ?>">
                                </td>
                                <td class="clickable-cell"><?= $has_data && $apc1 > 0 ? number_format($apc1, 0, ',', '.') : '-' ?></td>
                                <td class="clickable-cell"><?= $has_data && $akm_sales > 0 ? number_format($akm_sales, 0, ',', '.') : '-' ?></td>
                                <td class="clickable-cell"><?= $has_data && $akm_struk > 0 ? number_format($akm_struk, 0, ',', '.') : '-' ?></td>
                                <td class="clickable-cell"><?= $has_data && $spd > 0 ? number_format($spd, 0, ',', '.') : '-' ?></td>
                                <td class="clickable-cell"><?= $has_data && $std > 0 ? number_format($std, 0, ',', '.') : '-' ?></td>
                                <td class="clickable-cell"><?= $has_data && $apc2 > 0 ? number_format($apc2, 0, ',', '.') : '-' ?></td>
                                <td class="clickable-cell"><?= $has_data && $akm_sales > 0 ? round($pct_akm_sales) . '%' : '-' ?></td>
                                <td class="clickable-cell"><?= $has_data && $spd > 0 ? number_format($pct_spd, 1, ',', '.') . '%' : '-' ?></td>
                                
                                <td class="clickable-cell <?= $has_data ? ($growth_spd >= 0 ? 'badge-positive-sales' : 'badge-negative-sales') : '' ?>">
                                    <?= $has_data ? number_format($growth_spd, 1, ',', '.') . '%' : '-' ?>
                                </td>
                                <td class="clickable-cell <?= $has_data ? ($growth_std >= 0 ? 'badge-positive-sales' : 'badge-negative-sales') : '' ?>">
                                    <?= $has_data ? number_format($growth_std, 1, ',', '.') . '%' : '-' ?>
                                </td>
                                <td class="clickable-cell <?= $has_data ? ($growth_apc >= 0 ? 'badge-positive-sales' : 'badge-negative-sales') : '' ?>">
                                    <?= $has_data ? number_format($growth_apc, 1, ',', '.') . '%' : '-' ?>
                                </td>
                            </tr>
                            <?php endfor; ?>
                        </tbody>
                    </table>
                </div>
            </form>
            
            <form id="form_filter_sales" method="GET" action="" style="display:none;"></form>
        <?php endif; ?>
    </div>

    <div class="modal-overlay-sales" id="viewModalSales">
        <div class="modal-card-sales">
            <button type="button" class="btn-modal-close-x-sales" id="btnModalCloseXSales">&times;</button>
            <div class="modal-body-sales">
                <div class="modal-info-group-sales">
                    <span class="modal-date-sales" id="modalDateSales">TANGGAL 1</span>
                    <span class="modal-col-name-sales" id="modalColNameSales">COLUMNS</span>
                </div>
                <div class="modal-value-display-sales" id="modalValueDisplaySales">-</div>
                <div class="modal-nav-sales">
                    <button type="button" class="nav-btn-sales" id="btnPrevSales">&lt;</button>
                    <button type="button" class="nav-btn-sales" id="btnNextSales">&gt;</button>
                </div>
            </div>
        </div>
    </div>

    <div class="toast-copy" id="toastCopy">Teks laporan berhasil disalin!</div>

    <div class="loading-overlay-sales" id="loadingOverlaySales" role="status">
        <div class="loading-card-sales">
            <div class="spinner-sales"></div>
            <span>Menyimpan data...</span>
        </div>
    </div>

    <script>
        const formSaveSales = document.getElementById('formSaveSales');
        const btnSaveSales = document.getElementById('btnSaveSales');
        const loadingOverlaySales = document.getElementById('loadingOverlaySales');

        function setLoadingSales(isLoading) {
            loadingOverlaySales.classList.toggle('active', isLoading);
            if (btnSaveSales) {
                btnSaveSales.disabled = isLoading;
                btnSaveSales.textContent = isLoading ? 'Menyimpan...' : 'Simpan Data';
            }
        }

        if (formSaveSales) {
            formSaveSales.addEventListener('submit', function(e) {
                // Cegah data terkirim dua kali
                if (btnSaveSales.disabled) {
                    e.preventDefault();
                    return;
                }
                setLoadingSales(true);
            });
        }

        // Hilangkan loading jika halaman dibuka lagi lewat tombol Back
        window.addEventListener('pageshow', function() {
            setLoadingSales(false);
        });
    </script>

    <script>
        window.addEventListener('DOMContentLoaded', function() {
            const rowHariH = document.getElementById('rowHariH');
            const tableContainer = document.getElementById('tableContainerSales');
            if (rowHariH && tableContainer) {
                rowHariH.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        });

        document.querySelectorAll('.number-only-sales').forEach(function(input) {
            input.addEventListener('input', function() {
                let value = this.value.replace(/\D/g, '');
                if (value !== '') {
                    this.value = new Intl.NumberFormat('id-ID').format(value);
                } else {
                    this.value = '';
                }
            });
        });

        const btnToggleCollapse = document.getElementById('btnToggleCollapse');
        const targetContainerSales = document.getElementById('targetContainerSales');
        const collapseIcon = document.getElementById('collapseIcon');
        const collapseText = document.getElementById('collapseText');

        if (btnToggleCollapse && targetContainerSales) {
            btnToggleCollapse.addEventListener('click', function() {
                targetContainerSales.classList.toggle('collapsed');
                if (targetContainerSales.classList.contains('collapsed')) {
                    collapseIcon.innerHTML = '&#9660;';
                    collapseText.textContent = 'Tampilkan';
                } else {
                    collapseIcon.innerHTML = '&#9650;';
                    collapseText.textContent = 'Sembunyikan';
                }
            });
        }

        const columnHeadersSales = [
            "TGL",
            "SALES HARIAN",
            "STRUK",
            "APC 1",
            "AKM SALES",
            "AKM STRUK",
            "SPD",
            "STD",
            "APC 2",
            "% ACH AKM SALES",
            "% ACH SPD",
            "GROWTH SPD",
            "GROWTH STD",
            "GROWTH APC"
        ];

        let currentCellSales = null;
        const modalSales = document.getElementById('viewModalSales');
        const modalColNameSales = document.getElementById('modalColNameSales');
        const modalDateSales = document.getElementById('modalDateSales');
        const modalValueDisplaySales = document.getElementById('modalValueDisplaySales');

        function getCellValueSales(td) {
            const input = td.querySelector('input');
            if (input) {
                return input.value.trim() !== '' ? input.value : '-';
            }
            return td.textContent.trim();
        }

        function openModalForCellSales(td) {
            currentCellSales = td;
            const colIndex = td.cellIndex;
            const tr = td.parentElement;
            const tgl = tr.querySelector('.tgl-col').textContent.trim();
            
            if (modalDateSales) modalDateSales.textContent = 'TANGGAL ' + tgl;
            if (modalColNameSales) modalColNameSales.textContent = columnHeadersSales[colIndex] || 'INFORMASI';
            if (modalValueDisplaySales) modalValueDisplaySales.textContent = getCellValueSales(td);
            
            if (modalSales) modalSales.classList.add('active');
        }

        document.querySelectorAll('#dataTableSales tbody td.clickable-cell').forEach(function(td) {
            td.addEventListener('click', function(e) {
                openModalForCellSales(this);
            });
        });

        const btnCloseSales = document.getElementById('btnModalCloseXSales');
        if (btnCloseSales) {
            btnCloseSales.addEventListener('click', function() {
                if (modalSales) modalSales.classList.remove('active');
            });
        }

        if (modalSales) {
            modalSales.addEventListener('click', function(e) {
                if (e.target === modalSales) {
                    modalSales.classList.remove('active');
                }
            });
        }

        function navigateColumnSales(direction) {
            if (!currentCellSales) return;
            
            const tr = currentCellSales.parentElement;
            const totalCols = columnHeadersSales.length;
            let newColIndex = currentCellSales.cellIndex + direction;
            
            while (newColIndex >= 0 && newColIndex < totalCols) {
                const candidateTd = tr.cells[newColIndex];
                if (candidateTd.classList.contains('clickable-cell')) {
                    openModalForCellSales(candidateTd);
                    return;
                }
                newColIndex += direction;
            }
        }

        const btnPrevSales = document.getElementById('btnPrevSales');
        if (btnPrevSales) {
            btnPrevSales.addEventListener('click', function() {
                navigateColumnSales(-1);
            });
        }

        const btnNextSales = document.getElementById('btnNextSales');
        if (btnNextSales) {
            btnNextSales.addEventListener('click', function() {
                navigateColumnSales(1);
            });
        }

        function showToastCopy() {
            const toast = document.getElementById('toastCopy');
            if (toast) {
                toast.classList.add('show');
                setTimeout(() => {
                    toast.classList.remove('show');
                }, 2000);
            }
        }

        function formatGrowthVal(valStr) {
            valStr = valStr.trim();
            if (valStr === '' || valStr === '-') return '-';
            if (!valStr.startsWith('+') && !valStr.startsWith('-')) {
                const num = parseFloat(valStr.replace(',', '.'));
                if (!isNaN(num) && num > 0) {
                    return '+' + valStr;
                }
            }
            return valStr;
        }

        function copySalesRowData(targetTgl) {
            const table = document.getElementById('dataTableSales');
            if (!table) return;

            const bulan = table.getAttribute('data-bulan') || '';
            const tahun = table.getAttribute('data-tahun') || '';

            const targetSpd = document.getElementById('target_spd_input') ? document.getElementById('target_spd_input').value.trim() : '0';
            const targetSales = document.getElementById('target_akm_sales_input') ? document.getElementById('target_akm_sales_input').value.trim() : '0';

            let listRows = [];
            let targetRowData = null;

            const trs = table.querySelectorAll('tbody tr');
            trs.forEach(tr => {
                const tgl = parseInt(tr.getAttribute('data-tgl'));
                if (tgl <= targetTgl) {
                    const salesInput = tr.querySelector('input[name*="[sales]"]');
                    const strukInput = tr.querySelector('input[name*="[struk]"]');

                    const salesVal = salesInput ? salesInput.value.trim() : '';
                    const strukVal = strukInput ? strukInput.value.trim() : '';

                    if (salesVal !== '' || strukVal !== '') {
                        const cells = tr.cells;
                        const apc1Val = cells[3] ? cells[3].textContent.trim() : '-';
                        listRows.push(`${tgl}. ${salesVal}_${strukVal}_${apc1Val}`);
                    }

                    if (tgl === targetTgl) {
                        const cells = tr.cells;
                        targetRowData = {
                            spd: cells[6] ? cells[6].textContent.trim() : '-',
                            std: cells[7] ? cells[7].textContent.trim() : '-',
                            apc2: cells[8] ? cells[8].textContent.trim() : '-',
                            achAkmSales: cells[9] ? cells[9].textContent.trim() : '-',
                            achSpd: cells[10] ? cells[10].textContent.trim() : '-',
                            growthSpd: cells[11] ? cells[11].textContent.trim() : '-',
                            growthStd: cells[12] ? cells[12].textContent.trim() : '-',
                            growthApc: cells[13] ? cells[13].textContent.trim() : '-'
                        };
                    }
                }
            });

            if (!targetRowData) return;

            const textOutput = `Laporan sales 
BULAN : ${bulan} ${tahun}
TOKO. :  F8YF/GRAND MUTIARA

Tgl_sales_struk_apc
  
${listRows.join('\n')}

Spd : ${targetRowData.spd}
Std  : ${targetRowData.std}
Apc : ${targetRowData.apc2}

Target Spd : ${targetSpd}
Target ttl sales : ${targetSales}

Growth : Spd : ${formatGrowthVal(targetRowData.growthSpd)}
                 Std : ${formatGrowthVal(targetRowData.growthStd)}
                Apc : ${formatGrowthVal(targetRowData.growthApc)}

Achv Target Spd : ${targetRowData.achSpd}
Achv Target sales : ${targetRowData.achAkmSales}`;

            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(textOutput).then(() => {
                    showToastCopy();
                }).catch(err => {
                    fallbackCopyText(textOutput);
                });
            } else {
                fallbackCopyText(textOutput);
            }
        }

        function fallbackCopyText(text) {
            const textArea = document.createElement("textarea");
            textArea.value = text;
            textArea.style.top = "0";
            textArea.style.left = "0";
            textArea.style.position = "fixed";
            document.body.appendChild(textArea);
            textArea.focus();
            textArea.select();
            try {
                document.execCommand('copy');
                showToastCopy();
            } catch (err) {
                console.error('Fallback copy failed', err);
            }
            document.body.removeChild(textArea);
        }
    </script>

</body>
</html>
