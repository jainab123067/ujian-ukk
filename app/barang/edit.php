<?php
/**
 * Edit Barang
 * Proses form SEBELUM include header
 */

session_start();
date_default_timezone_set('Asia/Jakarta');

error_reporting(E_ALL);
ini_set('display_errors', 1);

// ✅ AUTO-DETECT: Coba beberapa kemungkinan path koneksi
$koneksi_paths = [
    __DIR__ . '/../../config/koneksi.php',    // gudang/config/koneksi.php
    __DIR__ . '/../../config/config.php',     // gudang/config/config.php
    __DIR__ . '/../config/koneksi.php',       // gudang/app/config/koneksi.php
    __DIR__ . '/../config/config.php',        // gudang/app/config/config.php
];

$loaded = false;
foreach ($koneksi_paths as $path) {
    if (file_exists($path)) {
        require_once $path;
        $loaded = true;
        break;
    }
}

if (!$loaded) {
    die("❌ ERROR: File koneksi tidak ditemukan!<br>
         Dicoba path:<br>" . 
         implode("<br>", array_map(function($p){return "<code>".htmlspecialchars($p)."</code>";}, $koneksi_paths))
    );
}

// Cek login
if (!isset($_SESSION['user_id'])) {
    $base_url = (strpos($_SERVER['REQUEST_URI'], '/gudang') === 0) ? '/gudang' : '';
    header('Location: ' . $base_url . '/app/auth/login.php');
    exit;
}

$id = (int) ($_GET['id'] ?? 0);

if ($id <= 0) {
    $_SESSION['flash_message'] = 'ID barang tidak valid!';
    $_SESSION['flash_type'] = 'error';
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM barang WHERE id = ?");
$stmt->execute([$id]);
$barang = $stmt->fetch();

if (!$barang) {
    $_SESSION['flash_message'] = 'Barang tidak ditemukan!';
    $_SESSION['flash_type'] = 'error';
    header('Location: index.php');
    exit;
}

// ✅ Ambil data kategori untuk dropdown
$kategori_list = [];
try {
    $stmt_kategori = $pdo->query("SELECT id, nama_kategori FROM kategori ORDER BY nama_kategori ASC");
    $kategori_list = $stmt_kategori->fetchAll();
} catch (PDOException $e) {
    $error = 'Error kategori: ' . $e->getMessage();
}

$error = '';

// Proses form SEBELUM output HTML
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_barang = trim($_POST['nama_barang'] ?? '');
    $id_kategori = isset($_POST['id_kategori']) ? (int) $_POST['id_kategori'] : 0;
    $stok = (int) ($_POST['stok'] ?? 0);
    $harga = (float) ($_POST['harga'] ?? 0);
    
    if (empty($nama_barang)) {
        $error = 'Nama barang tidak boleh kosong!';
    } elseif (empty($id_kategori)) {
        $error = 'Kategori harus dipilih!';
    } elseif ($stok < 0) {
        $error = 'Stok tidak boleh negatif!';
    } elseif ($harga < 0) {
        $error = 'Harga tidak boleh negatif!';
    } else {
        $stmt = $pdo->prepare("UPDATE barang SET nama_barang = ?, id_kategori = ?, stok = ?, harga = ? WHERE id = ?");
        
        if ($stmt->execute([$nama_barang, $id_kategori, $stok, $harga, $id])) {
            $_SESSION['flash_message'] = 'Barang berhasil diupdate!';
            $_SESSION['flash_type'] = 'success';
            header('Location: index.php');
            exit;
        } else {
            $error = 'Gagal mengupdate data!';
        }
    }
}

$page_title = 'Edit Barang';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="page-header">
    <h1>Edit Barang</h1>
    <p>Ubah data barang</p>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <?php if ($error): ?>
                    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>
                
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Nama Barang <span class="text-danger">*</span></label>
                        <input type="text" name="nama_barang" class="form-control" 
                               value="<?= htmlspecialchars($barang['nama_barang']) ?>"
                               required autofocus>
                    </div>
                    
                    <!-- DROPDOWN KATEGORI -->
                    <div class="mb-3">
<<<<<<< HEAD
    <label class="form-label">Kategori <span class="text-danger">*</span></label>
    <select name="id_kategori" class="form-control" required>
        <option value="">-- Pilih Kategori --</option>
        <?php foreach ($kategoriList as $k): ?>
            <option value="<?= $k['id'] ?>"
                <?= ($barang['id_kategori'] == $k['id']) ? 'selected' : '' ?>>
                <?= htmlspecialchars($k['nama_kategori']) ?>
            </option>
        <?php endforeach; ?>
    </select>
</div>



=======
                        <label class="form-label">Kategori <span class="text-danger">*</span></label>
                        <select name="id_kategori" class="form-select" required>
                            <option value="">-- Pilih Kategori --</option>
                            <?php foreach ($kategori_list as $kat): ?>
                                <option value="<?= $kat['id'] ?>"
                                    <?= ($barang['id_kategori'] == $kat['id']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($kat['nama_kategori']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
>>>>>>> e2e9baabb06dea19ed570da846934bc089963005
                    
                    <div class="mb-3">
                        <label class="form-label">Stok</label>
                        <input type="number" name="stok" class="form-control" 
                               value="<?= $barang['stok'] ?>" min="0">
                        <small class="text-muted">Untuk mengubah stok, gunakan transaksi masuk/keluar</small>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label">Harga (Rp)</label>
                        <input type="number" name="harga" class="form-control" 
                               value="<?= $barang['harga'] ?>" min="0">
                    </div>
                    
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Update</button>
                        <a href="index.php" class="btn btn-outline-primary">Kembali</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>