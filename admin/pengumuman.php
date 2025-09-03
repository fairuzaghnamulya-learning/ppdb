<?php
// Perbaiki path dan session handling
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Include file dengan path yang benar
require_once __DIR__ . '/../classes/User.php';
require_once __DIR__ . '/../classes/CSRFToken.php';
require_once __DIR__ . '/../config/db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit;
}

$userObj = new User($pdo);
$user = $userObj->getUserById($_SESSION['user_id']);

// Check if user is admin
if ($user['role'] !== 'admin') {
    header('Location: ../index.php');
    exit;
}

$title = 'Pengumuman - Admin PPDB';
include '../includes/header.php';

$message = '';
$messageType = '';

// Handle add/update announcement
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_announcement'])) {
    if (!isset($_POST['csrf_token']) || !CSRFToken::validateToken($_POST['csrf_token'])) {
        $message = 'Token tidak valid. Silakan coba lagi.';
        $messageType = 'error';
    } else {
        $judul = trim($_POST['judul']);
        $isi = trim($_POST['isi']);
        $tanggal = $_POST['tanggal'];
        $id = isset($_POST['id']) ? $_POST['id'] : null;
        
        // Validation
        if (empty($judul) || empty($isi) || empty($tanggal)) {
            $message = 'Semua field wajib diisi.';
            $messageType = 'error';
        } else {
            try {
                if ($id) {
                    // Update existing announcement
                    $stmt = $pdo->prepare("UPDATE pengumuman SET judul = ?, isi = ?, tanggal = ? WHERE id = ?");
                    $stmt->execute([$judul, $isi, $tanggal, $id]);
                    $message = 'Pengumuman berhasil diperbarui.';
                } else {
                    // Insert new announcement
                    $stmt = $pdo->prepare("INSERT INTO pengumuman (judul, isi, tanggal) VALUES (?, ?, ?)");
                    $stmt->execute([$judul, $isi, $tanggal]);
                    $message = 'Pengumuman berhasil ditambahkan.';
                }
                $messageType = 'success';
            } catch (PDOException $e) {
                $message = 'Terjadi kesalahan saat menyimpan data.';
                $messageType = 'error';
            }
        }
    }
}

// Handle delete announcement
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_announcement'])) {
    if (!isset($_POST['csrf_token']) || !CSRFToken::validateToken($_POST['csrf_token'])) {
        $message = 'Token tidak valid. Silakan coba lagi.';
        $messageType = 'error';
    } else {
        $id = $_POST['id'];
        
        $stmt = $pdo->prepare("DELETE FROM pengumuman WHERE id = ?");
        $stmt->execute([$id]);
        $message = 'Pengumuman berhasil dihapus.';
        $messageType = 'success';
    }
}

$csrf_token = CSRFToken::generateToken();

