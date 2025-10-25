<?php
$pageTitle = 'Data Ibu Hamil - E-Posyandu';
require_once __DIR__ . '/config/database.php';
$pdo = getDBConnection();

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    $id = $_POST['id'] ?? null;
    $nama = $_POST['nama_ibu'] ?? '';
    $nik = $_POST['nik'] ?? '';
    $alamat = $_POST['alamat'] ?? '';
    $no_telp = $_POST['no_telp'] ?? '';
    $tanggal_lahir = $_POST['tanggal_lahir'] ?? null;
    $golongan_darah = $_POST['golongan_darah'] ?? null;
    $usia_kehamilan = $_POST['usia_kehamilan'] ?? null;
    $hpht = $_POST['hpht'] ?? null;
    $hpl = $_POST['hpl'] ?? null;

    try {
        if ($action === 'tambah') {
            $stmt = $pdo->prepare("INSERT INTO ibu_hamil (nama_ibu, nik, alamat, no_telp, tanggal_lahir, golongan_darah, usia_kehamilan, hpht, hpl) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$nama, $nik, $alamat, $no_telp, $tanggal_lahir, $golongan_darah, $usia_kehamilan, $hpht, $hpl]);
            $message = '✅ Data ibu hamil berhasil ditambahkan';
        } elseif ($action === 'edit') {
            $stmt = $pdo->prepare("UPDATE ibu_hamil SET nama_ibu=?, nik=?, alamat=?, no_telp=?, tanggal_lahir=?, golongan_darah=?, usia_kehamilan=?, hpht=?, hpl=? WHERE id=?");
            $stmt->execute([$nama, $nik, $alamat, $no_telp, $tanggal_lahir, $golongan_darah, $usia_kehamilan, $hpht, $hpl, $id]);
            $message = '✅ Data ibu hamil berhasil diperbarui';
        } elseif ($action === 'hapus') {
            $stmt = $pdo->prepare("DELETE FROM ibu_hamil WHERE id=?");
            $stmt->execute([$id]);
            $message = '🗑️ Data ibu hamil berhasil dihapus';
        }
    } catch (PDOException $e) {
        $error = '❌ Gagal memproses data: ' . $e->getMessage();
    }
}

// Pencarian instan
$search = $_GET['search'] ?? '';
if ($search) {
    $stmt = $pdo->prepare("SELECT * FROM ibu_hamil WHERE nama_ibu LIKE ? OR nik LIKE ? ORDER BY id DESC");
    $stmt->execute(["%$search%", "%$search%"]);
} else {
    $stmt = $pdo->query("SELECT * FROM ibu_hamil ORDER BY id DESC");
}
$data_ibu = $stmt->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>

<div class="p-8 max-w-7xl mx-auto">
    <?php if ($message): ?>
        <div class="mb-4 p-3 bg-green-100 border border-green-400 text-green-700 rounded"><?= htmlspecialchars($message); ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="mb-4 p-3 bg-red-100 border border-red-400 text-red-700 rounded"><?= htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between mb-6">
            <input id="searchInput" type="text" placeholder="Cari data ibu..." value="<?= htmlspecialchars($search); ?>" class="px-3 py-2 border rounded w-full sm:w-64 mb-3 sm:mb-0 dark:bg-gray-700 dark:border-gray-600" />
            <button onclick="showModal('modalTambah')" class="bg-primary hover:bg-primary-dark text-white font-semibold py-2 px-4 rounded flex items-center gap-2">
                <span class="material-symbols-outlined">add</span> Tambah Data
            </button>
        </div>

        <div class="overflow-x-auto">
            <table id="ibuTable" class="w-full text-left">
                <thead class="bg-gray-700 dark:bg-gray-900 text-white">
                    <tr>
                        <th class="p-4 font-semibold">No</th>
                        <th class="p-4 font-semibold">Nama Ibu</th>
                        <th class="p-4 font-semibold">NIK</th>
                        <th class="p-4 font-semibold">Alamat</th>
                        <th class="p-4 font-semibold">No Telp</th>
                        <th class="p-4 font-semibold">Tanggal Lahir</th>
                        <th class="p-4 font-semibold">Gol. Darah</th>
                        <th class="p-4 font-semibold">Usia Kehamilan</th>
                        <th class="p-4 font-semibold">HPHT</th>
                        <th class="p-4 font-semibold">HPL</th>
                        <th class="p-4 font-semibold text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    <?php $no=1; foreach ($data_ibu as $ibu): ?>
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors duration-200">
                        <td class="p-4"><?= $no++; ?></td>
                        <td class="p-4"><?= htmlspecialchars($ibu['nama_ibu']); ?></td>
                        <td class="p-4"><?= htmlspecialchars($ibu['nik']); ?></td>
                        <td class="p-4"><?= htmlspecialchars($ibu['alamat']); ?></td>
                        <td class="p-4"><?= htmlspecialchars($ibu['no_telp']); ?></td>
                        <td class="p-4"><?= $ibu['tanggal_lahir'] ? date('d-m-Y', strtotime($ibu['tanggal_lahir'])) : '-'; ?></td>
                        <td class="p-4"><?= htmlspecialchars($ibu['golongan_darah'] ?? '-'); ?></td>
                        <td class="p-4"><?= $ibu['usia_kehamilan'] ? $ibu['usia_kehamilan'].' minggu' : '-'; ?></td>
                        <td class="p-4"><?= $ibu['hpht'] ? date('d-m-Y', strtotime($ibu['hpht'])) : '-'; ?></td>
                        <td class="p-4"><?= $ibu['hpl'] ? date('d-m-Y', strtotime($ibu['hpl'])) : '-'; ?></td>
                        <td class="p-4">
                            <div class="flex items-center justify-center gap-2">
                                <button onclick='showEditModal(<?= json_encode($ibu, JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP); ?>)' class="bg-cyan-500 hover:bg-cyan-600 text-white px-3 py-1 rounded text-sm flex items-center gap-1">
                                    <span class="material-symbols-outlined text-[16px]">edit</span>Edit
                                </button>
                                <button onclick='confirmDelete(<?= $ibu["id"]; ?>, <?= json_encode($ibu["nama_ibu"]); ?>)' class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-sm flex items-center gap-1">
                                    <span class="material-symbols-outlined text-[16px]">delete</span>Hapus
                                </button>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($data_ibu)): ?>
                    <tr><td colspan="11" class="p-4 text-center text-gray-500">Tidak ada data</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah -->
