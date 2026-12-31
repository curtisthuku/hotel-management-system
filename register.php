<?php
require_once __DIR__ . '/includes/bootstrap.php';
if (is_logged_in()) { redirect('index.php'); }
$pageTitle = 'Create Account';
$errors = [];
$fullName = $email = $phone = '';
$nextTarget = safe_return_path((string)($_GET['next'] ?? $_POST['next'] ?? ''));
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $fullName = trim((string)($_POST['full_name'] ?? ''));
    $email = strtolower(trim((string)($_POST['email'] ?? '')));
    $phone = trim((string)($_POST['phone'] ?? ''));
    $password = (string)($_POST['password'] ?? '');
    $confirm = (string)($_POST['confirm_password'] ?? '');
    if (text_length($fullName) < 2 || text_length($fullName) > 100) { $errors[] = 'Enter your full name (2–100 characters).'; }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || text_length($email) > 190) { $errors[] = 'Enter a valid email address.'; }
    if ($phone !== '' && !preg_match('/^[0-9+() .-]{7,25}$/', $phone)) { $errors[] = 'Enter a valid phone number or leave it blank.'; }
    if (strlen($password) < 8) { $errors[] = 'Your password must contain at least 8 characters.'; }
    if ($password !== $confirm) { $errors[] = 'The password confirmation does not match.'; }
    if (!$errors) {
        try {
            $stmt = db()->prepare("INSERT INTO users (full_name, email, phone, password_hash, role) VALUES (?, ?, ?, ?, 'customer')");
            $stmt->execute([$fullName, $email, $phone !== '' ? $phone : null, password_hash($password, PASSWORD_DEFAULT)]);
            session_regenerate_id(true);
            $_SESSION['user'] = ['id' => (int)db()->lastInsertId(), 'full_name' => $fullName, 'email' => $email, 'role' => 'customer'];
            set_flash('success', 'Your account is ready. Welcome to ' . APP_NAME . '!');
            redirect($nextTarget);
        } catch (PDOException $e) {
            $errors[] = $e->getCode() === '23000' ? 'An account with that email already exists.' : 'We could not create your account. Please try again.';
        }
    }
}
require __DIR__ . '/includes/header.php';
?>
<section class="auth-section"><div class="auth-card"><p class="eyebrow dark-eyebrow">WELCOME TO ACACIA</p><h1>Create your account</h1><p class="muted">Sign up to reserve rooms and manage your stays.</p>
    <?php if ($errors): ?><div class="alert alert-error"><ul><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
    <form method="post" class="stack-form"><?= csrf_field() ?><input type="hidden" name="next" value="<?= e($nextTarget) ?>"><label>Full name<input name="full_name" value="<?= e($fullName) ?>" autocomplete="name" required maxlength="100"></label><label>Email address<input type="email" name="email" value="<?= e($email) ?>" autocomplete="email" required></label><label>Phone number <span class="muted">(optional)</span><input name="phone" value="<?= e($phone) ?>" autocomplete="tel" placeholder="e.g. +254 7XX XXX XXX"></label><label>Password<input type="password" name="password" autocomplete="new-password" minlength="8" required></label><label>Confirm password<input type="password" name="confirm_password" autocomplete="new-password" minlength="8" required></label><button class="button button-block" type="submit">Create account</button></form><p class="auth-switch">Already registered? <a href="<?= e(url('login.php?next=' . urlencode($nextTarget))) ?>">Sign in</a></p>
</div></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
