# DrinkCashier - Sistem Kasir Minuman Berbasis Web

Sistem kasir modern untuk toko minuman dengan antarmuka yang elegan dan responsif. Dibangun menggunakan PHP, MySQL, dan HTML5 dengan desain glassmorphism yang menarik.

---

## 📋 Fitur yang Sudah Selesai & Berfungsi

### ✅ **Autentikasi & Keamanan**
- Halaman login dengan validasi session
- Query prepared statements untuk keamanan SQL injection
- Logout dengan clear session dan localStorage
- Proteksi halaman dengan session check (redirect ke login jika belum authenticated)
- Password handling dengan dual support (hashed bcrypt + plaintext)
- Session management untuk user tracking

### ✅ **Kelola Produk (CRUD Lengkap - Fully Functional)**
- **Create (Tambah Produk)** - `tambah_produk.php` + `proses_tambah_produk.php`
  - Form input data produk lengkap dengan validasi
  - Upload gambar produk (JPG, PNG, WEBP)
  - Real-time preview gambar saat upload
  - Auto-generate nama file gambar dengan timestamp + uniqid
  - Validasi input semua field
  - Insert ke database dengan error handling

- **Read (Lihat Daftar Produk)** - `kelola_produk.php`
  - Tabel data produk dengan informasi lengkap
  - JOIN dengan tabel kategori untuk tampil nama kategori
  - Menampilkan: Kode, Nama, Kategori, Harga, Stok, Status, Gambar, Aksi
  - Format harga dengan separator ribuan (Rp X.XXX)
  - Status produk dengan color coding (Tersedia=Hijau, Habis=Merah)
  - Thumbnail gambar produk

- **Update (Edit Produk)** - `edit_produk.php` + `proses_edit_produk.php`
  - Form edit dengan data terisi dari database berdasarkan kode produk
  - Edit semua field: nama, kategori, harga, stok, status, deskripsi
  - Upload gambar baru (opsional)
  - Auto-delete gambar lama dari server saat upload gambar baru
  - Real-time preview perubahan
  - Kode produk read-only (tidak bisa diubah)

- **Delete (Hapus Produk)** - `hapus_produk.php`
  - Tombol hapus dengan konfirmasi JavaScript
  - Auto-delete file gambar dari folder uploads
  - Notifikasi sukses setelah hapus
  - Redirect kembali ke daftar produk

### ✅ **Dashboard & Statistik**
- Halaman beranda dengan welcome greeting
- Statistik real-time:
  - Total jumlah produk
  - Total stok tersedia
  - Jumlah produk habis
  - Jumlah kategori
- Menampilkan status sistem database
- Informasi aktivitas terbaru (placeholder untuk integrasi transaksi)
- Responsive grid layout untuk berbagai ukuran layar

### ✅ **Sistem Transaksi/Penjualan** - `transaksi.php` + `proses_transaksi.php`
- **Fitur Utama:**
  - Halaman kasir interaktif dengan shopping cart
  - Menampilkan semua produk aktif dari database (JOIN dengan kategori)
  - Sistem keranjang belanja dengan JavaScript (LocalStorage)
  - Menambah/mengurangi produk ke keranjang
  - Real-time calculation untuk subtotal dan kembalian
  - Input jumlah item dan harga pembayaran
  - Validasi stok produk
  
- **Proses Pembayaran:**
  - AJAX untuk submit transaksi tanpa reload page
  - Generate invoice ID otomatis: `INV-YYYYMMDDHHmmss-XXXX`
  - Simpan transaksi ke database table `transaksi`
  - Simpan detail produk sebagai JSON di database
  - Return response JSON dengan status sukses/gagal
  - Clear cart setelah transaksi berhasil

### ✅ **Halaman Struk/Receipt** - `struk.php`
- Halaman untuk menampilkan struk pembayaran
- Menampilkan detail transaksi dari localStorage/session:
  - Nomor invoice
  - Tanggal dan jam transaksi
  - Nama kasir
  - Detail produk (nama, harga, qty, subtotal)
  - Subtotal, diskon, total bayar, uang bayar, kembalian
