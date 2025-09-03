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

$title = 'Dashboard Admin - PPDB SMA/SMK';
include '../includes/header.php';

// Get statistics
// Total students
$stmt = $pdo->prepare("SELECT COUNT(*) as total FROM siswa");
$stmt->execute();
$total_students = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

// Students by status
$stmt = $pdo->prepare("SELECT status_pendaftaran, COUNT(*) as count FROM siswa GROUP BY status_pendaftaran");
$stmt->execute();
$status_stats = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Students by major
$stmt = $pdo->prepare("SELECT j.nama_jurusan, COUNT(s.id) as count FROM jurusan j LEFT JOIN siswa s ON j.id = s.jurusan_pilihan GROUP BY j.id, j.nama_jurusan");
$stmt->execute();
$major_stats = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Recent registrations
$stmt = $pdo->prepare("SELECT s.nama, s.nisn, s.created_at, j.nama_jurusan FROM siswa s LEFT JOIN jurusan j ON s.jurusan_pilihan = j.id ORDER BY s.created_at DESC LIMIT 5");
$stmt->execute();
$recent_registrations = $stmt->fetchAll(PDO::FETCH_ASSOC);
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
            <h1 class="text-3xl font-bold text-gray-900 dark:text-white mb-6">Dashboard Admin</h1>
            
            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-blue-50 dark:bg-blue-900/30 rounded-2xl p-6">
                    <div class="flex items-center">
                        <div class="p-3 rounded-xl bg-blue-100 dark:bg-blue-800 text-blue-600 dark:text-blue-300 mr-4">
                            <i class="fas fa-users text-2xl"></i>
                        </div>
                        <div>
                            <p class="text-gray-600 dark:text-gray-400">Total Pendaftar</p>
                            <p class="text-2xl font-bold text-gray-900 dark:text-white"><?php echo $total_students; ?></p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-green-50 dark:bg-green-900/30 rounded-2xl p-6">
                    <div class="flex items-center">
                        <div class="p-3 rounded-xl bg-green-100 dark:bg-green-800 text-green-600 dark:text-green-300 mr-4">
                            <i class="fas fa-user-check text-2xl"></i>
                        </div>
                        <div>
                            <p class="text-gray-600 dark:text-gray-400">Diterima</p>
                            <p class="text-2xl font-bold text-gray-900 dark:text-white">
                                <?php 
                                $accepted = 0;
                                foreach ($status_stats as $stat) {
                                    if ($stat['status_pendaftaran'] === 'diterima') {
                                        $accepted = $stat['count'];
                                        break;
                                    }
                                }
                                echo $accepted;
                                ?>
                            </p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-yellow-50 dark:bg-yellow-900/30 rounded-2xl p-6">
                    <div class="flex items-center">
                        <div class="p-3 rounded-xl bg-yellow-100 dark:bg-yellow-800 text-yellow-600 dark:text-yellow-300 mr-4">
                            <i class="fas fa-clock text-2xl"></i>
                        </div>
                        <div>
                            <p class="text-gray-600 dark:text-gray-400">Menunggu Verifikasi</p>
                            <p class="text-2xl font-bold text-gray-900 dark:text-white">
                                <?php 
                                $pending = 0;
                                foreach ($status_stats as $stat) {
                                    if ($stat['status_pendaftaran'] === 'pending') {
                                        $pending = $stat['count'];
                                        break;
                                    }
                                }
                                echo $pending;
                                ?>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Recent Registrations -->
            <div class="bg-gray-50 dark:bg-dark-700 rounded-2xl p-6">
                <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-4">Pendaftaran Terbaru</h2>
                <?php if (count($recent_registrations) > 0): ?>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-dark-600">
                            <thead class="bg-gray-100 dark:bg-dark-600">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 dark:text-gray-300 uppercase tracking-wider">Nama</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 dark:text-gray-300 uppercase tracking-wider">NISN</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 dark:text-gray-300 uppercase tracking-wider">Jurusan</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 dark:text-gray-300 uppercase tracking-wider">Tanggal</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white dark:bg-dark-800 divide-y divide-gray-200 dark:divide-dark-600">
                                <?php foreach ($recent_registrations as $registration): ?>
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-white"><?php echo htmlspecialchars($registration['nama']); ?></td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700 dark:text-gray-300"><?php echo htmlspecialchars($registration['nisn']); ?></td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700 dark:text-gray-300"><?php echo htmlspecialchars($registration['nama_jurusan'] ?? '-'); ?></td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700 dark:text-gray-300"><?php echo date('d M Y', strtotime($registration['created_at'])); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p class="text-gray-600 dark:text-gray-400">Belum ada pendaftaran.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>