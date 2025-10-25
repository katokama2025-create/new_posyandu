<?php
require_once __DIR__ . '/../config/session.php';
requireLogin();
$user = getUserInfo();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title><?php echo $pageTitle ?? 'E-Posyandu'; ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet"/>
    <script src="https://cdn.tailwindcss.com?plugins=forms,typography"></script>
    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        primary: "#14b8a6",
                        "background-light": "#f8fafc",
                        "background-dark": "#0f172a",
                    },
                    fontFamily: {
                        display: ["Poppins", "sans-serif"],
                    },
                    borderRadius: {
                        DEFAULT: "0.5rem",
                    },
                },
            },
        };
    </script>
    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24
        }
    </style>
</head>
<body class="font-display bg-background-light dark:bg-background-dark text-slate-800 dark:text-slate-200">
<div class="flex h-screen">
    <aside class="w-64 flex-shrink-0 bg-white dark:bg-slate-900 border-r border-slate-200 dark:border-slate-800 flex flex-col">
        <div class="h-20 flex items-center px-6">
            <a class="flex items-center gap-3" href="/dashboard.php">
                <svg class="h-8 w-8 text-primary" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path d="M12 2a5 5 0 1 0 0 10 5 5 0 0 0 0-10zm0 12c-3.87 0-7 1.57-7 3.5V19h14v-1.5c0-1.93-3.13-3.5-7-3.5zm8 0c-1.3 0-2.5.4-3.47 1.05A6.96 6.96 0 0 1 22 17.5V19h-2v-1.5c0-.95-.87-1.73-2.06-2.22A4.5 4.5 0 0 0 16.5 14a4.5 4.5 0 0 0-4.5-4.5 4.5 4.5 0 0 0-1.44.28A5 5 0 0 1 12 4a5 5 0 0 1 4.58 3.1A4.48 4.48 0 0 0 20 11.5c0 1.3 0 4.5-8 4.5zM4 14a4.5 4.5 0 0 0-1.44.28A2.5 2.5 0 0 0 .5 16.5V19h2v-1.5a7 7 0 0 1 5.47-6.95A4.47 4.47 0 0 0 4 14z"></path>
                </svg>
                <span class="text-xl font-bold text-slate-900 dark:text-white">E-Posyandu</span>
            </a>
        </div>
        <nav class="flex-1 px-4 py-4 space-y-4">
            <div>
                <h3 class="px-2 text-xs font-semibold uppercase text-slate-500 dark:text-slate-400 tracking-wider">Menu Utama</h3>
                <ul class="mt-2 space-y-1">
                    <li>
                        <a class="flex items-center gap-3 px-2 py-2 rounded <?php echo (basename($_SERVER['PHP_SELF']) == 'dashboard.php') ? 'bg-primary/10 dark:bg-primary/20 text-primary font-semibold' : 'hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors'; ?>" href="/dashboard.php">
                            <span class="material-symbols-outlined text-lg">dashboard</span>
                            <span>Dashboard</span>
                        </a>
                    </li>
                    <li>
                        <a class="flex items-center gap-3 px-2 py-2 rounded <?php echo (basename($_SERVER['PHP_SELF']) == 'kader.php') ? 'bg-primary/10 dark:bg-primary/20 text-primary font-semibold' : 'hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors'; ?>" href="/kader.php">
                            <span class="material-symbols-outlined text-lg">groups</span>
                            <span>Data Kader</span>
                        </a>
                    </li>
                    <li>
                        <a class="flex items-center gap-3 px-2 py-2 rounded <?php echo (basename($_SERVER['PHP_SELF']) == 'bidan.php') ? 'bg-primary/10 dark:bg-primary/20 text-primary font-semibold' : 'hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors'; ?>" href="/bidan.php">
                            <span class="material-symbols-outlined text-lg">medical_services</span>
                            <span>Data Bidan</span>
                        </a>
                    </li>
                    <li>
                        <a class="flex items-center gap-3 px-2 py-2 rounded <?php echo (basename($_SERVER['PHP_SELF']) == 'ibu.php') ? 'bg-primary/10 dark:bg-primary/20 text-primary font-semibold' : 'hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors'; ?>" href="/ibu.php">
                            <span class="material-symbols-outlined text-lg">pregnant_woman</span>
                            <span>Data Ibu Hamil</span>
                        </a>
                    </li>
                    <li>
                        <a class="flex items-center gap-3 px-2 py-2 rounded <?php echo (basename($_SERVER['PHP_SELF']) == 'balita.php') ? 'bg-primary/10 dark:bg-primary/20 text-primary font-semibold' : 'hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors'; ?>" href="/balita.php">
                            <span class="material-symbols-outlined text-lg">child_care</span>
                            <span>Data Balita</span>
                        </a>
                    </li>
                    <li>
                        <a class="flex items-center gap-3 px-2 py-2 rounded <?php echo (basename($_SERVER['PHP_SELF']) == 'imunisasi.php') ? 'bg-primary/10 dark:bg-primary/20 text-primary font-semibold' : 'hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors'; ?>" href="/imunisasi.php">
                            <span class="material-symbols-outlined text-lg">vaccines</span>
                            <span>Data Imunisasi</span>
                        </a>
                    </li>
                </ul>
            </div>
        </nav>
        <div class="p-4 border-t border-slate-200 dark:border-slate-800">
            <div class="flex items-center gap-3 group">
                <div class="w-10 h-10 rounded-full bg-primary/20 flex items-center justify-center">
                    <span class="material-symbols-outlined text-primary">person</span>
                </div>
                <div class="flex-1">
                    <p class="font-semibold text-sm text-slate-900 dark:text-white"><?php echo htmlspecialchars($user['nama_lengkap']); ?></p>
                    <p class="text-xs text-slate-500 dark:text-slate-400"><?php echo htmlspecialchars($user['username']); ?></p>
                </div>
                <a href="/logout.php" class="material-symbols-outlined text-lg text-slate-500 dark:text-slate-400 hover:text-red-500">logout</a>
            </div>
        </div>
    </aside>
    <main class="flex-1 overflow-y-auto">