- Design responsif untuk print A4
- Styling glassmorphism sesuai tema aplikasi

### ✅ **Antarmuka User (UI/UX)**
- Sidebar navigasi dengan menu utama (Beranda, Kelola Data, Transaksi, Analitik, System Check)
- Responsive design (mobile-friendly)
- Tema dark dengan glassmorphism effect
- Gradient buttons dengan hover effects dan transition
- Notifikasi success/error messages dengan JavaScript
- Preview card real-time untuk produk
- Icon dari Remix Icon library
- Font Poppins dari Google Fonts
- Grid layout modern dan clean

### ✅ **Database Integration**
- Koneksi PDO ke MySQL dengan charset utf8mb4
- Error handling dengan try-catch PDOException
- Support untuk NULL values di kategori
- Query dengan prepared statements (secure dari SQL injection)
- Attribute FETCH_ASSOC untuk hasil array format
- Attribute ERRMODE_EXCEPTION untuk error handling

### ✅ **System Check & Setup**
- File `system_check.php` untuk verifikasi sistem
- Cek koneksi database
- Cek keberadaan tabel (produk, kategori, transaksi, users)
- Cek file penting
- Cek jumlah data di database
- File `setup_database.php` untuk membuat tabel transaksi otomatis

---

## 📊 Proses-Proses yang Dilakukan Sistem

### 1. **Proses Login**
```
User Input Username & Password
↓
Validasi input (tidak boleh kosong)
↓
Query database table users dengan prepared statement
↓
Cek password: support bcrypt hash + plaintext
↓
Jika match → SET SESSION (user_id, username, is_logged_in)
            → Redirect ke dashboard.php
↓
Jika tidak match → Tampilkan error message
```

### 2. **Proses Tambah Produk**
```
Form Submit dari tambah_produk.php
↓
Server side: proses_tambah_produk.php
↓
1. Validasi input (kode, nama, kategori, harga, stok, status)
2. Handle upload gambar:
   - Validasi extension (jpg, jpeg, png, webp)
   - Generate nama file: timestamp_uniqid.ext
   - Move file ke folder uploads/
3. INSERT ke table produk dengan prepared statement
4. Redirect ke kelola_produk.php dengan success message
```

### 3. **Proses Edit Produk**
```
Klik tombol Edit pada tabel produk
↓
Query database untuk ambil data produk berdasarkan kode_produk
↓
Tampilkan form edit_produk.php dengan data terisi
↓
User edit dan submit
↓
Server side: proses_edit_produk.php
↓
1. Validasi input
2. Jika ada upload gambar baru:
   - Hapus file gambar lama
   - Upload gambar baru dengan nama auto-generate
3. UPDATE table produk
4. Redirect dengan success message
```

### 4. **Proses Hapus Produk**
```
Klik tombol Hapus pada tabel produk
↓
JavaScript confirmation dialog
↓
Jika yes: Submit ke hapus_produk.php
↓
Server side: hapus_produk.php
↓
1. Query untuk ambil nama file gambar
2. Hapus file gambar dari folder uploads/
3. DELETE dari table produk
4. Redirect ke kelola_produk.php
```

