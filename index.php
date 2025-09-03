<?php
$title = 'Beranda - PPDB SMA/SMK';
include 'includes/header.php';
?>

<!-- Hero Section -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center py-12">
    <div>
        <h1 class="text-4xl md:text-5xl font-bold text-gray-900 dark:text-white mb-6">
            Selamat Datang di <span class="text-primary">PPDB SMA/SMK</span>
        </h1>
        <p class="text-lg text-gray-600 dark:text-gray-300 mb-8">
            Sistem Penerimaan Peserta Didik Baru yang modern dan terpercaya. 
            Daftarkan diri Anda sekarang untuk bergabung dengan kami dan meraih masa depan cemerlang.
        </p>
        <div class="flex flex-wrap gap-4">
            <?php if (!$user): ?>
                <a href="register.php" class="btn-primary bg-primary text-white px-8 py-4 rounded-2xl font-bold hover:bg-blue-700 shadow-lg">
                    <i class="fas fa-user-plus mr-3"></i> Daftar Sekarang
                </a>
            <?php elseif ($user['role'] === 'siswa'): ?>
                <a href="pendaftaran.php" class="btn-primary bg-primary text-white px-8 py-4 rounded-2xl font-bold hover:bg-blue-700 shadow-lg">
                    <i class="fas fa-file-alt mr-3"></i> Lanjutkan Pendaftaran
                </a>
            <?php endif; ?>
            <a href="#alur" class="btn-secondary bg-secondary text-white px-8 py-4 rounded-2xl font-bold hover:bg-green-700 shadow-lg">
                <i class="fas fa-route mr-3"></i> Lihat Alur
            </a>
        </div>
    </div>
    <div class="flex justify-center">
        <div class="relative">
            <!-- Modern SVG Illustration -->
            <div class="bg-gradient-to-br from-primary to-secondary p-1 rounded-3xl shadow-xl">
                <div class="bg-white dark:bg-dark-800 rounded-3xl p-8">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-64 h-64 text-primary mx-auto">
                        <path d="M11.7 2.805a.75.75 0 01.6 0A60.65 60.65 0 0122.83 8.72a.75.75 0 01-.231 1.337 49.949 49.949 0 00-9.902 3.912l-.003.002-.三大职业.004a.75.75 0 01-.555.02L1.99 12.005a.75.75 0 01-.75-.75v-3.25a.75.75 0 01.487-.703 60.66 60.66 0 0110.22-2.02zM4.5 15a.75.75 0 00-.75.75v3.25a.75.75 0 00.75.75h15a.75.75 0 00.75-.75v-3.25a.75.75 0 00-.75-.75H4.5z" />
                    </svg>
                </div>
            </div>
            <!-- Decorative elements -->
            <div class="absolute -top-4 -right-4 w-24 h-24 bg-accent rounded-full opacity-20"></div>
            <div class="absolute -bottom-4 -left-4 w-16 h-16 bg-secondary rounded-full opacity-20"></div>
        </div>
    </div>
</div>

