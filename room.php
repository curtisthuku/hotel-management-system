<?php
require_once __DIR__ . '/includes/bootstrap.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$stmt = db()->prepare("SELECT r.*, rt.name AS type_name, rt.description AS type_description FROM rooms r JOIN room_types rt ON rt.id = r.room_type_id WHERE r.id = ? AND r.status = 'available'");
$stmt->execute([$id ?: 0]);
$room = $stmt->fetch();
if (!$room) { http_response_code(404); exit('Room not found or currently unavailable.'); }
$pageTitle = $room['type_name'] . ' Room';
$checkIn = (string)($_GET['check_in'] ?? '');
$checkOut = (string)($_GET['check_out'] ?? '');
$guests = max(1, min((int)$room['capacity'], (int)($_GET['guests'] ?? 2)));
require __DIR__ . '/includes/header.php';
?>
<section class="page-hero"><div class="container"><p class="eyebrow">ROOM <?= e($room['room_number']) ?> · FLOOR <?= (int)$room['floor'] ?></p><h1><?= e($room['type_name']) ?></h1><p>A comfortable space to settle in and make the most of your stay.</p></div></section>
<section class="container section room-detail-grid">
    <div><div class="room-detail-visual room-visual-<?= (int)$room['id'] % 3 + 1 ?>"><img class="room-photo" src="<?= e(url('assets/images/' . room_image_filename((int)$room['room_type_id']))) ?>" alt="<?= e($room['type_name']) ?> room interior"><span><?= e(strtoupper($room['type_name'])) ?></span><b><?= e($room['room_number']) ?></b></div><div class="detail-copy"><p class="eyebrow dark-eyebrow">THE SPACE</p><h2>Space to slow down.</h2><p><?= e($room['description']) ?> <?= e($room['type_description']) ?></p><div class="amenities"><span>✓ Complimentary Wi-Fi</span><span>✓ Daily housekeeping</span><span>✓ Private bathroom</span><span>✓ Work-friendly space</span></div></div></div>
    <aside class="booking-card"><p class="eyebrow dark-eyebrow">MAKE IT YOURS</p><div class="price-large"><?= e(money($room['price_per_night'])) ?><small> / night</small></div><p class="muted">Room <?= e($room['room_number']) ?> · Up to <?= (int)$room['capacity'] ?> guests</p>
        <?php if (!is_logged_in()): ?>
            <?php $returnTo = 'room.php?id=' . (int)$room['id'] . ($checkIn !== '' ? '&check_in=' . urlencode($checkIn) : '') . ($checkOut !== '' ? '&check_out=' . urlencode($checkOut) : '') . '&guests=' . $guests; ?>
            <p class="muted">Sign in or create a customer account to complete your reservation. We will bring you back to this room.</p>
            <a class="button button-block" href="<?= e(url('login.php?next=' . urlencode($returnTo))) ?>">Sign in to reserve</a>
            <p class="auth-switch">New to Acacia? <a href="<?= e(url('register.php?next=' . urlencode($returnTo))) ?>">Create an account</a></p>
        <?php elseif ((current_user()['role'] ?? '') !== 'customer'): ?>
            <p class="muted">You are signed in with an administrator account. Use a customer account to make a guest reservation.</p>
        <?php else: ?>
            <form action="<?= e(url('book.php')) ?>" method="post" class="stack-form"><?= csrf_field() ?><input type="hidden" name="room_id" value="<?= (int)$room['id'] ?>">
                <label>Check in<input type="date" name="check_in" min="<?= date('Y-m-d') ?>" value="<?= e($checkIn) ?>" required></label>
                <label>Check out<input type="date" name="check_out" min="<?= date('Y-m-d', strtotime('+1 day')) ?>" value="<?= e($checkOut) ?>" required></label>
                <label>Guests<select name="guests"><?php for ($i=1; $i<=(int)$room['capacity']; $i++): ?><option value="<?= $i ?>" <?= $guests === $i ? 'selected' : '' ?>><?= $i ?> guest<?= $i > 1 ? 's' : '' ?></option><?php endfor; ?></select></label>
                <label>Special requests <textarea name="special_requests" rows="3" maxlength="500" placeholder="Anything we should know? (optional)"></textarea></label>
                <button class="button button-block" type="submit">Reserve this room</button>
            </form><p class="fine-print">No payment is collected in this portfolio demo. Your reservation will be saved as pending.</p>
        <?php endif; ?>
    </aside>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