### 5. **Proses Transaksi/Penjualan**
```
User akses halaman transaksi.php
↓
Load data produk aktif dari database (JOIN kategori)
↓
User pilih produk dan input jumlah → Klik "Tambah ke Keranjang"
↓
JavaScript: addToCart()
├─ Validasi jumlah input
├─ Cek stok produk
├─ Buat object: {id_produk, kode, nama, harga, qty, subtotal}
├─ Push ke array cart[] di LocalStorage
└─ Update tampilan keranjang + hitung total

User input "Uang Bayar" → Klik "Bayar"
↓
JavaScript: processPayment()
├─ Validasi cart tidak kosong
├─ Hitung: subtotal, kembalian
├─ AJAX POST ke proses_transaksi.php
│  └─ Data: cart[], subtotal, uang_bayar, kembalian
└─ Response: {success: true, invoice_id: "INV-...", clearCart: true}

Server side: proses_transaksi.php
├─ Generate invoice ID: INV-YYYYMMDDHHmmss-XXXX
├─ SET SESSION transaction dengan semua data
├─ INSERT ke table transaksi:
│  - kode_transaksi (invoice ID)
│  - tanggal_transaksi (datetime)
│  - subtotal, diskon, total_bayar, uang_bayar, kembalian
│  - detail_produk (JSON array)
└─ Return JSON success

Client side: Jika sukses
  └─ Cart dibersihkan dan invoice tersedia untuk tampilan struk

---

## 📈 Pembaruan Analitik & Laporan

### ✅ Analitik Penjualan Real-Time
- Halaman `Analitik.php` menampilkan data transaksi secara langsung dari tabel `transaksi`
- Ringkasan yang dihitung secara otomatis:
  - Total transaksi
  - Total pendapatan
  - Produk terjual
  - Transaksi hari ini
- Grafik penjualan 7 hari terakhir dengan bar chart dinamis
- Filter periode: `Semua`, `Hari Ini`, `Mingguan`, `Bulanan`
- Pencarian transaksi langsung berdasarkan kode atau detail produk

### ✅ Ekspor Laporan Penjualan
- `export_laporan.php` menghasilkan file CSV dari data `transaksi`
- Mendukung filter periode dan pencarian saat ekspor
- Tidak memerlukan tabel tambahan khusus `export_laporan`
- Hanya membaca data dari tabel `transaksi` dan mengonversinya ke CSV

### 🔧 Perbaikan Teknis
- `analitik_data.php` memproses `detail_produk` JSON dan menghitung:
  - jumlah item per transaksi
  - ringkasan nama produk + qty
  - total pendapatan
- Perbaikan parsing JSON untuk field `qty` dan `nama_produk`
- UI Analytics sekarang menampilkan keterangan ringkasan yang sesuai dengan data saat ini

├─ Clear LocalStorage cart
├─ Redirect ke struk.php
└─ Tampilkan struk pembayaran
```

### 6. **Proses Logout**
```
User klik Logout
↓
JavaScript redirect
↓
Hapus SESSION variables
├─ Unset is_logged_in
├─ Unset username
└─ Unset user_id
↓
Clear localStorage & sessionStorage
↓
Redirect ke halaman_login.php
```

---

## 🗄️ Struktur & Schema Database

### Database Name: `my_kasir`

### Tabel 1: `users`
```sql
Fungsi: Menyimpan data pengguna/kasir

Struktur:
- id_user (INT, PRIMARY KEY, AUTO_INCREMENT)
- username (VARCHAR(50), UNIQUE) - Username login
- password (VARCHAR(255)) - Password (bcrypt hash atau plaintext)
- email (VARCHAR(100), OPTIONAL)
- nama_lengkap (VARCHAR(100), OPTIONAL)
- role (VARCHAR(20), DEFAULT='kasir') - admin, kasir, owner
- status (ENUM('aktif', 'nonaktif'), DEFAULT='aktif')
- created_at (TIMESTAMP, DEFAULT CURRENT_TIMESTAMP)
- updated_at (TIMESTAMP, DEFAULT CURRENT_TIMESTAMP ON UPDATE)
```

### Tabel 2: `kategori`
```sql
Fungsi: Menyimpan kategori produk (Kopi, Teh, Jus, Smoothie, dll)

Struktur:
- id_kategori (INT, PRIMARY KEY, AUTO_INCREMENT)
- nama_kategori (VARCHAR(100)) - Nama kategori
- deskripsi_kategori (TEXT, OPTIONAL)
- created_at (TIMESTAMP, DEFAULT CURRENT_TIMESTAMP)
```

