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

// Get statistics
// Total applicants
$stmt = $pdo->prepare("SELECT COUNT(*) as total FROM pendaftar");
$stmt->execute();
$total_applicants = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

// Applicants by level
$stmt = $pdo->prepare("SELECT jenjang, COUNT(*) as count FROM pendaftar GROUP BY jenjang");
$stmt->execute();
$applicants_by_level = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Applicants by pathway
$stmt = $pdo->prepare("SELECT jalur_daftar, COUNT(*) as count FROM pendaftar GROUP BY jalur_daftar");
$stmt->execute();
$applicants_by_pathway = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Quota statistics
$stmt = $pdo->prepare("SELECT jenjang, SUM(jumlah_kuota) as total_quota, SUM(used_kuota) as used_quota FROM kuota_jalur GROUP BY jenjang");
$stmt->execute();
$quota_stats = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - PPDB Online</title>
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

    <!-- Dashboard Content -->
    <div class="container mx-auto px-4 py-12">
        <h1 class="text-3xl font-bold text-center text-blue-600 mb-8">Dashboard Administrator</h1>
        
        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-blue-100 text-blue-600 mr-4">
                        <i class="fas fa-users text-2xl"></i>
                    </div>
                    <div>
                        <p class="text-gray-600">Total Pendaftar</p>
                        <p class="text-2xl font-bold"><?php echo $total_applicants; ?></p>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-green-100 text-green-600 mr-4">
                        <i class="fas fa-school text-2xl"></i>
                    </div>
                    <div>
                        <p class="text-gray-600">Jenjang SD</p>
                        <p class="text-2xl font-bold">
                            <?php 
                            $sd_count = 0;
                            foreach ($applicants_by_level as $level) {
                                if ($level['jenjang'] === 'SD') {
                                    $sd_count = $level['count'];
                                    break;
                                }
                            }
                            echo $sd_count;
                            ?>
                        </p>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-yellow-100 text-yellow-600 mr-4">
                        <i class="fas fa-book text-2xl"></i>
                    </div>
                    <div>
                        <p class="text-gray-600">Jenjang SMP</p>
                        <p class="text-2xl font-bold">
                            <?php 
                            $smp_count = 0;
                            foreach ($applicants_by_level as $level) {
                                if ($level['jenjang'] === 'SMP') {
                                    $smp_count = $level['count'];
                                    break;
                                }
                            }
                            echo $smp_count;
                            ?>
                        </p>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-purple-100 text-purple-600 mr-4">
                        <i class="fas fa-graduation-cap text-2xl"></i>
                    </div>
                    <div>
                        <p class="text-gray-600">Jenjang SMA/SMK</p>
                        <p class="text-2xl font-bold">
                            <?php 
                            $sma_count = 0;
                            $smk_count = 0;
                            foreach ($applicants_by_level as $level) {
                                if ($level['jenjang'] === 'SMA') {
                                    $sma_count = $level['count'];
                                } elseif ($level['jenjang'] === 'SMK') {
                                    $smk_count = $level['count'];
                                }
                            }
                            echo $sma_count + $smk_count;
                            ?>
                        </p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Charts Section -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Applicants by Level -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-bold mb-4">Pendaftar Berdasarkan Jenjang</h2>
                <div class="space-y-4">
                    <?php foreach ($applicants_by_level as $level): ?>
                        <div>
                            <div class="flex justify-between mb-1">
                                <span class="font-medium"><?php echo $level['jenjang']; ?></span>
                                <span class="font-medium"><?php echo $level['count']; ?> pendaftar</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2.5">
                                <?php 
                                $percentage = ($total_applicants > 0) ? ($level['count'] / $total_applicants) * 100 : 0;
                                ?>
                                <div class="bg-blue-600 h-2.5 rounded-full" style="width: <?php echo $percentage; ?>%"></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            
            <!-- Applicants by Pathway -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-bold mb-4">Pendaftar Berdasarkan Jalur</h2>
                <div class="space-y-4">
                    <?php foreach ($applicants_by_pathway as $pathway): ?>
                        <div>
                            <div class="flex justify-between mb-1">
                                <span class="font-medium">
                                    <?php 
                                    switch ($pathway['jalur_daftar']) {
                                        case 'zonasi': echo 'Zonasi'; break;
                                        case 'afirmasi': echo 'Afirmasi'; break;
                                        case 'prestasi': echo 'Prestasi'; break;
                                        case 'perpindahan': echo 'Perpindahan'; break;
                                        case 'minat_bakat': echo 'Minat/Bakat'; break;
                                        default: echo $pathway['jalur_daftar'];
                                    }
                                    ?>
                                </span>
                                <span class="font-medium"><?php echo $pathway['count']; ?> pendaftar</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2.5">
                                <?php 
                                $percentage = ($total_applicants > 0) ? ($pathway['count'] / $total_applicants) * 100 : 0;
                                ?>
                                <div class="bg-green-600 h-2.5 rounded-full" style="width: <?php echo $percentage; ?>%"></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        
        <!-- Quota Section -->
        <div class="mt-8 bg-white rounded-lg shadow-md p-6">
            <h2 class="text-xl font-bold mb-4">Statistik Kuota</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <?php foreach ($quota_stats as $quota): ?>
                    <div class="border rounded-lg p-4">
                        <h3 class="font-bold text-lg mb-2"><?php echo $quota['jenjang']; ?></h3>
                        <div class="flex justify-between mb-1">
                            <span>Kuota Terpakai</span>
                            <span><?php echo $quota['used_quota']; ?>/<?php echo $quota['total_quota']; ?></span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2.5">
                            <?php 
                            $quota_percentage = ($quota['total_quota'] > 0) ? ($quota['used_quota'] / $quota['total_quota']) * 100 : 0;
                            ?>
                            <div class="bg-purple-600 h-2.5 rounded-full" style="width: <?php echo $quota_percentage; ?>%"></div>
                        </div>
                    </div>
                <?php endforeach; ?>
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