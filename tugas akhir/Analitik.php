<?php
session_start();
if (!isset($_SESSION['is_logged_in']) || $_SESSION['is_logged_in'] !== true) {
    header("Location: halaman_login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Analitik Penjualan - DrinkCashier</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

  <link href="https://cdn.jsdelivr.net/npm/remixicon@4.3.0/fonts/remixicon.css" rel="stylesheet">

  <style>

    *{
      margin:0;
      padding:0;
      box-sizing:border-box;
      font-family:'Poppins',sans-serif;
    }

    body{
      background:#0f172a;
      min-height:100vh;
      color:white;
      display:flex;
      overflow-x:hidden;
    }

    body::before{
      content:'';
      position:fixed;
      inset:0;
      background:
      radial-gradient(circle at top left,#ff7b00 0%,transparent 25%),
      radial-gradient(circle at bottom right,#ff006e 0%,transparent 25%),
      radial-gradient(circle at center,#00d4ff 0%,transparent 30%);
      opacity:0.18;
      animation:bgMove 10s infinite alternate ease-in-out;
      z-index:-2;
    }

    @keyframes bgMove{
      from{
        transform:scale(1) rotate(0deg);
      }
      to{
        transform:scale(1.08) rotate(4deg);
      }
    }

    /* SIDEBAR */
    .sidebar{
      width:280px;
      height:100vh;
      position:fixed;
      left:0;
      top:0;
      background:rgba(255,255,255,0.06);
      backdrop-filter:blur(20px);
      border-right:1px solid rgba(255,255,255,0.08);
      padding:25px;
      display:flex;
      flex-direction:column;
      justify-content:space-between;
    }

    .logo{
      display:flex;
      align-items:center;
      gap:15px;
      margin-bottom:40px;
    }

    .logo-icon{
      width:60px;
      height:60px;
      border-radius:18px;
      background:linear-gradient(135deg,#ff8a00,#ff0058);
      display:flex;
      justify-content:center;
      align-items:center;
      font-size:28px;
      box-shadow:0 10px 30px rgba(255,100,0,0.35);
    }

    .logo h2{
      font-size:24px;
      font-weight:700;
    }

    .logo span{
      color:#ffb347;
    }

    .menu{
      display:flex;
      flex-direction:column;
      gap:12px;
    }

    .menu a{
      text-decoration:none;
      color:white;
      padding:16px 18px;
      border-radius:18px;
      display:flex;
      align-items:center;
      gap:15px;
      transition:0.3s;
      font-size:15px;
      font-weight:500;
    }

    .menu a:hover,
    .menu .active{
      background:linear-gradient(135deg,#ff8a00,#ff0058);
      transform:translateX(5px);
      box-shadow:0 10px 25px rgba(255,100,0,0.25);
    }

    .menu a i{
      font-size:22px;
    }

    /* MAIN */
    .main{
      margin-left:280px;
      width:calc(100% - 280px);
      padding:30px;
    }

    .topbar{
      display:flex;
      justify-content:space-between;
      align-items:center;
      gap:20px;
      flex-wrap:wrap;
      margin-bottom:35px;
    }

    .topbar h1{
      font-size:36px;
      margin-bottom:10px;
    }

    .topbar p{
      color:rgba(255,255,255,0.6);
    }

    .top-actions{
      display:flex;
      gap:15px;
      flex-wrap:wrap;
    }

    .search-box{
      width:280px;
      background:rgba(255,255,255,0.08);
      border:1px solid rgba(255,255,255,0.08);
      border-radius:18px;
      padding:14px 18px;
      display:flex;
      align-items:center;
      gap:12px;
    }

    .search-box input{
      width:100%;
      background:none;
      border:none;
      outline:none;
      color:white;
    }

    .search-box input::placeholder{
      color:rgba(255,255,255,0.45);
    }

    .export-btn{
      border:none;
      padding:15px 22px;
      border-radius:18px;
      background:linear-gradient(135deg,#ff8a00,#ff0058);
      color:white;
      font-weight:600;
      cursor:pointer;
      transition:0.3s;
      box-shadow:0 10px 25px rgba(255,100,0,0.25);
    }

    .export-btn:hover{
      transform:translateY(-3px);
    }

    /* STATS */
    .stats{
      display:grid;
      grid-template-columns:repeat(auto-fit,minmax(230px,1fr));
      gap:25px;
      margin-bottom:35px;
    }

    .stat-card{
      background:rgba(255,255,255,0.08);
      border:1px solid rgba(255,255,255,0.08);
      backdrop-filter:blur(20px);
      border-radius:28px;
      padding:28px;
      position:relative;
      overflow:hidden;
      transition:0.3s;
    }

    .stat-card:hover{
      transform:translateY(-5px);
    }

    .stat-card::before{
      content:'';
      position:absolute;
      width:150px;
      height:150px;
      border-radius:50%;
      background:rgba(255,255,255,0.06);
      top:-70px;
      right:-70px;
    }

    .stat-top{
      display:flex;
      justify-content:space-between;
      align-items:center;
      margin-bottom:18px;
    }

    .stat-top i{
      font-size:32px;
    }

    .stat-card h2{
      font-size:34px;
      margin-bottom:8px;
    }

    .stat-card p{
      color:rgba(255,255,255,0.6);
      font-size:14px;
    }

    /* CHART */
    .chart-box{
      background:rgba(255,255,255,0.08);
      border:1px solid rgba(255,255,255,0.08);
      backdrop-filter:blur(20px);
      border-radius:30px;
      padding:30px;
      margin-bottom:35px;
    }

    .chart-title{
      display:flex;
      justify-content:space-between;
      align-items:center;
      margin-bottom:30px;
    }

    .chart-title h2{
      font-size:24px;
    }

    .chart-placeholder{
      height:300px;
      border-radius:24px;
      background:rgba(255,255,255,0.04);
      display:flex;
      flex-direction:column;
      justify-content:center;
      align-items:center;
      text-align:center;
      gap:15px;
      border:1px dashed rgba(255,255,255,0.08);
    }

    .chart-placeholder i{
      font-size:90px;
      color:rgba(255,255,255,0.3);
    }

    .chart-placeholder p{
      color:rgba(255,255,255,0.5);
      max-width:500px;
      line-height:1.8;
    }

    .chart-grid{
      display:grid;
      grid-template-columns:repeat(7,1fr);
      gap:14px;
      align-items:flex-end;
    }

    .chart-item{
      display:flex;
      flex-direction:column;
      align-items:center;
      gap:10px;
      min-width:0;
    }

    .chart-item .chart-label{
      color:rgba(255,255,255,0.7);
      font-size:13px;
    }

    .chart-item .chart-bar{
      width:100%;
      min-height:24px;
      border-radius:18px;
      background:linear-gradient(180deg,#ff8a00,#ff0058);
      display:flex;
      align-items:flex-end;
      justify-content:center;
      padding-bottom:8px;
      color:white;
      font-size:12px;
      transition:height .3s ease;
    }

    .chart-item .chart-value{
      color:rgba(255,255,255,0.7);
      font-size:12px;
    }

    .hidden{
      display:none !important;
    }

    /* TABLE */
    .table-box{
      background:rgba(255,255,255,0.08);
      border:1px solid rgba(255,255,255,0.08);
      backdrop-filter:blur(20px);
      border-radius:30px;
      padding:25px;
      overflow:auto;
    }

    .table-header{
      display:flex;
      justify-content:space-between;
      align-items:center;
      margin-bottom:25px;
      gap:20px;
      flex-wrap:wrap;
    }

    .table-header h2{
      font-size:24px;
    }

    .filter-box{
      display:flex;
      gap:12px;
      flex-wrap:wrap;
    }

    .filter-box button{
      border:none;
      padding:12px 18px;
      border-radius:14px;
      background:rgba(255,255,255,0.08);
      color:white;
      cursor:pointer;
      transition:0.3s;
    }

    .filter-box button:hover{
      background:linear-gradient(135deg,#ff8a00,#ff0058);
    }

    table{
      width:100%;
      border-collapse:collapse;
      min-width:1000px;
    }

    table th{
      text-align:left;
      padding:18px 15px;
      color:#ffb347;
      border-bottom:1px solid rgba(255,255,255,0.08);
      font-size:14px;
    }

    table td{
      padding:18px 15px;
      border-bottom:1px solid rgba(255,255,255,0.05);
      color:rgba(255,255,255,0.82);
      font-size:14px;
    }

    .status{
      display:inline-block;
      padding:8px 14px;
      border-radius:12px;
      background:rgba(0,255,140,0.15);
      color:#00ff9d;
      font-size:13px;
      font-weight:600;
    }

    .action-btn{
      border:none;
      width:38px;
      height:38px;
      border-radius:12px;
      cursor:pointer;
      color:white;
      margin-right:8px;
      transition:0.3s;
    }

    .edit{
      background:#ff9800;
    }

    .delete{
      background:#ff0058;
    }

    .action-btn:hover{
      transform:scale(1.08);
    }

    /* RESPONSIVE */
    @media(max-width:850px){

      .sidebar{
        width:90px;
        padding:20px 12px;
      }

      .logo h2,
      .menu a span{
        display:none;
      }

      .menu a{
        justify-content:center;
      }

      .main{
        margin-left:90px;
        width:calc(100% - 90px);
      }

    }

    @media(max-width:650px){

      .main{
        padding:20px;
      }

      .topbar{
        flex-direction:column;
        align-items:flex-start;
      }

      .top-actions{
        width:100%;
        flex-direction:column;
      }

      .search-box,
      .export-btn{
        width:100%;
      }

      .topbar h1{
        font-size:28px;
      }

    }

  </style>
</head>
<body>

  <!-- SIDEBAR -->
  <aside class="sidebar">

    <div>

      <div class="logo">

        <div class="logo-icon">
          <i class="ri-cup-line"></i>
        </div>

        <h2>Drink<span>Cashier</span></h2>

      </div>

      <div class="menu">

        <a href="dashboard.php">
          <i class="ri-dashboard-3-line"></i>
          <span>Beranda</span>
        </a>

        <a href="kelola_produk.php">
          <i class="ri-shopping-bag-3-line"></i>
          <span>Kelola Data</span>
        </a>

        <a href="transaksi.php">
          <i class="ri-shopping-cart-2-line"></i>
          <span>Transaksi</span>
        </a>

        <a href="Analitik.php" class="active">
          <i class="ri-bar-chart-box-line"></i>
          <span>Analitik</span>
        </a>

        <a href="#">
          <i class="ri-settings-3-line"></i>
          <span>Pengaturan</span>
        </a>

      </div>

    </div>

  </aside>

  <!-- MAIN -->
  <main class="main">

    <div class="topbar">

      <div>
        <h1>Analitik Penjualan </h1>
        <p>Monitoring transaksi dan laporan penjualan secara realtime.</p>
      </div>

      <div class="top-actions">

        <div class="search-box">
          <i class="ri-search-line"></i>
          <input id="searchInput" type="text" placeholder="Cari transaksi...">
        </div>

        <button id="exportBtn" class="export-btn" type="button">
          Export Laporan
        </button>

      </div>

    </div>

    <!-- STATS -->
    <div class="stats">

      <div class="stat-card">
        <div class="stat-top">
          <p>Total Transaksi</p>
          <i class="ri-shopping-bag-3-line"></i>
        </div>

        <h2 id="totalTransaksi">0</h2>
        <p id="totalTransaksiDesc">Belum ada transaksi tersimpan</p>
      </div>

      <div class="stat-card">
        <div class="stat-top">
          <p>Total Pendapatan</p>
          <i class="ri-money-dollar-circle-line"></i>
        </div>

        <h2 id="totalRevenue">Rp 0</h2>
        <p id="totalRevenueDesc">Belum ada pemasukan</p>
      </div>

      <div class="stat-card">
        <div class="stat-top">
          <p>Produk Terjual</p>
          <i class="ri-store-2-line"></i>
        </div>

        <h2 id="totalProducts">0</h2>
        <p id="totalProductsDesc">Belum ada produk terjual</p>
      </div>

      <div class="stat-card">
        <div class="stat-top">
          <p>Transaksi Hari Ini</p>
          <i class="ri-calendar-check-line"></i>
        </div>

        <h2 id="todayTransaksi">0</h2>
        <p id="todayTransaksiDesc">Belum ada transaksi hari ini</p>
      </div>

    </div>

    <!-- CHART - SALES TABLE -->
    <div class="chart-box">

      <div class="chart-title">
        <h2>Tabel Penjualan</h2>
        <i class="ri-table-line"></i>
      </div>

      <div class="table-box" style="background: transparent; border: none; padding: 0; margin-top: 0;">
        <table id="salesTable" style="margin-top: 0;">
          <thead>
            <tr>
              <th>Tanggal</th>
              <th>Kode Transaksi</th>
              <th>Total Belanja</th>
              <th>Diskon</th>
              <th>Total Bayar</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody id="salesTableBody">
            <tr>
              <td colspan="6" style="text-align:center; padding:24px 15px;">Memuat data penjualan...</td>
            </tr>
          </tbody>
        </table>
      </div>

    </div>

    <!-- TABLE -->
    <div class="table-box">

      <div class="table-header">

        <h2>Riwayat Transaksi</h2>

        <div class="filter-box">
          <button data-range="all" class="active">Semua</button>
          <button data-range="today">Hari Ini</button>
          <button data-range="week">Mingguan</button>
          <button data-range="month">Bulanan</button>
        </div>

      </div>

      <table>

        <thead>
          <tr>
            <th>Kode</th>
            <th>Produk</th>
            <th>Jumlah</th>
            <th>Subtotal</th>
            <th>Diskon</th>
            <th>Total Bayar</th>
            <th>Uang Bayar</th>
            <th>Kembalian</th>
            <th>Status</th>
            <th>Aksi</th>
          </tr>
        </thead>

        <tbody id="transactionTableBody">
          <tr>
            <td colspan="10" style="text-align:center; padding:24px 15px;">Memuat data transaksi...</td>
          </tr>
        </tbody>

      </table>

    </div>

  </main>

  <script>
    const state = {
      range: 'all',
      search: ''
    };

    const totalTransaksiEl = document.getElementById('totalTransaksi');
    const totalRevenueEl = document.getElementById('totalRevenue');
    const totalProductsEl = document.getElementById('totalProducts');
    const todayTransaksiEl = document.getElementById('todayTransaksi');
    const salesTableBody = document.getElementById('salesTableBody');
    const transactionTableBody = document.getElementById('transactionTableBody');
    const searchInput = document.getElementById('searchInput');
    const exportBtn = document.getElementById('exportBtn');
    const filterButtons = Array.from(document.querySelectorAll('.filter-box button'));

    function formatRupiah(value) {
      return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        maximumFractionDigits: 0
      }).format(value);
    }

    function escapeHtml(text) {
      return String(text)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
    }

    function setActiveFilterButton() {
      filterButtons.forEach(button => {
        button.classList.toggle('active', button.dataset.range === state.range);
      });
    }

    function renderSalesTable(transactions) {
      if (!transactions.length) {
        salesTableBody.innerHTML = `
          <tr>
            <td colspan="6" style="text-align:center; padding:24px 15px;">Tidak ada data penjualan untuk periode ini.</td>
          </tr>
        `;
        return;
      }

      salesTableBody.innerHTML = transactions.map(tx => `
        <tr>
          <td>${escapeHtml(tx.tanggal)}</td>
          <td>${escapeHtml(tx.kode)}</td>
          <td>${escapeHtml(formatRupiah(tx.subtotal))}</td>
          <td>${escapeHtml(formatRupiah(tx.diskon))}</td>
          <td>${escapeHtml(formatRupiah(tx.totalBayar))}</td>
          <td><span class="status">${escapeHtml(tx.status)}</span></td>
        </tr>
      `).join('');
    }

    function renderChart(chart) {
      // Chart function kept for compatibility but now just renders sales table
      // The sales table is populated through renderSalesTable
    }

    function renderTable(transactions) {
      if (!transactions.length) {
        transactionTableBody.innerHTML = `
          <tr>
            <td colspan="10" style="text-align:center; padding:24px 15px;">Tidak ada transaksi untuk periode ini.</td>
          </tr>
        `;
        return;
      }

      transactionTableBody.innerHTML = transactions.map(tx => `
        <tr>
          <td>${escapeHtml(tx.kode)}</td>
          <td>${escapeHtml(tx.productSummary || 'Belum Ada Data')}</td>
          <td>${escapeHtml(tx.quantity)}</td>
          <td>${escapeHtml(formatRupiah(tx.subtotal))}</td>
          <td>${escapeHtml(formatRupiah(tx.diskon))}</td>
          <td>${escapeHtml(formatRupiah(tx.totalBayar))}</td>
          <td>${escapeHtml(formatRupiah(tx.uangBayar))}</td>
          <td>${escapeHtml(formatRupiah(tx.kembalian))}</td>
          <td><span class="status">${escapeHtml(tx.status)}</span></td>
          <td>
            <button class="action-btn edit" type="button">
              <i class="ri-edit-line"></i>
            </button>
            <button class="action-btn delete" type="button">
              <i class="ri-delete-bin-line"></i>
            </button>
          </td>
        </tr>
      `).join('');
    }

    function renderSummary(summary) {
      totalTransaksiEl.textContent = summary.totalTransactions;
      totalRevenueEl.textContent = formatRupiah(summary.totalRevenue);
      totalProductsEl.textContent = summary.totalProducts;
      todayTransaksiEl.textContent = summary.todayTransactions;

      document.getElementById('totalTransaksiDesc').textContent = summary.totalTransactions > 0
        ? `Mencatat ${summary.totalTransactions} transaksi.`
        : 'Belum ada transaksi tersimpan';
      document.getElementById('totalRevenueDesc').textContent = summary.totalRevenue > 0
        ? 'Total pendapatan dari semua transaksi.'
        : 'Belum ada pemasukan';
      document.getElementById('totalProductsDesc').textContent = summary.totalProducts > 0
        ? `Total jumlah item terjual: ${summary.totalProducts}.`
        : 'Belum ada produk terjual';
      document.getElementById('todayTransaksiDesc').textContent = summary.todayTransactions > 0
        ? `${summary.todayTransactions} transaksi tercatat hari ini.`
        : 'Belum ada transaksi hari ini';
    }

    async function fetchAnalytics() {
      const url = `analitik_data.php?range=${encodeURIComponent(state.range)}${state.search ? `&search=${encodeURIComponent(state.search)}` : ''}`;

      try {
        const response = await fetch(url);
        const data = await response.json();

        if (!data.success) {
          throw new Error(data.message || 'Gagal memuat data.');
        }

        renderSummary(data.summary);
        renderSalesTable(data.transactions);
        renderTable(data.transactions);
      } catch (error) {
        transactionTableBody.innerHTML = `
          <tr>
            <td colspan="10" style="text-align:center; padding:24px 15px; color:#ff7676;">${escapeHtml(error.message)}</td>
          </tr>
        `;
        salesTableBody.innerHTML = `
          <tr>
            <td colspan="6" style="text-align:center; padding:24px 15px; color:#ff7676;">${escapeHtml(error.message)}</td>
          </tr>
        `;
      }
    }

    let debounceTimer;
    searchInput.addEventListener('input', () => {
      clearTimeout(debounceTimer);
      debounceTimer = setTimeout(() => {
        state.search = searchInput.value.trim();
        fetchAnalytics();
      }, 300);
    });

    filterButtons.forEach(button => {
      button.addEventListener('click', () => {
        state.range = button.dataset.range;
        setActiveFilterButton();
        fetchAnalytics();
      });
    });

    exportBtn.addEventListener('click', () => {
      const url = `export_laporan.php?range=${encodeURIComponent(state.range)}${state.search ? `&search=${encodeURIComponent(state.search)}` : ''}`;
      window.location.href = url;
    });

    setActiveFilterButton();
    fetchAnalytics();
    setInterval(fetchAnalytics, 10000);
  </script>

</body>
</html>