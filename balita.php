<?php
$pageTitle = 'Data Balita - E-Posyandu';
require_once __DIR__ . '/config/database.php';
$pdo = getDBConnection();

$message = '';
$error = '';

/* ============================================================
   ✅ PROSES CRUD
   ============================================================ */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'tambah') {
        $nama_balita = $_POST['nama_balita'] ?? '';
        $nik = $_POST['nik'] ?? '';
        $tanggal_lahir = $_POST['tanggal_lahir'] ?? '';
        $jenis_kelamin = $_POST['jenis_kelamin'] ?? '';
        $nama_ibu = $_POST['nama_ibu'] ?? '';
        $berat_lahir = $_POST['berat_lahir'] ?? null;
        $tinggi_lahir = $_POST['tinggi_lahir'] ?? null;
        $golongan_darah = $_POST['golongan_darah'] ?? '';

        try {
            $stmt = $pdo->prepare("INSERT INTO balita (nama_balita, nik, tanggal_lahir, jenis_kelamin, nama_ibu, berat_lahir, tinggi_lahir, golongan_darah) 
                                   VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$nama_balita, $nik, $tanggal_lahir, $jenis_kelamin, $nama_ibu, $berat_lahir, $tinggi_lahir, $golongan_darah]);
            $message = '✅ Data balita berhasil ditambahkan';
        } catch (PDOException $e) {
            $error = '❌ Gagal menambahkan data: ' . $e->getMessage();
        }

    } elseif ($action === 'edit') {
        $id = $_POST['id'] ?? '';
        $nama_balita = $_POST['nama_balita'] ?? '';
        $nik = $_POST['nik'] ?? '';
        $tanggal_lahir = $_POST['tanggal_lahir'] ?? '';
        $jenis_kelamin = $_POST['jenis_kelamin'] ?? '';
        $nama_ibu = $_POST['nama_ibu'] ?? '';
        $berat_lahir = $_POST['berat_lahir'] ?? null;
        $tinggi_lahir = $_POST['tinggi_lahir'] ?? null;
        $golongan_darah = $_POST['golongan_darah'] ?? '';

        try {
            $stmt = $pdo->prepare("UPDATE balita 
                                   SET nama_balita=?, nik=?, tanggal_lahir=?, jenis_kelamin=?, nama_ibu=?, berat_lahir=?, tinggi_lahir=?, golongan_darah=? 
                                   WHERE id=?");
            $stmt->execute([$nama_balita, $nik, $tanggal_lahir, $jenis_kelamin, $nama_ibu, $berat_lahir, $tinggi_lahir, $golongan_darah, $id]);
            $message = '✅ Data balita berhasil diperbarui';
        } catch (PDOException $e) {
            $error = '❌ Gagal mengupdate data: ' . $e->getMessage();
        }

    } elseif ($action === 'hapus') {
        $id = $_POST['id'] ?? '';
        try {
            $stmt = $pdo->prepare("DELETE FROM balita WHERE id=?");
            $stmt->execute([$id]);
            $message = '🗑️ Data balita berhasil dihapus';
        } catch (PDOException $e) {
            $error = '❌ Gagal menghapus data: ' . $e->getMessage();
        }
    }
}

/* ============================================================
   ✅ AMBIL DATA
   ============================================================ */
$stmt = $pdo->query("SELECT * FROM balita ORDER BY id ASC");
$data_balita = $stmt->fetchAll();

// ambil daftar ibu (nama_ibu dari tabel ibu_hamil)
$stmt = $pdo->query("SELECT nama_ibu FROM ibu_hamil ORDER BY nama_ibu ASC");
$data_ibu_list = $stmt->fetchAll(PDO::FETCH_COLUMN);

require_once __DIR__ . '/includes/header.php';
?>

<header class="h-20 flex-shrink-0 bg-white dark:bg-slate-900 border-b border-slate-200 dark:border-slate-700 flex items-center justify-between px-8">
    <div>
        <h2 class="text-2xl font-bold text-slate-900 dark:text-white">Manajemen Data Balita</h2>
        <p class="text-sm text-slate-500 dark:text-slate-400">Kelola data balita yang terdaftar di sistem</p>
    </div>
