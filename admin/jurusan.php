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

$title = 'Data Jurusan - Admin PPDB';
include '../includes/header.php';

$message = '';
$messageType = '';

// Handle add/update major
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_major'])) {
    if (!isset($_POST['csrf_token']) || !CSRFToken::validateToken($_POST['csrf_token'])) {
        $message = 'Token tidak valid. Silakan coba lagi.';
        $messageType = 'error';
    } else {
        $nama_jurusan = trim($_POST['nama_jurusan']);
        $deskripsi = trim($_POST['deskripsi']);
        $id = isset($_POST['id']) ? $_POST['id'] : null;
        
        // Validation
        if (empty($nama_jurusan)) {
            $message = 'Nama jurusan wajib diisi.';
            $messageType = 'error';
        } else {
            try {
                if ($id) {
                    // Update existing major
                    $stmt = $pdo->prepare("UPDATE jurusan SET nama_jurusan = ?, deskripsi = ? WHERE id = ?");
                    $stmt->execute([$nama_jurusan, $deskripsi, $id]);
                    $message = 'Data jurusan berhasil diperbarui.';
                } else {
                    // Insert new major
                    $stmt = $pdo->prepare("INSERT INTO jurusan (nama_jurusan, deskripsi) VALUES (?, ?)");
                    $stmt->execute([$nama_jurusan, $deskripsi]);
                    $message = 'Data jurusan berhasil ditambahkan.';
                }
                $messageType = 'success';
            } catch (PDOException $e) {
                $message = 'Terjadi kesalahan saat menyimpan data.';
                $messageType = 'error';
            }
        }
    }
}

// Handle delete major
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_major'])) {
    if (!isset($_POST['csrf_token']) || !CSRFToken::validateToken($_POST['csrf_token'])) {
        $message = 'Token tidak valid. Silakan coba lagi.';
        $messageType = 'error';
    } else {
        $id = $_POST['id'];
        
        // Check if major is being used by students
        $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM siswa WHERE jurusan_pilihan = ?");
        $stmt->execute([$id]);
        $count = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
        
        if ($count > 0) {
            $message = 'Tidak dapat menghapus jurusan yang sedang digunakan oleh siswa.';
            $messageType = 'error';
        } else {
            $stmt = $pdo->prepare("DELETE FROM jurusan WHERE id = ?");
            $stmt->execute([$id]);
            $message = 'Data jurusan berhasil dihapus.';
            $messageType = 'success';
        }
    }
}

$csrf_token = CSRFToken::generateToken();

