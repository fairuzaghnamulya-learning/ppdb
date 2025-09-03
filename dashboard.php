<?php
session_start();
require_once 'classes/User.php';
require_once 'config/db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$userObj = new User($pdo);
$user = $userObj->getUserById($_SESSION['user_id']);

// Check if user is admin
if ($user['role'] === 'admin') {
    header('Location: admin/index.php');
    exit;
}

$title = 'Dashboard - PPDB SMA/SMK';
include 'includes/header.php';

// Get student data
$stmt = $pdo->prepare("SELECT s.*, j.nama_jurusan FROM siswa s LEFT JOIN jurusan j ON s.jurusan_pilihan = j.id WHERE s.user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$student = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<div class="py-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Dashboard Siswa</h1>
        <p class="text-gray-600 dark:text-gray-400">Kelola pendaftaran dan pantau status Anda</p>
    </div>
    
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Profile Card -->
        <div class="lg:col-span-1 bg-white dark:bg-dark-800 rounded-2xl shadow-lg p-6 neumorphic">
            <div class="text-center">
                <div class="mx-auto bg-gradient-to-br from-primary to-secondary p-1 rounded-2xl w-24 h-24 flex items-center justify-center mb-4">
                    <div class="bg-white dark:bg-dark-800 rounded-xl w-full h-full flex items-center justify-center">
                        <i class="fas fa-user text-3xl text-primary"></i>
                    </div>
                </div>
                <h2 class="text-xl font-bold text-gray-900 dark:text-white"><?php echo htmlspecialchars($user['username']); ?></h2>
                <p class="text-gray-600 dark:text-gray-400">Siswa</p>
            </div>
            
            <div class="mt-8 space-y-6">
                <div>
                    <p class="text-gray-600 dark:text-gray-400 text-sm mb-1">Status Pendaftaran</p>
                    <?php if ($student): ?>
                        <p class="font-bold <?php echo $student['status_pendaftaran'] === 'diterima' ? 'text-secondary' : 
                                              ($student['status_pendaftaran'] === 'ditolak' ? 'text-red-500' : 'text-yellow-500'); ?>">
                            <?php 
                            switch ($student['status_pendaftaran']) {
                                case 'diterima': echo 'Diterima'; break;
                                case 'ditolak': echo 'Ditolak'; break;
                                default: echo 'Dalam Proses';
                            }
                            ?>
                        </p>
                    <?php else: ?>
                        <p class="font-bold text-gray-600">Belum Mendaftar</p>
                    <?php endif; ?>
                </div>
                
                <div>
                    <p class="text-gray-600 dark:text-gray-400 text-sm mb-1">Jurusan Pilihan</p>
                    <?php if ($student && $student['jurusan_pilihan']): ?>
                        <p class="font-bold text-gray-900 dark:text-white"><?php echo htmlspecialchars($student['nama_jurusan']); ?></p>
                    <?php else: ?>
                        <p class="font-bold text-gray-600">Belum Memilih</p>
                    <?php endif; ?>
                </div>
                
                <div>
                    <p class="text-gray-600 dark:text-gray-400 text-sm mb-1">Tanggal Pendaftaran</p>
                    <?php if ($student): ?>
                        <p class="font-bold text-gray-900 dark:text-white"><?php echo date('d M Y', strtotime($student['created_at'])); ?></p>
                    <?php else: ?>
                        <p class="font-bold text-gray-600">-</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-8">
            <!-- Registration Status -->
            <div class="bg-white dark:bg-dark-800 rounded-2xl shadow-lg p-6 neumorphic">
                <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-6">Status Pendaftaran</h2>
                
                <?php if ($student): ?>
                    <div class="space-y-4">
                        <div class="flex items-center p-4 bg-blue-50 dark:bg-blue-900/30 rounded-2xl">
                            <div class="mr-4 text-primary">
                                <i class="fas fa-user-circle text-2xl"></i>
                            </div>
                            <div class="flex-1">
                                <h3 class="font-bold text-gray-900 dark:text-white">Data Diri</h3>
                                <p class="text-gray-600 dark:text-gray-400 text-sm">Data pribadi dan akademik telah diisi</p>
                            </div>
                            <i class="fas fa-check-circle text-green-500 text-2xl"></i>
                        </div>
                        
                        <div class="flex items-center p-4 <?php echo $student['status_pendaftaran'] === 'diterima' ? 'bg-green-50 dark:bg-green-900/30' : 
                                                                          ($student['status_pendaftaran'] === 'ditolak' ? 'bg-red-50 dark:bg-red-900/30' : 'bg-yellow-50 dark:bg-yellow-900/30'); ?> rounded-2xl">
                            <div class="mr-4 <?php echo $student['status_pendaftaran'] === 'diterima' ? 'text-green-500' : 
                                                                          ($student['status_pendaftaran'] === 'ditolak' ? 'text-red-500' : 'text-yellow-500'); ?>">
                                <i class="fas fa-file-check text-2xl"></i>
                            </div>
                            <div class="flex-1">
                                <h3 class="font-bold text-gray-900 dark:text-white">Verifikasi Berkas</h3>
                                <p class="text-gray-600 dark:text-gray-400 text-sm">
                                    <?php 
                                    switch ($student['status_pendaftaran']) {
                                        case 'diterima': echo 'Berkas telah diverifikasi dan diterima'; break;
                                        case 'ditolak': echo 'Berkas ditolak, silakan periksa kembali'; break;
                                        default: echo 'Menunggu verifikasi dari admin';
                                    }
                                    ?>
                                </p>
                            </div>
                            <?php if ($student['status_pendaftaran'] === 'diterima'): ?>
                                <i class="fas fa-check-circle text-green-500 text-2xl"></i>
                            <?php elseif ($student['status_pendaftaran'] === 'ditolak'): ?>
                                <i class="fas fa-times-circle text-red-500 text-2xl"></i>
                            <?php else: ?>
                                <i class="fas fa-clock text-yellow-500 text-2xl"></i>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="text-center py-8">
                        <div class="bg-gradient-to-br from-primary to-secondary p-1 rounded-2xl w-24 h-24 flex items-center justify-center mx-auto mb-6">
                            <div class="bg-white dark:bg-dark-800 rounded-xl w-full h-full flex items-center justify-center">
                                <i class="fas fa-file-alt text-3xl text-primary"></i>
                            </div>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">Belum Mendaftar</h3>
                        <p class="text-gray-600 dark:text-gray-400 mb-6">Anda belum mengisi formulir pendaftaran</p>
                        <a href="pendaftaran.php" class="btn-primary bg-primary text-white px-6 py-3 rounded-2xl font-bold hover:bg-blue-700 shadow-lg inline-flex items-center">
                            <i class="fas fa-file-alt mr-2"></i> Isi Formulir Pendaftaran
                        </a>
                    </div>
                <?php endif; ?>
            </div>
            
            <!-- Actions -->
            <div class="bg-white dark:bg-dark-800 rounded-2xl shadow-lg p-6 neumorphic">
                <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-6">Aksi Cepat</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <?php if ($student): ?>
                        <a href="pendaftaran.php" class="flex items-center p-4 bg-gray-50 dark:bg-dark-700 rounded-2xl hover:bg-gray-100 dark:hover:bg-dark-600 transition card-hover">
                            <div class="mr-4 text-primary bg-blue-100 dark:bg-blue-900/50 p-3 rounded-xl">
                                <i class="fas fa-edit text-xl"></i>
                            </div>
                            <div>
                                <h3 class="font-bold text-gray-900 dark:text-white">Edit Data</h3>
                                <p class="text-gray-600 dark:text-gray-400 text-sm">Perbarui informasi pendaftaran</p>
                            </div>
                        </a>
                    <?php else: ?>
                        <a href="pendaftaran.php" class="flex items-center p-4 bg-gray-50 dark:bg-dark-700 rounded-2xl hover:bg-gray-100 dark:hover:bg-dark-600 transition card-hover">
                            <div class="mr-4 text-primary bg-blue-100 dark:bg-blue-900/50 p-3 rounded-xl">
                                <i class="fas fa-file-alt text-xl"></i>
                            </div>
                            <div>
                                <h3 class="font-bold text-gray-900 dark:text-white">Pendaftaran</h3>
                                <p class="text-gray-600 dark:text-gray-400 text-sm">Isi formulir pendaftaran</p>
                            </div>
                        </a>
                    <?php endif; ?>
                    
                    <a href="#" class="flex items-center p-4 bg-gray-50 dark:bg-dark-700 rounded-2xl hover:bg-gray-100 dark:hover:bg-dark-600 transition card-hover">
                        <div class="mr-4 text-secondary bg-green-100 dark:bg-green-900/50 p-3 rounded-xl">
                            <i class="fas fa-print text-xl"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-gray-900 dark:text-white">Cetak Kartu</h3>
                            <p class="text-gray-600 dark:text-gray-400 text-sm">Cetak kartu peserta</p>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>