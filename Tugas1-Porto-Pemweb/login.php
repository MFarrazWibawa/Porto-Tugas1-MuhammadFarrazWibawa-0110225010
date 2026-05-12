<?php
$pageTitle = "Login";
require_once 'config.php';

// Redirect if already logged in
if (isLoggedIn()) {
    header('Location: index.php');
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        $error = 'Username dan password wajib diisi.';
    } else {
        $db = getDB();
        $stmt = $db->prepare("SELECT id, username, password, role FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];
                header('Location: index.php');
                exit();
            } else {
                $error = 'Password tidak tepat.';
            }
        } else {
            $error = 'Username tidak ditemukan.';
        }
        $stmt->close();
        $db->close();
    }
}
?>
<?php include 'header.php'; ?>
<?php include 'menu.php'; ?>

<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card border-0 shadow-lg overflow-hidden">
                <div class="card-header text-center py-4" style="background: linear-gradient(135deg, var(--dark), #2d2d4e);">
                    <i class="bi bi-person-lock" style="font-size: 3rem; color: var(--primary);"></i>
                    <h4 class="mt-2 mb-0 text-white" style="font-family: 'Playfair Display', serif;">Masuk ke Akun</h4>
                    <small class="text-white-50">Silakan login untuk mengakses fitur CRUD</small>
                </div>
                <div class="card-body p-4">
                    <?php if ($error): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i><?= htmlspecialchars($error) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                    <?php endif; ?>
                    
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Username</label>
                            <div class="input-group">
                                <span class="input-group-text" style="background:var(--dark); border-color:var(--dark);">
                                    <i class="bi bi-person-fill text-white"></i>
                                </span>
                                <input type="text" name="username" class="form-control" 
                                       placeholder="Masukkan username"
                                       value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" required>
                            </div>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Password</label>
                            <div class="input-group">
                                <span class="input-group-text" style="background:var(--dark); border-color:var(--dark);">
                                    <i class="bi bi-lock-fill text-white"></i>
                                </span>
                                <input type="password" name="password" class="form-control" 
                                       placeholder="Masukkan password" required>
                            </div>
                        </div>
                        <button type="submit" class="btn w-100 py-2 fw-bold" 
                                style="background-color: var(--dark); color: var(--primary); border: 2px solid var(--primary);">
                            <i class="bi bi-box-arrow-in-right me-2"></i>Login
                        </button>
                    </form>
                    
                    <div class="mt-3 p-3 rounded" style="background: var(--light-bg); border-left: 3px solid var(--primary);">
                        <small class="text-muted">
                            <i class="bi bi-info-circle me-1" style="color:var(--primary);"></i>
                            <strong>Demo:</strong> Username: <code>admin</code> / Password: <code>password</code>
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