<!-- Alur Pendaftaran -->
<div id="alur" class="py-16">
    <div class="text-center mb-16">
        <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-4">Alur Pendaftaran</h2>
        <p class="text-gray-600 dark:text-gray-400 max-w-2xl mx-auto">
            Ikuti langkah-langkah berikut untuk menyelesaikan proses pendaftaran dengan mudah dan cepat
        </p>
    </div>
    
    <!-- Interactive Stepper -->
    <div class="relative">
        <!-- Progress line -->
        <div class="absolute left-1/2 transform -translate-x-1/2 h-full w-1 bg-gray-200 dark:bg-dark-700 z-0 hidden md:block"></div>
        
        <div class="space-y-8 md:space-y-0">
            <!-- Step 1 -->
            <div class="relative md:flex items-center">
                <div class="hidden md:block md:w-1/2 pr-8"></div>
                <div class="flex justify-center md:justify-start z-10">
                    <div class="w-16 h-16 rounded-full bg-primary flex items-center justify-center text-white text-xl font-bold shadow-lg">
                        1
                    </div>
                </div>
                <div class="mt-4 md:mt-0 md:ml-8 md:w-1/2">
                    <div class="bg-white dark:bg-dark-800 rounded-2xl p-6 shadow-lg card-hover">
                        <div class="flex items-center mb-3">
                            <div class="bg-blue-100 dark:bg-blue-900 p-2 rounded-lg mr-3">
                                <i class="fas fa-user-plus text-primary text-xl"></i>
                            </div>
                            <h3 class="text-xl font-bold text-gray-900 dark:text-white">Daftar Akun</h3>
                        </div>
                        <p class="text-gray-600 dark:text-gray-400">
                            Buat akun baru di sistem PPDB dengan mengisi formulir pendaftaran. 
                            Pastikan data yang Anda masukkan valid dan dapat dipertanggungjawabkan.
                        </p>
                    </div>
                </div>
            </div>
            
            <!-- Step 2 -->
            <div class="relative md:flex items-center">
                <div class="md:w-1/2 pl-8 md:order-last">
                    <div class="bg-white dark:bg-dark-800 rounded-2xl p-6 shadow-lg card-hover">
                        <div class="flex items-center mb-3">
                            <div class="bg-green-100 dark:bg-green-900 p-2 rounded-lg mr-3">
                                <i class="fas fa-edit text-secondary text-xl"></i>
                            </div>
                            <h3 class="text-xl font-bold text-gray-900 dark:text-white">Lengkapi Data</h3>
                        </div>
                        <p class="text-gray-600 dark:text-gray-400">
                            Isi formulir pendaftaran dengan data diri dan akademik Anda. 
                            Pastikan semua informasi yang dimasukkan adalah benar dan sesuai dengan dokumen resmi.
                        </p>
                    </div>
                </div>
                <div class="flex justify-center md:justify-start z-10">
                    <div class="w-16 h-16 rounded-full bg-primary flex items-center justify-center text-white text-xl font-bold shadow-lg">
                        2
                    </div>
                </div>
                <div class="hidden md:block md:w-1/2 pr-8"></div>
            </div>
            
            <!-- Step 3 -->
            <div class="relative md:flex items-center">
                <div class="hidden md:block md:w-1/2 pr-8"></div>
                <div class="flex justify-center md:justify-start z-10">
                    <div class="w-16 h-16 rounded-full bg-primary flex items-center justify-center text-white text-xl font-bold shadow-lg">
                        3
                    </div>
                </div>
                <div class="mt-4 md:mt-0 md:ml-8 md:w-1/2">
                    <div class="bg-white dark:bg-dark-800 rounded-2xl p-6 shadow-lg card-hover">
                        <div class="flex items-center mb-3">
                            <div class="bg-orange-100 dark:bg-orange-900 p-2 rounded-lg mr-3">
                                <i class="fas fa-cloud-upload-alt text-accent text-xl"></i>
                            </div>
                            <h3 class="text-xl font-bold text-gray-900 dark:text-white">Upload Berkas</h3>
                        </div>
                        <p class="text-gray-600 dark:text-gray-400">
                            Unggah dokumen yang diperlukan seperti KK, akta kelahiran, ijazah, dan rapor. 
                            Pastikan file dalam format PDF atau JPG dengan ukuran maksimal 2MB.
                        </p>
                    </div>
                </div>
            </div>
            
            <!-- Step 4 -->
            <div class="relative md:flex items-center">
                <div class="md:w-1/2 pl-8 md:order-last">
                    <div class="bg-white dark:bg-dark-800 rounded-2xl p-6 shadow-lg card-hover">
                        <div class="flex items-center mb-3">
                            <div class="bg-purple-100 dark:bg-purple-900 p-2 rounded-lg mr-3">
                                <i class="fas fa-check-circle text-purple-500 text-xl"></i>
                            </div>
                            <h3 class="text-xl font-bold text-gray-900 dark:text-white">Verifikasi</h3>
                        </div>
                        <p class="text-gray-600 dark:text-gray-400">
                            Tim admin akan memverifikasi data dan dokumen Anda. 
                            Proses ini memerlukan waktu 1-3 hari kerja. Anda dapat memantau status verifikasi di dashboard.
                        </p>
                    </div>
                </div>
                <div class="flex justify-center md:justify-start z-10">
                    <div class="w-16 h-16 rounded-full bg-primary flex items-center justify-center text-white text-xl font-bold shadow-lg">
                        4
                    </div>
                </div>
                <div class="hidden md:block md:w-1/2 pr-8"></div>
            </div>
            
            <!-- Step 5 -->
            <div class="relative md:flex items-center">
                <div class="hidden md:block md:w-1/2 pr-8"></div>
                <div class="flex justify-center md:justify-start z-10">
                    <div class="w-16 h-16 rounded-full bg-primary flex items-center justify-center text-white text-xl font-bold shadow-lg">
                        5
                    </div>
                </div>
                <div class="mt-4 md:mt-0 md:ml-8 md:w-1/2">
                    <div class="bg-white dark:bg-dark-800 rounded-2xl p-6 shadow-lg card-hover">
                        <div class="flex items-center mb-3">
                            <div class="bg-yellow-100 dark:bg-yellow-900 p-2 rounded-lg mr-3">
                                <i class="fas fa-bullhorn text-yellow-500 text-xl"></i>
                            </div>
                            <h3 class="text-xl font-bold text-gray-900 dark:text-white">Pengumuman</h3>
                        </div>
                        <p class="text-gray-600 dark:text-gray-400">
                            Lihat hasil seleksi di halaman pengumuman. 
                            Jika diterima, ikuti petunjuk selanjutnya untuk proses daftar ulang dan pembayaran.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Informasi Sekolah -->
