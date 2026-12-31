<?php
require_once dirname(__DIR__) . '/includes/bootstrap.php';
require_admin();
$pageTitle = 'Customers';
$customers = db()->query("SELECT u.id, u.full_name, u.email, u.phone, u.created_at, COUNT(b.id) AS booking_count, COALESCE(SUM(CASE WHEN b.payment_status='paid' THEN b.total_amount ELSE 0 END),0) AS paid_total FROM users u LEFT JOIN bookings b ON b.user_id=u.id WHERE u.role='customer' GROUP BY u.id ORDER BY u.created_at DESC")->fetchAll();
require dirname(__DIR__) . '/includes/header.php';
?>
<section class="page-hero admin-hero"><div class="container"><p class="eyebrow">HOTEL OPERATIONS</p><h1>Customers</h1><p>View registered guests and their reservation activity.</p></div></section>
<section class="container section admin-section"><nav class="admin-nav"><a href="<?= e(url('admin/index.php')) ?>">Overview</a><a href="<?= e(url('admin/rooms.php')) ?>">Rooms</a><a href="<?= e(url('admin/bookings.php')) ?>">Reservations</a><a class="active" href="<?= e(url('admin/customers.php')) ?>">Customers</a></nav>
<div class="section-heading"><div><p class="eyebrow dark-eyebrow">GUEST DIRECTORY</p><h2>Registered customers</h2></div><span class="result-count"><?= count($customers) ?> customers</span></div><div class="table-wrap"><table><thead><tr><th>Customer</th><th>Contact</th><th>Joined</th><th>Reservations</th><th>Paid total</th></tr></thead><tbody><?php foreach ($customers as $customer): ?><tr><td><strong><?= e($customer['full_name']) ?></strong><small class="table-sub">Customer #<?= (int)$customer['id'] ?></small></td><td><?= e($customer['email']) ?><small class="table-sub"><?= e($customer['phone'] ?: 'No phone supplied') ?></small></td><td><?= e(date('d M Y', strtotime($customer['created_at']))) ?></td><td><?= (int)$customer['booking_count'] ?></td><td><?= e(money($customer['paid_total'])) ?></td></tr><?php endforeach; ?><?php if (!$customers): ?><tr><td colspan="5">No customers have registered yet.</td></tr><?php endif; ?></tbody></table></div></section>
<?php require dirname(__DIR__) . '/includes/footer.php'; ?>
