<?php
$pageTitle = "Level";
require_once 'config.php';
requireLogin();

$db = getDB();
$msg = '';
$msgType = 'success';

// Handle actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $action = $_POST['action'] ?? '';
    
    if ($action === 'add') {
        $nama = trim($_POST['nama'] ?? '');
        if (!empty($nama)) {
            $stmt = $db->prepare("INSERT INTO level (nama) VALUES (?)");
            $stmt->bind_param("s", $nama);
            $stmt->execute() ? ($msg = 'Level berhasil ditambahkan!') : ($msg = 'Gagal menambahkan level.');
            if ($stmt->affected_rows <= 0 && empty($msg)) $msgType = 'danger';
            $stmt->close();
        } else {
            $msg = 'Nama level tidak boleh kosong.';
            $msgType = 'danger';
        }
    } elseif ($action === 'edit') {
        $id = (int)$_POST['id'];
        $nama = trim($_POST['nama'] ?? '');
        if (!empty($nama) && $id > 0) {
            $stmt = $db->prepare("UPDATE level SET nama=? WHERE id=?");
            $stmt->bind_param("si", $nama, $id);
            $stmt->execute() ? ($msg = 'Level berhasil diperbarui!') : ($msg = 'Gagal memperbarui.');
            $stmt->close();
        }
    } elseif ($action === 'delete') {
        $id = (int)$_POST['id'];
        if ($id > 0) {
            $stmt = $db->prepare("DELETE FROM level WHERE id=?");
            $stmt->bind_param("i", $id);
            if ($stmt->execute()) {
                $msg = 'Level berhasil dihapus!';
                $msgType = 'warning';
            } else {
                $msg = 'Gagal menghapus (mungkin masih digunakan oleh data Studies).';
                $msgType = 'danger';
            }
            $stmt->close();
        }
    }
}

// Get edit data
$editData = null;
if (isset($_GET['edit'])) {
    $editId = (int)$_GET['edit'];
    $stmt = $db->prepare("SELECT * FROM level WHERE id=?");
    $stmt->bind_param("i", $editId);
    $stmt->execute();
    $editData = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}

// Fetch all levels
$levels = $db->query("SELECT * FROM level ORDER BY id ASC");
?>
<?php include 'header.php'; ?>
<?php include 'menu.php'; ?>

<div class="container mt-4">
    <div class="row">
        <?php include 'sidebar.php'; ?>

        <div class="col-md-9">
            <div class="d-flex align-items-center justify-content-between mb-4 pb-2" style="border-bottom: 2px solid var(--border);">
                <div class="d-flex align-items-center">
                    <i class="bi bi-layers-fill me-2" style="color: var(--primary); font-size: 1.5rem;"></i>
                    <h2 class="mb-0" style="color: var(--dark); font-family: 'Playfair Display', serif;">Data Level</h2>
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

            <div class="row g-4">
                <!-- Form Add/Edit -->
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header py-3" class="card-header-dark">
                            <h6 class="mb-0 fw-bold" style="color:var(--primary);">
                                <i class="bi bi-<?= $editData ? 'pencil-square' : 'plus-circle' ?> me-2"></i>
                                <?= $editData ? 'Edit Level' : 'Tambah Level' ?>
                            </h6>
                        </div>
                        <div class="card-body p-3">
                            <form method="POST">
                                <?= csrfToken() ?>
                                <input type="hidden" name="action" value="<?= $editData ? 'edit' : 'add' ?>">
                                <?php if ($editData): ?>
                                <input type="hidden" name="id" value="<?= $editData['id'] ?>">
                                <?php endif; ?>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold small">Nama Level</label>
                                    <input type="text" name="nama" class="form-control" 
                                           placeholder="Contoh: TK, SD, SMP..."
                                           value="<?= htmlspecialchars($editData['nama'] ?? '') ?>" required>
                                </div>
                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn btn-sm flex-fill fw-bold"
                                            style="background-color:<?= $editData ? 'var(--primary)' : 'var(--dark)' ?>; color:<?= $editData ? 'var(--dark)' : 'var(--primary)' ?>;">
                                        <i class="bi bi-<?= $editData ? 'check-lg' : 'plus' ?> me-1"></i>
                                        <?= $editData ? 'Simpan' : 'Tambah' ?>
                                    </button>
                                    <?php if ($editData): ?>
                                    <a href="level.php" class="btn btn-sm btn-outline-secondary">Batal</a>
                                    <?php endif; ?>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Data Table -->
                <div class="col-md-8">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header py-3 d-flex justify-content-between align-items-center" class="card-header-dark">
                            <h6 class="mb-0 fw-bold" style="color:var(--primary);">
                                <i class="bi bi-table me-2"></i>Daftar Level
                            </h6>
                            <span class="badge bg-secondary"><?= $levels->num_rows ?> data</span>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead style="background: var(--light-bg);">
                                        <tr>
                                            <th style="width:60px;">ID</th>
                                            <th>Nama Level</th>
                                            <th style="width:120px;" class="text-center">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if ($levels->num_rows > 0):
                                            while ($row = $levels->fetch_assoc()): ?>
                                        <tr>
                                            <td><span class="badge" style="background-color:var(--primary);color:var(--dark);"><?= $row['id'] ?></span></td>
                                            <td class="fw-semibold"><?= htmlspecialchars($row['nama']) ?></td>
                                            <td class="text-center">
                                                <div class="d-flex gap-1 justify-content-center">
                                                    <a href="level.php?edit=<?= $row['id'] ?>" 
                                                       class="btn btn-xs btn-outline-primary py-0 px-2" style="font-size:0.75rem;">
                                                        <i class="bi bi-pencil"></i>
                                                    </a>
                                                    <form method="POST" class="d-inline" 
                                                          onsubmit="return confirm('Hapus level ini?')">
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
                                        <tr><td colspan="3" class="text-center text-muted py-4">
                                            <i class="bi bi-inbox fs-3 d-block mb-2"></i>Belum ada data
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
    </div>
</div>

<?php $db->close(); include 'footer.php'; ?>
