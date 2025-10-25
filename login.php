<?php
session_start();

if (isset($_SESSION['user_id'])) {
    header('Location: /dashboard.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once __DIR__ . '/config/database.php';
    
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    if ($username && $password) {
        $pdo = getDBConnection();
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();
        
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
            $_SESSION['role'] = $user['role'];
            header('Location: /dashboard.php');
            exit;
        } else {
            $error = 'Username atau password salah';
        }
    } else {
        $error = 'Harap isi username dan password';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Login - E-Posyandu</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,typography"></script>
    <link href="https://fonts.googleapis.com" rel="preconnect"/>
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet"/>
    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        primary: "#28a745",
                        "background-light": "#f8fafc",
                        "background-dark": "#0f172a",
                    },
                    fontFamily: {
                        display: ["Inter", "sans-serif"],
                    },
                    borderRadius: {
                        DEFAULT: "0.5rem",
                    },
                },
            },
        };
    </script>
</head>
<body class="font-display bg-background-light dark:bg-background-dark text-slate-700 dark:text-slate-300">
<div class="flex h-screen w-full items-center justify-center bg-slate-100 dark:bg-slate-900 px-4">
    <div class="w-full max-w-md">
        <div class="bg-white dark:bg-slate-800 shadow-xl rounded-2xl p-8 sm:p-10">
            <div class="flex flex-col items-center mb-8">
                <div class="bg-cyan-500 p-3 rounded-full text-white mb-4">
                    <svg class="h-10 w-10" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path d="M16.5 6a4.5 4.5 0 1 1-9 0 4.5 4.5 0 0 1 9 0ZM19 6a2 2 0 1 1-4 0 2 2 0 0 1 4 0ZM5 6a2 2 0 1 1-4 0 2 2 0 0 1 4 0Zm11.5 8c0 .83-.67 1.5-1.5 1.5h-1a1.5 1.5 0 0 0-1.5 1.5v3a1.5 1.5 0 0 1-1.5 1.5h-1a1.5 1.5 0 0 1-1.5-1.5v-3A1.5 1.5 0 0 0 10 15.5h-1A1.5 1.5 0 0 0 7.5 14c-.83 0-1.5-.67-1.5-1.5a5.5 5.5 0 1 1 11 0Z"></path>
                    </svg>
                </div>
                <h1 class="text-3xl font-bold text-slate-800 dark:text-white">E-Posyandu</h1>
                <p class="text-slate-500 dark:text-slate-400 mt-1">Silakan masuk untuk melanjutkan</p>
            </div>
            
            <?php if ($error): ?>
            <div class="mb-4 p-3 bg-red-100 border border-red-400 text-red-700 rounded">
                <?php echo htmlspecialchars($error); ?>
            </div>
            <?php endif; ?>
            
            <form method="POST" class="space-y-6">
                <div>
                    <label class="block text-sm font-medium text-slate-600 dark:text-slate-300 mb-2" for="username">Username</label>
                    <input class="block w-full rounded-md border-slate-300 dark:border-slate-600 dark:bg-slate-700 dark:text-white focus:border-cyan-500 focus:ring-cyan-500" id="username" name="username" placeholder="Masukkan username Anda" type="text" required/>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-600 dark:text-slate-300 mb-2" for="password">Password</label>
                    <input class="block w-full rounded-md border-slate-300 dark:border-slate-600 dark:bg-slate-700 dark:text-white focus:border-cyan-500 focus:ring-cyan-500" id="password" name="password" placeholder="Masukkan password Anda" type="password" required/>
                </div>
                <div>
                    <button class="w-full bg-cyan-500 hover:bg-cyan-600 text-white font-bold py-3 px-4 rounded-md shadow-md transition-colors duration-300" type="submit">
                        Login
                    </button>
                </div>
            </form>
            <div class="mt-4 text-center text-sm text-slate-500">
                <p>Demo: username: <strong>admin</strong>, password: <strong>password</strong></p>
            </div>
        </div>
        <p class="text-center text-sm text-slate-500 mt-8">© 2024 E-Posyandu Wara Palopo. All rights reserved.</p>
    </div>
</div>
</body>
</html>