<div class="py-16">
    <div class="text-center mb-16">
        <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-4">Tentang Sekolah</h2>
        <p class="text-gray-600 dark:text-gray-400 max-w-2xl mx-auto">
            Sekolah kami berkomitmen untuk memberikan pendidikan berkualitas dan membentuk karakter siswa yang unggul
        </p>
    </div>
    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
        <div class="bg-white dark:bg-dark-800 rounded-2xl p-6 shadow-lg card-hover text-center">
            <div class="bg-blue-100 dark:bg-blue-900 w-16 h-16 rounded-2xl flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-graduation-cap text-primary text-2xl"></i>
            </div>
            <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">Akreditasi A</h3>
            <p class="text-gray-600 dark:text-gray-400">
                Sekolah terakreditasi A oleh Badan Akreditasi Nasional
            </p>
        </div>
        
        <div class="bg-white dark:bg-dark-800 rounded-2xl p-6 shadow-lg card-hover text-center">
            <div class="bg-green-100 dark:bg-green-900 w-16 h-16 rounded-2xl flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-chalkboard-teacher text-secondary text-2xl"></i>
            </div>
            <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">Guru Berkompeten</h3>
            <p class="text-gray-600 dark:text-gray-400">
                50+ guru bersertifikat dan berpengalaman
            </p>
        </div>
        
        <div class="bg-white dark:bg-dark-800 rounded-2xl p-6 shadow-lg card-hover text-center">
            <div class="bg-orange-100 dark:bg-orange-900 w-16 h-16 rounded-2xl flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-flask text-accent text-2xl"></i>
            </div>
            <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">Laboratorium Modern</h3>
            <p class="text-gray-600 dark:text-gray-400">
                Fasilitas laboratorium terlengkap untuk semua jurusan
            </p>
        </div>
        
        <div class="bg-white dark:bg-dark-800 rounded-2xl p-6 shadow-lg card-hover text-center">
            <div class="bg-purple-100 dark:bg-purple-900 w-16 h-16 rounded-2xl flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-trophy text-purple-500 text-2xl"></i>
            </div>
            <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">Prestasi Tinggi</h3>
            <p class="text-gray-600 dark:text-gray-400">
                1000+ alumni sukses di berbagai bidang
            </p>
        </div>
    </div>
</div>