### Tabel 3: `produk`
```sql
Fungsi: Menyimpan data produk minuman dengan detail lengkap

Struktur:
- kode_produk (VARCHAR(50), PRIMARY KEY) - Kode unik produk (auto-generated)
- nama_produk (VARCHAR(100)) - Nama produk
- id_kategori (INT, FOREIGN KEY) - Reference ke tabel kategori
- harga_produk (INT) - Harga jual dalam rupiah
- jumlah_stok (INT) - Stok tersedia saat ini
- status_produk (ENUM('Tersedia', 'Habis', 'Draft'), DEFAULT='Tersedia')
- deskripsi_produk (TEXT, OPTIONAL) - Deskripsi detail produk
- gambar_produk (VARCHAR(255), OPTIONAL) - Nama file gambar (disimpan di folder uploads/)
- created_at (TIMESTAMP, DEFAULT CURRENT_TIMESTAMP)
- updated_at (TIMESTAMP, DEFAULT CURRENT_TIMESTAMP ON UPDATE)

Relasi: MANY produk → ONE kategori
Foreign Key: id_kategori → kategori.id_kategori
```

### Tabel 4: `transaksi`
```sql
Fungsi: Menyimpan riwayat semua transaksi penjualan

Struktur:
- id_transaksi (INT, PRIMARY KEY, AUTO_INCREMENT) - Auto increment ID
- kode_transaksi (VARCHAR(50), UNIQUE) - Invoice number (INV-YYYYMMDDHHmmss-XXXX)
- tanggal_transaksi (DATETIME, DEFAULT CURRENT_TIMESTAMP) - Waktu transaksi
- subtotal (DECIMAL(12,2)) - Total harga sebelum diskon
- diskon (DECIMAL(12,2), DEFAULT 0) - Jumlah diskon
- total_bayar (DECIMAL(12,2)) - Total yang harus dibayar (subtotal - diskon)
- uang_bayar (DECIMAL(12,2)) - Uang yang dibayarkan customer
- kembalian (DECIMAL(12,2)) - Uang kembalian
- detail_produk (LONGTEXT) - JSON array berisi detail produk yang dijual
  └─ Format: [{"id_produk":"...", "kode":"...", "nama":"...", "harga":..., "qty":..., "subtotal":...}, ...]
- created_at (TIMESTAMP, DEFAULT CURRENT_TIMESTAMP) - Waktu record dibuat
```

### Relasi Tabel:
```
users (1) ←→ (0..N) transaksi
           └─ Melalui session username

kategori (1) ←→ (0..N) produk
           └─ id_kategori

produk (0..N) ←→ (1) transaksi
           └─ Melalui detail_produk JSON
```

### ERD Diagram:
```
┌─────────────┐
│   users     │
├─────────────┤
│ id_user (PK)│
│ username    │
│ password    │
│ email       │
│ role        │
│ status      │
└─────────────┘
      │
      │ (session login)
      ↓
┌──────────────────────┐
│   kategori           │
├──────────────────────┤
│ id_kategori (PK)     │
│ nama_kategori        │
│ deskripsi_kategori   │
└──────────────────────┘
      ↑ (1)
      │ (N)
      │
┌──────────────────────────┐
│     produk               │
├──────────────────────────┤
│ kode_produk (PK)         │
│ nama_produk              │
│ id_kategori (FK) ────────┘
│ harga_produk             │
│ jumlah_stok              │
│ status_produk            │
│ gambar_produk            │
└──────────────────────────┘
      │ (referenced dalam JSON)
      ↓ (0..N)
┌──────────────────────────┐
│     transaksi            │
├──────────────────────────┤
│ id_transaksi (PK)        │
│ kode_transaksi (UNIQUE)  │
│ tanggal_transaksi        │
│ subtotal                 │
│ diskon                   │
│ total_bayar              │
│ uang_bayar               │
│ kembalian                │
│ detail_produk (JSON)     │
└──────────────────────────┘
```

### Sample Query untuk Analisis:

1. **Lihat semua transaksi hari ini dengan detail produk:**
```sql
SELECT id_transaksi, kode_transaksi, tanggal_transaksi, 
       subtotal, total_bayar, kembalian, detail_produk
FROM transaksi
WHERE DATE(tanggal_transaksi) = CURDATE()
ORDER BY tanggal_transaksi DESC;
```

