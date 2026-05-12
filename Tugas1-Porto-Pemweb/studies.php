<?php
$pageTitle = "Studies";
require_once 'config.php';
requireLogin();

$db = getDB();
$msg = '';
$msgType = 'success';

// Handle file upload
function handleUpload($file) {
    if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) return '';
    $allowed = ['jpg','jpeg','png','gif','webp'];
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowed)) return '';
    // Max 2MB
    if ($file['size'] > 2 * 1024 * 1024) return '';
    $newName = 'school_' . time() . '_' . rand(1000,9999) . '.' . $ext;
    $uploadDir = __DIR__ . '/uploads/';
    if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
    move_uploaded_file($file['tmp_name'], $uploadDir . $newName);
    return $newName;
}

// Handle actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $action = $_POST['action'] ?? '';

    if ($action === 'add') {
        $nama = trim($_POST['nama'] ?? '');
        $idlevel = (int)($_POST['idlevel'] ?? 0);
        $ket = trim($_POST['keterangan'] ?? '');
        $tahun = (int)($_POST['tahun_lulus'] ?? 0);
        $foto = handleUpload($_FILES['foto_sekolah'] ?? []);

        if (!empty($nama) && $idlevel > 0) {
            $stmt = $db->prepare("INSERT INTO studies (nama, idlevel, keterangan, tahun_lulus, foto_sekolah) VALUES (?,?,?,?,?)");
            $stmt->bind_param("siiss", $nama, $idlevel, $ket, $tahun, $foto);
            $stmt->execute() ? ($msg = 'Data studi berhasil ditambahkan!') : ($msg = 'Gagal menambahkan data.');
            $stmt->close();
        } else {
            $msg = 'Nama dan Level wajib diisi.';
            $msgType = 'danger';
        }
    } elseif ($action === 'edit') {
        $id = (int)$_POST['id'];
        $nama = trim($_POST['nama'] ?? '');
        $idlevel = (int)($_POST['idlevel'] ?? 0);
        $ket = trim($_POST['keterangan'] ?? '');
        $tahun = (int)($_POST['tahun_lulus'] ?? 0);
        $existingFoto = $_POST['existing_foto'] ?? '';
        $foto = handleUpload($_FILES['foto_sekolah'] ?? []);
        if (empty($foto)) $foto = $existingFoto;

        if (!empty($nama) && $idlevel > 0 && $id > 0) {
            $stmt = $db->prepare("UPDATE studies SET nama=?, idlevel=?, keterangan=?, tahun_lulus=?, foto_sekolah=? WHERE id=?");
            $stmt->bind_param("siissi", $nama, $idlevel, $ket, $tahun, $foto, $id);
            $stmt->execute() ? ($msg = 'Data studi berhasil diperbarui!') : ($msg = 'Gagal memperbarui.');
            $stmt->close();
        }
    } elseif ($action === 'delete') {
        $id = (int)$_POST['id'];
        if ($id > 0) {
            $stmt = $db->prepare("DELETE FROM studies WHERE id=?");
            $stmt->bind_param("i", $id);
            $stmt->execute() ? ($msg = 'Data studi berhasil dihapus!') : ($msg = 'Gagal menghapus.');
            $msgType = 'warning';
            $stmt->close();
        }
    }
}

// Get edit data
$editData = null;
if (isset($_GET['edit'])) {
    $editId = (int)$_GET['edit'];
    $stmt = $db->prepare("SELECT * FROM studies WHERE id=?");
    $stmt->bind_param("i", $editId);
    $stmt->execute();
    $editData = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}

// Fetch all studies with level name
$studies = $db->query("SELECT s.*, l.nama AS level_nama FROM studies s LEFT JOIN level l ON s.idlevel = l.id ORDER BY s.id DESC");
// Fetch levels for dropdown
$levelsRes = $db->query("SELECT * FROM level ORDER BY id ASC");
$levelOptions = [];
while ($l = $levelsRes->fetch_assoc()) $levelOptions[] = $l;
?>
<?php include 'header.php'; ?>
<?php include 'menu.php'; ?>

