<?php
require_once __DIR__ . '/includes/bootstrap.php';
$pageTitle = 'Welcome';
$rooms = db()->query("SELECT r.*, rt.name AS type_name FROM rooms r JOIN room_types rt ON rt.id = r.room_type_id WHERE r.status = 'available' ORDER BY r.price_per_night ASC LIMIT 3")->fetchAll();
require __DIR__ . '/includes/header.php';
?>
<section class="hero">
    <div class="hero-overlay"></div>
    <div class="container hero-content">
        <p class="eyebrow">A CALMER KIND OF GETAWAY</p>
        <h1>Make room for<br><em>something good.</em></h1>
        <p class="hero-copy">Thoughtful comfort, warm hospitality and a place to feel at home — right here in Nairobi.</p>
        <a class="button button-light" href="<?= e(url('rooms.php')) ?>">Explore our rooms <span>↗</span></a>
    </div>
    <div class="hero-note">NAIROBI · KENYA</div>
</section>
<section class="booking-strip">
    <div class="container booking-strip-inner"><div><span class="eyebrow dark-eyebrow">PLAN YOUR STAY</span><h2>Find your perfect room</h2></div>
        <form class="search-form" action="<?= e(url('rooms.php')) ?>" method="get">
            <label>Check in<input type="date" name="check_in" min="<?= date('Y-m-d') ?>" required></label>
            <label>Check out<input type="date" name="check_out" min="<?= date('Y-m-d', strtotime('+1 day')) ?>" required></label>
            <label>Guests<select name="guests"><option value="1">1 guest</option><option value="2" selected>2 guests</option><option value="3">3 guests</option><option value="4">4 guests</option></select></label>
            <button class="button" type="submit">Search availability</button>
        </form>
    </div>
</section>
<section class="section container">
    <div class="section-heading"><div><p class="eyebrow dark-eyebrow">STAY A LITTLE LONGER</p><h2>Rooms made for unwinding.</h2></div><a class="text-link" href="<?= e(url('rooms.php')) ?>">View all rooms ↗</a></div>
    <div class="room-grid">
        <?php foreach ($rooms as $room): ?>
            <article class="room-card">
                <div class="room-visual room-visual-<?= (int)$room['id'] % 3 + 1 ?>"><img class="room-photo" src="<?= e(url('assets/images/' . room_image_filename((int)$room['room_type_id']))) ?>" alt="<?= e($room['type_name']) ?> room interior"><span><?= e(strtoupper($room['type_name'])) ?></span><b><?= e($room['room_number']) ?></b></div>
                <div class="room-card-body"><div class="room-meta"><span><?= (int)$room['capacity'] ?> guests · Floor <?= (int)$room['floor'] ?></span><strong><?= e(money($room['price_per_night'])) ?><small> / night</small></strong></div><h3><?= e($room['type_name']) ?> Room</h3><p><?= e($room['description']) ?></p><a class="text-link" href="<?= e(url('room.php?id=' . (int)$room['id'])) ?>">View room details ↗</a></div>
            </article>
        <?php endforeach; ?>
    </div>
</section>
<section class="experience-band"><div class="container experience-inner"><p class="eyebrow">THE ACACIA EXPERIENCE</p><h2>Good stays are made<br>of the little things.</h2><p>Easy reservations, comfortable rooms and a team that makes you feel welcome from check-in to check-out.</p><a class="button button-outline-light" href="<?= e(url('rooms.php')) ?>">Plan your stay</a></div></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