2. **Hitung total penjualan per kategori:**
```sql
SELECT k.nama_kategori, COUNT(*) as jumlah_transaksi, 
       SUM(p.harga_produk) as total_penjualan
FROM transaksi t
JOIN produk p ON p.kode_produk IN (
  SELECT JSON_UNQUOTE(JSON_EXTRACT(detail_produk, CONCAT('$[*].kode')))
  FROM transaksi
)
JOIN kategori k ON p.id_kategori = k.id_kategori
GROUP BY k.nama_kategori;
```

3. **Lihat produk dengan stok terendah:**
```sql
SELECT kode_produk, nama_produk, jumlah_stok, harga_produk
FROM produk
WHERE jumlah_stok <= 10 AND status_produk != 'Habis'
ORDER BY jumlah_stok ASC;
```

### ⚠️ **Fitur yang akan ditambahkan**
- [ ] Search & Filter produk di tabel
- [ ] Pagination untuk daftar produk
- [ ] Validasi harga minimum
- [ ] Validasi stok sebelum penjualan
- [ ] Edit password user
- [ ] Log aktivitas admin
- [ ] Backup database otomatis
- [ ] Export data produk (CSV/Excel)
- [ ] QR Code scanner untuk produk
- [ ] Multiple user accounts dengan role

---

---

## 🛠️ Struktur & Daftar File Lengkap

```
tugas akhir/
│
├── 📄 README.md                    # Dokumentasi lengkap sistem
│
├── 🔐 AUTENTIKASI
│  ├── halaman_login.php            # Halaman form login
│  ├── logout.php                   # Proses logout + clear session
│  └── bersihkan_session.php        # Utility untuk clean session
│
├── 📊 DASHBOARD & SETUP
│  ├── dashboard.php                # Halaman beranda dengan statistik
│  ├── system_check.php             # Verifikasi sistem & database status
│  └── setup_database.php           # Setup auto-create tabel transaksi
│
├── 🛍️ MANAJEMEN PRODUK (CRUD)
│  ├── kelola_produk.php            # Tabel daftar semua produk
│  ├── tambah_produk.php            # Form tambah produk baru
│  ├── proses_tambah_produk.php     # Backend: upload & insert produk
│  ├── edit_produk.php              # Form edit produk
│  ├── proses_edit_produk.php       # Backend: update produk & gambar
│  └── hapus_produk.php             # Backend: delete produk & gambar
│
├── 💳 TRANSAKSI & PEMBAYARAN
│  ├── transaksi.php                # Halaman kasir / shopping cart
│  ├── proses_transaksi.php         # Backend: process pembayaran & simpan ke DB
│  └── struk.php                    # Halaman struk/receipt pembayaran
│
├── 📈 LAPORAN & ANALISIS
│  └── Analitik.php                 # Halaman grafik & laporan penjualan (UI ready)
│
├── 🗄️ DATABASE
│  └── koneksi.php                  # PDO connection ke database my_kasir
│
└── 📁 uploads/                     # Folder penyimpanan gambar produk
    └── [timestamp_uniqid.ext]      # File gambar produk
```

---

## 🎨 Technology Stack & Tools

### Backend:
- **PHP 7.4+** - Server-side scripting
- **MySQL/MariaDB** - Database management
- **PDO** - Database abstraction layer

### Frontend:
- **HTML5** - Struktur halaman
- **CSS3** - Styling (Glassmorphism theme, Gradient, Flexbox, Grid)
- **JavaScript (ES6)** - Interactivity & AJAX
- **JSON** - Data format untuk AJAX & storage detail produk

### Libraries & Frameworks:
- **Google Fonts (Poppins)** - Typography
- **Remix Icon CDN** - Icon library
- **LocalStorage API** - Client-side cart storage

### Security:
- **Prepared Statements** - SQL injection prevention
- **Session Management** - Authentication & authorization
- **Password Hashing** - bcrypt support (dual mode: hashed + plaintext)

---

## 🚀 Cara Menggunakan & Setup

### Prerequisites
- PHP 7.4+
- MySQL 5.7+ / MariaDB
- XAMPP / LAMP / Web Server lainnya
- Browser modern (Chrome, Firefox, Edge, Safari)

### Setup Langkah-Langkah