<div id="modalTambah" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white dark:bg-gray-800 rounded-lg p-6 w-full max-w-2xl max-h-[90vh] overflow-y-auto">
        <h3 class="text-xl font-bold mb-4 text-gray-900 dark:text-white">Tambah Data Ibu Hamil</h3>
        <form method="POST">
            <input type="hidden" name="action" value="tambah">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div><label class="block text-sm font-medium mb-1">Nama Ibu</label><input type="text" name="nama_ibu" required class="w-full px-3 py-2 border rounded dark:bg-gray-700 dark:border-gray-600"></div>
                <div><label class="block text-sm font-medium mb-1">NIK</label><input type="text" name="nik" required class="w-full px-3 py-2 border rounded dark:bg-gray-700 dark:border-gray-600"></div>
                <div class="md:col-span-2"><label class="block text-sm font-medium mb-1">Alamat</label><textarea name="alamat" required class="w-full px-3 py-2 border rounded dark:bg-gray-700 dark:border-gray-600"></textarea></div>
                <div><label class="block text-sm font-medium mb-1">No Telp</label><input type="text" name="no_telp" class="w-full px-3 py-2 border rounded dark:bg-gray-700 dark:border-gray-600"></div>
                <div><label class="block text-sm font-medium mb-1">Tanggal Lahir</label><input type="date" name="tanggal_lahir" class="w-full px-3 py-2 border rounded dark:bg-gray-700 dark:border-gray-600"></div>
                <div><label class="block text-sm font-medium mb-1">Golongan Darah</label>
                    <select name="golongan_darah" class="w-full px-3 py-2 border rounded dark:bg-gray-700 dark:border-gray-600">
                        <option value="">Pilih</option>
                        <option value="A">A</option>
                        <option value="B">B</option>
                        <option value="AB">AB</option>
                        <option value="O">O</option>
                    </select>
                </div>
                <div><label class="block text-sm font-medium mb-1">Usia Kehamilan (minggu)</label><input type="number" name="usia_kehamilan" class="w-full px-3 py-2 border rounded dark:bg-gray-700 dark:border-gray-600"></div>
                <div><label class="block text-sm font-medium mb-1">HPHT</label><input type="date" name="hpht" class="w-full px-3 py-2 border rounded dark:bg-gray-700 dark:border-gray-600"></div>
                <div><label class="block text-sm font-medium mb-1">HPL</label><input type="date" name="hpl" class="w-full px-3 py-2 border rounded dark:bg-gray-700 dark:border-gray-600"></div>
            </div>
            <div class="flex justify-end space-x-2 mt-6">
                <button type="button" onclick="hideModal('modalTambah')" class="px-4 py-2 bg-gray-300 hover:bg-gray-400 rounded">Batal</button>
                <button type="submit" class="px-4 py-2 bg-primary hover:bg-primary-dark text-white rounded">Simpan</button>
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
function showModal(id){ document.getElementById(id).classList.remove('hidden'); }
function hideModal(id){ document.getElementById(id).classList.add('hidden'); }