// Get all majors
$stmt = $pdo->prepare("SELECT * FROM jurusan ORDER BY nama_jurusan");
$stmt->execute();
$majors = $stmt->fetchAll(PDO::FETCH_ASSOC);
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
            <h1 class="text-3xl font-bold text-gray-900 dark:text-white mb-6">Data Jurusan</h1>
            
            <?php if ($message): ?>
                <div class="mb-6 p-4 rounded-2xl <?php echo $messageType === 'error' ? 'bg-red-100 text-red-700 dark:bg-red-900 dark:text-red-200' : 'bg-green-100 text-green-700 dark:bg-green-900 dark:text-green-200'; ?>">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>
            
            <!-- Add/Edit Form -->
            <div class="bg-gray-50 dark:bg-dark-700 rounded-2xl p-6 mb-8" x-data="{
                editing: false,
                id: null,
                nama_jurusan: '',
                deskripsi: '',
                edit(major) {
                    this.editing = true;
                    this.id = major.id;
                    this.nama_jurusan = major.nama_jurusan;
                    this.deskripsi = major.deskripsi;
                },
                cancel() {
                    this.editing = false;
                    this.id = null;
                    this.nama_jurusan = '';
                    this.deskripsi = '';
                }
            }">
                <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-4" x-text="editing ? 'Edit Jurusan' : 'Tambah Jurusan'"></h2>
                
                <form method="POST">
                    <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                    <input type="hidden" name="id" x-model="id">
                    
                    <div class="mb-4">
                        <label for="nama_jurusan" class="block text-gray-700 dark:text-gray-300 font-medium mb-2">Nama Jurusan</label>
                        <input type="text" id="nama_jurusan" name="nama_jurusan" x-model="nama_jurusan" 
                               class="w-full px-4 py-3 border border-gray-300 dark:border-dark-600 rounded-2xl focus:outline-none focus:ring-2 focus:ring-primary dark:bg-dark-600 dark:text-white" 
                               required>
                    </div>
                    
                    <div class="mb-4">
                        <label for="deskripsi" class="block text-gray-700 dark:text-gray-300 font-medium mb-2">Deskripsi</label>
                        <textarea id="deskripsi" name="deskripsi" x-model="deskripsi" rows="3" 
                                  class="w-full px-4 py-3 border border-gray-300 dark:border-dark-600 rounded-2xl focus:outline-none focus:ring-2 focus:ring-primary dark:bg-dark-600 dark:text-white"></textarea>
                    </div>
                    
                    <div class="flex space-x-3">
                        <button type="submit" name="save_major" class="btn-primary bg-primary text-white px-4 py-2 rounded-2xl font-medium hover:bg-blue-700 shadow-lg">
                            <i class="fas fa-save mr-2"></i> Simpan
                        </button>
                        <button type="button" @click="cancel" class="bg-gray-500 text-white px-4 py-2 rounded-2xl font-medium hover:bg-gray-600 shadow-lg" x-show="editing">
                            Batal
                        </button>
                    </div>
                </form>
            </div>
            
            <!-- Majors List -->
            <div class="bg-gray-50 dark:bg-dark-700 rounded-2xl p-6">
                <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-4">Daftar Jurusan</h2>
                
                <?php if (count($majors) > 0): ?>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-dark-600">
                            <thead class="bg-gray-100 dark:bg-dark-600">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 dark:text-gray-300 uppercase tracking-wider">No</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 dark:text-gray-300 uppercase tracking-wider">Nama Jurusan</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 dark:text-gray-300 uppercase tracking-wider">Deskripsi</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 dark:text-gray-300 uppercase tracking-wider">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white dark:bg-dark-800 divide-y divide-gray-200 dark:divide-dark-600">
                                <?php foreach ($majors as $index => $major): ?>
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700 dark:text-gray-300"><?php echo $index + 1; ?></td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-white"><?php echo htmlspecialchars($major['nama_jurusan']); ?></td>
                                        <td class="px-6 py-4 text-sm text-gray-700 dark:text-gray-300"><?php echo htmlspecialchars($major['deskripsi'] ?? '-'); ?></td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <div class="flex space-x-2">
                                                <button @click="edit({
                                                    id: <?php echo $major['id']; ?>,
                                                    nama_jurusan: '<?php echo htmlspecialchars(str_replace("'", "\\'", $major['nama_jurusan'])); ?>',
                                                    deskripsi: '<?php echo htmlspecialchars(str_replace("'", "\\'", $major['deskripsi'] ?? '')); ?>'
                                                })" class="text-primary hover:text-blue-700">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <form method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus jurusan ini?')">
                                                    <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                                                    <input type="hidden" name="id" value="<?php echo $major['id']; ?>">
                                                    <button type="submit" name="delete_major" class="text-red-500 hover:text-red-700">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="text-center py-8">
                        <div class="bg-gradient-to-br from-primary to-secondary p-1 rounded-2xl w-24 h-24 flex items-center justify-center mx-auto mb-6">
                            <div class="bg-white dark:bg-dark-800 rounded-xl w-full h-full flex items-center justify-center">
                                <i class="fas fa-graduation-cap text-3xl text-primary"></i>
                            </div>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">Tidak Ada Data Jurusan</h3>
                        <p class="text-gray-600 dark:text-gray-400">Belum ada jurusan yang ditambahkan.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>