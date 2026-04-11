<?php
session_start();
date_default_timezone_set('Asia/Jakarta');

error_reporting(E_ALL);
ini_set('display_errors', 1);

// Load Koneksi
if (file_exists(__DIR__ . '/../../config/koneksi.php')) {
    require_once __DIR__ . '/../../config/koneksi.php';
} elseif (file_exists(__DIR__ . '/../config/koneksi.php')) {
    require_once __DIR__ . '/../config/koneksi.php';
} else {
    die("ERROR: File koneksi.php tidak ditemukan!");
}

// Cek Login
if (!isset($_SESSION['user_id'])) {
    header('Location: ' . BASE_URL . '/app/auth/login.php');
    exit;
}

$error = '';
$kategori_list = [];

// Ambil Data Kategori
try {
    $stmt_kategori = $pdo->query("SELECT id, nama_kategori FROM kategori ORDER BY nama_kategori ASC");
    $kategori_list = $stmt_kategori->fetchAll();
} catch (PDOException $e) {
    $error = 'Error kategori: ' . $e->getMessage();
}

// Proses Form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_barang = trim($_POST['nama_barang'] ?? '');
    $id_kategori = isset($_POST['id_kategori']) ? (int) $_POST['id_kategori'] : 0; 
    $stok        = (int) ($_POST['stok'] ?? 0);
    $harga       = (float) ($_POST['harga'] ?? 0);
    
    if (empty($nama_barang)) {
        $error = 'Nama barang tidak boleh kosong!';
    } elseif (empty($id_kategori)) {
        $error = 'Kategori harus dipilih!';
    } elseif ($stok < 0) {
        $error = 'Stok tidak boleh negatif!';
    } elseif ($harga < 0) {
        $error = 'Harga tidak boleh negatif!';
    } else {
        // ✅ INSERT tanpa satuan
        $stmt = $pdo->prepare("INSERT INTO barang (nama_barang, id_kategori, stok, harga) VALUES (?, ?, ?, ?)");
        
        if ($stmt->execute([$nama_barang, $id_kategori, $stok, $harga])) {
            $_SESSION['flash_message'] = 'Barang berhasil ditambahkan!';
            $_SESSION['flash_type'] = 'success';
            header('Location: index.php');
            exit;
        } else {
            $error = 'Gagal menyimpan data!';
        }
    }
}

$page_title = 'Tambah Barang';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="page-header">
    <h1>Tambah Barang Baru</h1>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <?php if ($error): ?>
                    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>
                
                <form method="POST">
                    <!-- Nama Barang -->
                    <div class="mb-3">
                        <label class="form-label">Nama Barang <span class="text-danger">*</span></label>
                        <input type="text" name="nama_barang" class="form-control" 
                               value="<?= htmlspecialchars($_POST['nama_barang'] ?? '') ?>" 
                               required autofocus>
                    </div>
                    
                    <!-- Kategori -->
                    <div class="mb-3">
                        <label class="form-label">Kategori <span class="text-danger">*</span></label>
                        <select name="id_kategori" class="form-select" required>
                            <option value="">-- Pilih Kategori --</option>
                            <?php foreach ($kategori_list as $kat): ?>
                                <option value="<?= $kat['id'] ?>"
                                    <?= (isset($_POST['id_kategori']) && $_POST['id_kategori'] == $kat['id']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($kat['nama_kategori']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
<<<<<<< HEAD

                   

=======
                    
                    <!-- Stok -->
>>>>>>> e2e9baabb06dea19ed570da846934bc089963005
                    <div class="mb-3">
                        <label class="form-label">Stok Awal</label>
                        <input type="number" name="stok" class="form-control" 
                               value="<?= htmlspecialchars($_POST['stok'] ?? '0') ?>" 
                               min="0">
                    </div>
<<<<<<< HEAD

                   

=======
                    
                    <!-- Harga -->
>>>>>>> e2e9baabb06dea19ed570da846934bc089963005
                    <div class="mb-4">
                        <label class="form-label">Harga (Rp)</label>
                        <input type="number" name="harga" class="form-control" 
                               value="<?= htmlspecialchars($_POST['harga'] ?? '0') ?>" 
                               min="0">
                    </div>
                    
                    <!-- Tombol -->
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Simpan</button>
                        <a href="index.php" class="btn btn-outline-primary">Kembali</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>