function showEditModal(data){
    const modal = document.getElementById('modalEdit');
    modal.innerHTML = `
        <div class="bg-white dark:bg-gray-800 rounded-lg p-6 w-full max-w-2xl max-h-[90vh] overflow-y-auto">
            <h3 class="text-xl font-bold mb-4 text-gray-900 dark:text-white">Edit Data Ibu Hamil</h3>
            <form method="POST">
                <input type="hidden" name="action" value="edit">
                <input type="hidden" name="id" value="${data.id}">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div><label class="block text-sm font-medium mb-1">Nama Ibu</label><input type="text" name="nama_ibu" value="${data.nama_ibu || ''}" required class="w-full px-3 py-2 border rounded dark:bg-gray-700 dark:border-gray-600"></div>
                    <div><label class="block text-sm font-medium mb-1">NIK</label><input type="text" name="nik" value="${data.nik || ''}" required class="w-full px-3 py-2 border rounded dark:bg-gray-700 dark:border-gray-600"></div>
                    <div class="md:col-span-2"><label class="block text-sm font-medium mb-1">Alamat</label><textarea name="alamat" required class="w-full px-3 py-2 border rounded dark:bg-gray-700 dark:border-gray-600">${data.alamat || ''}</textarea></div>
                    <div><label class="block text-sm font-medium mb-1">No Telp</label><input type="text" name="no_telp" value="${data.no_telp || ''}" class="w-full px-3 py-2 border rounded dark:bg-gray-700 dark:border-gray-600"></div>
                    <div><label class="block text-sm font-medium mb-1">Tanggal Lahir</label><input type="date" name="tanggal_lahir" value="${data.tanggal_lahir || ''}" class="w-full px-3 py-2 border rounded dark:bg-gray-700 dark:border-gray-600"></div>
                    <div><label class="block text-sm font-medium mb-1">Golongan Darah</label>
                        <select name="golongan_darah" class="w-full px-3 py-2 border rounded dark:bg-gray-700 dark:border-gray-600">
                            <option value="">Pilih</option>
                            <option value="A" ${data.golongan_darah==='A'?'selected':''}>A</option>
                            <option value="B" ${data.golongan_darah==='B'?'selected':''}>B</option>
                            <option value="AB" ${data.golongan_darah==='AB'?'selected':''}>AB</option>
                            <option value="O" ${data.golongan_darah==='O'?'selected':''}>O</option>
                        </select>
                    </div>
                    <div><label class="block text-sm font-medium mb-1">Usia Kehamilan (minggu)</label><input type="number" name="usia_kehamilan" value="${data.usia_kehamilan || ''}" class="w-full px-3 py-2 border rounded dark:bg-gray-700 dark:border-gray-600"></div>
                    <div><label class="block text-sm font-medium mb-1">HPHT</label><input type="date" name="hpht" value="${data.hpht || ''}" class="w-full px-3 py-2 border rounded dark:bg-gray-700 dark:border-gray-600"></div>
                    <div><label class="block text-sm font-medium mb-1">HPL</label><input type="date" name="hpl" value="${data.hpl || ''}" class="w-full px-3 py-2 border rounded dark:bg-gray-700 dark:border-gray-600"></div>
                </div>
                <div class="flex justify-end space-x-2 mt-6">
                    <button type="button" onclick="hideModal('modalEdit')" class="px-4 py-2 bg-gray-300 hover:bg-gray-400 rounded">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-primary hover:bg-primary-dark text-white rounded">Update</button>
                </div>
            </form>
        </div>`;
    showModal('modalEdit');
}

function confirmDelete(id, nama){
    if(confirm(`Apakah Anda yakin ingin menghapus data ${nama}?`)){
        document.getElementById('hapusId').value=id;
        document.getElementById('formHapus').submit();
    }
}

// Filter pencarian instan
document.getElementById('searchInput').addEventListener('keyup', function(){
    const filter = this.value.toLowerCase();
    document.querySelectorAll('#ibuTable tbody tr').forEach(row=>{
        row.style.display = row.textContent.toLowerCase().includes(filter)?'':'none';
    });
});

// Hilangkan notifikasi otomatis
setTimeout(()=>{ document.querySelectorAll('.mb-4').forEach(n=>n.style.display='none'); }, 3000);
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
