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

$title = 'Data Siswa - Admin PPDB';
include '../includes/header.php';

$message = '';
$messageType = '';

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    if (!isset($_POST['csrf_token']) || !CSRFToken::validateToken($_POST['csrf_token'])) {
        $message = 'Token tidak valid. Silakan coba lagi.';
        $messageType = 'error';
    } else {
        $siswa_id = $_POST['siswa_id'];
        $status = $_POST['status'];
        
        $stmt = $pdo->prepare("UPDATE siswa SET status_pendaftaran = ? WHERE id = ?");
        $result = $stmt->execute([$status, $siswa_id]);
        
        if ($result) {
            // Log activity
            $stmt = $pdo->prepare("INSERT INTO log_pendaftaran (id_siswa, aktivitas) VALUES (?, ?)");
            $stmt->execute([$siswa_id, 'Status diubah menjadi ' . $status]);
            
            $message = 'Status berhasil diperbarui.';
            $messageType = 'success';
        } else {
            $message = 'Gagal memperbarui status.';
            $messageType = 'error';
        }
    }
}

$csrf_token = CSRFToken::generateToken();

// Get all students
$stmt = $pdo->prepare("SELECT s.*, j.nama_jurusan, u.username FROM siswa s LEFT JOIN jurusan j ON s.jurusan_pilihan = j.id JOIN users u ON s.user_id = u.id ORDER BY s.created_at DESC");
$stmt->execute();
$students = $stmt->fetchAll(PDO::FETCH_ASSOC);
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
                <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Data Siswa</h1>
                <a href="export.php" class="btn-primary bg-primary text-white px-4 py-2 rounded-2xl font-medium hover:bg-blue-700 shadow-lg">
                    <i class="fas fa-file-export mr-2"></i> Export Data
                </a>
            </div>
            
            <?php if ($message): ?>
                <div class="mb-6 p-4 rounded-2xl <?php echo $messageType === 'error' ? 'bg-red-100 text-red-700 dark:bg-red-900 dark:text-red-200' : 'bg-green-100 text-green-700 dark:bg-green-900 dark:text-green-200'; ?>">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>
            
            <?php if (count($students) > 0): ?>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-dark-600">
                        <thead class="bg-gray-100 dark:bg-dark-600">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 dark:text-gray-300 uppercase tracking-wider">No</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 dark:text-gray-300 uppercase tracking-wider">Nama</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 dark:text-gray-300 uppercase tracking-wider">NISN</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 dark:text-gray-300 uppercase tracking-wider">Jurusan</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 dark:text-gray-300 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 dark:text-gray-300 uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white dark:bg-dark-800 divide-y divide-gray-200 dark:divide-dark-600">
                            <?php foreach ($students as $index => $student): ?>
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700 dark:text-gray-300"><?php echo $index + 1; ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900 dark:text-white"><?php echo htmlspecialchars($student['nama']); ?></div>
                                        <div class="text-sm text-gray-500 dark:text-gray-400"><?php echo htmlspecialchars($student['username']); ?></div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700 dark:text-gray-300"><?php echo htmlspecialchars($student['nisn']); ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700 dark:text-gray-300"><?php echo htmlspecialchars($student['nama_jurusan'] ?? '-'); ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                            <?php echo $student['status_pendaftaran'] === 'diterima' ? 'bg-green-100 text-green-800 dark:bg-green-800 dark:text-green-100' : 
                                                  ($student['status_pendaftaran'] === 'ditolak' ? 'bg-red-100 text-red-800 dark:bg-red-800 dark:text-red-100' : 
                                                  'bg-yellow-100 text-yellow-800 dark:bg-yellow-800 dark:text-yellow-100'); ?>">
                                            <?php echo ucfirst($student['status_pendaftaran']); ?>
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <div class="flex space-x-2">
                                            <a href="detail_siswa.php?id=<?php echo $student['id']; ?>" class="text-primary hover:text-blue-700">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <form method="POST" class="inline">
                                                <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                                                <input type="hidden" name="siswa_id" value="<?php echo $student['id']; ?>">
                                                <select name="status" class="text-xs border-gray-300 dark:border-dark-600 rounded-lg dark:bg-dark-700 dark:text-white" onchange="this.form.submit()">
                                                    <option value="pending" <?php echo $student['status_pendaftaran'] === 'pending' ? 'selected' : ''; ?>>Pending</option>
                                                    <option value="diterima" <?php echo $student['status_pendaftaran'] === 'diterima' ? 'selected' : ''; ?>>Diterima</option>
                                                    <option value="ditolak" <?php echo $student['status_pendaftaran'] === 'ditolak' ? 'selected' : ''; ?>>Ditolak</option>
                                                </select>
                                                <input type="hidden" name="update_status" value="1">
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="text-center py-12">
                    <div class="bg-gradient-to-br from-primary to-secondary p-1 rounded-2xl w-24 h-24 flex items-center justify-center mx-auto mb-6">
                        <div class="bg-white dark:bg-dark-800 rounded-xl w-full h-full flex items-center justify-center">
                            <i class="fas fa-users text-3xl text-primary"></i>
                        </div>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">Tidak Ada Data Siswa</h3>
                    <p class="text-gray-600 dark:text-gray-400">Belum ada siswa yang mendaftar.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>