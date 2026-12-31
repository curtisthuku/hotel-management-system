<?php
require_once dirname(__DIR__) . '/includes/bootstrap.php';
require_admin();
$pageTitle = 'Manage Reservations';
$pdo = db();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $id = filter_input(INPUT_POST, 'booking_id', FILTER_VALIDATE_INT) ?: 0;
    $status = (string)($_POST['status'] ?? '');
    $payment = (string)($_POST['payment_status'] ?? '');
    $allowedStatus = ['pending','confirmed','checked_in','checked_out','cancelled'];
    $allowedPayment = ['unpaid','paid','refunded'];
    if (in_array($status, $allowedStatus, true) && in_array($payment, $allowedPayment, true)) {
        $stmt = $pdo->prepare('UPDATE bookings SET status=?, payment_status=? WHERE id=?');
        $stmt->execute([$status, $payment, $id]);
        set_flash('success', 'Reservation updated.');
    } else { set_flash('error', 'Invalid reservation update.'); }
    redirect('admin/bookings.php');
}
$filter = (string)($_GET['status'] ?? 'all');
$validFilters = ['all','pending','confirmed','checked_in','checked_out','cancelled'];
if (!in_array($filter, $validFilters, true)) { $filter = 'all'; }
$sql = "SELECT b.*, u.full_name, u.email, u.phone, r.room_number, rt.name AS room_type FROM bookings b JOIN users u ON u.id=b.user_id JOIN rooms r ON r.id=b.room_id JOIN room_types rt ON rt.id=r.room_type_id";
$params = [];
if ($filter !== 'all') { $sql .= ' WHERE b.status = ?'; $params[] = $filter; }
$sql .= ' ORDER BY b.created_at DESC';
$stmt = $pdo->prepare($sql); $stmt->execute($params); $bookings = $stmt->fetchAll();
require dirname(__DIR__) . '/includes/header.php';
?>
<section class="page-hero admin-hero"><div class="container"><p class="eyebrow">HOTEL OPERATIONS</p><h1>Reservations</h1><p>Review guest reservations and update their stay and payment status.</p></div></section>
<section class="container section admin-section"><nav class="admin-nav"><a href="<?= e(url('admin/index.php')) ?>">Overview</a><a href="<?= e(url('admin/rooms.php')) ?>">Rooms</a><a class="active" href="<?= e(url('admin/bookings.php')) ?>">Reservations</a><a href="<?= e(url('admin/customers.php')) ?>">Customers</a></nav>
<div class="section-heading"><div><p class="eyebrow dark-eyebrow">BOOKING REGISTER</p><h2>All reservations</h2></div><form method="get" class="inline-filter"><label for="status-filter">Filter status</label><select id="status-filter" name="status" onchange="this.form.submit()"><?php foreach ($validFilters as $option): ?><option value="<?= e($option) ?>" <?= $filter === $option ? 'selected' : '' ?>><?= e(ucwords(str_replace('_',' ',$option))) ?></option><?php endforeach; ?></select></form></div>
<div class="table-wrap"><table><thead><tr><th>Reference / Guest</th><th>Room</th><th>Dates</th><th>Guests</th><th>Amount</th><th>Update</th></tr></thead><tbody><?php foreach ($bookings as $b): ?><tr><td><strong><?= e($b['booking_reference']) ?></strong><small class="table-sub"><?= e($b['full_name']) ?></small><small class="table-sub"><?= e($b['email']) ?></small></td><td><?= e($b['room_type']) ?><small class="table-sub">Room <?= e($b['room_number']) ?></small></td><td><?= e(date('d M Y', strtotime($b['check_in']))) ?><small class="table-sub">to <?= e(date('d M Y', strtotime($b['check_out']))) ?></small></td><td><?= (int)$b['guests'] ?></td><td><?= e(money($b['total_amount'])) ?><small class="table-sub"><?= e(ucfirst($b['payment_status'])) ?></small></td><td><form method="post" class="compact-update"><?= csrf_field() ?><input type="hidden" name="booking_id" value="<?= (int)$b['id'] ?>"><select name="status" aria-label="Reservation status"><option value="pending" <?= $b['status']==='pending'?'selected':'' ?>>Pending</option><option value="confirmed" <?= $b['status']==='confirmed'?'selected':'' ?>>Confirmed</option><option value="checked_in" <?= $b['status']==='checked_in'?'selected':'' ?>>Checked in</option><option value="checked_out" <?= $b['status']==='checked_out'?'selected':'' ?>>Checked out</option><option value="cancelled" <?= $b['status']==='cancelled'?'selected':'' ?>>Cancelled</option></select><select name="payment_status" aria-label="Payment status"><option value="unpaid" <?= $b['payment_status']==='unpaid'?'selected':'' ?>>Unpaid</option><option value="paid" <?= $b['payment_status']==='paid'?'selected':'' ?>>Paid</option><option value="refunded" <?= $b['payment_status']==='refunded'?'selected':'' ?>>Refunded</option></select><button class="button button-small" type="submit">Save</button></form></td></tr><?php endforeach; ?><?php if (!$bookings): ?><tr><td colspan="6">No reservations found for this filter.</td></tr><?php endif; ?></tbody></table></div></section>
<?php require dirname(__DIR__) . '/includes/footer.php'; ?>
