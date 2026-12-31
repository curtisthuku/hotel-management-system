<?php
require_once dirname(__DIR__) . '/includes/bootstrap.php';
require_admin();
$pageTitle = 'Admin Dashboard';
$pdo = db();
$stats = [
    'rooms' => (int)$pdo->query("SELECT COUNT(*) FROM rooms")->fetchColumn(),
    'available' => (int)$pdo->query("SELECT COUNT(*) FROM rooms WHERE status = 'available'")->fetchColumn(),
    'bookings' => (int)$pdo->query("SELECT COUNT(*) FROM bookings")->fetchColumn(),
    'pending' => (int)$pdo->query("SELECT COUNT(*) FROM bookings WHERE status = 'pending'")->fetchColumn(),
    'customers' => (int)$pdo->query("SELECT COUNT(*) FROM users WHERE role = 'customer'")->fetchColumn(),
    'revenue' => (float)$pdo->query("SELECT COALESCE(SUM(total_amount),0) FROM bookings WHERE payment_status = 'paid'")->fetchColumn(),
];
$recent = $pdo->query("SELECT b.*, u.full_name, r.room_number, rt.name AS room_type FROM bookings b JOIN users u ON u.id=b.user_id JOIN rooms r ON r.id=b.room_id JOIN room_types rt ON rt.id=r.room_type_id ORDER BY b.created_at DESC LIMIT 8")->fetchAll();
require dirname(__DIR__) . '/includes/header.php';
?>
<section class="page-hero admin-hero"><div class="container"><p class="eyebrow">HOTEL OPERATIONS</p><h1>Admin dashboard</h1><p>Manage rooms, reservations and guest records.</p></div></section>
<section class="container section admin-section">
    <nav class="admin-nav"><a class="active" href="<?= e(url('admin/index.php')) ?>">Overview</a><a href="<?= e(url('admin/rooms.php')) ?>">Rooms</a><a href="<?= e(url('admin/bookings.php')) ?>">Reservations</a><a href="<?= e(url('admin/customers.php')) ?>">Customers</a></nav>
    <div class="stats-grid"><article class="stat-card"><span>Total rooms</span><strong><?= $stats['rooms'] ?></strong><small><?= $stats['available'] ?> currently available</small></article><article class="stat-card"><span>Total reservations</span><strong><?= $stats['bookings'] ?></strong><small><?= $stats['pending'] ?> awaiting confirmation</small></article><article class="stat-card"><span>Registered customers</span><strong><?= $stats['customers'] ?></strong><small>Customer accounts</small></article><article class="stat-card"><span>Payments recorded</span><strong><?= e(money($stats['revenue'])) ?></strong><small>Based on marked-paid reservations</small></article></div>
    <div class="section-heading admin-heading"><div><p class="eyebrow dark-eyebrow">LATEST ACTIVITY</p><h2>Recent reservations</h2></div><a class="text-link" href="<?= e(url('admin/bookings.php')) ?>">Manage all ↗</a></div>
    <div class="table-wrap"><table><thead><tr><th>Reference</th><th>Guest</th><th>Room</th><th>Dates</th><th>Total</th><th>Status</th></tr></thead><tbody><?php foreach ($recent as $item): ?><tr><td><strong><?= e($item['booking_reference']) ?></strong></td><td><?= e($item['full_name']) ?></td><td><?= e($item['room_type']) ?><small class="table-sub">Room <?= e($item['room_number']) ?></small></td><td><?= e(date('d M', strtotime($item['check_in']))) ?> – <?= e(date('d M Y', strtotime($item['check_out']))) ?></td><td><?= e(money($item['total_amount'])) ?></td><td><span class="status-pill <?= e(status_class($item['status'])) ?>"><?= e(ucwords(str_replace('_', ' ', $item['status']))) ?></span></td></tr><?php endforeach; ?><?php if (!$recent): ?><tr><td colspan="6">No reservations recorded yet.</td></tr><?php endif; ?></tbody></table></div>
</section>
<?php require dirname(__DIR__) . '/includes/footer.php'; ?>
