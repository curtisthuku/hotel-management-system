<?php
$pageTitle = $pageTitle ?? APP_NAME;
$flash = get_flash();
$user = current_user();
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Acacia Grand Hotel — comfortable stays, easy reservations and thoughtful hospitality.">
    <title><?= e($pageTitle) ?> | <?= e(APP_NAME) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= e(url('assets/css/style.css')) ?>">
    <script defer src="<?= e(url('assets/js/app.js')) ?>"></script>
</head>
<body>
<header class="site-header">
    <div class="container nav-wrap">
        <a class="brand" href="<?= e(url('index.php')) ?>"><span class="brand-mark">A</span><span><?= e(APP_NAME) ?><small>STAY WELL. FEEL AT HOME.</small></span></a>
        <button class="menu-toggle" type="button" aria-label="Toggle navigation" aria-expanded="false">☰</button>
        <nav class="main-nav" aria-label="Main navigation">
            <a href="<?= e(url('rooms.php')) ?>">Rooms</a>
            <?php if ($user): ?>
                <a href="<?= e(url('my-bookings.php')) ?>">My reservations</a>
                <?php if (($user['role'] ?? '') === 'admin'): ?><a href="<?= e(url('admin/index.php')) ?>">Admin</a><?php endif; ?>
                <span class="nav-user">Hi, <?= e(explode(' ', (string)$user['full_name'])[0]) ?></span>
                <form class="nav-logout" action="<?= e(url('logout.php')) ?>" method="post"><?= csrf_field() ?><button class="nav-link-button" type="submit">Sign out</button></form>
            <?php else: ?>
                <a href="<?= e(url('login.php')) ?>">Sign in</a>
                <a class="button button-small" href="<?= e(url('register.php')) ?>">Create account</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
<main>
<?php if ($flash): ?>
    <div class="container flash-wrap"><div class="alert alert-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div></div>
<?php endif; ?>