<div class="container mt-4">
    <div class="row">
        <?php include 'sidebar.php'; ?>

        <div class="col-md-9">
            <div class="d-flex align-items-center justify-content-between mb-4 pb-2" style="border-bottom: 2px solid var(--border);">
                <div class="d-flex align-items-center">
                    <i class="bi bi-mortarboard-fill me-2" style="color: var(--primary); font-size: 1.5rem;"></i>
                    <h2 class="mb-0" style="color: var(--dark); font-family: 'Playfair Display', serif;">Data Studies</h2>
                </div>
                <span class="badge" style="background-color: var(--primary); color: var(--dark);">My Studies</span>
            </div>

            <?php if ($msg): ?>
            <div class="alert alert-<?= $msgType ?> alert-dismissible fade show" role="alert">
                <i class="bi bi-<?= $msgType === 'success' ? 'check-circle' : ($msgType === 'warning' ? 'exclamation-triangle' : 'x-circle') ?>-fill me-2"></i>
                <?= htmlspecialchars($msg) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php endif; ?>

            <!-- Form Add/Edit -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header py-3 d-flex align-items-center gap-2" class="card-header-dark">
                    <i class="bi bi-<?= $editData ? 'pencil-square' : 'plus-circle' ?>" style="color:var(--primary);"></i>
                    <h6 class="mb-0 fw-bold" style="color:var(--primary);">
                        <?= $editData ? 'Edit Data Studi' : 'Tambah Data Studi' ?>
                    </h6>
                </div>
                <div class="card-body p-4">
                    <form method="POST" enctype="multipart/form-data">
                        <?= csrfToken() ?>
                        <input type="hidden" name="action" value="<?= $editData ? 'edit' : 'add' ?>">
                        <?php if ($editData): ?>
                        <input type="hidden" name="id" value="<?= $editData['id'] ?>">
                        <input type="hidden" name="existing_foto" value="<?= htmlspecialchars($editData['foto_sekolah'] ?? '') ?>">
                        <?php endif; ?>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small">Nama Sekolah/Institusi <span class="text-danger">*</span></label>
                                <input type="text" name="nama" class="form-control" 
                                       placeholder="Contoh: SD Negeri 1 Jakarta"
                                       value="<?= htmlspecialchars($editData['nama'] ?? '') ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small">Level <span class="text-danger">*</span></label>
                                <select name="idlevel" class="form-select" required>
                                    <option value="">-- Pilih Level --</option>
                                    <?php foreach ($levelOptions as $lv): ?>
                                    <option value="<?= $lv['id'] ?>" 
                                            <?= (isset($editData) && $editData['idlevel'] == $lv['id']) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($lv['nama']) ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small">Tahun Lulus</label>
                                <input type="number" name="tahun_lulus" class="form-control" 
                                       placeholder="Contoh: 2020"
                                       min="1980" max="<?= date('Y') ?>"
                                       value="<?= htmlspecialchars($editData['tahun_lulus'] ?? '') ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small">Foto Sekolah</label>
                                <input type="file" name="foto_sekolah" class="form-control" accept="image/*">
                                <?php if (!empty($editData['foto_sekolah'])): ?>
                                <small class="text-muted">
                                    <i class="bi bi-image me-1"></i>
                                    File saat ini: <?= htmlspecialchars($editData['foto_sekolah']) ?>
                                </small>
                                <?php endif; ?>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold small">Keterangan</label>
                                <textarea name="keterangan" class="form-control" rows="2" 
                                          placeholder="Deskripsi singkat..."><?= htmlspecialchars($editData['keterangan'] ?? '') ?></textarea>
                            </div>
                            <div class="col-12 d-flex gap-2">
                                <button type="submit" class="btn fw-bold"
                                        style="background-color:<?= $editData ? 'var(--primary)' : 'var(--dark)' ?>; color:<?= $editData ? 'var(--dark)' : 'var(--primary)' ?>;">
                                    <i class="bi bi-<?= $editData ? 'check-lg' : 'plus' ?> me-1"></i>
                                    <?= $editData ? 'Simpan Perubahan' : 'Tambah Data' ?>
                                </button>
                                <?php if ($editData): ?>
                                <a href="studies.php" class="btn btn-outline-secondary">
                                    <i class="bi bi-x-circle me-1"></i>Batal
                                </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Data Table -->
            <div class="card border-0 shadow-sm">
                <div class="card-header py-3 d-flex justify-content-between align-items-center" class="card-header-dark">
                    <h6 class="mb-0 fw-bold" style="color:var(--primary);">
                        <i class="bi bi-table me-2"></i>Daftar Riwayat Studi
                    </h6>
                    <span class="badge bg-secondary"><?= $studies->num_rows ?> data</span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead style="background: var(--light-bg);">
                                <tr>
                                    <th style="width:50px;">ID</th>
                                    <th style="width:60px;">Foto</th>
                                    <th>Nama Institusi</th>
                                    <th style="width:80px;">Level</th>
                                    <th style="width:80px;">Lulus</th>
                                    <th>Keterangan</th>
                                    <th style="width:110px;" class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($studies->num_rows > 0):
                                    while ($row = $studies->fetch_assoc()): ?>
                                <tr>
                                    <td><span class="badge" style="background-color:var(--primary);color:var(--dark);"><?= $row['id'] ?></span></td>
                                    <td>
                                        <?php if (!empty($row['foto_sekolah']) && file_exists('uploads/' . $row['foto_sekolah'])): ?>
                                        <img src="uploads/<?= htmlspecialchars($row['foto_sekolah']) ?>"
                                             class="rounded" style="width:45px;height:45px;object-fit:cover;" alt="Foto">
                                        <?php else: ?>
                                        <div class="rounded d-flex align-items-center justify-content-center"
                                             style="width:45px;height:45px;background:var(--light-bg);">
                                            <i class="bi bi-image text-muted"></i>
                                        </div>
                                        <?php endif; ?>
                                    </td>
                                    <td class="fw-semibold"><?= htmlspecialchars($row['nama']) ?></td>
                                    <td>
                                        <span class="badge" style="background-color:rgba(200,169,110,0.2);color:var(--dark);border:1px solid var(--primary);">
                                            <?= htmlspecialchars($row['level_nama'] ?? '-') ?>
                                        </span>
                                    </td>
                                    <td><?= $row['tahun_lulus'] ?: '-' ?></td>
                                    <td class="small text-muted"><?= htmlspecialchars(substr($row['keterangan'] ?? '', 0, 50)) ?><?= strlen($row['keterangan'] ?? '') > 50 ? '...' : '' ?></td>
                                    <td class="text-center">
                                        <div class="d-flex gap-1 justify-content-center">
                                            <a href="studies.php?edit=<?= $row['id'] ?>" 
                                               class="btn btn-xs btn-outline-primary py-0 px-2" style="font-size:0.75rem;">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <form method="POST" class="d-inline" 
                                                  onsubmit="return confirm('Hapus data studi ini?')">
                                                <?= csrfToken() ?>
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                                <button type="submit" class="btn btn-xs btn-outline-danger py-0 px-2" style="font-size:0.75rem;">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                <?php endwhile; else: ?>
                                <tr><td colspan="7" class="text-center text-muted py-5">
                                    <i class="bi bi-inbox fs-3 d-block mb-2"></i>Belum ada data studi
                                </td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $db->close(); include 'footer.php'; ?>