</header>

<div class="p-8">
    <?php if ($message): ?>
        <div class="mb-4 p-3 bg-green-100 border border-green-400 text-green-700 rounded"><?= htmlspecialchars($message); ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="mb-4 p-3 bg-red-100 border border-red-400 text-red-700 rounded"><?= htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <div class="bg-white dark:bg-slate-900 p-6 rounded-lg shadow-md">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 gap-4">
            <div class="flex flex-wrap gap-2 mt-2">
    <form method="POST" action="export_balita.php" target="_blank">
        <input type="hidden" name="format" value="excel">
        <button type="submit" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded flex items-center gap-1">
            <span class="material-symbols-outlined">file_download</span> Export Excel
        </button>
    </form>
    <form method="POST" action="export_balita.php" target="_blank">
        <input type="hidden" name="format" value="pdf">
        <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded flex items-center gap-1">
            <span class="material-symbols-outlined">picture_as_pdf</span> Export PDF
        </button>
    </form>
</div>

            <div class="relative w-full sm:w-auto">
                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-500">search</span>
                <input id="searchInput" class="w-full sm:w-64 pl-10 pr-4 py-2 border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-800 focus:ring-2 focus:ring-primary focus:border-primary transition" placeholder="Cari balita..." type="text"/>
            </div>
            <button onclick="showModal('modalTambah')" class="w-full sm:w-auto flex items-center justify-center gap-2 bg-primary text-white font-semibold py-2 px-4 rounded-lg shadow-sm hover:bg-primary/90 transition-colors">
                <span class="material-symbols-outlined">add</span> Tambah Data
            </button>
        </div>

        <div class="overflow-x-auto">
            <table id="balitaTable" class="w-full text-sm text-left">
                <thead class="bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 uppercase tracking-wider">
                    <tr>
                        <th class="px-6 py-3">No</th>
                        <th class="px-6 py-3">Nama Balita</th>
                        <th class="px-6 py-3">Tanggal Lahir</th>
                        <th class="px-6 py-3">Jenis Kelamin</th>
                        <th class="px-6 py-3">Golongan Darah</th>
                        <th class="px-6 py-3">Nama Ibu</th>
                        <th class="px-6 py-3">Berat (kg)</th>
                        <th class="px-6 py-3">Tinggi (cm)</th>
                        <th class="px-6 py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    foreach ($data_balita as $balita): ?>
                        <tr class="border-b border-slate-200 dark:border-slate-700">
                            <td class="px-6 py-4"><?= $no++; ?></td>
                            <td class="px-6 py-4"><?= htmlspecialchars($balita['nama_balita']); ?></td>
                            <td class="px-6 py-4"><?= $balita['tanggal_lahir'] ? date('d-m-Y', strtotime($balita['tanggal_lahir'])) : '-'; ?></td>
                            <td class="px-6 py-4"><?= htmlspecialchars($balita['jenis_kelamin']); ?></td>
                            <td class="px-6 py-4"><?= htmlspecialchars($balita['golongan_darah'] ?? '-'); ?></td>
                            <td class="px-6 py-4"><?= htmlspecialchars($balita['nama_ibu'] ?? '-'); ?></td>
                            <td class="px-6 py-4"><?= htmlspecialchars($balita['berat_lahir'] ?? '-'); ?></td>
                            <td class="px-6 py-4"><?= htmlspecialchars($balita['tinggi_lahir'] ?? '-'); ?></td>
                            <td class="px-6 py-4 text-center">
                                <div class="flex justify-center gap-2">
                                    <button onclick='showEditModal(<?= json_encode($balita); ?>)' class="flex items-center gap-1.5 bg-sky-500 text-white text-xs font-bold py-1.5 px-3 rounded-md hover:bg-sky-600 transition-colors">
                                        <span class="material-symbols-outlined" style="font-size: 16px;">edit</span>Edit
                                    </button>
                                    <button onclick='confirmDelete(<?= $balita["id"]; ?>, <?= json_encode($balita["nama_balita"]); ?>)' class="flex items-center gap-1.5 bg-red-500 text-white text-xs font-bold py-1.5 px-3 rounded-md hover:bg-red-600 transition-colors">
                                        <span class="material-symbols-outlined" style="font-size: 16px;">delete</span>Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($data_balita)): ?>
                        <tr><td colspan="9" class="px-6 py-4 text-center text-slate-500">Tidak ada data</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah -->
