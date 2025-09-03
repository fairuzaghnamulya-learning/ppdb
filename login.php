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

$title = 'Login - PPDB SMA/SMK';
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
        
        // Validation
        if (empty($username) || empty($password)) {
            $message = 'Username dan password wajib diisi.';
            $messageType = 'error';
        } else {
            $userObj = new User($pdo);
            $result = $userObj->login($username, $password);
            
            if ($result['success']) {
                $_SESSION['user_id'] = $result['user']['id'];
                $_SESSION['username'] = $result['user']['username'];
                $_SESSION['role'] = $result['user']['role'];
                
                // Redirect based on role
                if ($result['user']['role'] === 'admin') {
                    header('Location: admin/index.php');
                } else {
                    header('Location: dashboard.php');
                }
                exit;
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
        <h1 class="text-3xl font-bold text-gray-900 dark:text-white mb-4">Masuk ke Akun Anda</h1>
        <p class="text-gray-600 dark:text-gray-400 max-w-2xl mx-auto">
            Masukkan kredensial Anda untuk mengakses sistem PPDB dan melanjutkan proses pendaftaran
        </p>
    </div>
    
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
        <div class="flex justify-center">
            <div class="relative">
                <!-- Illustration -->
                <div class="bg-gradient-to-br from-primary to-secondary p-1 rounded-3xl shadow-xl">
                    <div class="bg-white dark:bg-dark-800 rounded-3xl p-8">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-64 h-64 text-primary mx-auto">
                            <path fill-rule="evenodd" d="M18.685 19.097A9.723 9.723 0 0021.75 12c0-5.385-4.365-9.75-9.75-9.75S2.25 6.615 2.25 12a9.723 9.723 0 003.065 7.097A9.716 9.716 0 0012 21.75a9.716 9.716 0 006.685-2.653zm-12.54-1.285A7.486 7.486 0 0112 15a7.486 7.486 0 015.855 2.812A8.224 8.224 0 0112 20.25a8.224 8.224 0 01-5.855-2.438zM15.75 9a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0z" clip-rule="evenodd" />
                            <path d="M12 15.75a.75.75 0 100-1.5.75.75 0 000 1.5z" />
                            <path fill-rule="evenodd" d="M10.5 2.25a.75.75 0 01.75.75v.008a.75.75 0 01-1.5 0V3a.75.75 0 01.75-.75zm4.5 0a.75.75 0 01.75.75v.008a.75.75 0 01-1.5 0V3a.75.75 0 01.75-.75z" clip-rule="evenodd" />
                        </svg>
                    </div>
                </div>
                <!-- Decorative elements -->
                <div class="absolute -top-4 -right-4 w-24 h-24 bg-accent rounded-full opacity-20"></div>
                <div class="absolute -bottom-4 -left-4 w-16 h-16 bg-secondary rounded-full opacity-20"></div>
            </div>
        </div>
        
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
                
                <div class="mb-8">
                    <label for="password" class="block text-gray-700 dark:text-gray-300 font-medium mb-2">Password</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-lock text-gray-400"></i>
                        </div>
                        <input type="password" id="password" name="password" class="w-full pl-10 pr-3 py-3 border border-gray-300 dark:border-dark-700 rounded-2xl focus:outline-none focus:ring-2 focus:ring-primary dark:bg-dark-700 dark:text-white" placeholder="Masukkan password" required>
                    </div>
                </div>
                
                <button type="submit" class="btn-primary w-full bg-primary text-white font-bold py-3 px-4 rounded-2xl hover:bg-blue-700 shadow-lg">
                    Login <i class="fas fa-sign-in-alt ml-2"></i>
                </button>
            </form>
            
            <div class="mt-6 text-center">
                <p class="text-gray-600 dark:text-gray-400">Belum punya akun? <a href="register.php" class="text-primary hover:text-blue-700 font-bold">Daftar di sini</a></p>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>