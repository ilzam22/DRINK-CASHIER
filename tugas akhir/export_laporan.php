<?php
session_start();
if (!isset($_SESSION['is_logged_in']) || $_SESSION['is_logged_in'] !== true) {
    header('Location: halaman_login.php');
    exit;
}

include 'koneksi.php';

$range = $_GET['range'] ?? 'all';
$search = trim($_GET['search'] ?? '');
$validRanges = ['all', 'today', 'week', 'month'];
if (!in_array($range, $validRanges, true)) {
    $range = 'all';
}

$whereClauses = [];
$params = [];

if ($range === 'today') {
    $whereClauses[] = 'DATE(tanggal_transaksi) = CURDATE()';
} elseif ($range === 'week') {
    $whereClauses[] = 'tanggal_transaksi >= DATE_SUB(CURDATE(), INTERVAL 6 DAY)';
} elseif ($range === 'month') {
    $whereClauses[] = 'YEAR(tanggal_transaksi) = YEAR(CURDATE()) AND MONTH(tanggal_transaksi) = MONTH(CURDATE())';
}

if ($search !== '') {
    $whereClauses[] = '(kode_transaksi LIKE :search OR detail_produk LIKE :search)';
    $params[':search'] = '%' . $search . '%';
}

$whereSql = count($whereClauses) ? 'WHERE ' . implode(' AND ', $whereClauses) : '';

try {
    $stmt = $pdo->prepare("SELECT * FROM transaksi $whereSql ORDER BY tanggal_transaksi DESC");
    $stmt->execute($params);
    $transactions = $stmt->fetchAll();

    $filename = 'laporan_penjualan_' . date('Ymd_His') . '.csv';
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    echo "\xEF\xBB\xBF"; // BOM for Excel compatibility

    $output = fopen('php://output', 'w');
    fputcsv($output, ['Kode Transaksi', 'Tanggal', 'Produk', 'Jumlah', 'Subtotal', 'Diskon', 'Total Bayar', 'Uang Bayar', 'Kembalian']);

    foreach ($transactions as $row) {
        $detail = json_decode($row['detail_produk'], true);
        if (!is_array($detail)) {
            $detail = [];
        }

        $productSummary = [];
        $productCount = 0;
        foreach ($detail as $item) {
            $qty = isset($item['jumlah']) ? (int)$item['jumlah'] : (int)($item['quantity'] ?? 0);
            $name = $item['nama'] ?? $item['name'] ?? $item['produk'] ?? 'Produk tidak diketahui';
            $productSummary[] = $name . ' x' . $qty;
            $productCount += $qty;
        }

        fputcsv($output, [
            $row['kode_transaksi'],
            $row['tanggal_transaksi'],
            implode(', ', $productSummary),
            $productCount,
            number_format($row['subtotal'], 2, '.', ','),
            number_format($row['diskon'], 2, '.', ','),
            number_format($row['total_bayar'], 2, '.', ','),
            number_format($row['uang_bayar'], 2, '.', ','),
            number_format($row['kembalian'], 2, '.', ',')
        ]);
    }

    fclose($output);
    exit;
} catch (PDOException $e) {
    echo 'Gagal membuat laporan: ' . $e->getMessage();
    exit;
}
