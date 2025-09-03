<?php
session_start();
require_once '../classes/User.php';
require_once '../classes/CSRFToken.php';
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

$message = '';
$messageType = '';

// Handle quota update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || !CSRFToken::validateToken($_POST['csrf_token'])) {
        $message = 'Token tidak valid. Silakan coba lagi.';
        $messageType = 'error';
    } else {
        $id = $_POST['id'];
        $jumlah_kuota = $_POST['jumlah_kuota'];
        
        $stmt = $pdo->prepare("UPDATE kuota_jalur SET jumlah_kuota = ? WHERE id = ?");
        $result = $stmt->execute([$jumlah_kuota, $id]);
        
        if ($result) {
            $message = 'Kuota berhasil diperbarui.';
            $messageType = 'success';
        } else {
            $message = 'Gagal memperbarui kuota.';
            $messageType = 'error';
        }
    }
}

$csrf_token = CSRFToken::generateToken();

// Get all quotas
$stmt = $pdo->prepare("SELECT * FROM kuota_jalur ORDER BY jenjang, jurusan, jalur");
$stmt->execute();
$quotas = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Kuota - Admin PPDB</title>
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

    <!-- Quota Management -->
    <div class="container mx-auto px-4 py-12">
        <h1 class="text-3xl font-bold text-blue-600 mb-8">Manajemen Kuota</h1>
        
        <?php if ($message): ?>
            <div class="mb-6 p-4 rounded <?php echo $messageType === 'error' ? 'bg-red-100 text-red-700' : 'bg-green-100 text-green-700'; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>
        
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jenjang</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jurusan</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jalur</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kuota Tersedia</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kuota Terpakai</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <?php if (count($quotas) > 0): ?>
                            <?php foreach ($quotas as $quota): ?>
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900"><?php echo htmlspecialchars($quota['jenjang']); ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?php echo htmlspecialchars($quota['jurusan'] ?? '-'); ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        <?php 
                                        switch ($quota['jalur']) {
                                            case 'zonasi': echo 'Zonasi'; break;
                                            case 'afirmasi': echo 'Afirmasi'; break;
                                            case 'prestasi': echo 'Prestasi'; break;
                                            case 'perpindahan': echo 'Perpindahan'; break;
                                            case 'minat_bakat': echo 'Minat/Bakat'; break;
                                            default: echo $quota['jalur'];
                                        }
                                        ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?php echo htmlspecialchars($quota['jumlah_kuota']); ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?php echo htmlspecialchars($quota['used_kuota']); ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <form method="POST" class="flex items-center space-x-2">
                                            <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                                            <input type="hidden" name="id" value="<?php echo $quota['id']; ?>">
                                            <input type="number" name="jumlah_kuota" value="<?php echo htmlspecialchars($quota['jumlah_kuota']); ?>" 
                                                   class="w-20 border rounded px-2 py-1" min="0">
                                            <button type="submit" class="text-blue-600 hover:text-blue-900">
                                                <i class="fas fa-save"></i> Simpan
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="px-6 py-4 text-center text-sm text-gray-500">
                                    Belum ada data kuota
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