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

// Get all applicants
$stmt = $pdo->prepare("SELECT p.*, u.username FROM pendaftar p JOIN users u ON p.user_id = u.id ORDER BY p.created_at DESC");
$stmt->execute();
$applicants = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $pendaftar_id = $_POST['pendaftar_id'];
    $status = $_POST['status'];
    
    $stmt = $pdo->prepare("UPDATE pendaftar SET status_verifikasi = ? WHERE id = ?");
    $stmt->execute([$status, $pendaftar_id]);
    
    // Redirect to avoid resubmission
    header('Location: pendaftar.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pendaftar - Admin PPDB</title>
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

    <!-- Applicants List -->
    <div class="container mx-auto px-4 py-12">
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-bold text-blue-600">Data Pendaftar</h1>
            <a href="export.php" class="bg-green-600 text-white font-bold py-2 px-4 rounded-lg hover:bg-green-700 transition duration-300">
                <i class="fas fa-file-export mr-2"></i> Export Data
            </a>
        </div>
        
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">NISN</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jenjang</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jurusan</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jalur</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <?php if (count($applicants) > 0): ?>
                            <?php foreach ($applicants as $index => $applicant): ?>
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?php echo $index + 1; ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900"><?php echo htmlspecialchars($applicant['nama']); ?></div>
                                        <div class="text-sm text-gray-500"><?php echo htmlspecialchars($applicant['username']); ?></div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?php echo htmlspecialchars($applicant['nisn']); ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?php echo htmlspecialchars($applicant['jenjang']); ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?php echo htmlspecialchars($applicant['jurusan'] ?? '-'); ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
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
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                            <?php echo $applicant['status_verifikasi'] === 'diverifikasi' ? 'bg-green-100 text-green-800' : 
                                                  ($applicant['status_verifikasi'] === 'ditolak' ? 'bg-red-100 text-red-800' : 
                                                  'bg-yellow-100 text-yellow-800'); ?>">
                                            <?php echo ucfirst($applicant['status_verifikasi']); ?>
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <a href="detail-pendaftar.php?id=<?php echo $applicant['id']; ?>" class="text-blue-600 hover:text-blue-900 mr-3">
                                            <i class="fas fa-eye"></i> Detail
                                        </a>
                                        <!-- Status Update Form -->
                                        <form method="POST" class="inline-block">
                                            <input type="hidden" name="pendaftar_id" value="<?php echo $applicant['id']; ?>">
                                            <select name="status" class="text-xs rounded border-gray-300" onchange="this.form.submit()">
                                                <option value="menunggu" <?php echo $applicant['status_verifikasi'] === 'menunggu' ? 'selected' : ''; ?>>Menunggu</option>
                                                <option value="diverifikasi" <?php echo $applicant['status_verifikasi'] === 'diverifikasi' ? 'selected' : ''; ?>>Diverifikasi</option>
                                                <option value="ditolak" <?php echo $applicant['status_verifikasi'] === 'ditolak' ? 'selected' : ''; ?>>Ditolak</option>
                                            </select>
                                            <input type="hidden" name="update_status" value="1">
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8" class="px-6 py-4 text-center text-sm text-gray-500">
                                    Belum ada data pendaftar
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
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