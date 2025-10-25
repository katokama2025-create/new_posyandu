<?php
$pageTitle = 'Data Kader - E-Posyandu';
require_once __DIR__ . '/config/database.php';
$pdo = getDBConnection();

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $id = $_POST['id'] ?? null;
    $nama_kader = $_POST['nama_kader'] ?? '';
    $nik = $_POST['nik'] ?? '';
    $alamat = $_POST['alamat'] ?? '';
    $no_telp = $_POST['no_telp'] ?? '';
    $tanggal_bergabung = $_POST['tanggal_bergabung'] ?? '';

    try {
        if ($action === 'tambah') {
            $stmt = $pdo->prepare("INSERT INTO kader (nama_kader, nik, alamat, no_telp, tanggal_bergabung) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$nama_kader, $nik, $alamat, $no_telp, $tanggal_bergabung]);
            $message = '✅ Data kader berhasil ditambahkan';
        } elseif ($action === 'edit') {
            $stmt = $pdo->prepare("UPDATE kader SET nama_kader=?, nik=?, alamat=?, no_telp=?, tanggal_bergabung=? WHERE id=?");
            $stmt->execute([$nama_kader, $nik, $alamat, $no_telp, $tanggal_bergabung, $id]);
            $message = '✅ Data kader berhasil diperbarui';
        } elseif ($action === 'hapus') {
            $stmt = $pdo->prepare("DELETE FROM kader WHERE id=?");
            $stmt->execute([$id]);
            $message = '🗑️ Data kader berhasil dihapus';
        }
    } catch (PDOException $e) {
        $error = '❌ Gagal memproses data: ' . $e->getMessage();
    }
}

$search = $_GET['search'] ?? '';
if ($search) {
    $stmt = $pdo->prepare("SELECT * FROM kader WHERE nama_kader LIKE ? OR nik LIKE ? ORDER BY id DESC");
    $stmt->execute(["%$search%", "%$search%"]);
} else {
    $stmt = $pdo->query("SELECT * FROM kader ORDER BY id DESC");
}
$data_kader = $stmt->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>

<div class="p-8 max-w-7xl mx-auto">
    <?php if ($message): ?><div class="mb-4 p-3 bg-green-100 border border-green-400 text-green-700 rounded"><?= htmlspecialchars($message); ?></div><?php endif; ?>
    <?php if ($error): ?><div class="mb-4 p-3 bg-red-100 border border-red-400 text-red-700 rounded"><?= htmlspecialchars($error); ?></div><?php endif; ?>

    <div class="bg-white dark:bg-slate-900 rounded shadow p-6">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6">
            <input id="searchInput" type="text" placeholder="Cari kader..." value="<?= htmlspecialchars($search); ?>" class="px-3 py-2 border rounded w-full sm:w-64 mb-3 sm:mb-0 dark:bg-slate-700">
            <button onclick="showModal('modalTambah')" class="bg-primary hover:bg-primary/90 text-white font-semibold py-2 px-4 rounded flex items-center gap-2">
                <span class="material-symbols-outlined">add</span> Tambah Data
            </button>
        </div>

        <div class="overflow-x-auto">
            <table id="kaderTable" class="w-full text-left">
                <thead class="bg-slate-100 dark:bg-slate-800">
                    <tr>
                        <th class="p-3">No</th>
                        <th class="p-3">Nama Kader</th>
                        <th class="p-3">NIK</th>
                        <th class="p-3">Alamat</th>
                        <th class="p-3">No Telp</th>
                        <th class="p-3">Tanggal Bergabung</th>
                        <th class="p-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    <?php $no=1; foreach ($data_kader as $kader): ?>
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                        <td class="p-3"><?= $no++; ?></td>
                        <td class="p-3"><?= htmlspecialchars($kader['nama_kader']); ?></td>
                        <td class="p-3"><?= htmlspecialchars($kader['nik']); ?></td>
                        <td class="p-3"><?= htmlspecialchars($kader['alamat']); ?></td>
                        <td class="p-3"><?= htmlspecialchars($kader['no_telp']); ?></td>
                        <td class="p-3"><?= $kader['tanggal_bergabung'] ? date('d-m-Y', strtotime($kader['tanggal_bergabung'])) : '-'; ?></td>
                        <td class="p-3 text-center flex justify-center gap-2">
                            <button onclick='showEditModal(<?= json_encode($kader, JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP); ?>)' class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded text-sm flex items-center gap-1">
                                <span class="material-symbols-outlined text-[16px]">edit</span>Edit
                            </button>
                            <button onclick='confirmDelete(<?= $kader["id"]; ?>, <?= json_encode($kader["nama_kader"]); ?>)' class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-sm flex items-center gap-1">
                                <span class="material-symbols-outlined text-[16px]">delete</span>Hapus
                            </button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($data_kader)): ?>
                        <tr><td colspan="7" class="p-4 text-center text-gray-500">Tidak ada data</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah -->
