</main>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-12 mt-16">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div>
                    <div class="flex items-center space-x-3 mb-4">
                        <div class="bg-primary p-2 rounded-xl">
                            <i class="fas fa-graduation-cap text-white text-xl"></i>
                        </div>
                        <span class="text-xl font-bold">PPDB SMA/SMK</span>
                    </div>
                    <p class="text-gray-300">
                        Sistem Penerimaan Peserta Didik Baru yang modern dan terpercaya untuk jenjang SMA dan SMK.
                    </p>
                </div>
                <div>
                    <h3 class="text-xl font-bold mb-4">Kontak</h3>
                    <ul class="space-y-3 text-gray-300">
                        <li class="flex items-start">
                            <i class="fas fa-map-marker-alt mt-1 mr-3 text-blue-400"></i>
                            <span>Jl. Pendidikan No. 123, Kota Sekolah</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-phone mt-1 mr-3 text-blue-400"></i>
                            <span>(021) 12345678</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-envelope mt-1 mr-3 text-blue-400"></i>
                            <span>ppdb@sma-smk.ac.id</span>
                        </li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-xl font-bold mb-4">Tautan Cepat</h3>
                    <ul class="space-y-3">
                        <li><a href="index.php" class="text-gray-300 hover:text-white"><i class="fas fa-chevron-right mr-2"></i> Beranda</a></li>
                        <li><a href="pengumuman.php" class="text-gray-300 hover:text-white"><i class="fas fa-chevron-right mr-2"></i> Pengumuman</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-white"><i class="fas fa-chevron-right mr-2"></i> Kontak</a></li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-gray-700 mt-8 pt-8 text-center text-gray-400">
                <p>&copy; <?php echo date('Y'); ?> PPDB SMA/SMK. Hak Cipta Dilindungi.</p>
            </div>
        </div>
    </footer>
    
    <!-- Dark Mode Script -->
    <script>
        // Check for saved theme preference or respect OS preference
        if (localStorage.getItem('theme') === 'dark' || 
            (!localStorage.getItem('theme') && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
            localStorage.setItem('theme', 'dark');
        } else {
            document.documentElement.classList.remove('dark');
            localStorage.setItem('theme', 'light');
        }
        
        // Toggle dark mode
        document.getElementById('darkModeToggle').addEventListener('click', function() {
            document.documentElement.classList.toggle('dark');
            
            if (document.documentElement.classList.contains('dark')) {
                localStorage.setItem('theme', 'dark');
            } else {
                localStorage.setItem('theme', 'light');
            }
        });
    </script>
</body>
</html>