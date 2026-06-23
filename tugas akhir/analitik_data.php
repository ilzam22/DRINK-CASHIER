<?php
session_start();
if (!isset($_SESSION['is_logged_in']) || $_SESSION['is_logged_in'] !== true) {
    header('Content-Type: application/json; charset=utf-8');
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Anda harus login terlebih dahulu']);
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

    $totalTransactions = count($transactions);
    $totalRevenue = 0.0;
    $todayTransactions = 0;
    $totalProducts = 0;
    $rows = [];

    foreach ($transactions as $row) {
        $detail = json_decode($row['detail_produk'], true);
        if (!is_array($detail)) {
            $detail = [];
        }

        $productSummary = [];
        $productCount = 0;

        foreach ($detail as $item) {
            $qty = isset($item['qty']) ? (int)$item['qty'] : (int)($item['jumlah'] ?? $item['quantity'] ?? 0);
            $name = $item['nama_produk'] ?? $item['nama'] ?? $item['name'] ?? $item['produk'] ?? 'Produk tidak diketahui';
            $productSummary[] = $name . ' x' . $qty;
            $productCount += $qty;
        }

        $totalProducts += $productCount;
        
        // Calculate discount based on transaction total
        $subtotal = (float)$row['subtotal'];
        $discountAmount = 0.0;
        $finalTotal = $subtotal;
        
        // Apply 10% discount if total > 500,000
        if ($subtotal > 500000) {
            $discountAmount = $subtotal * 0.1;
            $finalTotal = $subtotal - $discountAmount;
        }
        
        $totalRevenue += $finalTotal;

        if (date('Y-m-d', strtotime($row['tanggal_transaksi'])) === date('Y-m-d')) {
            $todayTransactions++;
        }

        $rows[] = [
            'kode' => $row['kode_transaksi'],
            'tanggal' => date('Y-m-d H:i:s', strtotime($row['tanggal_transaksi'])),
            'productSummary' => implode(', ', $productSummary),
            'quantity' => $productCount,
            'subtotal' => $subtotal,
            'diskon' => $discountAmount,
            'totalBayar' => $finalTotal,
            'uangBayar' => (float)$row['uang_bayar'],
            'kembalian' => (float)$row['uang_bayar'] - $finalTotal,
            'status' => 'Selesai'
        ];
    }

    $chartStmt = $pdo->prepare(
        "SELECT DATE(tanggal_transaksi) AS tanggal, SUM(total_bayar) AS total
         FROM transaksi
         WHERE tanggal_transaksi >= DATE_SUB(CURDATE(), INTERVAL 6 DAY)
         GROUP BY DATE(tanggal_transaksi)
         ORDER BY DATE(tanggal_transaksi)"
    );
    $chartStmt->execute();
    $chartRows = $chartStmt->fetchAll();

    $chartMap = [];
    foreach ($chartRows as $row) {
        $chartMap[$row['tanggal']] = (float)$row['total'];
    }

    $chart = [];
    for ($i = 6; $i >= 0; $i--) {
        $day = date('Y-m-d', strtotime("-$i days"));
        $chart[] = [
            'day' => date('D', strtotime($day)),
            'label' => date('d M', strtotime($day)),
            'total' => $chartMap[$day] ?? 0.0
        ];
    }

    header('Content-Type: application/json; charset=utf-8');
    echo json_encode([
        'success' => true,
        'summary' => [
            'totalTransactions' => $totalTransactions,
            'totalRevenue' => $totalRevenue,
            'totalProducts' => $totalProducts,
            'todayTransactions' => $todayTransactions
        ],
        'chart' => $chart,
        'transactions' => $rows
    ]);
    exit;
} catch (PDOException $e) {
    header('Content-Type: application/json; charset=utf-8');
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    exit;
}
