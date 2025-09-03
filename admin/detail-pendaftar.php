<?php
session_start();
require_once '../classes/User.php';
require_once '../config/db.php';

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

// Get applicant ID from URL
$pendaftar_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($pendaftar_id <= 0) {
    header('Location: pendaftar.php');
    exit;
}

// Get applicant data
$stmt = $pdo->prepare("SELECT p.*, u.username FROM pendaftar p JOIN users u ON p.user_id = u.id WHERE p.id = ?");
$stmt->execute([$pendaftar_id]);
$applicant = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$applicant) {
    header('Location: pendaftar.php');
    exit;
}

// Get applicant documents
$stmt = $pdo->prepare("SELECT * FROM berkas WHERE pendaftar_id = ?");
$stmt->execute([$pendaftar_id]);
$documents = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Document types mapping
$document_types = [
    'kk' => 'Kartu Keluarga',
    'akta_kelahiran' => 'Akta Kelahiran',
    'rapor' => 'Rapor',
    'ijazah' => 'Ijazah',
    'sertifikat' => 'Sertifikat Prestasi',
    'sptjm' => 'Surat Pernyataan Tanggung Jawab Mutlak',
    'surat_kesehatan' => 'Surat Kesehatan'
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pendaftar - Admin PPDB</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">
    <!-- Navigation -->
    <nav class="bg-blue-600 text-white shadow-lg">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center">
                    <i class="fas fa-graduation-cap text-2xl mr-2"></i>
                    <span class="text-xl font-bold">PPDB Online - Admin</span>
                </div>
                
                <div class="hidden md:flex space-x-6">
                    <a href="dashboard.php" class="hover:text-blue-200 transition"><i class="fas fa-tachometer-alt mr-1"></i> Dashboard</a>
                    <a href="pendaftar.php" class="hover:text-blue-200 transition"><i class="fas fa-users mr-1"></i> Data Pendaftar</a>
                    <a href="verifikasi.php" class="hover:text-blue-200 transition"><i class="fas fa-file-check mr-1"></i> Verifikasi</a>
                    <a href="kuota.php" class="hover:text-blue-200 transition"><i class="fas fa-chart-pie mr-1"></i> Kuota</a>
                    <a href="pengumuman.php" class="hover:text-blue-200 transition"><i class="fas fa-bullhorn mr-1"></i> Pengumuman</a>
                </div>
                
                <div class="relative group">
                    <button class="flex items-center space-x-1">
                        <i class="fas fa-user-circle text-xl"></i>
                        <span><?php echo htmlspecialchars($user['username']); ?></span>
                        <i class="fas fa-chevron-down text-xs"></i>
                    </button>
                    <div class="absolute right-0 mt-2 w-48 bg-white text-gray-800 rounded-md shadow-lg py-2 hidden group-hover:block z-10">
                        <a href="../index.php" class="block px-4 py-2 hover:bg-gray-100"><i class="fas fa-home mr-2"></i> Beranda</a>
                        <a href="../logout.php" class="block px-4 py-2 hover:bg-gray-100"><i class="fas fa-sign-out-alt mr-2"></i> Logout</a>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Applicant Detail -->
    <div class="container mx-auto px-4 py-12">
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-bold text-blue-600">Detail Pendaftar</h1>
            <a href="pendaftar.php" class="bg-gray-600 text-white font-bold py-2 px-4 rounded-lg hover:bg-gray-700 transition duration-300">
                <i class="fas fa-arrow-left mr-2"></i> Kembali
            </a>
        </div>
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Applicant Information -->
            <div class="lg:col-span-2 bg-white rounded-lg shadow-md p-6">
                <h2 class="text-2xl font-bold mb-6">Informasi Pendaftar</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <p class="text-gray-600">Username</p>
                        <p class="font-semibold"><?php echo htmlspecialchars($applicant['username']); ?></p>
                    </div>
                    <div>
                        <p class="text-gray-600">Nama Lengkap</p>
                        <p class="font-semibold"><?php echo htmlspecialchars($applicant['nama']); ?></p>
                    </div>
                    <div>
                        <p class="text-gray-600">NISN</p>
                        <p class="font-semibold"><?php echo htmlspecialchars($applicant['nisn']); ?></p>
                    </div>
                    <div>
                        <p class="text-gray-600">Jenjang</p>
                        <p class="font-semibold"><?php echo htmlspecialchars($applicant['jenjang']); ?></p>
                    </div>
                    <div>
                        <p class="text-gray-600">Jurusan</p>
                        <p class="font-semibold"><?php echo htmlspecialchars($applicant['jurusan'] ?? '-'); ?></p>
                    </div>
                    <div>
                        <p class="text-gray-600">Tanggal Lahir</p>
                        <p class="font-semibold"><?php echo htmlspecialchars($applicant['tanggal_lahir']); ?></p>
                    </div>
                    <div class="md:col-span-2">
                        <p class="text-gray-600">Alamat</p>
                        <p class="font-semibold"><?php echo htmlspecialchars($applicant['alamat']); ?></p>
                    </div>
                    <div>
                        <p class="text-gray-600">Jalur Pendaftaran</p>
                        <p class="font-semibold">
                            <?php 
                            switch ($applicant['jalur_daftar']) {
                                case 'zonasi': echo 'Zonasi'; break;
                                case 'afirmasi': echo 'Afirmasi'; break;
                                case 'prestasi': echo 'Prestasi'; break;
                                case 'perpindahan': echo 'Perpindahan'; break;
                                case 'minat_bakat': echo 'Minat/Bakat'; break;
                                default: echo $applicant['jalur_daftar'];
                            }
                            ?>
                        </p>
                    </div>
                    <div>
                        <p class="text-gray-600">Status Verifikasi</p>
                        <p class="font-semibold">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                <?php echo $applicant['status_verifikasi'] === 'diverifikasi' ? 'bg-green-100 text-green-800' : 
                                      ($applicant['status_verifikasi'] === 'ditolak' ? 'bg-red-100 text-red-800' : 
                                      'bg-yellow-100 text-yellow-800'); ?>">
                                <?php echo ucfirst($applicant['status_verifikasi']); ?>
                            </span>
                        </p>
                    </div>
                    <div class="md:col-span-2">
                        <p class="text-gray-600">Tanggal Daftar</p>
                        <p class="font-semibold"><?php echo date('d M Y H:i', strtotime($applicant['created_at'])); ?></p>
                    </div>
                </div>
            </div>
            
            <!-- Documents -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-2xl font-bold mb-6">Dokumen</h2>
                
                <?php if (count($documents) > 0): ?>
                    <div class="space-y-4">
                        <?php foreach ($documents as $document): ?>
                            <div class="border rounded-lg p-4 <?php echo $document['status'] === 'diterima' ? 'border-green-500 bg-green-50' : ($document['status'] === 'ditolak' ? 'border-red-500 bg-red-50' : 'border-yellow-500 bg-yellow-50'); ?>">
                                <div class="flex justify-between items-start">
                                    <div>
                                        <h3 class="font-bold"><?php echo htmlspecialchars($document_types[$document['jenis']] ?? $document['jenis']); ?></h3>
                                        <p class="text-sm text-gray-600"><?php echo date('d M Y H:i', strtotime($document['uploaded_at'])); ?></p>
                                    </div>
                                    <span class="px-2 py-1 rounded text-xs font-bold <?php echo $document['status'] === 'diterima' ? 'bg-green-500 text-white' : ($document['status'] === 'ditolak' ? 'bg-red-500 text-white' : 'bg-yellow-500 text-white'); ?>">
                                        <?php echo ucfirst($document['status']); ?>
                                    </span>
                                </div>
                                <div class="mt-2">
                                    <a href="../<?php echo htmlspecialchars($document['file_path']); ?>" target="_blank" class="text-blue-600 hover:text-blue-800 text-sm">
                                        <i class="fas fa-eye mr-1"></i> Lihat Dokumen
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p class="text-gray-600">Belum ada dokumen yang diunggah.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-8">
        <div class="container mx-auto px-4 text-center">
            <p>&copy; 2023 PPDB Online. Hak Cipta Dilindungi.</p>
        </div>
    </footer>
</body>
</html>