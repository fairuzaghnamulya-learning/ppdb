<div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6 mb-6">
    <h2 class="text-xl font-bold mb-4 text-gray-800 dark:text-white">Menu Admin</h2>
    <ul class="space-y-2">
        <li>
            <a href="index.php" class="flex items-center p-3 rounded-lg <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'bg-blue-100 dark:bg-blue-900 text-blue-700 dark:text-blue-300' : 'hover:bg-gray-100 dark:hover:bg-gray-700'; ?>">
                <i class="fas fa-tachometer-alt mr-3"></i>
                <span>Dashboard</span>
            </a>
        </li>
        <li>
            <a href="siswa.php" class="flex items-center p-3 rounded-lg <?php echo basename($_SERVER['PHP_SELF']) == 'siswa.php' ? 'bg-blue-100 dark:bg-blue-900 text-blue-700 dark:text-blue-300' : 'hover:bg-gray-100 dark:hover:bg-gray-700'; ?>">
                <i class="fas fa-users mr-3"></i>
                <span>Data Siswa</span>
            </a>
        </li>
        <li>
            <a href="jurusan.php" class="flex items-center p-3 rounded-lg <?php echo basename($_SERVER['PHP_SELF']) == 'jurusan.php' ? 'bg-blue-100 dark:bg-blue-900 text-blue-700 dark:text-blue-300' : 'hover:bg-gray-100 dark:hover:bg-gray-700'; ?>">
                <i class="fas fa-graduation-cap mr-3"></i>
                <span>Data Jurusan</span>
            </a>
        </li>
        <li>
            <a href="pengumuman.php" class="flex items-center p-3 rounded-lg <?php echo basename($_SERVER['PHP_SELF']) == 'pengumuman.php' ? 'bg-blue-100 dark:bg-blue-900 text-blue-700 dark:text-blue-300' : 'hover:bg-gray-100 dark:hover:bg-gray-700'; ?>">
                <i class="fas fa-bullhorn mr-3"></i>
                <span>Pengumuman</span>
            </a>
        </li>
        <li>
            <a href="laporan.php" class="flex items-center p-3 rounded-lg <?php echo basename($_SERVER['PHP_SELF']) == 'laporan.php' ? 'bg-blue-100 dark:bg-blue-900 text-blue-700 dark:text-blue-300' : 'hover:bg-gray-100 dark:hover:bg-gray-700'; ?>">
                <i class="fas fa-chart-bar mr-3"></i>
                <span>Laporan</span>
            </a>
        </li>
    </ul>
</div>