<?php
session_start();
require_once 'classes/User.php';
require_once 'classes/CSRFToken.php';
require_once 'config/db.php';

// Redirect if already logged in
if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$title = 'Daftar - PPDB SMA/SMK';
include 'includes/header.php';

$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || !CSRFToken::validateToken($_POST['csrf_token'])) {
        $message = 'Token tidak valid. Silakan coba lagi.';
        $messageType = 'error';
    } else {
        $username = trim($_POST['username']);
        $password = $_POST['password'];
        $confirm_password = $_POST['confirm_password'];
        
        // Validation
        if (empty($username) || empty($password) || empty($confirm_password)) {
            $message = 'Semua field wajib diisi.';
            $messageType = 'error';
        } elseif (strlen($username) < 4) {
            $message = 'Username minimal 4 karakter.';
            $messageType = 'error';
        } elseif (strlen($password) < 6) {
            $message = 'Password minimal 6 karakter.';
            $messageType = 'error';
        } elseif ($password !== $confirm_password) {
            $message = 'Password dan konfirmasi password tidak cocok.';
            $messageType = 'error';
        } else {
            $userObj = new User($pdo);
            $result = $userObj->register($username, $password);
            
            if ($result['success']) {
                $message = 'Registrasi berhasil! Silakan login.';
                $messageType = 'success';
            } else {
                $message = $result['message'];
                $messageType = 'error';
            }
        }
    }
}

$csrf_token = CSRFToken::generateToken();
?>

<div class="py-12">
    <div class="text-center mb-12">
        <h1 class="text-3xl font-bold text-gray-900 dark:text-white mb-4">Buat Akun Baru</h1>
        <p class="text-gray-600 dark:text-gray-400 max-w-2xl mx-auto">
            Daftarkan diri Anda untuk mengakses sistem PPDB dan melengkapi proses pendaftaran
        </p>
    </div>
    
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
        <div class="bg-white dark:bg-dark-800 rounded-3xl shadow-xl p-8 neumorphic">
            <?php if ($message): ?>
                <div class="mb-6 p-4 rounded-2xl <?php echo $messageType === 'error' ? 'bg-red-100 text-red-700 dark:bg-red-900 dark:text-red-200' : 'bg-green-100 text-green-700 dark:bg-green-900 dark:text-green-200'; ?>">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>
            
            <form method="POST">
                <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                
                <div class="mb-6">
                    <label for="username" class="block text-gray-700 dark:text-gray-300 font-medium mb-2">Username</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-user text-gray-400"></i>
                        </div>
                        <input type="text" id="username" name="username" class="w-full pl-10 pr-3 py-3 border border-gray-300 dark:border-dark-700 rounded-2xl focus:outline-none focus:ring-2 focus:ring-primary dark:bg-dark-700 dark:text-white" placeholder="Masukkan username" required>
                    </div>
                </div>
                
                <div class="mb-6">
                    <label for="password" class="block text-gray-700 dark:text-gray-300 font-medium mb-2">Password</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-lock text-gray-400"></i>
                        </div>
                        <input type="password" id="password" name="password" class="w-full pl-10 pr-3 py-3 border border-gray-300 dark:border-dark-700 rounded-2xl focus:outline-none focus:ring-2 focus:ring-primary dark:bg-dark-700 dark:text-white" placeholder="Masukkan password" required>
                    </div>
                </div>
                
                <div class="mb-8">
                    <label for="confirm_password" class="block text-gray-700 dark:text-gray-300 font-medium mb-2">Konfirmasi Password</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-lock text-gray-400"></i>
                        </div>
                        <input type="password" id="confirm_password" name="confirm_password" class="w-full pl-10 pr-3 py-3 border border-gray-300 dark:border-dark-700 rounded-2xl focus:outline-none focus:ring-2 focus:ring-primary dark:bg-dark-700 dark:text-white" placeholder="Konfirmasi password" required>
                    </div>
                </div>
                
                <button type="submit" class="btn-primary w-full bg-primary text-white font-bold py-3 px-4 rounded-2xl hover:bg-blue-700 shadow-lg">
                    Daftar <i class="fas fa-user-plus ml-2"></i>
                </button>
            </form>
            
            <div class="mt-6 text-center">
                <p class="text-gray-600 dark:text-gray-400">Sudah punya akun? <a href="login.php" class="text-primary hover:text-blue-700 font-bold">Login di sini</a></p>
            </div>
        </div>
        
        <div class="flex justify-center">
            <div class="relative">
                <!-- Illustration -->
                <div class="bg-gradient-to-br from-primary to-secondary p-1 rounded-3xl shadow-xl">
                    <div class="bg-white dark:bg-dark-800 rounded-3xl p-8">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-64 h-64 text-primary mx-auto">
                            <path fill-rule="evenodd" d="M8.5 3.75a.75.75 0 01.75.75c0 1.12.492 2.126 1.27 2.812a.75.75 0 01-1.04 1.084A2.25 2.25 0 009.25 7.5c-.69 0-1.353.192-1.917.537a.75.75 0 11-.766-1.292A3.733 3.733 0 018.5 5.25v-.5a.75.75 0 01.75-.75h1.5a.75.75 0 01.75.75v.5c.69 0 1.353.192 1.917.537a.75.75 0 11-.766 1.292A2.25 2.25 0 0014.5 7.5c0 .502-.135.974-.374 1.375a.75.75 0 01-1.04 1.084A2.25 2.25 0 0012 9.75a2.25 2.25 0 00-1.136.301.75.75 0 11-.766-1.292A3.733 3.733 0 018.5 7.5v.75a.75.75 0 01-1.5 0V5.25a.75.75 0 01.75-.75h1.5z" clip-rule="evenodd" />
                            <path fill-rule="evenodd" d="M14.25 15a.75.75 0 00-.75.75v1.5h-1.5a.75.75 0 000 1.5h1.5v1.5a.75.75 0 001.5 0v-1.5h1.5a.75.75 0 000-1.5h-1.5v-1.5a.75.75 0 00-.75-.75zm-7.5 0a.75.75 0 00-.75.75v1.5h-1.5a.75.75 0 000 1.5h1.5v1.5a.75.75 0 001.5 0v-1.5h1.5a.75.75 0 000-1.5h-1.5v-1.5a.75.75 0 00-.75-.75z" clip-rule="evenodd" />
                            <path d="M5.25 6a.75.75 0 00-.75.75v.008c0 .414.336.75.75.75h.008a.75.75 0 00.75-.75V6.75a.75.75 0 00-.75-.75H5.25zm13.5 0a.75.75 0 00-.75.75v.008c0 .414.336.75.75.75h.008a.75.75 0 00.75-.75V6.75a.75.75 0 00-.75-.75h-.008zM5.25 18a.75.75 0 00-.75.75v.008c0 .414.336.75.75.75h.008a.75.75 0 00.75-.75V18.75a.75.75 0 00-.75-.75H5.25zm13.5 0a.75.75 0 00-.75.75v.008c0 .414.336.75.75.75h.008a.75.75 0 00.75-.75V18.75a.75.75 0 00-.75-.75h-.008z" />
                        </svg>
                    </div>
                </div>
                <!-- Decorative elements -->
                <div class="absolute -top-4 -right-4 w-24 h-24 bg-accent rounded-full opacity-20"></div>
                <div class="absolute -bottom-4 -left-4 w-16 h-16 bg-secondary rounded-full opacity-20"></div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>