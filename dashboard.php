<?php
$pageTitle = 'Dashboard - E-Posyandu';
require_once __DIR__ . '/config/database.php';
$pdo = getDBConnection();

$stmt = $pdo->query("SELECT COUNT(*) as total FROM kader");
$total_kader = $stmt->fetch()['total'];

$stmt = $pdo->query("SELECT COUNT(*) as total FROM bidan");
$total_bidan = $stmt->fetch()['total'];

$stmt = $pdo->query("SELECT COUNT(*) as total FROM ibu_hamil");
$total_ibu = $stmt->fetch()['total'];

$stmt = $pdo->query("SELECT COUNT(*) as total FROM balita");
$total_balita = $stmt->fetch()['total'];

require_once __DIR__ . '/includes/header.php';
?>
<header class="h-20 flex items-center justify-between px-8 border-b border-slate-200 dark:border-slate-800 sticky top-0 bg-background-light/80 dark:bg-background-dark/80 backdrop-blur-sm">
    <h1 class="text-2xl font-bold text-slate-900 dark:text-white">Dashboard</h1>
    <div class="flex items-center gap-4">
        <button class="p-2 rounded-full hover:bg-slate-200 dark:hover:bg-slate-700 transition-colors">
            <span class="material-symbols-outlined">notifications</span>
        </button>
        <button class="p-2 rounded-full hover:bg-slate-200 dark:hover:bg-slate-700 transition-colors">
            <span class="material-symbols-outlined">account_circle</span>
        </button>
    </div>
</header>
<div class="p-8">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <a class="group block p-6 bg-white dark:bg-slate-900 rounded shadow-sm hover:shadow-lg hover:-translate-y-1 transition-all duration-300 border border-slate-200 dark:border-slate-800" href="/kader.php">
            <div class="flex items-start justify-between">
                <div>
                    <h3 class="text-sm font-medium text-slate-500 dark:text-slate-400">Data Kader</h3>
                    <p class="text-2xl font-bold text-slate-900 dark:text-white mt-1"><?php echo $total_kader; ?> Orang</p>
                </div>
                <div class="p-3 bg-primary/10 rounded">
                    <span class="material-symbols-outlined text-primary">groups</span>
                </div>
            </div>
        </a>
        <a class="group block p-6 bg-white dark:bg-slate-900 rounded shadow-sm hover:shadow-lg hover:-translate-y-1 transition-all duration-300 border border-slate-200 dark:border-slate-800" href="/bidan.php">
            <div class="flex items-start justify-between">
                <div>
                    <h3 class="text-sm font-medium text-slate-500 dark:text-slate-400">Data Bidan</h3>
                    <p class="text-2xl font-bold text-slate-900 dark:text-white mt-1"><?php echo $total_bidan; ?> Orang</p>
                </div>
                <div class="p-3 bg-primary/10 rounded">
                    <span class="material-symbols-outlined text-primary">medical_services</span>
                </div>
            </div>
        </a>
        <a class="group block p-6 bg-white dark:bg-slate-900 rounded shadow-sm hover:shadow-lg hover:-translate-y-1 transition-all duration-300 border border-slate-200 dark:border-slate-800" href="/ibu.php">
            <div class="flex items-start justify-between">
                <div>
                    <h3 class="text-sm font-medium text-slate-500 dark:text-slate-400">Data Ibu Hamil</h3>
                    <p class="text-2xl font-bold text-slate-900 dark:text-white mt-1"><?php echo $total_ibu; ?> Orang</p>
                </div>
                <div class="p-3 bg-primary/10 rounded">
                    <span class="material-symbols-outlined text-primary">pregnant_woman</span>
                </div>
            </div>
        </a>
        <a class="group block p-6 bg-white dark:bg-slate-900 rounded shadow-sm hover:shadow-lg hover:-translate-y-1 transition-all duration-300 border border-slate-200 dark:border-slate-800" href="/balita.php">
            <div class="flex items-start justify-between">
                <div>
                    <h3 class="text-sm font-medium text-slate-500 dark:text-slate-400">Data Balita</h3>
                    <p class="text-2xl font-bold text-slate-900 dark:text-white mt-1"><?php echo $total_balita; ?> Anak</p>
                </div>
                <div class="p-3 bg-primary/10 rounded">
                    <span class="material-symbols-outlined text-primary">child_care</span>
                </div>
            </div>
        </a>
    </div>
    <div class="mt-8 bg-white dark:bg-slate-900 rounded shadow-sm border border-slate-200 dark:border-slate-800">
        <div class="p-6 border-b border-slate-200 dark:border-slate-800">
            <h2 class="text-lg font-semibold text-slate-900 dark:text-white">Ringkasan Sistem</h2>
        </div>
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="p-4 bg-slate-50 dark:bg-slate-800 rounded">
                    <p class="text-sm text-slate-600 dark:text-slate-400">Total Data Keseluruhan</p>
                    <p class="text-2xl font-bold text-slate-900 dark:text-white mt-1"><?php echo $total_kader + $total_bidan + $total_ibu + $total_balita; ?></p>
                </div>
                <div class="p-4 bg-slate-50 dark:bg-slate-800 rounded">
                    <p class="text-sm text-slate-600 dark:text-slate-400">Sistem E-Posyandu</p>
                    <p class="text-sm text-slate-900 dark:text-white mt-1">Versi 1.0 - E-Posyandu Wara Palopo</p>
                </div>
            </div>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
