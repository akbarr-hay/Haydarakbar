<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'upload_db') {
    header('Content-Type: application/json');

    $host   = 'db.fr-roub1.bengt.wasmernet.com';
    $port   = '20184';
    $dbname = 'stock_opname';
    $dbuser = 'user_a2e7c23a';
    $dbpass = 'pw_XVc32h58LGUKszLr1XCGg8R8FVDzTAcy';

    try {
        $pdo = new PDO("mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4", $dbuser, $dbpass, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]);

        $items = isset($_POST['items']) ? json_decode($_POST['items'], true) : [];
        $account = isset($_POST['account']) ? $_POST['account'] : 'SSL';

        if (empty($items)) {
            echo json_encode(['success' => false, 'message' => 'Tidak ada data item untuk diupload.']);
            exit;
        }

        $sql = "INSERT INTO hasil_stock_opname 
                (akun, nama_rak, noshelf, kirikanan, plumd, deskripsi, harga, qty_lpp, stok_fisik, selisih, total_harga_selisih) 
                VALUES 
                (:akun, :nama_rak, :noshelf, :kirikanan, :plumd, :deskripsi, :harga, :qty_lpp, :stok_fisik, :selisih, :total_harga_selisih)";

        $stmt = $pdo->prepare($sql);
        $pdo->beginTransaction();

        foreach ($items as $item) {
            $stmt->execute([
                ':akun'                => $account,
                ':nama_rak'            => isset($item['nama_rak']) ? $item['nama_rak'] : '',
                ':noshelf'             => isset($item['noshelf']) ? $item['noshelf'] : '',
                ':kirikanan'           => isset($item['kirikanan']) ? $item['kirikanan'] : '',
                ':plumd'               => isset($item['plumd']) ? $item['plumd'] : '',
                ':deskripsi'           => isset($item['deskripsi']) ? $item['deskripsi'] : '',
                ':harga'               => isset($item['harga']) ? floatval($item['harga']) : 0,
                ':qty_lpp'             => isset($item['qty_lpp']) ? intval($item['qty_lpp']) : 0,
                ':stok_fisik'          => isset($item['stok_fisik']) ? intval($item['stok_fisik']) : 0,
                ':selisih'             => isset($item['selisih']) ? intval($item['selisih']) : 0,
                ':total_harga_selisih' => isset($item['total_harga_selisih']) ? floatval($item['total_harga_selisih']) : 0
            ]);
        }

        $pdo->commit();
        echo json_encode(['success' => true, 'message' => 'Data berhasil disimpan ke database MySQL!']);

    } catch (Exception $e) {
        if (isset($pdo) && $pdo->inTransaction()) {
            $pdo->rollBack();
        }
        echo json_encode(['success' => false, 'message' => 'Gagal DB: ' . $e->getMessage()]);
    }
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'get_admin_database_data') {
    header('Content-Type: application/json');

    $host   = 'db.fr-roub1.bengt.wasmernet.com';
    $port   = '20184';
    $dbname = 'stock_opname';
    $dbuser = 'user_a2e7c23a';
    $dbpass = 'pw_XVc32h58LGUKszLr1XCGg8R8FVDzTAcy';

    try {
        $pdo = new PDO("mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4", $dbuser, $dbpass, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]);

        $stmt = $pdo->query("SELECT * FROM hasil_stock_opname WHERE selisih != 0 ORDER BY created_at DESC, id DESC");
        $rows = $stmt->fetchAll();

        echo json_encode(['success' => true, 'data' => $rows]);

    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Gagal mengambil data DB: ' . $e->getMessage()]);
    }
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete_item_db') {
    header('Content-Type: application/json');

    $host   = 'db.fr-roub1.bengt.wasmernet.com';
    $port   = '20184';
    $dbname = 'stock_opname';
    $dbuser = 'user_a2e7c23a';
    $dbpass = 'pw_XVc32h58LGUKszLr1XCGg8R8FVDzTAcy';

    try {
        $pdo = new PDO("mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4", $dbuser, $dbpass, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]);

        $plumd = isset($_POST['plumd']) ? trim($_POST['plumd']) : '';

        if (empty($plumd)) {
            echo json_encode(['success' => false, 'message' => 'PLU tidak boleh kosong.']);
            exit;
        }

        $sql = "DELETE FROM hasil_stock_opname WHERE plumd = :plumd";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':plumd' => $plumd
        ]);

        $deletedCount = $stmt->rowCount();

        echo json_encode([
            'success' => true, 
            'message' => "Berhasil menghapus seluruh data PLU ($plumd) sebanyak $deletedCount baris dari database."
        ]);

    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Gagal menghapus data: ' . $e->getMessage()]);
    }
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>STOCK OPNAME</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Source+Serif+4:opsz,wght@8..60,400;8..60,500;8..60,600&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://unpkg.com/html5-qrcode"></script>
    <script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>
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
            --footer-height: 44px;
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
            font-size: 14px;
        }

        html, body {
            height: 100%;
            width: 100%;
            overflow: hidden;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            background-color: var(--bg-color);
            color: var(--text-main);
            -webkit-font-smoothing: antialiased;
        }

        .wrapper {
            position: fixed;
            top: 0;
            bottom: var(--footer-height);
            left: 0;
            right: 0;
            overflow: hidden;
        }

        footer.bottom-footer {
            height: var(--footer-height);
            background-color: var(--card-bg);
            border-top: 1px solid var(--border);
            color: var(--text-main);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 4px 12px;
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            z-index: 1001;
            box-shadow: 0 -2px 10px rgba(41, 38, 27, 0.06);
        }

        .footer-menu-wrapper {
            width: 100%;
            max-width: 800px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .footer-menu-label {
            font-size: 12px;
            font-weight: 600;
            color: var(--text-sub);
            white-space: nowrap;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .footer-menu-select {
            flex: 1;
            font-size: 13px;
            font-weight: 600;
            padding: 6px 10px;
            border: 1px solid var(--border-strong);
            border-radius: 8px;
            background-color: var(--bg-color);
            color: var(--text-main);
            outline: none;
            cursor: pointer;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .footer-menu-select:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 2px var(--accent-soft);
        }

        .content {
            height: 100%;
            padding: 8px 8px;
            overflow-y: auto;
            overflow-x: hidden;
            -webkit-overflow-scrolling: touch;
            position: relative;
            max-width: 800px;
            margin: 0 auto;
        }

        .card {
            background: var(--card-bg);
            border-radius: 15px;
            box-shadow: var(--shadow);
            border: 1px solid var(--border);
            padding: 20px;
            width: 100%;
            margin-bottom: 16px;
        }

        .card-laporan {
            display: flex;
            flex-direction: column;
            height: 100%;
            padding: 16px;
            margin-bottom: 0;
            background: var(--card-bg);
            border-radius: 16px;
            box-shadow: var(--shadow);
            border: 1px solid var(--border);
        }

        .view-section {
            display: none;
            opacity: 0;
            transform: translateY(8px);
            transition: opacity 0.25s ease, transform 0.25s ease;
        }

        .view-section.active {
            display: block;
            opacity: 1;
            transform: translateY(0);
        }

        #sectionLaporan.active, #sectionHasilAkhir.active, #sectionAdminDB.active, #sectionUploadSelisihPLU.active {
            display: block;
            height: 100%;
            opacity: 1;
            transform: translateY(0);
        }

        .form-box {
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .form-box label {
            font-size: 13px;
            font-weight: 600;
            color: var(--text-main);
        }

        .form-box input[type="file"], .form-box select, .form-box input[type="text"], .search-input, .textarea-custom {
            font-size: 14px;
            padding: 12px 14px;
            border: 1px solid var(--border-strong);
            border-radius: 10px;
            background: var(--bg-color);
            width: 100%;
            color: var(--text-main);
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .form-box input[type="file"]:focus, .form-box select:focus, .form-box input[type="text"]:focus, .search-input:focus, .textarea-custom:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px var(--accent-soft);
        }

        .textarea-custom {
            resize: vertical;
            min-height: 80px;
            font-family: monospace;
        }

        .laporan-header-actions {
            display: flex;
            gap: 8px;
            margin-bottom: 12px;
            flex-shrink: 0;
        }

        .btn-laporan-action {
            flex: 1;
            background-color: var(--card-bg);
            color: var(--accent);
            border: 1px solid var(--border-strong);
            padding: 10px 12px;
            border-radius: 10px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            transition: all 0.2s;
            box-shadow: var(--shadow);
        }

        .btn-laporan-action:hover {
            background-color: var(--accent-soft);
            border-color: var(--accent);
        }

        .search-box-container {
            margin-top: 12px;
            flex-shrink: 0;
            display: flex;
            gap: 8px;
            align-items: center;
        }

        .search-input-wrapper {
            position: relative;
            flex: 1;
        }

        .search-input {
            cursor: text;
            padding-left: 38px !important;
            border-radius: 10px !important;
        }

        .search-icon-inside {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-sub);
            width: 18px;
            height: 18px;
            pointer-events: none;
        }

        .btn-scan-camera, .btn-refresh-search {
            background-color: var(--accent);
            color: white;
            border: none;
            padding: 12px 14px;
            border-radius: 10px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background-color 0.2s;
            flex-shrink: 0;
        }

        .btn-scan-camera:hover, .btn-refresh-search:hover {
            background-color: var(--accent-hover);
        }

        .action-bar-hasil {
            display: flex;
            justify-content: center;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 12px;
            flex-shrink: 0;
        }

        .btn-copy-data, .btn-export-excel, .btn-upload-db, .btn-reset-data {
            background-color: var(--accent);
            color: white;
            border: none;
            padding: 10px 14px;
            border-radius: 10px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 6px;
            transition: background-color 0.2s;
            box-shadow: var(--shadow);
        }

        .btn-copy-data:hover, .btn-export-excel:hover, .btn-upload-db:hover, .btn-reset-data:hover {
            background-color: var(--accent-hover);
        }

        .btn-export-excel {
            background-color: #2e7d32;
        }
        .btn-export-excel:hover {
            background-color: #1b5e20;
        }

        .btn-upload-db {
            background-color: #2e7d32;
        }
        .btn-upload-db:hover {
            background-color: #1b5e20;
        }

        .btn-reset-data {
            background-color: #d9534f;
        }
        .btn-reset-data:hover {
            background-color: #c9302c;
        }

        .btn-delete-row {
            background-color: #d9534f;
            color: white;
            border: none;
            padding: 6px 10px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 11px;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 4px;
            transition: background-color 0.2s;
        }
        .btn-delete-row:hover {
            background-color: #c9302c;
        }

        .download-box {
            background-color: var(--bg-color);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 14px;
            margin-bottom: 8px;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .download-box-head {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            font-weight: 600;
            color: var(--text-main);
        }

        .download-url-pill {
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-size: 11px;
            color: var(--text-main);
            background: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 7px 10px;
            word-break: break-all;
        }

        .wifi-note {
            font-size: 12px;
            color: var(--accent);
            font-weight: 500;
        }

        .btn-submit {
            background-color: var(--accent);
            color: white;
            border: none;
            padding: 12px;
            font-size: 14px;
            border-radius: 10px;
            cursor: pointer;
            font-weight: 500;
            transition: background-color 0.2s;
        }

        .btn-submit:hover {
            background-color: var(--accent-hover);
        }

        .alert {
            padding: 10px 14px;
            font-size: 13px;
            border-radius: 10px;
            margin-bottom: 14px;
            display: none;
        }

        .alert-error {
            background-color: rgba(217, 83, 79, 0.1);
            color: #d9534f;
            border: 1px solid rgba(217, 83, 79, 0.3);
        }

        .alert-success {
            background-color: rgba(46, 125, 50, 0.1);
            color: #2e7d32;
            border: 1px solid rgba(46, 125, 50, 0.3);
        }

        .cache-info {
            font-size: 13px;
            color: var(--text-main);
            background-color: var(--accent-soft);
            border: 1px solid var(--border-strong);
            padding: 10px 14px;
            border-radius: 10px;
            margin-bottom: 12px;
            display: none;
            line-height: 1.4;
        }

        .cache-badge {
            display: inline-block;
            font-size: 11px;
            font-weight: 600;
            padding: 2px 8px;
            border-radius: 6px;
            margin-bottom: 4px;
            text-transform: uppercase;
        }

        .cache-badge-new {
            background-color: rgba(46, 125, 50, 0.15);
            color: #2e7d32;
            border: 1px solid rgba(46, 125, 50, 0.4);
        }

        .cache-badge-old {
            background-color: rgba(240, 173, 78, 0.15);
            color: #b07d12;
            border: 1px solid rgba(240, 173, 78, 0.4);
        }

        .table-responsive {
            width: 100%;
            flex: 1;
            overflow-y: auto;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            border: 1px solid var(--border);
            border-radius: 10px;
            background: var(--card-bg);
        }

        table {
            width: 100%;
            min-width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            font-size: 12px;
            table-layout: fixed;
        }

        th, td {
            border-bottom: 1px solid var(--border);
            border-right: 1px solid var(--border);
            padding: 8px 6px;
            font-size: 12px;
            font-weight: normal;
            word-wrap: break-word;
            overflow-wrap: break-word;
            color: var(--text-main);
            vertical-align: middle;
            line-height: 1.3;
        }

        th:last-child, td:last-child {
            border-right: none;
        }

        #tableBody td:nth-child(1), #tableBody th:nth-child(1) { width: 14%; text-align: left; padding-left: 6px; }
        #tableBody td:nth-child(2), #tableBody th:nth-child(2) { width: 16%; text-align: left; }
        #tableBody td:nth-child(3), #tableBody th:nth-child(3) { width: 48%; text-align: left; }
        #tableBody td:nth-child(4), #tableBody th:nth-child(4) { width: 8%; text-align: center; }
        #tableBody td:nth-child(5), #tableBody th:nth-child(5) { width: 8%; text-align: center; }
        #tableBody td:nth-child(6), #tableBody th:nth-child(6) { width: 6%; text-align: center; }

        #tableHasilAkhirBody td:nth-child(1), #tableHasilAkhirHeader th:nth-child(1) { width: 15%; text-align: left; }
        #tableHasilAkhirBody td:nth-child(2), #tableHasilAkhirHeader th:nth-child(2) { width: 15%; text-align: left; }
        #tableHasilAkhirBody td:nth-child(3), #tableHasilAkhirHeader th:nth-child(3) { width: 25%; text-align: left; }
        #tableHasilAkhirBody td:nth-child(4), #tableHasilAkhirHeader th:nth-child(4) { width: 15%; text-align: center; }
        #tableHasilAkhirBody td:nth-child(5), #tableHasilAkhirHeader th:nth-child(5) { width: 10%; text-align: center; }
        #tableHasilAkhirBody td:nth-child(6), #tableHasilAkhirHeader th:nth-child(6) { width: 20%; text-align: center; }

        #tableUploadSelisihBody td:nth-child(1), #tableUploadSelisihHeader th:nth-child(1) { width: 15%; text-align: left; }
        #tableUploadSelisihBody td:nth-child(2), #tableUploadSelisihHeader th:nth-child(2) { width: 15%; text-align: left; }
        #tableUploadSelisihBody td:nth-child(3), #tableUploadSelisihHeader th:nth-child(3) { width: 25%; text-align: left; }
        #tableUploadSelisihBody td:nth-child(4), #tableUploadSelisihHeader th:nth-child(4) { width: 15%; text-align: center; }
        #tableUploadSelisihBody td:nth-child(5), #tableUploadSelisihHeader th:nth-child(5) { width: 10%; text-align: center; }
        #tableUploadSelisihBody td:nth-child(6), #tableUploadSelisihHeader th:nth-child(6) { width: 20%; text-align: center; }

        .admin-table-container {
            margin-bottom: 16px;
            border: 1px solid var(--border);
            border-radius: 10px;
            overflow: hidden;
            background: var(--card-bg);
            box-shadow: var(--shadow);
        }

        .admin-table-header-title {
            background-color: var(--item-hover);
            color: var(--text-main);
            padding: 10px 14px;
            font-size: 13px;
            font-weight: 600;
            border-bottom: 1px solid var(--border);
        }

        .tableAdminCustom th:nth-child(1), .tableAdminCustom td:nth-child(1) { width: 18%; text-align: left; padding-left: 6px; }
        .tableAdminCustom th:nth-child(2), .tableAdminCustom td:nth-child(2) { width: 15%; text-align: left; }
        .tableAdminCustom th:nth-child(3), .tableAdminCustom td:nth-child(3) { width: 32%; text-align: left; }
        .tableAdminCustom th:nth-child(4), .tableAdminCustom td:nth-child(4) { width: 8%; text-align: center; }
        .tableAdminCustom th:nth-child(5), .tableAdminCustom td:nth-child(5) { width: 15%; text-align: right; padding-right: 6px; }
        .tableAdminCustom th:nth-child(6), .tableAdminCustom td:nth-child(6) { width: 12%; text-align: center; }

        .tableAdminCustom tfoot td {
            background-color: var(--item-hover);
            font-weight: 600;
            border-top: 1px solid var(--border);
            padding: 10px 6px;
            font-size: 11px;
            color: var(--text-main);
        }

        .grand-total-box {
            background-color: var(--card-bg);
            border: 1px solid var(--border-strong);
            color: var(--text-main);
            padding: 14px 16px;
            border-radius: 10px;
            margin-top: 16px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-weight: 600;
            font-size: 13px;
            box-shadow: var(--shadow);
        }

        .grand-total-box .grand-val {
            font-size: 15px;
            font-weight: 600;
        }

        #tableHasilAkhirFoot td, #tableUploadSelisihFoot td {
            background-color: var(--item-hover);
            font-weight: 600;
            border-top: 1px solid var(--border);
            padding: 10px 6px;
            font-size: 11px;
            color: var(--text-main);
        }

        th {
            background-color: var(--item-hover);
            color: var(--text-sub);
            font-weight: 600;
            position: sticky;
            top: 0;
            z-index: 10;
            text-transform: uppercase;
            font-size: 11px;
            letter-spacing: 0.3px;
            padding: 10px 4px;
            text-align: center;
        }

        th:nth-child(1), th:nth-child(2), th:nth-child(3) {
            text-align: left;
        }

        tr:nth-child(even) {
            background-color: rgba(0, 0, 0, 0.01);
        }

        tr:hover {
            background-color: var(--item-hover);
        }

        tr.last-updated-row {
            background-color: var(--accent-soft) !important;
        }

        tr.history-row {
            border-bottom: 2px solid var(--border);
        }

        tr.history-row.last-updated-row {
            background-color: var(--accent-soft) !important;
        }

        .td-history {
            padding: 4px 6px;
            background-color: var(--bg-color);
            text-align: left;
            font-size: 11px;
            color: var(--text-sub);
        }

        .history-text {
            font-size: 11px;
            color: var(--text-sub);
            font-weight: normal;
            display: block;
            word-break: break-all;
            min-height: 16px;
        }

        .badge-stok, .badge-stok-fisik {
            font-weight: normal;
            color: var(--text-main);
            text-align: center;
            font-size: 12px;
        }

        .badge-selisih {
            font-weight: 600;
            color: var(--text-main);
            text-align: center;
            font-size: 12px;
        }

        .badge-stok-fisik-clickable {
            cursor: pointer;
            background-color: transparent;
            padding: 2px !important;
        }

        .badge-stok-fisik-clickable span {
            display: inline-block;
            width: 100%;
            padding: 5px 0;
            border: 1px solid var(--border-strong);
            border-radius: 6px;
            background-color: var(--card-bg);
            font-size: 12px;
            font-weight: 600;
            color: var(--accent);
            transition: all 0.2s ease;
        }

        .badge-stok-fisik-clickable:hover span {
            background-color: var(--accent-soft);
            border-color: var(--accent);
        }

        .badge-selisih.badge-selisih-negatif, .badge-selisih-negatif {
            color: #d9534f !important;
        }

        .badge-selisih.badge-selisih-positif, .badge-selisih-positif {
            color: #2e7d32 !important;
        }

        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: rgba(41, 38, 27, 0.45);
            backdrop-filter: blur(3px);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 2000;
            padding: 16px;
        }

        .modal-overlay.active {
            display: flex;
        }

        .modal-card {
            background: var(--card-bg);
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
            border: 1px solid var(--border);
            width: 100%;
            max-width: 340px;
            padding: 20px;
            display: flex;
            flex-direction: column;
            gap: 14px;
            position: relative;
        }

        .modal-img-container {
            width: 100%;
            height: 140px;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: var(--bg-color);
            border-radius: 10px;
            overflow: hidden;
            border: 1px solid var(--border);
        }

        .modal-img-container img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
        }

        .modal-header {
            border-bottom: 1px solid var(--border);
            padding-bottom: 10px;
        }

        .modal-item-title {
            font-family: 'Source Serif 4', Georgia, serif;
            font-size: 16px;
            font-weight: 500;
            color: var(--accent);
        }

        .modal-item-desc {
            font-size: 12px;
            color: var(--text-sub);
            margin-top: 4px;
        }

        .modal-body {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .modal-body label {
            font-size: 12px;
            font-weight: 600;
            color: var(--text-main);
        }

        .modal-input {
            font-size: 20px;
            font-weight: 600;
            padding: 10px 12px;
            border: 1px solid var(--border-strong);
            border-radius: 10px;
            background: var(--bg-color);
            width: 100%;
            text-align: center;
            color: var(--text-main);
        }

        .numpad-container {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 8px;
            margin-top: 2px;
            margin-bottom: 2px;
        }

        .btn-num {
            background-color: var(--item-hover);
            color: var(--text-main);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 12px 0;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            user-select: none;
            transition: all 0.15s;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .btn-num:active {
            background-color: var(--border-strong);
            transform: scale(0.97);
        }

        .btn-num-del {
            background-color: rgba(217, 83, 79, 0.1);
            color: #d9534f;
            border-color: rgba(217, 83, 79, 0.3);
        }

        .btn-num-clear {
            background-color: rgba(240, 173, 78, 0.1);
            color: #f0ad4e;
            border-color: rgba(240, 173, 78, 0.3);
        }

        .modal-action-btns {
            display: flex;
            gap: 10px;
        }

        .btn-action-modal {
            flex: 1;
            padding: 11px;
            border: none;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 600;
            color: white;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            transition: background-color 0.2s;
            box-shadow: var(--shadow);
        }

        .btn-minus {
            background-color: #d9534f;
        }
        .btn-minus:hover {
            background-color: #c9302c;
        }

        .btn-plus {
            background-color: #2e7d32;
        }
        .btn-plus:hover {
            background-color: #1b5e20;
        }

        .btn-close-modal {
            background-color: transparent;
            color: var(--text-main);
            border: 1px solid var(--border-strong);
            padding: 10px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            margin-top: 4px;
            transition: all 0.2s;
        }
        .btn-close-modal:hover {
            background-color: var(--item-hover);
        }

        #scannerContainer {
            width: 100%;
            max-width: 280px;
            margin: 0 auto;
            border-radius: 10px;
            overflow: hidden;
            border: 1px solid var(--border);
        }

        .toast-notification {
            position: fixed;
            top: 16px;
            right: 16px;
            z-index: 3000;
            padding: 12px 18px;
            border-radius: 12px;
            background: var(--card-bg);
            border: 1px solid var(--border-strong);
            color: var(--text-main);
            font-size: 13px;
            font-weight: 500;
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
            display: flex;
            align-items: center;
            gap: 10px;
            transform: translateY(-20px);
            opacity: 0;
            transition: all 0.3s cubic-bezier(0.2, 0.7, 0.2, 1);
            pointer-events: none;
        }

        .toast-notification.show {
            transform: translateY(0);
            opacity: 1;
        }

        .toast-success {
            border-color: #2e7d32;
            color: #2e7d32;
            background-color: rgba(46, 125, 50, 0.08);
        }

        .toast-error {
            border-color: #d9534f;
            color: #d9534f;
            background-color: rgba(217, 83, 79, 0.08);
        }

        .loading-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: rgba(41, 38, 27, 0.5);
            backdrop-filter: blur(3px);
            display: none;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            color: #ffffff;
        }

        .loading-overlay.active {
            display: flex;
        }

        .spinner {
            width: 42px;
            height: 42px;
            border: 4px solid rgba(255, 255, 255, 0.2);
            border-top: 4px solid var(--accent);
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
            margin-bottom: 12px;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        /* Kotak upload */
        .upload-card { max-width: 440px; margin: 12px auto; padding: 22px 18px; }
        .upload-card .download-box { margin-bottom: 0; padding: 14px; }
        .btn-load { display: flex; align-items: center; justify-content: center; gap: 8px; padding: 13px; font-weight: 600; }
        .upload-card .wifi-note { display: flex; align-items: center; justify-content: center; gap: 6px; text-align: center; }
        .upload-divider {
            display: flex; align-items: center; gap: 10px; margin: 16px 0;
            color: var(--text-sub); font-size: 12px;
        }
        .upload-divider::before, .upload-divider::after { content: ""; flex: 1; border-top: 1px solid var(--border); }
        .dropzone {
            position: relative; display: flex; flex-direction: column; align-items: center; gap: 6px;
            padding: 22px 12px; text-align: center; color: var(--accent);
            border: 2px dashed var(--border-strong); border-radius: 14px; background: var(--bg-color);
            transition: border-color 0.2s, background-color 0.2s;
        }
        .dropzone:hover, .dropzone:focus-within, .dropzone.dragover { border-color: var(--accent); background: var(--accent-soft); }
        .dropzone input[type="file"] { position: absolute; inset: 0; width: 100%; height: 100%; opacity: 0; cursor: pointer; }
        .dropzone-title { color: var(--text-main); font-weight: 600; word-break: break-all; }
        .dropzone-sub { font-size: 12px; color: var(--text-sub); }

        /* Tabel lebih rapat ke tepi */
        .content { padding: 4px; }
        .card-laporan { padding: 5px; border-radius: 10px; }
        .table-responsive { border-radius: 6px; }
        th { padding: 7px 2px; letter-spacing: 0; }
        td { padding: 5px 3px; }
        #tableBody td:nth-child(1), .tableAdminCustom th:nth-child(1), .tableAdminCustom td:nth-child(1) { padding-left: 4px; }
        .tableAdminCustom th:nth-child(5), .tableAdminCustom td:nth-child(5) { padding-right: 3px; }
        .tableAdminCustom tfoot td, #tableHasilAkhirFoot td, #tableUploadSelisihFoot td { padding: 7px 3px; }
        .td-history { padding: 2px 4px; }
        .admin-table-container { margin-bottom: 8px; border-radius: 6px; }
        .admin-table-header-title { padding: 7px 8px; }
        .grand-total-box { margin-top: 8px; padding: 10px; border-radius: 6px; }
        .search-box-container { margin-top: 6px; gap: 6px; }
        .laporan-header-actions, .action-bar-hasil { margin-bottom: 6px; }
    </style>
</head>
<body>

    <div class="wrapper">
        <main class="content" id="mainContent">

            <div id="sectionUpload" class="view-section active">
                <div class="card upload-card">
                    <div id="alertError" class="alert alert-error"></div>

                    <div class="download-box">
                        <div class="download-box-head">
                            <i data-lucide="external-link" style="width: 16px; height: 16px; color: var(--accent);"></i>
                            <span>Download Data Stok</span>
                        </div>
                        
                        <button type="button" id="btnLoadApiData" class="btn-submit btn-load">
                            <i data-lucide="external-link" style="width: 18px; height: 18px;"></i> Buka Halaman Download
                        </button>
                        <span class="wifi-note">
                            <i data-lucide="wifi" style="width: 14px; height: 14px;"></i>
                            Pastikan tersambung ke WiFi / jaringan komputer kasir.
                        </span>
                    </div>

                    <div class="upload-divider"><span>lalu unggah file .json</span></div>

                    <div class="dropzone" id="dropzone">
                        <input type="file" id="json_file" accept=".json" aria-label="Upload file data stok JSON">
                        <i data-lucide="file-up" style="width: 28px; height: 28px;"></i>
                        <span class="dropzone-title" id="dropzoneTitle">Ketuk untuk pilih file</span>
                        <span class="dropzone-sub">Format .json</span>
                    </div>
                </div>
            </div>

            <div id="sectionModis" class="view-section">
                <div id="alertSuccessUpload" class="alert alert-success">File JSON berhasil diproses. Silakan pilih filter.</div>
                <div id="cacheInfo" class="cache-info">
                    <span id="cacheBadge" class="cache-badge">Status Cache</span>
                    <div id="cacheDetails">Data tersimpan di cache. Silakan pilih filter.</div>
                </div>
                <div class="card">
                    <div class="form-box">
                        <div>
                            <label for="selectModis">Pilih Modis:</label>
                            <select id="selectModis">
                                <option value="">-- Semua Modis --</option>
                            </select>
                        </div>
                        <div>
                            <label for="selectDariShelfing">Dari Shelfing:</label>
                            <select id="selectDariShelfing">
                                <option value="">-- Semua Shelfing --</option>
                            </select>
                        </div>
                        <div>
                            <label for="selectSampaiShelfing">Sampai Shelfing:</label>
                            <select id="selectSampaiShelfing">
                                <option value="">-- Semua Shelfing --</option>
                            </select>
                        </div>
                        <button type="button" id="btnTampilkanFilter" class="btn-submit">Simpan & Lanjut</button>
                    </div>
                </div>
            </div>

            <div id="sectionLaporan" class="view-section">
                <div class="card card-laporan">
                    <div class="laporan-header-actions">
                        <button type="button" id="btnItemBelumInput" class="btn-laporan-action">
                            <i data-lucide="alert-circle" style="width: 14px; height: 14px;"></i> Item Belum Input Atau ITT
                        </button>
                    </div>

                    <div class="table-responsive">
                        <table>
                            <thead>
                                <tr>
                                    <th>Modis</th>
                                    <th>PLU</th>
                                    <th>Deskripsi</th>
                                    <th>LPPTK</th>
                                    <th>Qty Fisik</th>
                                    <th>Selisih</th>
                                    <th style="display:none;">Harga</th>
                                    <th style="display:none;">Barcode</th>
                                </tr>
                            </thead>
                            <tbody id="tableBody">
                                <tr>
                                    <td colspan="6" style="text-align: left; color: var(--text-sub); padding: 16px;">Belum ada data. Silakan unduh atau unggah file JSON melalui menu Download & Upload Data.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="search-box-container">
                        <button type="button" id="btnRefreshSearch" class="btn-refresh-search" title="Reset & Fokus Pencarian">
                            <i data-lucide="rotate-ccw" style="width: 18px; height: 18px;"></i>
                        </button>
                        <div class="search-input-wrapper">
                            <i data-lucide="search" class="search-icon-inside"></i>
                            <input type="text" id="searchInput" class="search-input" inputmode="numeric" pattern="[0-9]*" placeholder="Cari Produk...">
                        </div>
                        <button type="button" id="btnStartScan" class="btn-scan-camera" title="Scan Barcode Kamera">
                            <i data-lucide="camera" style="width: 18px; height: 18px;"></i>
                        </button>
                    </div>
                </div>
            </div>

            <div id="sectionHasilAkhir" class="view-section">
                <div class="card card-laporan">
                    <div class="action-bar-hasil">
                        <button type="button" id="btnUploadDB" class="btn-upload-db">
                            <i data-lucide="database" style="width: 14px; height: 14px;"></i> Upload
                        </button>
                        <button type="button" id="btnSalinHasilAkhir" class="btn-copy-data">
                            <i data-lucide="copy" style="width: 14px; height: 14px;"></i> Salin
                        </button>
                        <button type="button" id="btnResetHasilAkhir" class="btn-reset-data">
                            <i data-lucide="rotate-ccw" style="width: 14px; height: 14px;"></i> Reset
                        </button>
                    </div>
                    <div class="table-responsive">
                        <table>
                            <thead>
                                <tr id="tableHasilAkhirHeader">
                                    <th>Modis</th>
                                    <th>PLU</th>
                                    <th>Deskripsi</th>
                                    <th>Harga</th>
                                    <th>Selisih</th>
                                    <th>Total Harga</th>
                                </tr>
                            </thead>
                            <tbody id="tableHasilAkhirBody">
                                <tr>
                                    <td colspan="6" style="text-align: left; color: var(--text-sub); padding: 16px;">Belum ada data hasil akhir SO.</td>
                                </tr>
                            </tbody>
                            <tfoot id="tableHasilAkhirFoot" style="display: none;">
                                <tr>
                                    <td colspan="5" style="text-align: right; font-weight: 600;">Selisih Total Harga</td>
                                    <td id="cellTotalHargaFooter" style="text-align: right; font-weight: 600;">0</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>

            <div id="sectionUploadSelisihPLU" class="view-section">
                <div class="card card-laporan">
                    <div class="form-box" style="margin-bottom: 12px;">
                        <label for="txtSearchSelisihPLU">Input PLU & Selisih:</label>
                        <textarea id="txtSearchSelisihPLU" class="textarea-custom" placeholder="20024079 -1&#10;10036631 3"></textarea>
                        <div style="display: flex; gap: 8px;">
                            <button type="button" id="btnCariSelisihPLU" class="btn-submit" style="flex: 1;">
                                <i data-lucide="search" style="width: 14px; height: 14px; display: inline-block; vertical-align: middle;"></i> Tampilkan
                            </button>
                            <button type="button" id="btnUploadDBSelisihPLU" class="btn-upload-db" style="display: none;">
                                <i data-lucide="database" style="width: 14px; height: 14px;"></i> Upload Data
                            </button>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table>
                            <thead>
                                <tr id="tableUploadSelisihHeader">
                                    <th>Modis</th>
                                    <th>PLU</th>
                                    <th>Deskripsi</th>
                                    <th>Harga</th>
                                    <th>Selisih</th>
                                    <th>Total Harga</th>
                                </tr>
                            </thead>
                            <tbody id="tableUploadSelisihBody">
                                <tr>
                                    <td colspan="6" style="text-align: left; color: var(--text-sub); padding: 16px;">Masukkan PLU dan Selisih lalu klik tombol Tampilkan.</td>
                                </tr>
                            </tbody>
                            <tfoot id="tableUploadSelisihFoot" style="display: none;">
                                <tr>
                                    <td colspan="5" style="text-align: right; font-weight: 600;">Selisih Total Harga</td>
                                    <td id="cellTotalHargaFootUploadSelisih" style="text-align: right; font-weight: 600;">0</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>

            <div id="sectionAdminDB" class="view-section">
                <div class="card card-laporan">
                    <div class="form-box" style="margin-bottom: 12px;">
                        <label for="txtSearchAdminPLU">Cari PLU:</label>
                        <textarea id="txtSearchAdminPLU" class="textarea-custom" placeholder="Ketik PLU disini.."></textarea>
                    </div>
                    <div class="action-bar-hasil">
                        <button type="button" id="btnRefreshAdminDB" class="btn-copy-data" style="background-color: #2e7d32;">
                            <i data-lucide="refresh-cw" style="width: 14px; height: 14px;"></i> Refresh Data
                        </button>
                        <button type="button" id="btnExportExcel" class="btn-export-excel">
                            <i data-lucide="file-spreadsheet" style="width: 14px; height: 14px;"></i> Ekspor Ke Excel
                        </button>
                    </div>
                    <div class="table-responsive" id="adminTablesContainer">
                        <div style="text-align: left; color: var(--text-sub); padding: 16px;">Memuat data dari database...</div>
                    </div>
                </div>
            </div>

        </main>
    </div>

    <footer class="bottom-footer">
        <div class="footer-menu-wrapper">
            <label for="footerMenuDropdown" class="footer-menu-label">
                <i data-lucide="menu" style="width: 16px; height: 16px; color: var(--accent);"></i>
                <span>Pilih Menu:</span>
            </label>
            <select id="footerMenuDropdown" class="footer-menu-select">
                <option value="sectionUpload">Download & Upload Data</option>
                <option value="sectionModis">Pilih Modis Stock Opname</option>
                <option value="sectionLaporan" data-requires-filter="true">Daftar Item Stock Opname</option>
                <option value="sectionHasilAkhir" data-requires-filter="true">Hasil Selisih Stock Opname</option>
                <option value="sectionUploadSelisihPLU">Upload Selisih Item</option>
                <option value="sectionAdminDB">Full Hasil Stock Opname</option>
            </select>
        </div>
    </footer>

    <div id="inputModal" class="modal-overlay">
        <div class="modal-card">
            <div class="modal-img-container">
                <img id="modalProductImg" src="" alt="Gambar Produk" referrerpolicy="no-referrer" onerror="this.src='data:image/svg+xml;utf8,<svg xmlns=\'http://www.w3.org/2000/svg\' width=\'100\' height=\'100\' viewBox=\'0 0 24 24\' fill=\'none\' stroke=\'%236f6d63\' stroke-width=\'1.5\' stroke-linecap=\'round\' stroke-linejoin=\'round\'><rect x=\'3\' y=\'3\' width=\'18\' height=\'18\' rx=\'2\' ry=\'2\'/><circle cx=\'8.5\' cy=\'8.5\' r=\'1.5\'/><polyline points=\'21 15 16 10 5 21\'/></svg>'">
            </div>
            <div class="modal-header">
                <div id="modalPlumd" class="modal-item-title">PLUMD</div>
                <div id="modalDesc" class="modal-item-desc">Deskripsi Item</div>
            </div>
            <div class="modal-body">
                <label for="modalInputValue">Jumlah Input:</label>
                <input type="text" id="modalInputValue" class="modal-input" readonly placeholder="0">
                
                <div class="modal-action-btns">
                    <button type="button" id="btnModalMinus" class="btn-action-modal btn-minus">
                        <i data-lucide="minus" style="width: 16px; height: 16px;"></i> Kurang
                    </button>
                    <button type="button" id="btnModalPlus" class="btn-action-modal btn-plus">
                        <i data-lucide="plus" style="width: 16px; height: 16px;"></i> Tambah
                    </button>
                </div>

                <div class="numpad-container">
                    <button type="button" class="btn-num" data-num="1">1</button>
                    <button type="button" class="btn-num" data-num="2">2</button>
                    <button type="button" class="btn-num" data-num="3">3</button>
                    <button type="button" class="btn-num" data-num="4">4</button>
                    <button type="button" class="btn-num" data-num="5">5</button>
                    <button type="button" class="btn-num" data-num="6">6</button>
                    <button type="button" class="btn-num" data-num="7">7</button>
                    <button type="button" class="btn-num" data-num="8">8</button>
                    <button type="button" class="btn-num" data-num="9">9</button>
                    <button type="button" class="btn-num btn-num-clear" id="btnNumClear">C</button>
                    <button type="button" class="btn-num" data-num="0">0</button>
                    <button type="button" class="btn-num btn-num-del" id="btnNumDel"><i data-lucide="delete" style="width: 18px; height: 18px;"></i></button>
                </div>

                <button type="button" id="btnModalClose" class="btn-close-modal">Close</button>
            </div>
        </div>
    </div>

    <div id="scanModal" class="modal-overlay">
        <div class="modal-card">
            <div class="modal-header">
                <div class="modal-item-title">Scan Barcode</div>
                <div class="modal-item-desc">Arahkan kamera ke barcode produk</div>
            </div>
            <div class="modal-body">
                <div id="scannerContainer"></div>
                <button type="button" id="btnCloseScanModal" class="btn-close-modal">Tutup Kamera</button>
            </div>
        </div>
    </div>

    <div id="toastNotification" class="toast-notification">
        <span id="toastMessage">Notifikasi</span>
    </div>

    <div id="loadingOverlay" class="loading-overlay">
        <div class="spinner"></div>
        <div id="loadingText" style="font-size: 14px; font-weight: 500;">Memproses data...</div>
    </div>

    <script>
        const DEFAULT_ACCOUNT = 'SSL';
        const selectedAccount = DEFAULT_ACCOUNT;

        const footerMenuDropdown = document.getElementById('footerMenuDropdown');

        const sectionAdminDB = document.getElementById('sectionAdminDB');
        const sectionUpload = document.getElementById('sectionUpload');
        const sectionModis = document.getElementById('sectionModis');
        const sectionLaporan = document.getElementById('sectionLaporan');
        const sectionHasilAkhir = document.getElementById('sectionHasilAkhir');
        const sectionUploadSelisihPLU = document.getElementById('sectionUploadSelisihPLU');

        const sectionMap = {
            sectionAdminDB,
            sectionUpload,
            sectionModis,
            sectionLaporan,
            sectionHasilAkhir,
            sectionUploadSelisihPLU
        };

        const adminTablesContainer = document.getElementById('adminTablesContainer');
        const btnRefreshAdminDB = document.getElementById('btnRefreshAdminDB');
        const btnExportExcel = document.getElementById('btnExportExcel');
        const txtSearchAdminPLU = document.getElementById('txtSearchAdminPLU');

        const btnLoadApiData = document.getElementById('btnLoadApiData');
        const DATA_SO_URL = 'http://192.168.137.1:3000/data_stok.html';
        const fileInput = document.getElementById('json_file');
        const tableBody = document.getElementById('tableBody');
        const tableHasilAkhirBody = document.getElementById('tableHasilAkhirBody');
        const tableHasilAkhirFoot = document.getElementById('tableHasilAkhirFoot');
        const cellTotalHargaFooter = document.getElementById('cellTotalHargaFooter');
        
        const txtSearchSelisihPLU = document.getElementById('txtSearchSelisihPLU');
        const btnCariSelisihPLU = document.getElementById('btnCariSelisihPLU');
        const btnUploadDBSelisihPLU = document.getElementById('btnUploadDBSelisihPLU');
        const tableUploadSelisihBody = document.getElementById('tableUploadSelisihBody');
        const tableUploadSelisihFoot = document.getElementById('tableUploadSelisihFoot');
        const cellTotalHargaFootUploadSelisih = document.getElementById('cellTotalHargaFootUploadSelisih');

        const alertError = document.getElementById('alertError');
        const alertSuccessUpload = document.getElementById('alertSuccessUpload');
        const cacheInfo = document.getElementById('cacheInfo');
        const cacheBadge = document.getElementById('cacheBadge');
        const cacheDetails = document.getElementById('cacheDetails');

        const selectModis = document.getElementById('selectModis');
        const selectDariShelfing = document.getElementById('selectDariShelfing');
        const selectSampaiShelfing = document.getElementById('selectSampaiShelfing');
        const btnTampilkanFilter = document.getElementById('btnTampilkanFilter');
        const searchInput = document.getElementById('searchInput');
        const btnStartScan = document.getElementById('btnStartScan');
        const btnRefreshSearch = document.getElementById('btnRefreshSearch');
        const btnSalinHasilAkhir = document.getElementById('btnSalinHasilAkhir');
        const btnUploadDB = document.getElementById('btnUploadDB');
        const btnResetHasilAkhir = document.getElementById('btnResetHasilAkhir');

        const btnItemBelumInput = document.getElementById('btnItemBelumInput');

        const inputModal = document.getElementById('inputModal');
        const modalProductImg = document.getElementById('modalProductImg');
        const modalPlumd = document.getElementById('modalPlumd');
        const modalDesc = document.getElementById('modalDesc');
        const modalInputValue = document.getElementById('modalInputValue');
        const btnModalMinus = document.getElementById('btnModalMinus');
        const btnModalPlus = document.getElementById('btnModalPlus');
        const btnModalClose = document.getElementById('btnModalClose');
        const numBtns = document.querySelectorAll('.btn-num[data-num]');
        const btnNumClear = document.getElementById('btnNumClear');
        const btnNumDel = document.getElementById('btnNumDel');

        const scanModal = document.getElementById('scanModal');
        const btnCloseScanModal = document.getElementById('btnCloseScanModal');

        const toastNotification = document.getElementById('toastNotification');
        const toastMessage = document.getElementById('toastMessage');
        const loadingOverlay = document.getElementById('loadingOverlay');
        const loadingText = document.getElementById('loadingText');

        let globalProcessedItems = [];
        let currentFilteredItems = [];
        let plumdToBarcodesMap = new Map();
        let activeItemKey = null;
        let lastUpdatedPlumdKey = null;
        let html5QrCode = null;
        let isDropdownPopulated = false;
        let adminExportDataGroups = null;
        let currentSelisihSearchResult = [];
        let rawAdminRowsData = [];
        let toastTimeout = null;
        let currentActiveSectionId = 'sectionUpload';

        numBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                const val = this.getAttribute('data-num');
                if (modalInputValue.value === '0' || modalInputValue.value === '') {
                    modalInputValue.value = val;
                } else {
                    modalInputValue.value += val;
                }
            });
        });

        btnNumClear.addEventListener('click', function() {
            modalInputValue.value = '';
        });

        btnNumDel.addEventListener('click', function() {
            modalInputValue.value = modalInputValue.value.slice(0, -1);
        });

        function showToast(message, type = 'success') {
            if (toastTimeout) clearTimeout(toastTimeout);
            
            toastMessage.innerText = message;
            toastNotification.className = 'toast-notification show';
            
            if (type === 'error') {
                toastNotification.classList.add('toast-error');
            } else {
                toastNotification.classList.add('toast-success');
            }

            toastTimeout = setTimeout(() => {
                toastNotification.classList.remove('show');
            }, 3000);
        }

        function showLoading(text = 'Memproses data...') {
            if (loadingText) loadingText.innerText = text;
            loadingOverlay.classList.add('active');
        }

        function hideLoading() {
            loadingOverlay.classList.remove('active');
        }

        function updateMenuLockStatus() {
            const hasFilter = loadFilterFromCache();
            const filterRequiredOptions = footerMenuDropdown.querySelectorAll('option[data-requires-filter="true"]');
            filterRequiredOptions.forEach(opt => {
                opt.disabled = !hasFilter;
            });
            return hasFilter;
        }

        function initDB() {
            return new Promise((resolve, reject) => {
                const request = indexedDB.open('StockOpnameDB', 2);
                request.onupgradeneeded = function(e) {
                    const db = e.target.result;
                    if (!db.objectStoreNames.contains('data_store')) {
                        db.createObjectStore('data_store');
                    }
                };
                request.onsuccess = function(e) {
                    resolve(e.target.result);
                };
                request.onerror = function(e) {
                    reject('Gagal membuka IndexedDB');
                };
            });
        }

        async function saveToCache(data) {
            try {
                const db = await initDB();
                const tx = db.transaction('data_store', 'readwrite');
                const store = tx.objectStore('data_store');
                
                const cachePayload = {
                    data: data,
                    timestamp: new Date().toISOString()
                };
                
                store.put(cachePayload, 'cached_json');
            } catch (err) {
                console.error('Gagal menyimpan cache:', err);
            }
        }

        function getInputCacheKey() {
            return `cached_input_state_${selectedAccount}`;
        }

        async function saveInputStateToCache() {
            const cacheKey = getInputCacheKey();
            if (!cacheKey) return;

            try {
                const db = await initDB();
                const tx = db.transaction('data_store', 'readwrite');
                const store = tx.objectStore('data_store');
                
                const inputState = {
                    itemsInputData: globalProcessedItems.map(item => ({
                        key: getItemUniqueKey(item),
                        stokFisik: item.STOK_FISIK,
                        history: item.INPUT_HISTORY || []
                    })),
                    lastUpdatedKey: lastUpdatedPlumdKey
                };
                
                store.put(inputState, cacheKey);
            } catch (err) {
                console.error('Gagal menyimpan input state ke cache:', err);
            }
        }

        async function loadInputStateFromCache() {
            const cacheKey = getInputCacheKey();
            if (!cacheKey) return false;

            try {
                const db = await initDB();
                const tx = db.transaction('data_store', 'readonly');
                const store = tx.objectStore('data_store');
                const request = store.get(cacheKey);
                
                return new Promise((resolve) => {
                    request.onsuccess = function() {
                        if (request.result) {
                            const state = request.result;
                            lastUpdatedPlumdKey = state.lastUpdatedKey || null;

                            if (Array.isArray(state.itemsInputData)) {
                                const inputMap = new Map();
                                state.itemsInputData.forEach(d => inputMap.set(d.key, d));

                                globalProcessedItems.forEach(item => {
                                    const k = getItemUniqueKey(item);
                                    if (inputMap.has(k)) {
                                        const saved = inputMap.get(k);
                                        item.STOK_FISIK = saved.stokFisik;
                                        item.INPUT_HISTORY = saved.history || [];
                                    } else {
                                        item.STOK_FISIK = undefined;
                                        item.INPUT_HISTORY = [];
                                    }
                                });
                            }
                        } else {
                            lastUpdatedPlumdKey = null;
                            globalProcessedItems.forEach(item => {
                                item.STOK_FISIK = undefined;
                                item.INPUT_HISTORY = [];
                            });
                        }
                        resolve(true);
                    };
                    request.onerror = function() {
                        resolve(false);
                    };
                });
            } catch (err) {
                console.error('Gagal memuat input state dari cache:', err);
                return false;
            }
        }

        function formatDateTime(isoString) {
            if (!isoString) return '';
            const d = new Date(isoString);
            if (isNaN(d.getTime())) return '';
            
            const time = d.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
            const date = d.toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' });
            return `${date} pukul ${time}`;
        }

        function displayCacheStatusInfo(isNewlyLoaded, timestampIso) {
            cacheInfo.style.display = 'block';
            const formattedTime = formatDateTime(timestampIso);
            const timeInfoStr = formattedTime ? ` (${formattedTime})` : '';

            if (isNewlyLoaded) {
                cacheBadge.className = 'cache-badge cache-badge-new';
                cacheBadge.innerText = 'Data Stok Baru';
                cacheDetails.innerHTML = `Data stok terbaru berhasil dimuat dan disimpan ke cache${timeInfoStr}. Silakan pilih filter.`;
            } else {
                cacheBadge.className = 'cache-badge cache-badge-old';
                cacheBadge.innerText = 'Data Stok Lama';
                cacheDetails.innerHTML = `Menggunakan data stok ${timeInfoStr}. Silakan pilih filter atau download data stok dan unggah ulang untuk memperbarui.`;
            }
        }

        async function loadFromCache() {
            try {
                const db = await initDB();
                const tx = db.transaction('data_store', 'readonly');
                const store = tx.objectStore('data_store');
                const request = store.get('cached_json');
                
                request.onsuccess = async function() {
                    if (request.result) {
                        const cacheEntry = request.result;
                        let rawData = cacheEntry;
                        let timeIso = null;

                        if (cacheEntry && cacheEntry.data) {
                            rawData = cacheEntry.data;
                            timeIso = cacheEntry.timestamp;
                        }

                        processData(rawData);
                        await loadInputStateFromCache();
                        alertSuccessUpload.style.display = 'none';
                        
                        displayCacheStatusInfo(false, timeIso);

                        const hasFilter = updateMenuLockStatus();
                        if (hasFilter) {
                            applyFilterAndRender();
                            switchToSection('sectionLaporan');
                            scrollToLastUpdatedRow();
                        } else {
                            switchToSection('sectionModis');
                        }
                    } else {
                        switchToSection('sectionUpload');
                    }
                };
                request.onerror = function() {
                    switchToSection('sectionUpload');
                };
            } catch (err) {
                console.error('Gagal memuat cache:', err);
                switchToSection('sectionUpload');
            }
        }

        function getFilterCacheKey() {
            return `so_filter_${selectedAccount}`;
        }

        function saveFilterToCache() {
            const key = getFilterCacheKey();
            if (!key) return;

            const filterState = {
                modis: selectModis.value,
                dariShelf: selectDariShelfing.value,
                sampaiShelf: selectSampaiShelfing.value
            };

            localStorage.setItem(key, JSON.stringify(filterState));
            updateMenuLockStatus();
        }

        function loadFilterFromCache() {
            const key = getFilterCacheKey();
            if (!key) return false;

            const savedFilter = localStorage.getItem(key);
            if (savedFilter) {
                try {
                    const filterState = JSON.parse(savedFilter);
                    selectModis.value = filterState.modis || "";
                    selectDariShelfing.value = filterState.dariShelf || "";
                    selectSampaiShelfing.value = filterState.sampaiShelf || "";
                    return !!filterState.modis || !!filterState.dariShelf || !!filterState.sampaiShelf;
                } catch (e) {
                    console.error('Gagal membaca cache filter:', e);
                }
            }
            return false;
        }

        function applyFilterAndRender() {
            const selectedModis = selectModis.value;
            const dariShelf = selectDariShelfing.value !== "" ? parseInt(selectDariShelfing.value) : null;
            const sampaiShelf = selectSampaiShelfing.value !== "" ? parseInt(selectSampaiShelfing.value) : null;

            currentFilteredItems = globalProcessedItems.filter(item => {
                if (selectedModis && item.NAMA_RAK_FULL !== selectedModis) {
                    return false;
                }

                const currentShelf = parseInt(item.NOSHELF || 0);

                if (dariShelf !== null && currentShelf < dariShelf) {
                    return false;
                }

                if (sampaiShelf !== null && currentShelf > sampaiShelf) {
                    return false;
                }

                return true;
            });

            searchInput.value = '';
            renderTable(currentFilteredItems);
        }

        function scrollToLastUpdatedRow() {
            if (!lastUpdatedPlumdKey) return;
            setTimeout(() => {
                const targetRow = document.getElementById(`rowItem_${escapeHtml(lastUpdatedPlumdKey)}`);
                if (targetRow) {
                    targetRow.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            }, 150);
        }

        function switchToSection(sectionId) {
            const targetSection = sectionMap[sectionId];
            if (!targetSection) return;

            const targetOption = footerMenuDropdown.querySelector(`option[value="${sectionId}"]`);
            if (targetOption && targetOption.disabled) {
                showToast('Pilih Modis / Shelfing terlebih dahulu.', 'error');
                footerMenuDropdown.value = currentActiveSectionId;
                return;
            }

            Object.values(sectionMap).forEach(sec => sec.classList.remove('active'));
            currentActiveSectionId = sectionId;
            footerMenuDropdown.value = sectionId;

            if (sectionId === 'sectionAdminDB') {
                loadAdminDatabaseData();
            } else if (sectionId === 'sectionHasilAkhir') {
                renderTableHasilAkhir();
            }

            setTimeout(() => {
                targetSection.classList.add('active');
                if (sectionId === 'sectionLaporan') {
                    searchInput.focus();
                }
            }, 50);
        }

        footerMenuDropdown.addEventListener('change', function() {
            switchToSection(this.value);
        });

        async function loadAdminDatabaseData() {
            adminTablesContainer.innerHTML = `<div style="text-align: left; color: var(--text-sub); padding: 16px;">Memuat data dari database...</div>`;

            try {
                const formData = new FormData();
                formData.append('action', 'get_admin_database_data');

                const response = await fetch(window.location.href, {
                    method: 'POST',
                    body: formData
                });

                const result = await response.json();

                if (result.success && Array.isArray(result.data)) {
                    rawAdminRowsData = result.data;
                    filterAndRenderAdminTable();
                } else {
                    adminTablesContainer.innerHTML = `<div style="text-align: left; color: #d9534f; padding: 16px;">Gagal memuat data: ${result.message || 'Terjadi kesalahan'}</div>`;
                }
            } catch (err) {
                console.error(err);
                adminTablesContainer.innerHTML = `<div style="text-align: left; color: #d9534f; padding: 16px;">Terjadi kesalahan jaringan saat mengambil data dari database.</div>`;
            }
        }

        function filterAndRenderAdminTable() {
            if (!rawAdminRowsData || rawAdminRowsData.length === 0) {
                adminTablesContainer.innerHTML = `<div style="text-align: left; color: var(--text-sub); padding: 16px;">Belum ada data di database.</div>`;
                adminExportDataGroups = null;
                return;
            }

            const rawQuery = txtSearchAdminPLU ? txtSearchAdminPLU.value.trim() : '';
            let targetPlus = [];

            if (rawQuery !== '') {
                targetPlus = rawQuery.split(/[\s\n]+/).map(p => p.trim()).filter(p => p.length > 0);
            }

            let filteredRows = rawAdminRowsData;

            if (targetPlus.length > 0) {
                filteredRows = rawAdminRowsData.filter(item => {
                    const plu = String(item.plumd || '').trim();
                    return targetPlus.some(target => plu.includes(target));
                });
            }

            renderAdminTable(filteredRows);
        }

        if (txtSearchAdminPLU) {
            txtSearchAdminPLU.addEventListener('input', filterAndRenderAdminTable);
        }

        function renderAdminTable(rows) {
            if (rows.length === 0) {
                adminTablesContainer.innerHTML = `<div style="text-align: left; color: var(--text-sub); padding: 16px;">Data PLU tidak ditemukan di database.</div>`;
                adminExportDataGroups = null;
                return;
            }

            const uniqueMap = new Map();
            rows.forEach(item => {
                const rakShort = String(item.nama_rak || '').substring(0, 6);
                const modisFull = `${rakShort}-${item.noshelf || ''}-${item.kirikanan || ''}`;
                const plu = String(item.plumd || '').trim();

                const key = plu;
                if (!uniqueMap.has(key)) {
                    item.computed_modis = modisFull;
                    uniqueMap.set(key, item);
                }
            });

            const processedRows = Array.from(uniqueMap.values());
            processedRows.sort((a, b) => a.computed_modis.localeCompare(b.computed_modis));

            const groups = new Map();
            processedRows.forEach(item => {
                const groupKey = item.computed_modis.substring(0, 6);
                if (!groups.has(groupKey)) {
                    groups.set(groupKey, []);
                }
                groups.get(groupKey).push(item);
            });

            adminExportDataGroups = groups;

            let containerHtml = '';
            let grandTotalHargaSelisih = 0;

            groups.forEach((items, groupKey) => {
                let tableRowsHtml = '';
                let tableTotalHargaSelisih = 0;

                items.forEach(item => {
                    const selisih = parseInt(item.selisih || 0);
                    const totalSelisih = parseFloat(item.total_harga_selisih || 0);
                    tableTotalHargaSelisih += totalSelisih;

                    let selisihClass = '';
                    let selisihStr = `${selisih}`;
                    let totalSelisihStr = `${totalSelisih.toLocaleString('id-ID')}`;

                    if (selisih > 0) {
                        selisihClass = 'badge-selisih-positif';
                        selisihStr = `+${selisih}`;
                        totalSelisihStr = `+${totalSelisihStr}`;
                    } else if (selisih < 0) {
                        selisihClass = 'badge-selisih-negatif';
                    }

                    const safeRak = escapeHtml(item.nama_rak || '');
                    const safeShelf = escapeHtml(item.noshelf || '');
                    const safeKK = escapeHtml(item.kirikanan || '');
                    const safePlu = escapeHtml(item.plumd || '');

                    tableRowsHtml += `
                        <tr>
                            <td>${escapeHtml(item.computed_modis)}</td>
                            <td>${safePlu}</td>
                            <td>${escapeHtml(item.deskripsi || '-')}</td>
                            <td class="badge-selisih ${selisihClass}">${selisihStr}</td>
                            <td class="badge-selisih ${selisihClass}">${totalSelisihStr}</td>
                            <td style="text-align: center;">
                                <button type="button" class="btn-delete-row" onclick="deleteItemFromDB('${safeRak}', '${safeShelf}', '${safeKK}', '${safePlu}')">
                                    <i data-lucide="trash-2" style="width: 12px; height: 12px;"></i>
                                </button>
                            </td>
                        </tr>
                    `;
                });

                grandTotalHargaSelisih += tableTotalHargaSelisih;

                let tableTotalClass = '';
                let tableTotalStr = tableTotalHargaSelisih.toLocaleString('id-ID');
                if (tableTotalHargaSelisih > 0) {
                    tableTotalClass = 'badge-selisih-positif';
                    tableTotalStr = `+${tableTotalStr}`;
                } else if (tableTotalHargaSelisih < 0) {
                    tableTotalClass = 'badge-selisih-negatif';
                }

                containerHtml += `
                    <div class="admin-table-container">
                        <div class="admin-table-header-title">Modis: ${escapeHtml(groupKey)}</div>
                        <table class="tableAdminCustom">
                            <thead>
                                <tr>
                                    <th>Modis</th>
                                    <th>PLU</th>
                                    <th>Deskripsi</th>
                                    <th>Selisih</th>
                                    <th style="text-align: right;">Total Harga</th>
                                    <th style="text-align: center;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                ${tableRowsHtml}
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="4" style="text-align: right; font-weight: 600;">Selisih Total Harga</td>
                                    <td class="${tableTotalClass}">${tableTotalStr}</td>
                                    <td></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                `;
            });

            let grandTotalClass = '';
            let grandTotalStr = grandTotalHargaSelisih.toLocaleString('id-ID');
            if (grandTotalHargaSelisih > 0) {
                grandTotalClass = 'badge-selisih-positif';
                grandTotalStr = `+${grandTotalStr}`;
            } else if (grandTotalHargaSelisih < 0) {
                grandTotalClass = 'badge-selisih-negatif';
            }

            containerHtml += `
                <div class="grand-total-box">
                    <span>Grand Selisih Total Harga</span>
                    <span class="grand-val ${grandTotalClass}">${grandTotalStr}</span>
                </div>
            `;

            adminTablesContainer.innerHTML = containerHtml;
            if (window.lucide) {
                lucide.createIcons();
            }
        }

        async function deleteItemFromDB(namaRak, noshelf, kirikanan, plumd) {
            if (!confirm(`Apakah kamu yakin ingin menghapus item PLU (${plumd}) ini?\n\nCatatan: Semua riwayat data lama terkait PLU ini di rak/modis ini akan dihapus dari database.`)) {
                return;
            }

            showLoading('Menghapus data...');
            try {
                const formData = new FormData();
                formData.append('action', 'delete_item_db');
                formData.append('nama_rak', namaRak);
                formData.append('noshelf', noshelf);
                formData.append('kirikanan', kirikanan);
                formData.append('plumd', plumd);

                const response = await fetch(window.location.href, {
                    method: 'POST',
                    body: formData
                });

                const result = await response.json();

                if (result.success) {
                    showToast(result.message, 'success');
                    loadAdminDatabaseData();
                } else {
                    showToast('Gagal: ' + result.message, 'error');
                }
            } catch (err) {
                console.error(err);
                showToast('Terjadi kesalahan jaringan saat menghapus data.', 'error');
            } finally {
                hideLoading();
            }
        }

        function exportAdminTableToExcel() {
            if (!adminExportDataGroups || adminExportDataGroups.size === 0) {
                showToast('Tidak ada data untuk diekspor ke Excel.', 'error');
                return;
            }

            if (typeof XLSX === 'undefined') {
                showToast('Pustaka SheetJS belum siap.', 'error');
                return;
            }

            const excelData = [];
            let grandTotalHarga = 0;

            adminExportDataGroups.forEach((items, groupKey) => {
                excelData.push({ "Modis": `--- MODIS: ${groupKey} ---`, "PLU": "", "Deskripsi": "", "Selisih": "", "Total Harga": "" });

                let subtotalGroup = 0;

                items.forEach(item => {
                    const selisih = parseInt(item.selisih || 0);
                    const totalHarga = parseFloat(item.total_harga_selisih || 0);
                    subtotalGroup += totalHarga;

                    excelData.push({
                        "Modis": item.computed_modis,
                        "PLU": item.plumd || '',
                        "Deskripsi": item.deskripsi || '',
                        "Selisih": selisih,
                        "Total Harga": totalHarga
                    });
                });

                grandTotalHarga += subtotalGroup;

                excelData.push({
                    "Modis": `Subtotal Selisih Total Harga (${groupKey})`,
                    "PLU": "",
                    "Deskripsi": "",
                    "Selisih": "",
                    "Total Harga": subtotalGroup
                });

                excelData.push({ "Modis": "", "PLU": "", "Deskripsi": "", "Selisih": "", "Total Harga": "" });
            });

            excelData.push({
                "Modis": "GRAND SELISIH TOTAL HARGA",
                "PLU": "",
                "Deskripsi": "",
                "Selisih": "",
                "Total Harga": grandTotalHarga
            });

            const worksheet = XLSX.utils.json_to_sheet(excelData);
            const workbook = XLSX.utils.book_new();
            XLSX.utils.book_append_sheet(workbook, worksheet, "Full List Hasil SO");

            const todayStr = new Date().toISOString().slice(0, 10);
            XLSX.writeFile(workbook, `Full_List_Hasil_SO_${todayStr}.xlsx`);
        }

        if (btnExportExcel) {
            btnExportExcel.addEventListener('click', exportAdminTableToExcel);
        }

        if (btnRefreshAdminDB) {
            btnRefreshAdminDB.addEventListener('click', loadAdminDatabaseData);
        }

        window.addEventListener('DOMContentLoaded', function() {
            updateMenuLockStatus();
            loadFromCache();
            if (window.lucide) {
                lucide.createIcons();
            }
        });

        async function handleLoadedJsonData(data, isApiSource = false) {
            if (!data || !Array.isArray(data.data)) {
                throw new Error('Format data JSON tidak sesuai atau struktur "data" tidak ditemukan.');
            }

            const nowIso = new Date().toISOString();
            await saveToCache(data);
            processData(data);
            await loadInputStateFromCache();

            alertSuccessUpload.style.display = 'none';
            displayCacheStatusInfo(true, nowIso);

            const hasFilter = updateMenuLockStatus();
            if (hasFilter) {
                applyFilterAndRender();
                switchToSection('sectionLaporan');
                scrollToLastUpdatedRow();
            } else {
                switchToSection('sectionModis');
            }
        }

        if (btnLoadApiData) {
            btnLoadApiData.addEventListener('click', function() {
                alertError.style.display = 'none';
                const newWin = window.open(DATA_SO_URL, '_blank', 'noopener,noreferrer');
                if (newWin) {
                    showToast('Halaman data SO dibuka di tab baru.', 'success');
                } else {
                    alertError.innerText = 'Popup diblokir browser. Izinkan popup atau buka langsung: ' + DATA_SO_URL;
                    alertError.style.display = 'block';
                    showToast('Izinkan popup untuk membuka tab baru.', 'error');
                }
            });
        }

        fileInput.addEventListener('change', function() {
            const file = this.files[0];
            alertError.style.display = 'none';

            if (!file) return;

            const reader = new FileReader();

            reader.onload = async function(e) {
                try {
                    const data = JSON.parse(e.target.result);
                    await handleLoadedJsonData(data, false);
                    showToast('File JSON berhasil dimuat dan disimpan ke cache!', 'success');
                } catch (err) {
                    alertError.innerText = err.message || 'Gagal membaca file JSON: Format file rusak atau bukan JSON.';
                    alertError.style.display = 'block';
                }
            };

            reader.readAsText(file);
        });

        const dropzone = document.getElementById('dropzone');
        const dropzoneTitle = document.getElementById('dropzoneTitle');
        ['dragenter', 'dragover'].forEach(ev => fileInput.addEventListener(ev, () => dropzone.classList.add('dragover')));
        ['dragleave', 'drop'].forEach(ev => fileInput.addEventListener(ev, () => dropzone.classList.remove('dragover')));
        fileInput.addEventListener('click', () => { fileInput.value = ''; dropzoneTitle.innerText = 'Ketuk untuk pilih file'; });
        fileInput.addEventListener('change', () => {
            if (fileInput.files[0]) dropzoneTitle.innerText = fileInput.files[0].name;
        });

        function getItemUniqueKey(item) {
            return `${item.NAMA_RAK_FULL || ''}|${item.NOSHELF || ''}|${item.KIRIKANAN || ''}|${item.PLUMD || ''}`;
        }

        function processData(data) {
            if (!data || !Array.isArray(data.data)) return;

            const rawItems = data.data;
            const uniqueMap = new Map();
            plumdToBarcodesMap.clear();

            for (let i = 0; i < rawItems.length; i++) {
                const item = rawItems[i];
                const rakFull = String(item.NAMA_RAK || '');
                const rakShort = rakFull.substring(0, 6);
                const shelf = String(item.NOSHELF || '');
                const kirikanan = String(item.KIRIKANAN || '');
                const plumd = String(item.PLUMD || '');
                const barcd = String(item.BARCD || '');

                if (plumd && barcd) {
                    if (!plumdToBarcodesMap.has(plumd)) {
                        plumdToBarcodesMap.set(plumd, new Set());
                    }
                    plumdToBarcodesMap.get(plumd).add(barcd);
                }

                const key = `${rakFull}|${shelf}|${kirikanan}|${plumd}`;

                if (!uniqueMap.has(key)) {
                    item.NAMA_RAK_FULL = rakFull;
                    item.NAMA_RAK_SHORT = rakShort;
                    item.STOK_FISIK = undefined;
                    item.INPUT_HISTORY = [];
                    uniqueMap.set(key, item);
                }
            }

            globalProcessedItems = Array.from(uniqueMap.values());

            globalProcessedItems.sort((a, b) => {
                const cmpRak = (a.NAMA_RAK_FULL || '').localeCompare(b.NAMA_RAK_FULL || '');
                if (cmpRak !== 0) return cmpRak;

                const cmpShelf = parseInt(a.NOSHELF || 0) - parseInt(b.NOSHELF || 0);
                if (cmpShelf !== 0) return cmpShelf;

                return parseInt(a.KIRIKANAN || 0) - parseInt(b.KIRIKANAN || 0);
            });

            isDropdownPopulated = false;
            populateDropdowns(globalProcessedItems);
            updateMenuLockStatus();
        }

        function populateDropdowns(items) {
            if (isDropdownPopulated) return;

            const modisSet = new Set();
            const shelfSet = new Set();

            for (let i = 0; i < items.length; i++) {
                if (items[i].NAMA_RAK_FULL) {
                    modisSet.add(items[i].NAMA_RAK_FULL);
                }
                if (items[i].NOSHELF !== undefined && items[i].NOSHELF !== '') {
                    shelfSet.add(parseInt(items[i].NOSHELF || 0));
                }
            }

            const modisList = Array.from(modisSet).sort();
            const shelfList = Array.from(shelfSet).sort((a, b) => a - b);

            let modisOptions = '<option value="">-- Semua Modis --</option>';
            for (let i = 0; i < modisList.length; i++) {
                modisOptions += `<option value="${escapeHtml(modisList[i])}">${escapeHtml(modisList[i])}</option>`;
            }
            selectModis.innerHTML = modisOptions;

            let shelfOptions = '<option value="">-- Semua Shelfing --</option>';
            for (let i = 0; i < shelfList.length; i++) {
                shelfOptions += `<option value="${shelfList[i]}">${shelfList[i]}</option>`;
            }
            selectDariShelfing.innerHTML = shelfOptions;
            selectSampaiShelfing.innerHTML = shelfOptions;

            isDropdownPopulated = true;
        }

        btnTampilkanFilter.addEventListener('click', function() {
            saveFilterToCache();
            applyFilterAndRender();
            switchToSection('sectionLaporan');
            scrollToLastUpdatedRow();
        });

        function performSearch(query) {
            query = query.trim();

            if (!query) {
                renderTable(currentFilteredItems);
                return;
            }

            const searchedItems = currentFilteredItems.filter(item => {
                const plumd = String(item.PLUMD || '');
                if (plumd.includes(query)) return true;

                const barcodes = plumdToBarcodesMap.get(plumd);
                if (barcodes) {
                    for (let barcd of barcodes) {
                        if (barcd.includes(query)) return true;
                    }
                }

                return false;
            });

            renderTable(searchedItems);

            if (searchedItems.length === 1) {
                openInputModalByKey(getItemUniqueKey(searchedItems[0]));
            }
        }

        searchInput.addEventListener('input', function() {
            this.value = this.value.replace(/[^0-9]/g, '');
            performSearch(this.value);
        });

        btnRefreshSearch.addEventListener('click', function() {
            searchInput.value = '';
            renderTable(currentFilteredItems);
            searchInput.focus();
            showToast('Pencarian direset, menampilkan seluruh daftar item.', 'success');
        });

        btnStartScan.addEventListener('click', function() {
            if (typeof Html5Qrcode === 'undefined') {
                showToast('Pustaka scanner belum siap. Pastikan jaringan internet aktif.', 'error');
                return;
            }
            scanModal.classList.add('active');
            if (!html5QrCode) {
                html5QrCode = new Html5Qrcode("scannerContainer");
            }
            
            const config = { fps: 10, qrbox: { width: 220, height: 180 } };
            html5QrCode.start(
                { facingMode: "environment" },
                config,
                (decodedText) => {
                    searchInput.value = decodedText.replace(/[^0-9]/g, '');
                    stopScanner();
                    performSearch(searchInput.value);
                },
                (errorMessage) => {}
            ).catch(err => {
                console.error("Gagal memulai kamera:", err);
                showToast("Kamera tidak dapat diakses. Pastikan izin kamera telah diberikan.", 'error');
            });
        });

        function stopScanner() {
            if (html5QrCode && html5QrCode.isScanning) {
                html5QrCode.stop().then(() => {
                    scanModal.classList.remove('active');
                }).catch(err => console.error(err));
            } else {
                scanModal.classList.remove('active');
            }
        }

        btnCloseScanModal.addEventListener('click', stopScanner);

        btnItemBelumInput.addEventListener('click', function() {
            if (currentFilteredItems.length === 0) {
                showToast('Tidak ada data aktif.', 'error');
                return;
            }
            const filteredBelumInput = currentFilteredItems.filter(item => {
                const stokLpp = (parseInt(item.QTY) || 0) + (parseInt(item.NPB) || 0);
                return stokLpp !== 0 && item.STOK_FISIK === undefined;
            });
            renderTable(filteredBelumInput);
            showToast(`Menampilkan ${filteredBelumInput.length} item belum diinput.`, 'success');
        });

        function renderTable(items) {
            if (items.length === 0) {
                tableBody.innerHTML = `<tr><td colspan="6" style="text-align: left; color: var(--text-sub); padding: 16px;">Data tidak ditemukan.</td></tr>`;
                return;
            }

            let rowsHtml = '';
            for (let i = 0; i < items.length; i++) {
                const item = items[i];
                const stokLpp = (parseInt(item.QTY) || 0) + (parseInt(item.NPB) || 0);
                const modis = `${item.NAMA_RAK_SHORT}-${item.NOSHELF || ''}-${item.KIRIKANAN || ''}`;
                
                const itemKey = getItemUniqueKey(item);
                const isHighlight = (itemKey === lastUpdatedPlumdKey);
                const highlightClass = isHighlight ? 'last-updated-row' : '';

                const valFisik = item.STOK_FISIK !== undefined ? item.STOK_FISIK : '';
                
                const currentFisikVal = item.STOK_FISIK !== undefined ? item.STOK_FISIK : 0;
                const diff = currentFisikVal - stokLpp;
                let selisihStr = '';
                let selisihClass = '';
                if (diff > 0) {
                    selisihStr = `+${diff}`;
                    selisihClass = 'badge-selisih-positif';
                } else if (diff < 0) {
                    selisihStr = `${diff}`;
                    selisihClass = 'badge-selisih-negatif';
                } else {
                    selisihStr = '0';
                }

                const historyStr = (item.INPUT_HISTORY && item.INPUT_HISTORY.length > 0) ? item.INPUT_HISTORY.join('') : '';

                rowsHtml += `
                    <tr id="rowItem_${escapeHtml(itemKey)}" class="${highlightClass}">
                        <td>${escapeHtml(modis)}</td>
                        <td>${escapeHtml(item.PLUMD || '')}</td>
                        <td>${escapeHtml(item.DESC2 || '')}</td>
                        <td class="badge-stok">${stokLpp}</td>
                        <td class="badge-stok-fisik badge-stok-fisik-clickable" onclick="openInputModalByKey('${escapeHtml(itemKey)}')"><span>${valFisik}</span></td>
                        <td class="badge-selisih ${selisihClass}">${selisihStr}</td>
                        <td style="display:none;">${item.PRICE || ''}</td>
                        <td style="display:none;">${escapeHtml(item.BARCD || '')}</td>
                    </tr>
                    <tr class="history-row ${highlightClass}">
                        <td colspan="6" class="td-history">
                            <span class="history-text">History Input: ${escapeHtml(historyStr)}</span>
                        </td>
                    </tr>
                `;
            }

            tableBody.innerHTML = rowsHtml;
        }

        function renderTableHasilAkhir() {
            if (currentFilteredItems.length === 0) {
                tableHasilAkhirBody.innerHTML = `<tr><td colspan="6" style="text-align: left; color: var(--text-sub); padding: 16px;">Data tidak ditemukan.</td></tr>`;
                tableHasilAkhirFoot.style.display = 'none';
                return;
            }

            let rowsHtml = '';
            let grandTotalHarga = 0;

            for (let i = 0; i < currentFilteredItems.length; i++) {
                const item = currentFilteredItems[i];
                const stokLpp = (parseInt(item.QTY) || 0) + (parseInt(item.NPB) || 0);
                const modis = `${item.NAMA_RAK_SHORT}-${item.NOSHELF || ''}-${item.KIRIKANAN || ''}`;
                
                let selisih = 0;

                if (item.STOK_FISIK === undefined) {
                    selisih = -stokLpp;
                } else {
                    selisih = item.STOK_FISIK - stokLpp;
                }

                if (selisih !== 0) {
                    const harga = parseFloat(item.PRICE || 0);
                    const totalHarga = harga * selisih;
                    grandTotalHarga += totalHarga;

                    let selisihStr = '';
                    let selisihClass = '';
                    let totalHargaStr = '';

                    if (selisih > 0) {
                        selisihStr = `+${selisih}`;
                        selisihClass = 'badge-selisih-positif';
                        totalHargaStr = `+${totalHarga.toLocaleString('id-ID')}`;
                    } else {
                        selisihStr = `${selisih}`;
                        selisihClass = 'badge-selisih-negatif';
                        totalHargaStr = `${totalHarga.toLocaleString('id-ID')}`;
                    }

                    rowsHtml += `
                        <tr>
                            <td>${escapeHtml(modis)}</td>
                            <td>${escapeHtml(item.PLUMD || '')}</td>
                            <td>${escapeHtml(item.DESC2 || '')}</td>
                            <td style="text-align: right;">${harga.toLocaleString('id-ID')}</td>
                            <td class="badge-selisih ${selisihClass}">${selisihStr}</td>
                            <td style="text-align: right;" class="badge-selisih ${selisihClass}">${totalHargaStr}</td>
                        </tr>
                    `;
                }
            }

            if (rowsHtml === '') {
                tableHasilAkhirBody.innerHTML = `<tr><td colspan="6" style="text-align: left; color: var(--text-sub); padding: 16px;">Tidak ada data selisih (semua item sesuai/0).</td></tr>`;
                tableHasilAkhirFoot.style.display = 'none';
            } else {
                tableHasilAkhirBody.innerHTML = rowsHtml;
                tableHasilAkhirFoot.style.display = 'table-footer-group';

                cellTotalHargaFooter.className = '';
                if (grandTotalHarga > 0) {
                    cellTotalHargaFooter.innerText = `+${grandTotalHarga.toLocaleString('id-ID')}`;
                    cellTotalHargaFooter.classList.add('badge-selisih-positif');
                } else if (grandTotalHarga < 0) {
                    cellTotalHargaFooter.innerText = `${grandTotalHarga.toLocaleString('id-ID')}`;
                    cellTotalHargaFooter.classList.add('badge-selisih-negatif');
                } else {
                    cellTotalHargaFooter.innerText = '0';
                }
            }
        }

        function processSearchSelisihPLU() {
            const rawText = txtSearchSelisihPLU.value.trim();
            btnUploadDBSelisihPLU.style.display = 'none';
            currentSelisihSearchResult = [];

            if (!rawText) {
                tableUploadSelisihBody.innerHTML = `<tr><td colspan="6" style="text-align: left; color: var(--text-sub); padding: 16px;">Silakan isi PLU dan Selisih di kotak pencarian.</td></tr>`;
                tableUploadSelisihFoot.style.display = 'none';
                return;
            }

            if (globalProcessedItems.length === 0) {
                showToast('Data stok belum dimuat. Silakan unduh atau upload file data stok terlebih dahulu.', 'error');
                return;
            }

            const lines = rawText.split('\n');
            const pluInputMap = new Map();

            lines.forEach(line => {
                const trimmed = line.trim();
                if (!trimmed) return;
                
                const parts = trimmed.split(/\s+/);
                if (parts.length >= 2) {
                    const plu = parts[0].trim();
                    const selisihVal = parseInt(parts[1]) || 0;
                    if (plu) {
                        if (pluInputMap.has(plu)) {
                            pluInputMap.set(plu, pluInputMap.get(plu) + selisihVal);
                        } else {
                            pluInputMap.set(plu, selisihVal);
                        }
                    }
                }
            });

            if (pluInputMap.size === 0) {
                tableUploadSelisihBody.innerHTML = `<tr><td colspan="6" style="text-align: left; color: var(--text-sub); padding: 16px;">Format input tidak valid. Contoh: 20024079 -1</td></tr>`;
                tableUploadSelisihFoot.style.display = 'none';
                return;
            }

            const resultArray = [];
            let grandTotalHarga = 0;

            pluInputMap.forEach((userSelisih, plu) => {
                const matchedItems = globalProcessedItems.filter(item => String(item.PLUMD || '').trim() === plu);

                if (matchedItems.length > 0) {
                    const firstItem = matchedItems[0];
                    const modis = `${firstItem.NAMA_RAK_SHORT}-${firstItem.NOSHELF || ''}-${firstItem.KIRIKANAN || ''}`;
                    const harga = parseFloat(firstItem.PRICE || 0);
                    const totalHarga = harga * userSelisih;

                    resultArray.push({
                        nama_rak: firstItem.NAMA_RAK_FULL || '',
                        noshelf: firstItem.NOSHELF || '',
                        kirikanan: firstItem.KIRIKANAN || '',
                        plumd: plu,
                        deskripsi: firstItem.DESC2 || '',
                        harga: harga,
                        qty_lpp: (parseInt(firstItem.QTY) || 0) + (parseInt(firstItem.NPB) || 0),
                        stok_fisik: ((parseInt(firstItem.QTY) || 0) + (parseInt(firstItem.NPB) || 0)) + userSelisih,
                        selisih: userSelisih,
                        total_harga_selisih: totalHarga,
                        modisDisplay: modis
                    });

                    grandTotalHarga += totalHarga;
                } else {
                    resultArray.push({
                        nama_rak: '',
                        noshelf: '',
                        kirikanan: '',
                        plumd: plu,
                        deskripsi: 'PLU Tidak Ditemukan di Data Stok',
                        harga: 0,
                        qty_lpp: 0,
                        stok_fisik: userSelisih,
                        selisih: userSelisih,
                        total_harga_selisih: 0,
                        modisDisplay: '-'
                    });
                }
            });

            currentSelisihSearchResult = resultArray;

            let rowsHtml = '';
            resultArray.forEach(item => {
                let selisihStr = item.selisih > 0 ? `+${item.selisih}` : `${item.selisih}`;
                let selisihClass = item.selisih > 0 ? 'badge-selisih-positif' : (item.selisih < 0 ? 'badge-selisih-negatif' : '');
                let totalHargaStr = item.total_harga_selisih > 0 ? `+${item.total_harga_selisih.toLocaleString('id-ID')}` : `${item.total_harga_selisih.toLocaleString('id-ID')}`;

                rowsHtml += `
                    <tr>
                        <td>${escapeHtml(item.modisDisplay)}</td>
                        <td>${escapeHtml(item.plumd)}</td>
                        <td>${escapeHtml(item.deskripsi)}</td>
                        <td style="text-align: right;">${item.harga.toLocaleString('id-ID')}</td>
                        <td class="badge-selisih ${selisihClass}">${selisihStr}</td>
                        <td style="text-align: right;" class="badge-selisih ${selisihClass}">${totalHargaStr}</td>
                    </tr>
                `;
            });

            tableUploadSelisihBody.innerHTML = rowsHtml;
            tableUploadSelisihFoot.style.display = 'table-footer-group';

            cellTotalHargaFootUploadSelisih.className = '';
            if (grandTotalHarga > 0) {
                cellTotalHargaFootUploadSelisih.innerText = `+${grandTotalHarga.toLocaleString('id-ID')}`;
                cellTotalHargaFootUploadSelisih.classList.add('badge-selisih-positif');
            } else if (grandTotalHarga < 0) {
                cellTotalHargaFootUploadSelisih.innerText = `${grandTotalHarga.toLocaleString('id-ID')}`;
                cellTotalHargaFootUploadSelisih.classList.add('badge-selisih-negatif');
            } else {
                cellTotalHargaFootUploadSelisih.innerText = '0';
            }

            if (resultArray.length > 0) {
                btnUploadDBSelisihPLU.style.display = 'inline-flex';
            }
        }

        if (btnCariSelisihPLU) {
            btnCariSelisihPLU.addEventListener('click', processSearchSelisihPLU);
        }

        async function uploadSelisihPLUToDatabase() {
            if (currentSelisihSearchResult.length === 0) {
                showToast('Tidak ada data untuk diupload.', 'error');
                return;
            }

            if (!confirm('Apakah kamu yakin ingin mengupload data selisih PLU ini ke database MySQL?')) {
                return;
            }

            btnUploadDBSelisihPLU.disabled = true;
            showLoading('Mengunggah data ke database...');

            try {
                const formData = new FormData();
                formData.append('action', 'upload_db');
                formData.append('account', selectedAccount);
                formData.append('items', JSON.stringify(currentSelisihSearchResult));

                const response = await fetch(window.location.href, {
                    method: 'POST',
                    body: formData
                });

                const result = await response.json();

                if (result.success) {
                    showToast('Berhasil: ' + result.message, 'success');
                } else {
                    showToast('Gagal: ' + result.message, 'error');
                }
            } catch (err) {
                console.error(err);
                showToast('Terjadi kesalahan jaringan/server saat mengupload data.', 'error');
            } finally {
                hideLoading();
                btnUploadDBSelisihPLU.disabled = false;
                btnUploadDBSelisihPLU.innerHTML = '<i data-lucide="database" style="width: 14px; height: 14px;"></i> Upload Data';
                if (window.lucide) {
                    lucide.createIcons();
                }
            }
        }

        if (btnUploadDBSelisihPLU) {
            btnUploadDBSelisihPLU.addEventListener('click', uploadSelisihPLUToDatabase);
        }

        async function uploadKeDatabase() {
            if (currentFilteredItems.length === 0) {
                showToast('Tidak ada data untuk diupload.', 'error');
                return;
            }

            if (!confirm('Apakah kamu yakin ingin mengupload seluruh data tabel ini ke database MySQL?')) {
                return;
            }

            const payloadItems = currentFilteredItems.map(item => {
                const stokLpp = (parseInt(item.QTY) || 0) + (parseInt(item.NPB) || 0);
                const stokFisik = item.STOK_FISIK !== undefined ? item.STOK_FISIK : 0;
                const selisih = stokFisik - stokLpp;
                const harga = parseFloat(item.PRICE || 0);
                const totalHargaSelisih = harga * selisih;

                return {
                    nama_rak: item.NAMA_RAK_FULL || '',
                    noshelf: item.NOSHELF || '',
                    kirikanan: item.KIRIKANAN || '',
                    plumd: item.PLUMD || '',
                    deskripsi: item.DESC2 || '',
                    harga: harga,
                    qty_lpp: stokLpp,
                    stok_fisik: stokFisik,
                    selisih: selisih,
                    total_harga_selisih: totalHargaSelisih
                };
            });

            btnUploadDB.disabled = true;
            showLoading('Mengunggah data ke database...');

            try {
                const formData = new FormData();
                formData.append('action', 'upload_db');
                formData.append('account', selectedAccount);
                formData.append('items', JSON.stringify(payloadItems));

                const response = await fetch(window.location.href, {
                    method: 'POST',
                    body: formData
                });

                const result = await response.json();

                if (result.success) {
                    showToast('Berhasil: ' + result.message, 'success');
                } else {
                    showToast('Gagal: ' + result.message, 'error');
                }
            } catch (err) {
                console.error(err);
                showToast('Terjadi kesalahan jaringan/server saat mengupload data.', 'error');
            } finally {
                hideLoading();
                btnUploadDB.disabled = false;
                btnUploadDB.innerHTML = '<i data-lucide="database" style="width: 14px; height: 14px;"></i> Upload Data';
                if (window.lucide) {
                    lucide.createIcons();
                }
            }
        }

        btnUploadDB.addEventListener('click', uploadKeDatabase);

        function justifyLine(leftText, rightText, targetWidth) {
            const minSpaces = 1;
            const currentLen = leftText.length + rightText.length;
            const spacesNeeded = Math.max(minSpaces, targetWidth - currentLen);
            return leftText + ' '.repeat(spacesNeeded) + rightText;
        }

        function copyHasilAkhir() {
            if (currentFilteredItems.length === 0) {
                showToast('Tidak ada data untuk disalin.', 'error');
                return;
            }

            const itemsPlus = [];
            const itemsMinus = [];
            let grandTotalHargaSelisih = 0;

            for (let i = 0; i < currentFilteredItems.length; i++) {
                const item = currentFilteredItems[i];
                const stokLpp = (parseInt(item.QTY) || 0) + (parseInt(item.NPB) || 0);
                
                let selisih = 0;
                if (item.STOK_FISIK === undefined) {
                    selisih = -stokLpp;
                } else {
                    selisih = item.STOK_FISIK - stokLpp;
                }

                if (selisih !== 0) {
                    const harga = parseFloat(item.PRICE || 0);
                    const totalHarga = harga * selisih;
                    grandTotalHargaSelisih += totalHarga;

                    const plumd = String(item.PLUMD || '').trim();
                    const desc = String(item.DESC2 || '').trim();
                    
                    const formattedLine = {
                        plumd: plumd,
                        desc: desc,
                        selisihStr: selisih > 0 ? `(+${selisih})` : `(${selisih})`,
                        leftText: `${plumd} ${desc}`
                    };

                    if (selisih > 0) {
                        itemsPlus.push(formattedLine);
                    } else {
                        itemsMinus.push(formattedLine);
                    }
                }
            }

            if (itemsPlus.length === 0 && itemsMinus.length === 0) {
                showToast('Tidak ada data selisih untuk disalin.', 'error');
                return;
            }

            let namaRakFull = selectModis.value || (currentFilteredItems[0] ? currentFilteredItems[0].NAMA_RAK_FULL : '');
            let namaRak6Char = String(namaRakFull || '').substring(0, 6);

            let dariShelf = selectDariShelfing.value ? selectDariShelfing.value : '-';
            let sampaiShelf = selectSampaiShelfing.value ? selectSampaiShelfing.value : '-';
            let rangeShelfStr = `${dariShelf} - ${sampaiShelf}`;

            let maxLen = 35;
            const allItemsForCalc = [...itemsPlus, ...itemsMinus];
            allItemsForCalc.forEach(item => {
                const len = item.leftText.length + 1 + item.selisihStr.length;
                if (len > maxLen) maxLen = len;
            });

            let resultText = "```\n";
            resultText += `HASIL SO ( ${namaRak6Char} ) ( ${rangeShelfStr} )\n`;
            resultText += "------------------------------\n";

            if (itemsPlus.length > 0) {
                resultText += "-- ITEM PLUS --\n";
                itemsPlus.forEach(line => {
                    resultText += justifyLine(line.leftText, line.selisihStr, maxLen) + "\n";
                });
                resultText += "\n";
            }

            if (itemsMinus.length > 0) {
                resultText += "-- ITEM MINUS --\n";
                itemsMinus.forEach(line => {
                    resultText += justifyLine(line.leftText, line.selisihStr, maxLen) + "\n";
                });
            }

            resultText += "------------------------------\n";
            let formattedGrandTotal = grandTotalHargaSelisih > 0 ? `+${grandTotalHargaSelisih.toLocaleString('id-ID')}` : grandTotalHargaSelisih.toLocaleString('id-ID');
            resultText += `TOTAL SELISIH : Rp ${formattedGrandTotal}\n`;
            resultText += "```";

            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(resultText).then(() => {
                    showToast('Hasil SO berhasil disalin ke clipboard!', 'success');
                }).catch(err => {
                    fallbackCopyTextToClipboard(resultText);
                });
            } else {
                fallbackCopyTextToClipboard(resultText);
            }
        }

        function fallbackCopyTextToClipboard(text) {
            const textArea = document.createElement("textarea");
            textArea.value = text;
            textArea.style.top = "0";
            textArea.style.left = "0";
            textArea.style.position = "fixed";
            document.body.appendChild(textArea);
            textArea.focus();
            textArea.select();

            try {
                const successful = document.execCommand('copy');
                if (successful) {
                    showToast('Hasil SO berhasil disalin ke clipboard!', 'success');
                } else {
                    showToast('Gagal menyalin hasil SO.', 'error');
                }
            } catch (err) {
                showToast('Gagal menyalin hasil SO: ' + err, 'error');
            }

            document.body.removeChild(textArea);
        }

        btnSalinHasilAkhir.addEventListener('click', copyHasilAkhir);

        async function resetAccountData() {
            if (!confirm(`Apakah kamu yakin ingin mereset semua filter, inputan stok fisik, dan history ?`)) {
                return;
            }

            const filterKey = getFilterCacheKey();
            if (filterKey) {
                localStorage.removeItem(filterKey);
            }

            selectModis.value = "";
            selectDariShelfing.value = "";
            selectSampaiShelfing.value = "";

            globalProcessedItems.forEach(item => {
                item.STOK_FISIK = undefined;
                item.INPUT_HISTORY = [];
            });
            lastUpdatedPlumdKey = null;

            await saveInputStateToCache();

            updateMenuLockStatus();
            switchToSection('sectionModis');

            showToast('Data dan filter akun berhasil direset.', 'success');
        }

        btnResetHasilAkhir.addEventListener('click', resetAccountData);

        function openInputModalByKey(uniqueKey) {
            if (document.activeElement) {
                document.activeElement.blur();
            }

            activeItemKey = uniqueKey;
            
            const item = globalProcessedItems.find(it => getItemUniqueKey(it) === uniqueKey);
            if (!item) return;

            const plumdVal = String(item.PLUMD || '').trim();
            modalProductImg.src = plumdVal ? `https://cdn-klik.klikindomaret.com/klik-catalog/product/${plumdVal}_1.jpg` : '';

            modalPlumd.innerText = item.PLUMD || '-';
            modalDesc.innerText = item.DESC2 || '-';
            modalInputValue.value = '';

            inputModal.classList.add('active');
        }

        function closeModal() {
            inputModal.classList.remove('active');
            activeItemKey = null;
        }

        btnModalClose.addEventListener('click', closeModal);

        async function updateItemStock(op) {
            if (!activeItemKey) return;
            
            const item = globalProcessedItems.find(it => getItemUniqueKey(it) === activeItemKey);
            if (!item) return;

            const valInput = parseInt(modalInputValue.value) || 0;
            if (valInput <= 0) {
                showToast('Harus input angka baru bisa klik tambah atau kurang', 'error');
                return;
            }

            if (!item.INPUT_HISTORY) {
                item.INPUT_HISTORY = [];
            }

            let currentFisik = item.STOK_FISIK !== undefined ? item.STOK_FISIK : 0;

            if (op === '+') {
                currentFisik += valInput;
                if (item.INPUT_HISTORY.length === 0) {
                    item.INPUT_HISTORY.push(`${valInput}`);
                } else {
                    item.INPUT_HISTORY.push(`+${valInput}`);
                }
                showToast(`Berhasil menambah stok: +${valInput}`, 'success');
            } else if (op === '-') {
                currentFisik = Math.max(0, currentFisik - valInput);
                item.INPUT_HISTORY.push(`-${valInput}`);
                showToast(`Berhasil mengurangi stok: -${valInput}`, 'success');
            }

            item.STOK_FISIK = currentFisik;
            const updatedTargetKey = getItemUniqueKey(item);
            lastUpdatedPlumdKey = updatedTargetKey;

            await saveInputStateToCache();

            closeModal();

            searchInput.value = '';
            renderTable(currentFilteredItems);

            setTimeout(() => {
                const targetRow = document.getElementById(`rowItem_${escapeHtml(updatedTargetKey)}`);
                if (targetRow) {
                    targetRow.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            }, 100);
        }

        btnModalPlus.addEventListener('click', function() {
            updateItemStock('+');
        });

        btnModalMinus.addEventListener('click', function() {
            updateItemStock('-');
        });

        function escapeHtml(text) {
            return String(text)
                .replace(/&/g, "&amp;")
                .replace(/</g, "&lt;")
                .replace(/>/g, "&gt;")
                .replace(/"/g, "&quot;")
                .replace(/'/g, "&#039;");
        }
    </script>
</body>
</html>