<!-- Jadwal Penting -->
<div class="py-16">
    <div class="text-center mb-16">
        <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-4">Jadwal Penting</h2>
        <p class="text-gray-600 dark:text-gray-400 max-w-2xl mx-auto">
            Simak jadwal penting dalam proses penerimaan peserta didik baru tahun ajaran 2023/2024
        </p>
    </div>
    
    <div class="relative">
        <!-- Vertical timeline -->
        <div class="absolute left-8 top-0 h-full w-0.5 bg-primary z-0"></div>
        
        <div class="space-y-12 pl-16">
            <div class="relative">
                <div class="absolute -left-16 top-0 w-8 h-8 rounded-full bg-primary flex items-center justify-center text-white">
                    <i class="fas fa-calendar-alt"></i>
                </div>
                <div class="bg-white dark:bg-dark-800 rounded-2xl p-6 shadow-lg card-hover">
                    <div class="flex flex-wrap justify-between items-start mb-3">
                        <h3 class="text-xl font-bold text-gray-900 dark:text-white">Pembukaan Pendaftaran</h3>
                        <span class="bg-blue-100 dark:bg-blue-900 text-primary px-3 py-1 rounded-full font-medium">1 Juli 2023</span>
                    </div>
                    <p class="text-gray-600 dark:text-gray-400">
                        Pendaftaran peserta didik baru dibuka untuk umum. 
                        Segera daftarkan diri Anda untuk mendapatkan kesempatan belajar di sekolah kami.
                    </p>
                </div>
            </div>
            
            <div class="relative">
                <div class="absolute -left-16 top-0 w-8 h-8 rounded-full bg-primary flex items-center justify-center text-white">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="bg-white dark:bg-dark-800 rounded-2xl p-6 shadow-lg card-hover">
                    <div class="flex flex-wrap justify-between items-start mb-3">
                        <h3 class="text-xl font-bold text-gray-900 dark:text-white">Batas Akhir Pendaftaran</h3>
                        <span class="bg-yellow-100 dark:bg-yellow-900 text-yellow-600 px-3 py-1 rounded-full font-medium">15 Juli 2023</span>
                    </div>
                    <p class="text-gray-600 dark:text-gray-400">
                        Batas akhir pengumpulan formulir pendaftaran dan dokumen. 
                        Pastikan semua berkas telah diunggah sebelum tenggat waktu.
                    </p>
                </div>
            </div>
            
            <div class="relative">
                <div class="absolute -left-16 top-0 w-8 h-8 rounded-full bg-primary flex items-center justify-center text-white">
                    <i class="fas fa-file-check"></i>
                </div>
                <div class="bg-white dark:bg-dark-800 rounded-2xl p-6 shadow-lg card-hover">
                    <div class="flex flex-wrap justify-between items-start mb-3">
                        <h3 class="text-xl font-bold text-gray-900 dark:text-white">Verifikasi Berkas</h3>
                        <span class="bg-green-100 dark:bg-green-900 text-secondary px-3 py-1 rounded-full font-medium">16-20 Juli 2023</span>
                    </div>
                    <p class="text-gray-600 dark:text-gray-400">
                        Tim admin akan melakukan verifikasi terhadap data dan dokumen yang telah diunggah. 
                        Proses ini memerlukan waktu 3-5 hari kerja.
                    </p>
                </div>
            </div>
            
            <div class="relative">
                <div class="absolute -left-16 top-0 w-8 h-8 rounded-full bg-primary flex items-center justify-center text-white">
                    <i class="fas fa-bullhorn"></i>
                </div>
                <div class="bg-white dark:bg-dark-800 rounded-2xl p-6 shadow-lg card-hover">
                    <div class="flex flex-wrap justify-between items-start mb-3">
                        <h3 class="text-xl font-bold text-gray-900 dark:text-white">Pengumuman Hasil</h3>
                        <span class="bg-purple-100 dark:bg-purple-900 text-purple-600 px-3 py-1 rounded-full font-medium">25 Juli 2023</span>
                    </div>
                    <p class="text-gray-600 dark:text-gray-400">
                        Pengumuman hasil seleksi akan diumumkan melalui website ini dan media sosial resmi sekolah. 
                        Siswa yang diterima wajib melakukan daftar ulang.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>