<div id="modalTambah" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white dark:bg-slate-800 rounded-lg p-6 w-full max-w-lg">
        <h3 class="text-xl font-bold mb-4">Tambah Data Balita</h3>
        <form method="POST">
            <input type="hidden" name="action" value="tambah">
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium mb-1">Nama Balita</label>
                    <input type="text" name="nama_balita" required class="w-full px-3 py-2 border rounded dark:bg-slate-700 dark:border-slate-600">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">NIK</label>
                    <input type="text" name="nik" class="w-full px-3 py-2 border rounded dark:bg-slate-700 dark:border-slate-600">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Tanggal Lahir</label>
                    <input type="date" name="tanggal_lahir" required class="w-full px-3 py-2 border rounded dark:bg-slate-700 dark:border-slate-600">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Jenis Kelamin</label>
                    <select name="jenis_kelamin" required class="w-full px-3 py-2 border rounded dark:bg-slate-700 dark:border-slate-600">
                        <option value="">Pilih</option>
                        <option value="Laki-laki">Laki-laki</option>
                        <option value="Perempuan">Perempuan</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Golongan Darah</label>
                    <select name="golongan_darah" class="w-full px-3 py-2 border rounded dark:bg-slate-700 dark:border-slate-600">
                        <option value="">Pilih</option>
                        <option value="A">A</option>
                        <option value="B">B</option>
                        <option value="AB">AB</option>
                        <option value="O">O</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Nama Ibu</label>
                    <input type="text" name="nama_ibu" list="ibuList" required class="w-full px-3 py-2 border rounded dark:bg-slate-700 dark:border-slate-600" placeholder="Ketik atau pilih nama ibu">
                    <datalist id="ibuList">
                        <?php foreach ($data_ibu_list as $ibu): ?>
                            <option value="<?= htmlspecialchars($ibu); ?>"></option>
                        <?php endforeach; ?>
                    </datalist>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium mb-1">Berat (kg)</label>
                        <input type="number" step="0.01" name="berat_lahir" class="w-full px-3 py-2 border rounded dark:bg-slate-700 dark:border-slate-600">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Tinggi (cm)</label>
                        <input type="number" step="0.01" name="tinggi_lahir" class="w-full px-3 py-2 border rounded dark:bg-slate-700 dark:border-slate-600">
                    </div>
                </div>
            </div>
            <div class="flex justify-end space-x-2 mt-6">
                <button type="button" onclick="hideModal('modalTambah')" class="px-4 py-2 bg-gray-300 hover:bg-gray-400 rounded">Batal</button>
                <button type="submit" class="px-4 py-2 bg-primary hover:bg-primary/90 text-white rounded">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit -->
<div id="modalEdit" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50"></div>

<form id="formHapus" method="POST" class="hidden">
    <input type="hidden" name="action" value="hapus">
    <input type="hidden" name="id" id="hapusId">
</form>

<script>
const ibuList = <?= json_encode($data_ibu_list); ?>;

function showModal(id){ document.getElementById(id).classList.remove('hidden'); }
function hideModal(id){ document.getElementById(id).classList.add('hidden'); }

