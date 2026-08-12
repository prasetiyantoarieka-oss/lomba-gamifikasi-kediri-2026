<?php
require_once 'includes/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();
    
    // In Node.js we used bcrypt. We can use password_verify in PHP.
    if ($user && password_verify($password, $user['password_hash'])) {
        $_SESSION['user'] = [
            'id' => $user['id'],
            'username' => $user['username'],
            'name' => $user['name'],
            'role' => $user['role']
        ];
        
        if ($user['role'] === 'admin' || $user['role'] === 'panitia') {
            header("Location: admin/index.php");
        } else {
            header("Location: juri/index.php");
        }
        exit;
    }
    
    $error = "Username atau password salah.";
}

$aktif = 'login';
$halaman = 'Login Portal';
require 'includes/header.php';
?>

<div style="display: flex; align-items: center; justify-content: center; min-height: 75vh; padding: 20px;">
  <div class="card animate-fade-up" style="max-width: 440px; width: 100%; padding: 40px; text-align: center; border-radius: 24px; box-shadow: var(--shadow-lg);">
    <div style="margin-bottom: 32px;">
      <div style="width: 80px; height: 80px; margin: 0 auto 20px; border-radius: 24px; background: linear-gradient(135deg, var(--primary), var(--teal)); color: #fff; display: flex; align-items: center; justify-content: center; font-size: 36px; box-shadow: var(--glow-primary); transform: rotate(-10deg); transition: transform 0.3s;">
        <i class="fa-solid fa-user-lock"></i>
      </div>
      <h2 style="font-size: 24px; font-weight: 800; color: var(--ink); margin-bottom: 8px;">Login Portal Internal</h2>
      <p style="font-size: 14px; color: var(--muted); font-weight: 500;">Akses khusus Panitia, Admin, dan Dewan Juri.</p>
    </div>

    <?php if (!empty($error)): ?>
      <div class="alert alert-error"><i class="fa-solid fa-triangle-exclamation"></i><div><?= htmlspecialchars($error) ?></div></div>
    <?php endif; ?>

    <form method="POST" action="login.php" style="text-align: left;">
      <div class="field" style="margin-bottom: 20px;">
        <label for="username">Username</label>
        <div style="position: relative;">
          <i class="fa-solid fa-user" style="position: absolute; left: 16px; top: 16px; color: var(--muted);"></i>
          <input type="text" id="username" name="username" required autofocus style="padding-left: 44px;">
        </div>
      </div>
      <div class="field" style="margin-bottom: 32px;">
        <label for="password">Password</label>
        <div style="position: relative;">
          <i class="fa-solid fa-key" style="position: absolute; left: 16px; top: 16px; color: var(--muted);"></i>
          <input type="password" id="password" name="password" required style="padding-left: 44px;">
        </div>
      </div>
      <button type="submit" class="btn btn-primary btn-block btn-lg"><i class="fa-solid fa-right-to-bracket"></i> Masuk Sekarang</button>
    </form>
    
    <div style="margin-top: 32px; padding-top: 24px; border-top: 1px solid var(--border); font-size: 13px; color: var(--muted);">
      <a href="index.php" style="color: var(--muted);"><i class="fa-solid fa-arrow-left"></i> Kembali ke Beranda Publik</a>
    </div>
  </div>
</div>

<?php require 'includes/footer.php'; ?>
