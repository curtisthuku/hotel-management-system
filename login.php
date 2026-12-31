<?php
require_once __DIR__ . '/includes/bootstrap.php';
if (is_logged_in()) { redirect('index.php'); }
$pageTitle = 'Sign In';
$error = '';
$email = '';
$nextTarget = safe_return_path((string)($_GET['next'] ?? $_POST['next'] ?? ''));
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $email = strtolower(trim((string)($_POST['email'] ?? '')));
    $password = (string)($_POST['password'] ?? '');
    $stmt = db()->prepare('SELECT id, full_name, email, password_hash, role FROM users WHERE email = ? LIMIT 1');
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    if ($user && password_verify($password, $user['password_hash'])) {
        session_regenerate_id(true);
        unset($user['password_hash']);
        $_SESSION['user'] = $user;
        set_flash('success', 'Welcome back, ' . explode(' ', $user['full_name'])[0] . '.');
        redirect($user['role'] === 'admin' ? 'admin/index.php' : $nextTarget);
    }
    $error = 'The email address or password is incorrect.';
}
require __DIR__ . '/includes/header.php';
?>
<section class="auth-section"><div class="auth-card"><p class="eyebrow dark-eyebrow">GOOD TO HAVE YOU BACK</p><h1>Sign in</h1><p class="muted">Access your account and reservations.</p>
    <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
    <form method="post" class="stack-form"><?= csrf_field() ?><input type="hidden" name="next" value="<?= e($nextTarget) ?>"><label>Email address<input type="email" name="email" value="<?= e($email) ?>" autocomplete="email" required></label><label>Password<input type="password" name="password" autocomplete="current-password" required></label><button class="button button-block" type="submit">Sign in</button></form><p class="auth-switch">New here? <a href="<?= e(url('register.php?next=' . urlencode($nextTarget))) ?>">Create an account</a></p>
</div></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