1. **Ekstrak project ke folder web server**
   ```bash
   Pindahkan folder "tugas akhir" ke: C:\xampp\htdocs\
   ```

2. **Konfigurasi database (jika diperlukan)**
   - Edit file `koneksi.php`
   - Sesuaikan: host, username, password, database name
   ```php
   $host     = "localhost";    // MySQL host
   $username = "root";         // MySQL username
   $password = "";             // MySQL password (default kosong)
   $database = "my_kasir";     // Database name
   ```

3. **Buat database dan tabel**
   - Akses phpMyAdmin: `http://localhost/phpmyadmin`
   - Buat database baru dengan nama: `my_kasir`
   - Import SQL atau jalankan query untuk membuat tabel:

   ```sql
   -- Tabel kategori
   CREATE TABLE kategori (
       id_kategori INT PRIMARY KEY AUTO_INCREMENT,
       nama_kategori VARCHAR(100) NOT NULL,
       deskripsi_kategori TEXT,
       created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
   );

   -- Tabel produk
   CREATE TABLE produk (
       kode_produk VARCHAR(50) PRIMARY KEY,
       nama_produk VARCHAR(100) NOT NULL,
       id_kategori INT,
       harga_produk INT NOT NULL,
       jumlah_stok INT NOT NULL,
       status_produk ENUM('Tersedia', 'Habis', 'Draft') DEFAULT 'Tersedia',
       deskripsi_produk TEXT,
       gambar_produk VARCHAR(255),
       created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
       updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
       FOREIGN KEY (id_kategori) REFERENCES kategori(id_kategori)
   );

   -- Tabel users
   CREATE TABLE users (
       id_user INT PRIMARY KEY AUTO_INCREMENT,
       username VARCHAR(50) UNIQUE NOT NULL,
       password VARCHAR(255) NOT NULL,
       email VARCHAR(100),
       nama_lengkap VARCHAR(100),
       role VARCHAR(20) DEFAULT 'kasir',
       status ENUM('aktif', 'nonaktif') DEFAULT 'aktif',
       created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
       updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
   );

   -- Tabel transaksi
   CREATE TABLE transaksi (
       id_transaksi INT PRIMARY KEY AUTO_INCREMENT,
       kode_transaksi VARCHAR(50) UNIQUE NOT NULL,
       tanggal_transaksi DATETIME DEFAULT CURRENT_TIMESTAMP,
       subtotal DECIMAL(12,2) NOT NULL,
       diskon DECIMAL(12,2) DEFAULT 0,
       total_bayar DECIMAL(12,2) NOT NULL,
       uang_bayar DECIMAL(12,2) NOT NULL,
       kembalian DECIMAL(12,2) NOT NULL,
       detail_produk LONGTEXT,
       created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
   );

   -- Insert default user
   INSERT INTO users (username, password, nama_lengkap, role) 
   VALUES ('admin', 'admin123', 'Administrator', 'admin');

   -- Insert sample kategori
   INSERT INTO kategori (nama_kategori) VALUES 
   ('Kopi'), ('Teh'), ('Jus'), ('Smoothie'), ('Minuman Hangat');
   ```

4. **Akses Aplikasi**
   ```
   http://localhost/tugas%20akhir/
   ```

5. **Login dengan akun default**
   ```
   Username: admin
   Password: admin123
   ```

### Folder Permissions
- Folder `uploads/` harus writable (chmod 755 atau 777)
- Folder parent harus readable

---

## 📝 Workflow Contoh: Membuat Transaksi

### Step-by-Step:

1. **Login ke sistem**
   - Akses halaman login
   - Masukkan username & password
   - Sistem akan membuat session & redirect ke dashboard

2. **Setup produk (jika belum ada)**
   - Menu: Kelola Data
   - Klik: Tambah Produk
   - Isi form: Kode, Nama, Kategori, Harga, Stok, Status
   - Upload gambar produk
   - Klik Simpan

