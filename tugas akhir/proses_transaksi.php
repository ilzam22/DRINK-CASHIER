<?php
session_start();
if (!isset($_SESSION['is_logged_in']) || $_SESSION['is_logged_in'] !== true) {
    header("Content-Type: application/json");
    echo json_encode(['success' => false, 'message' => 'Anda harus login terlebih dahulu']);
    exit;
}

include 'koneksi.php';

$input = json_decode(file_get_contents('php://input'), true);

if (!$input || !isset($input['cart']) || !isset($input['subtotal'])) {
    header("Content-Type: application/json");
    echo json_encode(['success' => false, 'message' => 'Data tidak lengkap']);
    exit;
}

try {
    // Generate invoice ID
    $invoiceId = 'INV-' . date('YmdHis') . '-' . rand(1000, 9999);
    
    // Hitung diskon berdasarkan subtotal
    $subtotal = (float)$input['subtotal'];
    $diskon = 0.0;
    $totalBayar = $subtotal;
    
    // Jika subtotal > 500000, berikan diskon 10%
    if ($subtotal > 500000) {
        $diskon = $subtotal * 0.1;
        $totalBayar = $subtotal - $diskon;
    }
    
    // Hitung kembalian = Uang Bayar - Total Bayar
    $uangBayar = (float)$input['uangBayar'];
    $kembalian = $uangBayar - $totalBayar;
    
    // Simpan data transaksi ke session
    $_SESSION['transaction'] = [
        'invoice_id' => $invoiceId,
        'tanggal' => date('Y-m-d H:i:s'),
        'cart' => $input['cart'],
        'subtotal' => $subtotal,
        'diskon' => $diskon,
        'totalBayar' => $totalBayar,
        'uang_bayar' => $uangBayar,
        'kembalian' => $kembalian,
        'kasir' => $_SESSION['username'] ?? 'Admin'
    ];
    
    // Simpan juga ke database untuk riwayat
    $cartJson = json_encode($input['cart']);
    $query = $pdo->prepare("
        INSERT INTO transaksi (
            kode_transaksi, 
            tanggal_transaksi, 
            subtotal, 
            diskon, 
            total_bayar, 
            uang_bayar, 
            kembalian, 
            detail_produk
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?)
    ");
    
    $query->execute([
        $invoiceId,
        date('Y-m-d H:i:s'),
        $subtotal,
        $diskon,
        $totalBayar,
        $uangBayar,
        $kembalian,
        $cartJson
    ]);
    
    // Kurangi stok barang untuk setiap item di cart
    foreach ($input['cart'] as $item) {
        $kodeProduk = $item['kode_produk'];
        $qtyBeli = (int)$item['qty'];
        
        // Update stok: kurangi dengan quantity yang dibeli
        $updateStokQuery = $pdo->prepare("
            UPDATE produk 
            SET jumlah_stok = GREATEST(jumlah_stok - ?, 0)
            WHERE kode_produk = ?
        ");
        
        $updateStokQuery->execute([
            $qtyBeli,
            $kodeProduk
        ]);
        
        // Setelah update stok, selalu check dan update status berdasarkan stok terbaru
        $checkStokQuery = $pdo->prepare("
            SELECT jumlah_stok FROM produk WHERE kode_produk = ?
        ");
        $checkStokQuery->execute([$kodeProduk]);
        $result = $checkStokQuery->fetch();
        
        if ($result) {
            $stokTerbaru = (int)$result['jumlah_stok'];
            
            // Update status otomatis berdasarkan stok
            $statusBaru = ($stokTerbaru <= 0) ? 'Habis' : 'Tersedia';
            
            $updateStatusQuery = $pdo->prepare("
                UPDATE produk 
                SET status_produk = ? 
                WHERE kode_produk = ?
            ");
            $updateStatusQuery->execute([$statusBaru, $kodeProduk]);
        }
    }
    
    header("Content-Type: application/json");
    echo json_encode([
        'success' => true,
        'invoice_id' => $invoiceId,
        'message' => 'Pembayaran berhasil diproses',
        'clearCart' => true
    ]);
    
} catch (Exception $e) {
    header("Content-Type: application/json");
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>
