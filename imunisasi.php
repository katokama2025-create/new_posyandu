<?php
$pageTitle = 'Data Imunisasi - E-Posyandu';
require_once __DIR__ . '/config/database.php';
$pdo = getDBConnection();

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $id = $_POST['id'] ?? null;
    $id_balita = $_POST['id_balita'] ?? '';
    $jenis_vaksin = $_POST['jenis_vaksin'] ?? '';
    $tanggal_imunisasi = $_POST['tanggal_imunisasi'] ?? '';
    $berat_badan = $_POST['berat_badan'] ?? '';
    $tinggi_badan = $_POST['tinggi_badan'] ?? '';
    $keterangan = $_POST['keterangan'] ?? '';

    try {
        if ($action === 'tambah') {
            $stmt = $pdo->prepare("INSERT INTO imunisasi (id_balita, jenis_vaksin, tanggal_imunisasi, berat_badan, tinggi_badan, keterangan) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$id_balita, $jenis_vaksin, $tanggal_imunisasi, $berat_badan, $tinggi_badan, $keterangan]);
            $message = '✅ Data imunisasi berhasil ditambahkan';
        } elseif ($action === 'edit') {
            $stmt = $pdo->prepare("UPDATE imunisasi SET id_balita=?, jenis_vaksin=?, tanggal_imunisasi=?, berat_badan=?, tinggi_badan=?, keterangan=? WHERE id=?");
            $stmt->execute([$id_balita, $jenis_vaksin, $tanggal_imunisasi, $berat_badan, $tinggi_badan, $keterangan, $id]);
            $message = '✅ Data imunisasi berhasil diperbarui';
        } elseif ($action === 'hapus') {
            $stmt = $pdo->prepare("DELETE FROM imunisasi WHERE id=?");
            $stmt->execute([$id]);
            $message = '🗑️ Data imunisasi berhasil dihapus';
        }
    } catch (PDOException $e) {
        $error = '❌ Gagal memproses data: ' . $e->getMessage();
    }
}

$stmt = $pdo->query("SELECT i.*, b.nama_balita FROM imunisasi i JOIN balita b ON i.id_balita = b.id ORDER BY i.tanggal_imunisasi DESC");
$data_imunisasi = $stmt->fetchAll();

$stmt = $pdo->query("SELECT id, nama_balita FROM balita ORDER BY nama_balita");
$data_balita_list = $stmt->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>

<div class="p-8 max-w-7xl mx-auto">
    <?php if ($message): ?><div class="mb-4 p-3 bg-green-100 border border-green-400 text-green-700 rounded"><?= htmlspecialchars($message); ?></div><?php endif; ?>
    <?php if ($error): ?><div class="mb-4 p-3 bg-red-100 border border-red-400 text-red-700 rounded"><?= htmlspecialchars($error); ?></div><?php endif; ?>

    <div class="bg-white dark:bg-slate-900 rounded shadow p-6">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 gap-3">
            <input id="searchInput" type="text" placeholder="Cari imunisasi..." class="px-3 py-2 border rounded w-full sm:w-64 dark:bg-slate-700">
            <button onclick="showModal('modalTambah')" class="bg-primary hover:bg-primary/90 text-white font-semibold py-2 px-4 rounded">Tambah Data Imunisasi</button>
        </div>

        <div class="overflow-x-auto">
            <table id="imunTable" class="w-full text-left">
                <thead class="bg-slate-100 dark:bg-slate-800">
                    <tr>
                        <th class="p-3">No</th>
                        <th class="p-3">Nama Balita</th>
                        <th class="p-3">Jenis Vaksin</th>
                        <th class="p-3">Tanggal</th>
                        <th class="p-3">BB (kg)</th>
                        <th class="p-3">TB (cm)</th>
                        <th class="p-3">Keterangan</th>
                        <th class="p-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    <?php $no=1; foreach ($data_imunisasi as $imun): ?>
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                        <td class="p-3"><?= $no++; ?></td>
                        <td class="p-3"><?= htmlspecialchars($imun['nama_balita']); ?></td>
                        <td class="p-3"><?= htmlspecialchars($imun['jenis_vaksin']); ?></td>
                        <td class="p-3"><?= $imun['tanggal_imunisasi'] ? date('d-m-Y', strtotime($imun['tanggal_imunisasi'])) : '-'; ?></td>
                        <td class="p-3"><?= $imun['berat_badan'] ?: '-'; ?></td>
                        <td class="p-3"><?= $imun['tinggi_badan'] ?: '-'; ?></td>
                        <td class="p-3"><?= htmlspecialchars($imun['keterangan'] ?: '-'); ?></td>
                        <td class="p-3 text-center flex justify-center gap-2">
                            <button onclick='showEditModal(<?= json_encode($imun, JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP); ?>)' class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded text-sm flex items-center gap-1">Edit</button>
                            <button onclick='confirmDelete(<?= $imun["id"]; ?>, <?= json_encode($imun["jenis_vaksin"]); ?>)' class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-sm flex items-center gap-1">Hapus</button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($data_imunisasi)): ?>
                        <tr><td colspan="8" class="p-4 text-center text-gray-500">Tidak ada data</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah -->
