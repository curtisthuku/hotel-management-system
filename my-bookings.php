<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_login();
if ((current_user()['role'] ?? '') === 'admin') { redirect('admin/bookings.php'); }
$pageTitle = 'My Reservations';
$stmt = db()->prepare("SELECT b.*, r.room_number, rt.name AS room_type FROM bookings b JOIN rooms r ON r.id = b.room_id JOIN room_types rt ON rt.id = r.room_type_id WHERE b.user_id = ? ORDER BY b.created_at DESC");
$stmt->execute([current_user()['id']]);
$bookings = $stmt->fetchAll();
require __DIR__ . '/includes/header.php';
?>
<section class="page-hero"><div class="container"><p class="eyebrow">YOUR ACACIA ACCOUNT</p><h1>My reservations</h1><p>All your stays, in one place.</p></div></section>
<section class="container section"><div class="section-heading"><div><p class="eyebrow dark-eyebrow">BOOKING HISTORY</p><h2>Your stays</h2></div><a class="button" href="<?= e(url('rooms.php')) ?>">Book a room</a></div>
<?php if (!$bookings): ?><div class="empty-state"><h3>No reservations yet.</h3><p>When you reserve a room, your booking details will appear here.</p><a class="button" href="<?= e(url('rooms.php')) ?>">Explore rooms</a></div><?php else: ?>
<div class="table-wrap"><table><thead><tr><th>Reference</th><th>Room</th><th>Stay dates</th><th>Guests</th><th>Total</th><th>Status</th><th></th></tr></thead><tbody>
<?php foreach ($bookings as $booking): ?><tr><td><strong><?= e($booking['booking_reference']) ?></strong><small class="table-sub">Booked <?= e(date('d M Y', strtotime($booking['created_at']))) ?></small></td><td><?= e($booking['room_type']) ?><small class="table-sub">Room <?= e($booking['room_number']) ?></small></td><td><?= e(date('d M Y', strtotime($booking['check_in']))) ?><small class="table-sub">to <?= e(date('d M Y', strtotime($booking['check_out']))) ?></small></td><td><?= (int)$booking['guests'] ?></td><td><?= e(money($booking['total_amount'])) ?></td><td><span class="status-pill <?= e(status_class($booking['status'])) ?>"><?= e(ucwords(str_replace('_', ' ', $booking['status']))) ?></span></td><td><?php if (in_array($booking['status'], ['pending','confirmed'], true) && $booking['check_in'] > date('Y-m-d')): ?><form method="post" action="<?= e(url('cancel-booking.php')) ?>" onsubmit="return confirm('Cancel this reservation?');"><?= csrf_field() ?><input type="hidden" name="booking_id" value="<?= (int)$booking['id'] ?>"><button class="table-action danger-link" type="submit">Cancel</button></form><?php endif; ?></td></tr><?php endforeach; ?>
</tbody></table></div><?php endif; ?></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
