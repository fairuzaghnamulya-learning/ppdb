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

// Get applicants with pending verification
$stmt = $pdo->prepare("SELECT p.*, u.username FROM pendaftar p JOIN users u ON p.user_id = u.id WHERE p.status_verifikasi = 'menunggu' ORDER BY p.created_at DESC");
$stmt->execute();
$applicants = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Handle document verification
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['verify_document'])) {
    $document_id = $_POST['document_id'];
    $status = $_POST['status'];
    
    $stmt = $pdo->prepare("UPDATE berkas SET status = ? WHERE id = ?");
    $stmt->execute([$status, $document_id]);
    
    // Redirect to avoid resubmission
    header('Location: verifikasi.php');
    exit;
}

// Get pending documents
$pending_documents = [];
if (count($applicants) > 0) {
    $applicant_ids = array_column($applicants, 'id');
    $placeholders = str_repeat('?,', count($applicant_ids) - 1) . '?';
    
    $stmt = $pdo->prepare("SELECT b.*, p.nama FROM berkas b JOIN pendaftar p ON b.pendaftar_id = p.id WHERE b.pendaftar_id IN ($placeholders) AND b.status = 'menunggu'");
    $stmt->execute($applicant_ids);
    $pending_documents = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Dokumen - Admin PPDB</title>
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

    <!-- Verification Section -->
    <div class="container mx-auto px-4 py-12">
        <h1 class="text-3xl font-bold text-blue-600 mb-8">Verifikasi Dokumen</h1>
        
        <!-- Pending Applicants -->
        <div class="mb-12">
            <h2 class="text-2xl font-bold mb-4">Pendaftar Menunggu Verifikasi</h2>
            <?php if (count($applicants) > 0): ?>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <?php foreach ($applicants as $applicant): ?>
                        <div class="bg-white rounded-lg shadow-md p-6">
                            <h3 class="text-lg font-bold mb-2"><?php echo htmlspecialchars($applicant['nama']); ?></h3>
                            <p class="text-gray-600 text-sm">NISN: <?php echo htmlspecialchars($applicant['nisn']); ?></p>
                            <p class="text-gray-600 text-sm">Jenjang: <?php echo htmlspecialchars($applicant['jenjang']); ?></p>
                            <p class="text-gray-600 text-sm">Jalur: <?php echo htmlspecialchars($applicant['jalur_daftar']); ?></p>
                            <div class="mt-4">
                                <a href="detail-pendaftar.php?id=<?php echo $applicant['id']; ?>" class="text-blue-600 hover:text-blue-800 text-sm">
                                    <i class="fas fa-eye mr-1"></i> Lihat Detail
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="bg-white rounded-lg shadow-md p-8 text-center">
                    <i class="fas fa-check-circle text-5xl text-green-500 mb-4"></i>
                    <h3 class="text-xl font-bold text-gray-700">Tidak ada pendaftar yang menunggu verifikasi</h3>
                </div>
            <?php endif; ?>
        </div>
        
        <!-- Pending Documents -->
        <div>
            <h2 class="text-2xl font-bold mb-4">Dokumen Menunggu Verifikasi</h2>
            <?php if (count($pending_documents) > 0): ?>
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <?php foreach ($pending_documents as $document): ?>
                        <div class="bg-white rounded-lg shadow-md p-6">
                            <div class="flex justify-between items-start mb-4">
                                <div>
                                    <h3 class="text-lg font-bold"><?php echo htmlspecialchars($document['nama']); ?></h3>
                                    <p class="text-gray-600">
                                        <?php 
                                        $document_types = [
                                            'kk' => 'Kartu Keluarga',
                                            'akta_kelahiran' => 'Akta Kelahiran',
                                            'rapor' => 'Rapor',
                                            'ijazah' => 'Ijazah',
                                            'sertifikat' => 'Sertifikat Prestasi',
                                            'sptjm' => 'SPTJM',
                                            'surat_kesehatan' => 'Surat Kesehatan'
                                        ];
                                        echo $document_types[$document['jenis']] ?? $document['jenis'];
                                        ?>
                                    </p>
                                </div>
                                <span class="px-2 py-1 rounded text-xs font-bold bg-yellow-500 text-white">Menunggu</span>
                            </div>
                            
                            <div class="mb-4">
                                <a href="../<?php echo htmlspecialchars($document['file_path']); ?>" target="_blank" class="text-blue-600 hover:text-blue-800">
                                    <i class="fas fa-file-pdf mr-1"></i> Lihat Dokumen
                                </a>
                            </div>
                            
                            <form method="POST" class="flex space-x-2">
                                <input type="hidden" name="document_id" value="<?php echo $document['id']; ?>">
                                <select name="status" class="flex-1 border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    <option value="diterima">Diterima</option>
                                    <option value="ditolak">Ditolak</option>
                                </select>
                                <input type="hidden" name="verify_document" value="1">
                                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
                                    Simpan
                                </button>
                            </form>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="bg-white rounded-lg shadow-md p-8 text-center">
                    <i class="fas fa-check-circle text-5xl text-green-500 mb-4"></i>
                    <h3 class="text-xl font-bold text-gray-700">Tidak ada dokumen yang menunggu verifikasi</h3>
                </div>
            <?php endif; ?>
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