<div id="modalTambah" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white dark:bg-slate-800 rounded-lg p-6 w-full max-w-lg max-h-[90vh] overflow-y-auto">
        <h3 class="text-xl font-bold mb-4">Tambah Data Imunisasi</h3>
        <form method="POST">
            <input type="hidden" name="action" value="tambah">
            <div class="space-y-3">
                <div>
                    <label class="block text-sm mb-1">Nama Balita</label>
                    <select name="id_balita" required class="w-full px-3 py-2 border rounded dark:bg-slate-700">
                        <option value="">Pilih Balita</option>
                        <?php foreach ($data_balita_list as $balita): ?>
                        <option value="<?= $balita['id']; ?>"><?= htmlspecialchars($balita['nama_balita']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label class="block text-sm mb-1">Jenis Vaksin</label>
                    <select name="jenis_vaksin" required class="w-full px-3 py-2 border rounded dark:bg-slate-700">
                        <option value="">Pilih</option>
                        <?php $vaksin = ['BCG','Hepatitis B','Polio','DPT','Campak','MMR']; foreach($vaksin as $v): ?>
                        <option value="<?= $v; ?>"><?= $v; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div><label class="block text-sm mb-1">Tanggal Imunisasi</label><input type="date" name="tanggal_imunisasi" required class="w-full px-3 py-2 border rounded dark:bg-slate-700"></div>
                <div class="grid grid-cols-2 gap-3">
                    <div><label class="block text-sm mb-1">Berat Badan (kg)</label><input type="number" step="0.01" name="berat_badan" class="w-full px-3 py-2 border rounded dark:bg-slate-700"></div>
                    <div><label class="block text-sm mb-1">Tinggi Badan (cm)</label><input type="number" step="0.01" name="tinggi_badan" class="w-full px-3 py-2 border rounded dark:bg-slate-700"></div>
                </div>
                <div><label class="block text-sm mb-1">Keterangan</label><textarea name="keterangan" class="w-full px-3 py-2 border rounded dark:bg-slate-700"></textarea></div>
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
const dataBalitaList = <?= json_encode($data_balita_list, JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP); ?>;

function showModal(id){ document.getElementById(id).classList.remove('hidden'); }
function hideModal(id){ document.getElementById(id).classList.add('hidden'); }

function escapeHtml(text){ return text ? text.toString().replace(/[&<>"']/g, m=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m])) : ''; }

function showEditModal(data){
    const modal = document.getElementById('modalEdit');
    modal.innerHTML = '';
    const modalDiv = document.createElement('div');
    modalDiv.className='bg-white dark:bg-slate-800 rounded-lg p-6 w-full max-w-lg max-h-[90vh] overflow-y-auto';

    let balitaOptions = '<option value="">Pilih Balita</option>';
    dataBalitaList.forEach(b=>{
        balitaOptions += `<option value="${b.id}" ${data.id_balita==b.id?'selected':''}>${escapeHtml(b.nama_balita)}</option>`;
    });

    const vaksin = ['BCG','Hepatitis B','Polio','DPT','Campak','MMR'];
    let vaksinOptions='';
    vaksin.forEach(v=>{ vaksinOptions+=`<option value="${v}" ${data.jenis_vaksin==v?'selected':''}>${v}</option>`; });

    modalDiv.innerHTML = `
        <h3 class="text-xl font-bold mb-4">Edit Data Imunisasi</h3>
        <form method="POST">
            <input type="hidden" name="action" value="edit">
            <input type="hidden" name="id" value="${escapeHtml(data.id)}">
            <div class="space-y-3">
                <div>
                    <label class="block text-sm mb-1">Nama Balita</label>
                    <select name="id_balita" required class="w-full px-3 py-2 border rounded dark:bg-slate-700">${balitaOptions}</select>
                </div>
                <div>
                    <label class="block text-sm mb-1">Jenis Vaksin</label>
                    <select name="jenis_vaksin" required class="w-full px-3 py-2 border rounded dark:bg-slate-700">${vaksinOptions}</select>
                </div>
                <div>
                    <label class="block text-sm mb-1">Tanggal Imunisasi</label>
                    <input type="date" name="tanggal_imunisasi" class="w-full px-3 py-2 border rounded dark:bg-slate-700" id="editTgl">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-sm mb-1">Berat Badan (kg)</label>
                        <input type="number" step="0.01" name="berat_badan" class="w-full px-3 py-2 border rounded dark:bg-slate-700" id="editBB">
                    </div>
                    <div>
                        <label class="block text-sm mb-1">Tinggi Badan (cm)</label>
                        <input type="number" step="0.01" name="tinggi_badan" class="w-full px-3 py-2 border rounded dark:bg-slate-700" id="editTB">
                    </div>
                </div>
                <div>
                    <label class="block text-sm mb-1">Keterangan</label>
                    <textarea name="keterangan" class="w-full px-3 py-2 border rounded dark:bg-slate-700" id="editKet"></textarea>
                </div>
            </div>
            <div class="flex justify-end space-x-2 mt-4">
                <button type="button" onclick="hideModal('modalEdit')" class="px-4 py-2 bg-gray-300 rounded">Batal</button>
                <button type="submit" class="px-4 py-2 bg-primary text-white rounded">Update</button>
            </div>
        </form>
    `;

    document.getElementById('editTgl').value = data.tanggal_imunisasi || '';
    document.getElementById('editBB').value = data.berat_badan || '';
    document.getElementById('editTB').value = data.tinggi_badan || '';
    document.getElementById('editKet').value = data.keterangan || '';

    modal.appendChild(modalDiv);
    showModal('modalEdit');
}

function confirmDelete(id, nama){
    if(confirm(`Hapus data imunisasi ${nama}?`)){
        document.getElementById('hapusId').value=id;
        document.getElementById('formHapus').submit();
    }
}

// Filter pencarian
document.getElementById('searchInput').addEventListener('keyup', function(){
    const filter = this.value.toLowerCase();
    let no=1;
    document.querySelectorAll('#imunTable tbody tr').forEach(row=>{
        if(row.textContent.toLowerCase().includes(filter)){
            row.style.display='';
            row.querySelector('td:first-child').textContent=no++;
        }else row.style.display='none';
    });
});

// Hilangkan notifikasi otomatis
setTimeout(()=>{ document.querySelectorAll('.mb-4').forEach(n=>n.style.display='none'); },3000);
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
