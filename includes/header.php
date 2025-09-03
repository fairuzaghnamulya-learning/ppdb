<?php
// Mulai session di awal file sebelum output apapun
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Include file yang dibutuhkan dengan path yang benar
require_once __DIR__ . '/classes/User.php';
require_once __DIR__ . '/config/db.php';

$user = null;
if (isset($_SESSION['user_id'])) {
    $userObj = new User($pdo);
    $user = $userObj->getUserById($_SESSION['user_id']);
}
?>
<!DOCTYPE html>
<html lang="id" class="<?php echo isset($_SESSION['dark_mode']) && $_SESSION['dark_mode'] ? 'dark' : ''; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($title) ? $title : 'PPDB SMA/SMK'; ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        primary: '#2563eb',
                        secondary: '#16a34a',
                        accent: '#ea580c',
                        background: '#f8fafc',
                        dark: {
                            900: '#0f172a',
                            800: '#1e293b',
                            700: '#334155'
                        }
                    },
                    fontFamily: {
                        sans: ['Poppins', 'sans-serif']
                    },
                    borderRadius: {
                        '2xl': '1rem',
                        '3xl': '1.5rem'
                    }
                }
            }
        }
    </script>
    <style>
        .dark {
            color-scheme: dark;
        }
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8fafc;
        }
        .dark body {
            background-color: #0f172a;
        }
        .navbar-sticky {
            transition: all 0.3s ease;
        }
        .navbar-sticky.scrolled {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            background-color: rgba(255, 255, 255, 0.95) !important;
        }
        .dark .navbar-sticky.scrolled {
            background-color: rgba(15, 23, 42, 0.95) !important;
        }
        .card-hover {
            transition: all 0.3s ease;
        }
        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }
        .dark .card-hover:hover {
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
        }
        .btn-primary {
            transition: all 0.3s ease;
        }
        .btn-primary:hover {
            transform: scale(1.05);
            box-shadow: 0 4px 15px rgba(37, 99, 235, 0.3);
        }
        .btn-secondary {
            transition: all 0.3s ease;
        }
        .btn-secondary:hover {
            transform: scale(1.05);
            box-shadow: 0 4px 15px rgba(22, 163, 74, 0.3);
        }
        .neumorphic {
            box-shadow: 8px 8px 16px #e2e8f0, -8px -8px 16px #ffffff;
        }
        .dark .neumorphic {
            box-shadow: 8px 8px 16px #0a1222, -8px -8px 16px #141f30;
        }
    </style>
</head>
<body class="bg-background text-gray-800 dark:bg-dark-900 dark:text-gray-100">
    <!-- Header -->
    <header class="navbar-sticky sticky top-0 z-50 bg-background dark:bg-dark-900 py-4 px-4 md:px-8">
        <div class="container mx-auto">
            <div class="flex justify-between items-center">
                <div class="flex items-center space-x-3">
                    <div class="bg-primary p-2 rounded-xl">
                        <i class="fas fa-graduation-cap text-white text-xl"></i>
                    </div>
                    <span class="text-xl font-bold text-gray-900 dark:text-white">PPDB SMA/SMK</span>
                </div>
                
                <div class="hidden md:flex items-center space-x-1">
                    <a href="index.php" class="px-4 py-2 rounded-xl font-medium <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'bg-primary text-white' : 'text-gray-600 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-dark-800'; ?>">
                        <i class="fas fa-home mr-2"></i> Beranda
                    </a>
                    <?php if (!$user): ?>
                        <a href="register.php" class="px-4 py-2 rounded-xl font-medium <?php echo basename($_SERVER['PHP_SELF']) == 'register.php' ? 'bg-primary text-white' : 'text-gray-600 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-dark-800'; ?>">
                            <i class="fas fa-user-plus mr-2"></i> Daftar
                        </a>
                    <?php endif; ?>
                    <?php if ($user && $user['role'] === 'siswa'): ?>
                        <a href="pendaftaran.php" class="px-4 py-2 rounded-xl font-medium <?php echo basename($_SERVER['PHP_SELF']) == 'pendaftaran.php' ? 'bg-primary text-white' : 'text-gray-600 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-dark-800'; ?>">
                            <i class="fas fa-file-alt mr-2"></i> Pendaftaran
                        </a>
                    <?php endif; ?>
                    <a href="pengumuman.php" class="px-4 py-2 rounded-xl font-medium <?php echo basename($_SERVER['PHP_SELF']) == 'pengumuman.php' ? 'bg-primary text-white' : 'text-gray-600 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-dark-800'; ?>">
                        <i class="fas fa-bullhorn mr-2"></i> Pengumuman
                    </a>
                </div>
                
                <div class="flex items-center space-x-3">
                    <!-- Dark Mode Toggle -->
                    <button id="darkModeToggle" class="p-2 rounded-xl bg-gray-100 dark:bg-dark-800 text-gray-700 dark:text-gray-300">
                        <i class="fas fa-moon hidden dark:block"></i>
                        <i class="fas fa-sun block dark:hidden"></i>
                    </button>
                    
                    <?php if ($user): ?>
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open" class="flex items-center space-x-2 bg-gray-100 dark:bg-dark-800 px-4 py-2 rounded-xl">
                                <div class="bg-primary p-1 rounded-lg">
                                    <i class="fas fa-user text-white"></i>
                                </div>
                                <span class="font-medium"><?php echo htmlspecialchars($user['username']); ?></span>
                                <i class="fas fa-chevron-down text-xs"></i>
                            </button>
                            
                            <div x-show="open" @click.outside="open = false" class="absolute right-0 mt-2 w-48 bg-white dark:bg-dark-800 rounded-2xl shadow-lg py-2 z-50 border border-gray-200 dark:border-dark-700">
                                <?php if ($user['role'] === 'admin'): ?>
                                    <a href="admin/index.php" class="block px-4 py-2 hover:bg-gray-100 dark:hover:bg-dark-700">
                                        <i class="fas fa-tachometer-alt mr-2"></i> Dashboard Admin
                                    </a>
                                <?php else: ?>
                                    <a href="dashboard.php" class="block px-4 py-2 hover:bg-gray-100 dark:hover:bg-dark-700">
                                        <i class="fas fa-tachometer-alt mr-2"></i> Dashboard
                                    </a>
                                <?php endif; ?>
                                <a href="logout.php" class="block px-4 py-2 hover:bg-gray-100 dark:hover:bg-dark-700">
                                    <i class="fas fa-sign-out-alt mr-2"></i> Logout
                                </a>
                            </div>
                        </div>
                    <?php else: ?>
                        <a href="login.php" class="btn-primary bg-primary text-white px-5 py-2 rounded-2xl font-medium hover:bg-blue-700">
                            <i class="fas fa-sign-in-alt mr-2"></i> Login
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </header>
    
    <main class="container mx-auto px-4 py-8">