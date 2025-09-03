<?php
$title = 'Pengumuman - PPDB SMA/SMK';
include 'includes/header.php';

// Get announcements
$stmt = $pdo->prepare("SELECT * FROM pengumuman ORDER BY tanggal DESC");
$stmt->execute();
$announcements = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="py-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Pengumuman</h1>
        <p class="text-gray-600 dark:text-gray-400">Informasi terbaru seputar PPDB</p>
    </div>
    
    <?php if (count($announcements) > 0): ?>
        <div class="space-y-6">
            <?php foreach ($announcements as $announcement): ?>
                <div class="bg-white dark:bg-dark-800 rounded-2xl shadow-lg p-6 neumorphic card-hover">
                    <div class="flex flex-wrap justify-between items-start mb-4">
                        <h2 class="text-xl font-bold text-gray-900 dark:text-white"><?php echo htmlspecialchars($announcement['judul']); ?></h2>
                        <span class="bg-primary/10 text-primary px-3 py-1 rounded-full font-medium mt-2 md:mt-0">
                            <?php echo date('d M Y', strtotime($announcement['tanggal'])); ?>
                        </span>
                    </div>
                    <div class="text-gray-600 dark:text-gray-300 prose max-w-none">
                        <?php echo nl2br(htmlspecialchars($announcement['isi'])); ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="bg-white dark:bg-dark-800 rounded-2xl shadow-lg p-12 neumorphic text-center">
            <div class="bg-gradient-to-br from-primary to-secondary p-1 rounded-2xl w-24 h-24 flex items-center justify-center mx-auto mb-6">
                <div class="bg-white dark:bg-dark-800 rounded-xl w-full h-full flex items-center justify-center">
                    <i class="fas fa-bullhorn text-3xl text-primary"></i>
                </div>
            </div>
            <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">Tidak Ada Pengumuman</h3>
            <p class="text-gray-600 dark:text-gray-400">Belum ada pengumuman yang dipublikasikan.</p>
        </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>