3. **Membuat transaksi**
   - Menu: Transaksi
   - Pilih produk dari daftar yang tampil
   - Input jumlah yang ingin dibeli
   - Klik "Tambah ke Keranjang"
   - Produk akan tampil di keranjang dengan harga subtotal
   - Ulangi untuk produk lainnya (jika ada)

4. **Proses pembayaran**
   - Input "Uang Bayar" dari customer
   - Sistem otomatis hitung kembalian
   - Klik "Bayar"
   - Sistem akan memproses transaksi & simpan ke database
   - Redirect ke halaman struk

5. **Lihat struk**
   - Halaman struk menampilkan detail transaksi
   - Bisa di-print untuk customer
   - Klik "Kembali ke Kasir" untuk transaksi berikutnya

---

## 🐛 Troubleshooting

### Error: "Koneksi ke database gagal"
**Solusi:**
- Pastikan MySQL/MariaDB running
- Cek kredensial di `koneksi.php` (host, username, password, database name)
- Pastikan database `my_kasir` sudah dibuat

### Error: "Table 'transaksi' doesn't exist"
**Solusi:**
- Akses: `http://localhost/tugas%20akhir/setup_database.php`
- Sistem akan auto-create tabel transaksi
- Refresh halaman untuk verify

### Upload gambar tidak berfungsi
**Solusi:**
- Pastikan folder `uploads/` ada dan writable
- Cek format gambar (harus JPG, PNG, atau WEBP)
- Pastikan ukuran file tidak terlalu besar

### Cart tidak menyimpan data setelah refresh
**Solusi:**
- Ini adalah behavior normal (cart di-store di LocalStorage)
- Cart akan clear setelah transaksi selesai
- Data transaksi tersimpan di database (tidak hilang)

### Produk tidak tampil di halaman transaksi
**Solusi:**
- Pastikan produk sudah dibuat di menu "Kelola Data"
- Pastikan status produk bukan "Draft"
- Pastikan ada stok tersedia (jumlah_stok > 0)

---

## 📊 Statistik & Query Berguna

### Cek total penjualan hari ini:
```sql
SELECT DATE(tanggal_transaksi) as tanggal, 
       COUNT(*) as jumlah_transaksi, 
       SUM(total_bayar) as total_penjualan
FROM transaksi
WHERE DATE(tanggal_transaksi) = CURDATE()
GROUP BY DATE(tanggal_transaksi);
```

### Cek produk terlaris:
```sql
SELECT p.kode_produk, p.nama_produk, COUNT(*) as terjual
FROM transaksi t
JOIN produk p ON p.kode_produk IN (
  SELECT JSON_EXTRACT(detail_produk, '$[*].kode')
  FROM transaksi
)
GROUP BY p.kode_produk
ORDER BY terjual DESC
LIMIT 10;
```

### Cek stok produk yang hampir habis:
```sql
SELECT kode_produk, nama_produk, jumlah_stok, harga_produk
FROM produk
WHERE jumlah_stok <= 10 AND status_produk != 'Habis'
ORDER BY jumlah_stok ASC;
```

---

## 📞 Support & Dokumentasi

### File Dokumentasi Tambahan:
- Lihat `system_check.php` untuk verifikasi sistem realtime
- Lihat komentar di setiap PHP file untuk detail proses

### Kontak:
Untuk pertanyaan atau laporan bug, silakan hubungi tim development.

---

## 📝 Changelog

### v1.1 (Current - 30 May 2026)
- ✅ Update README dengan dokumentasi lengkap
- ✅ Fitur transaksi fully functional
- ✅ Sistem pembayaran dengan AJAX
- ✅ Halaman struk pembayaran
- ✅ Database transaksi dengan detail produk JSON
- ✅ System check & database setup page

### v1.0 (24 May 2026)
- ✅ Implementasi CRUD Produk (Create, Read, Update, Delete)
- ✅ Sistem Login/Logout dengan session
- ✅ Real-time Preview gambar
- ✅ Upload Gambar dengan validasi
- ✅ Statistik Dashboard
- ✅ Responsive Design
- ✅ Database integration dengan PDO

---

**Last Updated:** 30 May 2026
**Application Version:** v1.1
**Database Version:** my_kasir (v1.0)
