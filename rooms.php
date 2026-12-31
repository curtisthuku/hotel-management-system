<?php
require_once __DIR__ . '/includes/bootstrap.php';
$pageTitle = 'Rooms & Suites';
$checkIn = trim((string)($_GET['check_in'] ?? ''));
$checkOut = trim((string)($_GET['check_out'] ?? ''));
$guests = max(1, min(4, (int)($_GET['guests'] ?? 2)));
$hasDates = $checkIn !== '' || $checkOut !== '';
$validSearch = $checkIn !== '' && $checkOut !== '' && valid_date_range($checkIn, $checkOut);
if ($hasDates && !$validSearch) {
    set_flash('error', 'Enter a valid date range. Check-out must be after check-in, and check-in cannot be in the past.');
}
if ($validSearch) {
    $sql = "SELECT r.*, rt.name AS type_name FROM rooms r JOIN room_types rt ON rt.id = r.room_type_id WHERE r.status = 'available' AND r.capacity >= :guests AND NOT EXISTS (SELECT 1 FROM bookings b WHERE b.room_id = r.id AND b.status IN ('pending','confirmed','checked_in') AND b.check_in < :check_out AND b.check_out > :check_in) ORDER BY r.price_per_night";
    $stmt = db()->prepare($sql);
    $stmt->execute(['guests' => $guests, 'check_in' => $checkIn, 'check_out' => $checkOut]);
    $rooms = $stmt->fetchAll();
} else {
    $stmt = db()->prepare("SELECT r.*, rt.name AS type_name FROM rooms r JOIN room_types rt ON rt.id = r.room_type_id WHERE r.status = 'available' AND r.capacity >= ? ORDER BY r.price_per_night");
    $stmt->execute([$guests]);
    $rooms = $stmt->fetchAll();
}
require __DIR__ . '/includes/header.php';
?>
<section class="page-hero"><div class="container"><p class="eyebrow">FIND YOUR SPACE</p><h1>Rooms & suites</h1><p>Comfortable spaces for every kind of stay.</p></div></section>
<section class="container section rooms-page">
    <form class="filter-bar" method="get" action="<?= e(url('rooms.php')) ?>">
        <label>Check in<input type="date" name="check_in" min="<?= date('Y-m-d') ?>" value="<?= e($checkIn) ?>"></label>
        <label>Check out<input type="date" name="check_out" min="<?= date('Y-m-d', strtotime('+1 day')) ?>" value="<?= e($checkOut) ?>"></label>
        <label>Guests<select name="guests"><?php for ($i=1; $i<=4; $i++): ?><option value="<?= $i ?>" <?= $guests === $i ? 'selected' : '' ?>><?= $i ?> guest<?= $i > 1 ? 's' : '' ?></option><?php endfor; ?></select></label>
        <button class="button" type="submit">Update search</button>
        <a class="clear-link" href="<?= e(url('rooms.php')) ?>">Clear</a>
    </form>
    <div class="section-heading rooms-heading"><div><p class="eyebrow dark-eyebrow">YOUR NEXT STAY</p><h2><?= $validSearch ? 'Available for your dates' : 'Choose your room' ?></h2></div><span class="result-count"><?= count($rooms) ?> room<?= count($rooms) === 1 ? '' : 's' ?> found</span></div>
    <?php if ($validSearch): ?><p class="search-summary"><?= e(date('d M Y', strtotime($checkIn))) ?> — <?= e(date('d M Y', strtotime($checkOut))) ?> · <?= nights_between($checkIn, $checkOut) ?> night(s) · <?= $guests ?> guest(s)</p><?php endif; ?>
    <?php if (!$rooms): ?><div class="empty-state"><h3>No rooms match those dates.</h3><p>Try different dates or reduce the number of guests.</p><a class="button" href="<?= e(url('rooms.php')) ?>">See all rooms</a></div><?php else: ?>
    <div class="room-grid room-grid-wide">
        <?php foreach ($rooms as $room): ?><article class="room-card"><div class="room-visual room-visual-<?= (int)$room['id'] % 3 + 1 ?>"><img class="room-photo" src="<?= e(url('assets/images/' . room_image_filename((int)$room['room_type_id']))) ?>" alt="<?= e($room['type_name']) ?> room interior"><span><?= e(strtoupper($room['type_name'])) ?></span><b><?= e($room['room_number']) ?></b></div><div class="room-card-body"><div class="room-meta"><span>Up to <?= (int)$room['capacity'] ?> guests</span><strong><?= e(money($room['price_per_night'])) ?><small> / night</small></strong></div><h3><?= e($room['type_name']) ?> Room</h3><p><?= e($room['description']) ?></p><a class="button button-block" href="<?= e(url('room.php?id=' . (int)$room['id'] . ($validSearch ? '&check_in=' . urlencode($checkIn) . '&check_out=' . urlencode($checkOut) . '&guests=' . $guests : ''))) ?>">View & reserve</a></div></article><?php endforeach; ?>
    </div><?php endif; ?>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