function showEditModal(data){
    const modal = document.getElementById('modalEdit');
    let ibuOptions = '';
    ibuList.forEach(ibu=>{
        ibuOptions += `<option value="${ibu}" ${data.nama_ibu==ibu?'selected':''}>${ibu}</option>`;
    });

    modal.innerHTML = `
        <div class="bg-white dark:bg-slate-800 rounded-lg p-6 w-full max-w-lg">
            <h3 class="text-xl font-bold mb-4">Edit Data Balita</h3>
            <form method="POST">
                <input type="hidden" name="action" value="edit">
                <input type="hidden" name="id" value="${data.id}">
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium mb-1">Nama Balita</label>
                        <input type="text" name="nama_balita" value="${data.nama_balita||''}" required class="w-full px-3 py-2 border rounded dark:bg-slate-700 dark:border-slate-600">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">NIK</label>
                        <input type="text" name="nik" value="${data.nik||''}" class="w-full px-3 py-2 border rounded dark:bg-slate-700 dark:border-slate-600">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Tanggal Lahir</label>
                        <input type="date" name="tanggal_lahir" value="${data.tanggal_lahir||''}" required class="w-full px-3 py-2 border rounded dark:bg-slate-700 dark:border-slate-600">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Jenis Kelamin</label>
                        <select name="jenis_kelamin" required class="w-full px-3 py-2 border rounded dark:bg-slate-700 dark:border-slate-600">
                            <option value="">Pilih</option>
                            <option value="Laki-laki" ${data.jenis_kelamin==='Laki-laki'?'selected':''}>Laki-laki</option>
                            <option value="Perempuan" ${data.jenis_kelamin==='Perempuan'?'selected':''}>Perempuan</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Golongan Darah</label>
                        <select name="golongan_darah" class="w-full px-3 py-2 border rounded dark:bg-slate-700 dark:border-slate-600">
                            <option value="">Pilih</option>
                            <option value="A" ${data.golongan_darah==='A'?'selected':''}>A</option>
                            <option value="B" ${data.golongan_darah==='B'?'selected':''}>B</option>
                            <option value="AB" ${data.golongan_darah==='AB'?'selected':''}>AB</option>
                            <option value="O" ${data.golongan_darah==='O'?'selected':''}>O</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Nama Ibu</label>
                        <input type="text" name="nama_ibu" value="${data.nama_ibu||''}" list="ibuListEdit" class="w-full px-3 py-2 border rounded dark:bg-slate-700 dark:border-slate-600" placeholder="Ketik atau pilih nama ibu">
                        <datalist id="ibuListEdit">
                            ${ibuList.map(ibu => `<option value="${ibu}"></option>`).join('')}
                        </datalist>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium mb-1">Berat (kg)</label>
                            <input type="number" step="0.01" name="berat_lahir" value="${data.berat_lahir||''}" class="w-full px-3 py-2 border rounded dark:bg-slate-700 dark:border-slate-600">
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">Tinggi (cm)</label>
                            <input type="number" step="0.01" name="tinggi_lahir" value="${data.tinggi_lahir||''}" class="w-full px-3 py-2 border rounded dark:bg-slate-700 dark:border-slate-600">
                        </div>
                    </div>
                </div>
                <div class="flex justify-end space-x-2 mt-6">
                    <button type="button" onclick="hideModal('modalEdit')" class="px-4 py-2 bg-gray-300 hover:bg-gray-400 rounded">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-primary hover:bg-primary/90 text-white rounded">Simpan</button>
                </div>
            </form>
        </div>`;
    modal.classList.remove('hidden');
}

function confirmDelete(id, nama){
    if(confirm(`Yakin ingin menghapus data balita '${nama}'?`)){
        document.getElementById('hapusId').value=id;
        document.getElementById('formHapus').submit();
    }
}

document.getElementById('searchInput').addEventListener('keyup',function(){
    const filter = this.value.toLowerCase();
    document.querySelectorAll('#balitaTable tbody tr').forEach(row=>{
        row.style.display = row.textContent.toLowerCase().includes(filter)?'':'none';
    });
});

// ✨ Notifikasi otomatis hilang setelah 3 detik
setTimeout(() => {
    document.querySelectorAll('.mb-4').forEach(n => n.style.display = 'none');
}, 3000);
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