<div id="modalTambah" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white dark:bg-slate-800 rounded-lg p-6 w-full max-w-lg max-h-[90vh] overflow-y-auto">
        <h3 class="text-xl font-bold mb-4">Tambah Data Kader</h3>
        <form method="POST">
            <input type="hidden" name="action" value="tambah">
            <div class="space-y-3">
                <div><label class="block text-sm mb-1">Nama Kader</label><input type="text" name="nama_kader" required class="w-full px-3 py-2 border rounded dark:bg-slate-700"></div>
                <div><label class="block text-sm mb-1">NIK</label><input type="text" name="nik" class="w-full px-3 py-2 border rounded dark:bg-slate-700"></div>
                <div><label class="block text-sm mb-1">Alamat</label><textarea name="alamat" class="w-full px-3 py-2 border rounded dark:bg-slate-700"></textarea></div>
                <div><label class="block text-sm mb-1">No Telp</label><input type="text" name="no_telp" class="w-full px-3 py-2 border rounded dark:bg-slate-700"></div>
                <div><label class="block text-sm mb-1">Tanggal Bergabung</label><input type="date" name="tanggal_bergabung" class="w-full px-3 py-2 border rounded dark:bg-slate-700"></div>
            </div>
            <div class="flex justify-end space-x-2 mt-4">
                <button type="button" onclick="hideModal('modalTambah')" class="px-4 py-2 bg-gray-300 rounded">Batal</button>
                <button type="submit" class="px-4 py-2 bg-primary text-white rounded">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit -->
<div id="modalEdit" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50"></div>

<!-- Form Hapus -->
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
        <div class="bg-white dark:bg-slate-800 rounded-lg p-6 w-full max-w-lg max-h-[90vh] overflow-y-auto">
            <h3 class="text-xl font-bold mb-4">Edit Data Kader</h3>
            <form method="POST">
                <input type="hidden" name="action" value="edit">
                <input type="hidden" name="id" value="${data.id}">
                <div class="space-y-3">
                    <div><label class="block text-sm mb-1">Nama Kader</label><input type="text" name="nama_kader" value="${data.nama_kader || ''}" required class="w-full px-3 py-2 border rounded dark:bg-slate-700"></div>
                    <div><label class="block text-sm mb-1">NIK</label><input type="text" name="nik" value="${data.nik || ''}" class="w-full px-3 py-2 border rounded dark:bg-slate-700"></div>
                    <div><label class="block text-sm mb-1">Alamat</label><textarea name="alamat" class="w-full px-3 py-2 border rounded dark:bg-slate-700">${data.alamat || ''}</textarea></div>
                    <div><label class="block text-sm mb-1">No Telp</label><input type="text" name="no_telp" value="${data.no_telp || ''}" class="w-full px-3 py-2 border rounded dark:bg-slate-700"></div>
                    <div><label class="block text-sm mb-1">Tanggal Bergabung</label><input type="date" name="tanggal_bergabung" value="${data.tanggal_bergabung || ''}" class="w-full px-3 py-2 border rounded dark:bg-slate-700"></div>
                </div>
                <div class="flex justify-end space-x-2 mt-4">
                    <button type="button" onclick="hideModal('modalEdit')" class="px-4 py-2 bg-gray-300 rounded">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-primary text-white rounded">Update</button>
                </div>
            </form>
        </div>`;
    showModal('modalEdit');
}

function confirmDelete(id, nama){
    if(confirm(`Hapus data kader '${nama}'?`)){
        document.getElementById('hapusId').value = id;
        document.getElementById('formHapus').submit();
    }
}

// Pencarian instan
document.getElementById('searchInput').addEventListener('keyup', function(){
    const filter = this.value.toLowerCase();
    let no = 1;
    document.querySelectorAll('#kaderTable tbody tr').forEach(row=>{
        if(row.textContent.toLowerCase().includes(filter)){
            row.style.display='';
            row.querySelector('td:first-child').textContent = no++;
        } else row.style.display='none';
    });
});

// Hilangkan notifikasi otomatis
setTimeout(()=>{ document.querySelectorAll('.mb-4').forEach(n=>n.style.display='none'); }, 3000);
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
