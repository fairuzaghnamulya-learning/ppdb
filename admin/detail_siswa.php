<?php
// Perbaiki path dan session handling
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Include file dengan path yang benar
require_once __DIR__ . '/../classes/User.php';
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

// Get student ID from URL
$student_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($student_id <= 0) {
    header('Location: siswa.php');
    exit;
}

// Get student data
$stmt = $pdo->prepare("SELECT s.*, j.nama_jurusan, u.username FROM siswa s LEFT JOIN jurusan j ON s.jurusan_pilihan = j.id JOIN users u ON s.user_id = u.id WHERE s.id = ?");
$stmt->execute([$student_id]);
$student = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$student) {
    header('Location: siswa.php');
    exit;
}

$title = 'Detail Siswa - Admin PPDB';
include '../includes/header.php';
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
        <div class="bg-white dark:bg-dark-800 rounded-2xl shadow-lg p-6 neumorphic">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Detail Siswa</h1>
                <a href="siswa.php" class="bg-gray-500 text-white px-4 py-2 rounded-2xl font-medium hover:bg-gray-600 shadow-lg">
                    <i class="fas fa-arrow-left mr-2"></i> Kembali
                </a>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div>
                    <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-4">Informasi Pribadi</h2>
                    
                    <div class="space-y-4">
                        <div>
                            <p class="text-gray-600 dark:text-gray-400 text-sm">Username</p>
                            <p class="font-medium text-gray-900 dark:text-white"><?php echo htmlspecialchars($student['username']); ?></p>
                        </div>
                        
                        <div>
                            <p class="text-gray-600 dark:text-gray-400 text-sm">NISN</p>
                            <p class="font-medium text-gray-900 dark:text-white"><?php echo htmlspecialchars($student['nisn']); ?></p>
                        </div>
                        
                        <div>
                            <p class="text-gray-600 dark:text-gray-400 text-sm">Nama Lengkap</p>
                            <p class="font-medium text-gray-900 dark:text-white"><?php echo htmlspecialchars($student['nama']); ?></p>
                        </div>
                        
                        <div>
                            <p class="text-gray-600 dark:text-gray-400 text-sm">Tanggal Lahir</p>
                            <p class="font-medium text-gray-900 dark:text-white"><?php echo date('d M Y', strtotime($student['ttl'])); ?></p>
                        </div>
                        
                        <div>
                            <p class="text-gray-600 dark:text-gray-400 text-sm">Jenis Kelamin</p>
                            <p class="font-medium text-gray-900 dark:text-white"><?php echo $student['jenis_kelamin'] === 'L' ? 'Laki-laki' : 'Perempuan'; ?></p>
                        </div>
                        
                        <div>
                            <p class="text-gray-600 dark:text-gray-400 text-sm">Alamat</p>
                            <p class="font-medium text-gray-900 dark:text-white"><?php echo nl2br(htmlspecialchars($student['alamat'])); ?></p>
                        </div>
                    </div>
                </div>
                
                <div>
                    <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-4">Informasi Akademik</h2>
                    
                    <div class="space-y-4">
                        <div>
                            <p class="text-gray-600 dark:text-gray-400 text-sm">Asal Sekolah</p>
                            <p class="font-medium text-gray-900 dark:text-white"><?php echo htmlspecialchars($student['asal_sekolah']); ?></p>
                        </div>
                        
                        <div>
                            <p class="text-gray-600 dark:text-gray-400 text-sm">Jurusan Pilihan</p>
                            <p class="font-medium text-gray-900 dark:text-white"><?php echo htmlspecialchars($student['nama_jurusan'] ?? '-'); ?></p>
                        </div>
                        
                        <div>
                            <p class="text-gray-600 dark:text-gray-400 text-sm">Status Pendaftaran</p>
                            <p class="font-medium <?php echo $student['status_pendaftaran'] === 'diterima' ? 'text-secondary' : 
                                          ($student['status_pendaftaran'] === 'ditolak' ? 'text-red-500' : 'text-yellow-500'); ?>">
                                <?php echo ucfirst($student['status_pendaftaran']); ?>
                            </p>
                        </div>
                        
                        <div>
                            <p class="text-gray-600 dark:text-gray-400 text-sm">Tanggal Daftar</p>
                            <p class="font-medium text-gray-900 dark:text-white"><?php echo date('d M Y H:i', strtotime($student['created_at'])); ?></p>
                        </div>
                    </div>
                    
                    <div class="mt-8">
                        <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-4">Aksi</h2>
                        
                        <div class="flex flex-wrap gap-3">
                            <a href="#" class="btn-primary bg-primary text-white px-4 py-2 rounded-2xl font-medium hover:bg-blue-700 shadow-lg">
                                <i class="fas fa-print mr-2"></i> Cetak Kartu
                            </a>
                            <a href="#" class="bg-secondary text-white px-4 py-2 rounded-2xl font-medium hover:bg-green-700 shadow-lg">
                                <i class="fas fa-envelope mr-2"></i> Kirim Email
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>