// Get all announcements
$stmt = $pdo->prepare("SELECT * FROM pengumuman ORDER BY tanggal DESC");
$stmt->execute();
$announcements = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="flex flex-col md:flex-row gap-8">
    <!-- Sidebar -->
    <div class="md:w-64 flex-shrink-0">
        <div class="bg-white dark:bg-dark-800 rounded-2xl shadow-lg p-6 neumorphic mb-6">
            <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-4">Menu Admin</h2>
            <ul class="space-y-2">
                <li>
                    <a href="index.php" class="flex items-center p-3 rounded-xl <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'bg-primary/10 text-primary' : 'hover:bg-gray-100 dark:hover:bg-dark-700'; ?>">
                        <i class="fas fa-tachometer-alt mr-3"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li>
                    <a href="siswa.php" class="flex items-center p-3 rounded-xl <?php echo basename($_SERVER['PHP_SELF']) == 'siswa.php' ? 'bg-primary/10 text-primary' : 'hover:bg-gray-100 dark:hover:bg-dark-700'; ?>">
                        <i class="fas fa-users mr-3"></i>
                        <span>Data Siswa</span>
                    </a>
                </li>
                <li>
                    <a href="jurusan.php" class="flex items-center p-3 rounded-xl <?php echo basename($_SERVER['PHP_SELF']) == 'jurusan.php' ? 'bg-primary/10 text-primary' : 'hover:bg-gray-100 dark:hover:bg-dark-700'; ?>">
                        <i class="fas fa-graduation-cap mr-3"></i>
                        <span>Data Jurusan</span>
                    </a>
                </li>
                <li>
                    <a href="pengumuman.php" class="flex items-center p-3 rounded-xl <?php echo basename($_SERVER['PHP_SELF']) == 'pengumuman.php' ? 'bg-primary/10 text-primary' : 'hover:bg-gray-100 dark:hover:bg-dark-700'; ?>">
                        <i class="fas fa-bullhorn mr-3"></i>
                        <span>Pengumuman</span>
                    </a>
                </li>
                <li>
                    <a href="laporan.php" class="flex items-center p-3 rounded-xl <?php echo basename($_SERVER['PHP_SELF']) == 'laporan.php' ? 'bg-primary/10 text-primary' : 'hover:bg-gray-100 dark:hover:bg-dark-700'; ?>">
                        <i class="fas fa-chart-bar mr-3"></i>
                        <span>Laporan</span>
                    </a>
                </li>
            </ul>
        </div>
    </div>
    
    <div class="flex-1">
        <div class="bg-white dark:bg-dark-800 rounded-2xl shadow-lg p-6 neumorphic mb-8">
            <h1 class="text-3xl font-bold text-gray-900 dark:text-white mb-6">Manajemen Pengumuman</h1>
            
            <?php if ($message): ?>
                <div class="mb-6 p-4 rounded-2xl <?php echo $messageType === 'error' ? 'bg-red-100 text-red-700 dark:bg-red-900 dark:text-red-200' : 'bg-green-100 text-green-700 dark:bg-green-900 dark:text-green-200'; ?>">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>
            
            <!-- Add/Edit Form -->
            <div class="bg-gray-50 dark:bg-dark-700 rounded-2xl p-6 mb-8" x-data="{
                editing: false,
                id: null,
                judul: '',
                isi: '',
                tanggal: '<?php echo date('Y-m-d'); ?>',
                edit(announcement) {
                    this.editing = true;
                    this.id = announcement.id;
                    this.judul = announcement.judul;
                    this.isi = announcement.isi;
                    this.tanggal = announcement.tanggal;
                },
                cancel() {
                    this.editing = false;
                    this.id = null;
                    this.judul = '';
                    this.isi = '';
                }
            }">
                <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-4" x-text="editing ? 'Edit Pengumuman' : 'Tambah Pengumuman'"></h2>
                
                <form method="POST">
                    <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                    <input type="hidden" name="id" x-model="id">
                    
                    <div class="mb-4">
                        <label for="judul" class="block text-gray-700 dark:text-gray-300 font-medium mb-2">Judul</label>
                        <input type="text" id="judul" name="judul" x-model="judul" 
                               class="w-full px-4 py-3 border border-gray-300 dark:border-dark-600 rounded-2xl focus:outline-none focus:ring-2 focus:ring-primary dark:bg-dark-600 dark:text-white" 
                               required>
                    </div>
                    
                    <div class="mb-4">
                        <label for="isi" class="block text-gray-700 dark:text-gray-300 font-medium mb-2">Isi Pengumuman</label>
                        <textarea id="isi" name="isi" x-model="isi" rows="5" 
                                  class="w-full px-4 py-3 border border-gray-300 dark:border-dark-600 rounded-2xl focus:outline-none focus:ring-2 focus:ring-primary dark:bg-dark-600 dark:text-white" 
                                  required></textarea>
                    </div>
                    
                    <div class="mb-4">
                        <label for="tanggal" class="block text-gray-700 dark:text-gray-300 font-medium mb-2">Tanggal</label>
                        <input type="date" id="tanggal" name="tanggal" x-model="tanggal" 
                               class="w-full px-4 py-3 border border-gray-300 dark:border-dark-600 rounded-2xl focus:outline-none focus:ring-2 focus:ring-primary dark:bg-dark-600 dark:text-white" 
                               required>
                    </div>
                    
                    <div class="flex space-x-3">
                        <button type="submit" name="save_announcement" class="btn-primary bg-primary text-white px-4 py-2 rounded-2xl font-medium hover:bg-blue-700 shadow-lg">
                            <i class="fas fa-save mr-2"></i> Simpan
                        </button>
                        <button type="button" @click="cancel" class="bg-gray-500 text-white px-4 py-2 rounded-2xl font-medium hover:bg-gray-600 shadow-lg" x-show="editing">
                            Batal
                        </button>
                    </div>
                </form>
            </div>
            
            <!-- Announcements List -->
            <div class="bg-gray-50 dark:bg-dark-700 rounded-2xl p-6">
                <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-4">Daftar Pengumuman</h2>
                
                <?php if (count($announcements) > 0): ?>
                    <div class="space-y-6">
                        <?php foreach ($announcements as $announcement): ?>
                            <div class="border border-gray-200 dark:border-dark-600 rounded-2xl p-6">
                                <div class="flex justify-between items-start">
                                    <h3 class="text-lg font-bold text-gray-900 dark:text-white"><?php echo htmlspecialchars($announcement['judul']); ?></h3>
                                    <div class="flex space-x-2">
                                        <button @click="edit({
                                            id: <?php echo $announcement['id']; ?>,
                                            judul: '<?php echo htmlspecialchars(str_replace("'", "\\'", $announcement['judul'])); ?>',
                                            isi: '<?php echo htmlspecialchars(str_replace("'", "\\'", $announcement['isi'])); ?>',
                                            tanggal: '<?php echo $announcement['tanggal']; ?>'
                                        })" class="text-primary hover:text-blue-700">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <form method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus pengumuman ini?')">
                                            <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                                            <input type="hidden" name="id" value="<?php echo $announcement['id']; ?>">
                                            <button type="submit" name="delete_announcement" class="text-red-500 hover:text-red-700">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                                <div class="mt-2 text-gray-600 dark:text-gray-300 prose max-w-none">
                                    <?php echo nl2br(htmlspecialchars($announcement['isi'])); ?>
                                </div>
                                <div class="mt-4 text-sm text-gray-500 dark:text-gray-400">
                                    <?php echo date('d M Y', strtotime($announcement['tanggal'])); ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="text-center py-8">
                        <div class="bg-gradient-to-br from-primary to-secondary p-1 rounded-2xl w-24 h-24 flex items-center justify-center mx-auto mb-6">
                            <div class="bg-white dark:bg-dark-800 rounded-xl w-full h-full flex items-center justify-center">
                                <i class="fas fa-bullhorn text-3xl text-primary"></i>
                            </div>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">Tidak Ada Pengumuman</h3>
                        <p class="text-gray-600 dark:text-gray-400">Belum ada pengumuman yang dipublikasikan.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>