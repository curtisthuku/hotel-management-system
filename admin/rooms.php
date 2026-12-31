<?php
require_once dirname(__DIR__) . '/includes/bootstrap.php';
require_admin();
$pageTitle = 'Manage Rooms';
$pdo = db();
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = (string)($_POST['action'] ?? '');
    if ($action === 'toggle') {
        $id = filter_input(INPUT_POST, 'room_id', FILTER_VALIDATE_INT) ?: 0;
        $pdo->prepare("UPDATE rooms SET status = IF(status='available','maintenance','available') WHERE id = ?")->execute([$id]);
        set_flash('success', 'Room status updated.');
        redirect('admin/rooms.php');
    }
    if ($action === 'save') {
        $id = filter_input(INPUT_POST, 'room_id', FILTER_VALIDATE_INT) ?: 0;
        $roomNumber = strtoupper(trim((string)($_POST['room_number'] ?? '')));
        $typeId = filter_input(INPUT_POST, 'room_type_id', FILTER_VALIDATE_INT) ?: 0;
        $floor = filter_input(INPUT_POST, 'floor', FILTER_VALIDATE_INT);
        $capacity = filter_input(INPUT_POST, 'capacity', FILTER_VALIDATE_INT);
        $price = filter_var($_POST['price_per_night'] ?? null, FILTER_VALIDATE_FLOAT);
        $description = trim((string)($_POST['description'] ?? ''));
        if (!preg_match('/^[A-Z0-9-]{1,12}$/', $roomNumber)) { $errors[] = 'Room number may contain letters, numbers and hyphens only.'; }
        if ($typeId < 1 || $floor === false || $floor === null || $floor < 0 || $capacity === false || $capacity === null || $capacity < 1 || $capacity > 10 || $price === false || $price <= 0) { $errors[] = 'Enter valid room type, floor, capacity and nightly price.'; }
        if (text_length($description) > 500) { $errors[] = 'Room description must be 500 characters or fewer.'; }
        if (!$errors) {
            try {
                if ($id) {
                    $stmt = $pdo->prepare('UPDATE rooms SET room_number=?, room_type_id=?, floor=?, capacity=?, price_per_night=?, description=? WHERE id=?');
                    $stmt->execute([$roomNumber, $typeId, $floor, $capacity, $price, $description, $id]);
                } else {
                    $stmt = $pdo->prepare("INSERT INTO rooms (room_number, room_type_id, floor, capacity, price_per_night, description, status) VALUES (?, ?, ?, ?, ?, ?, 'available')");
                    $stmt->execute([$roomNumber, $typeId, $floor, $capacity, $price, $description]);
                }
                set_flash('success', $id ? 'Room details updated.' : 'Room added successfully.');
                redirect('admin/rooms.php');
            } catch (PDOException $e) { $errors[] = $e->getCode() === '23000' ? 'That room number is already in use.' : 'Could not save the room.'; }
        }
    }
}
$types = $pdo->query('SELECT id, name FROM room_types ORDER BY name')->fetchAll();
$editId = filter_input(INPUT_GET, 'edit', FILTER_VALIDATE_INT) ?: 0;
$editRoom = null;
if ($editId) { $st = $pdo->prepare('SELECT * FROM rooms WHERE id=?'); $st->execute([$editId]); $editRoom = $st->fetch(); }
$rooms = $pdo->query('SELECT r.*, rt.name AS type_name FROM rooms r JOIN room_types rt ON rt.id=r.room_type_id ORDER BY r.room_number')->fetchAll();
require dirname(__DIR__) . '/includes/header.php';
?>
<section class="page-hero admin-hero"><div class="container"><p class="eyebrow">HOTEL OPERATIONS</p><h1>Room management</h1><p>Add rooms, update room details and mark rooms under maintenance.</p></div></section>
<section class="container section admin-section"><nav class="admin-nav"><a href="<?= e(url('admin/index.php')) ?>">Overview</a><a class="active" href="<?= e(url('admin/rooms.php')) ?>">Rooms</a><a href="<?= e(url('admin/bookings.php')) ?>">Reservations</a><a href="<?= e(url('admin/customers.php')) ?>">Customers</a></nav>
<?php if ($errors): ?><div class="alert alert-error"><ul><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<div class="admin-content-grid"><div><div class="section-heading"><div><p class="eyebrow dark-eyebrow">INVENTORY</p><h2>All rooms</h2></div><span class="result-count"><?= count($rooms) ?> rooms</span></div><div class="table-wrap"><table><thead><tr><th>Room</th><th>Type</th><th>Capacity</th><th>Rate</th><th>Status</th><th>Actions</th></tr></thead><tbody><?php foreach ($rooms as $room): ?><tr><td><strong><?= e($room['room_number']) ?></strong><small class="table-sub">Floor <?= (int)$room['floor'] ?></small></td><td><?= e($room['type_name']) ?></td><td><?= (int)$room['capacity'] ?></td><td><?= e(money($room['price_per_night'])) ?></td><td><span class="status-pill <?= e(status_class($room['status'])) ?>"><?= e(ucfirst($room['status'])) ?></span></td><td class="actions-cell"><a class="table-action" href="<?= e(url('admin/rooms.php?edit=' . (int)$room['id'])) ?>">Edit</a><form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="toggle"><input type="hidden" name="room_id" value="<?= (int)$room['id'] ?>"><button class="table-action" type="submit"><?= $room['status'] === 'available' ? 'Maintenance' : 'Activate' ?></button></form></td></tr><?php endforeach; ?></tbody></table></div></div>
<aside class="admin-form-card"><p class="eyebrow dark-eyebrow"><?= $editRoom ? 'UPDATE INVENTORY' : 'NEW INVENTORY' ?></p><h2><?= $editRoom ? 'Edit room' : 'Add a room' ?></h2><form method="post" class="stack-form"><?= csrf_field() ?><input type="hidden" name="action" value="save"><input type="hidden" name="room_id" value="<?= (int)($editRoom['id'] ?? 0) ?>"><label>Room number<input name="room_number" maxlength="12" value="<?= e($editRoom['room_number'] ?? '') ?>" placeholder="e.g. 301" required></label><label>Room type<select name="room_type_id" required><?php foreach ($types as $type): ?><option value="<?= (int)$type['id'] ?>" <?= (int)($editRoom['room_type_id'] ?? 0) === (int)$type['id'] ? 'selected' : '' ?>><?= e($type['name']) ?></option><?php endforeach; ?></select></label><div class="form-row"><label>Floor<input type="number" name="floor" min="0" max="50" value="<?= e((string)($editRoom['floor'] ?? '1')) ?>" required></label><label>Capacity<input type="number" name="capacity" min="1" max="10" value="<?= e((string)($editRoom['capacity'] ?? '2')) ?>" required></label></div><label>Price per night (KES)<input type="number" name="price_per_night" min="1" step="0.01" value="<?= e((string)($editRoom['price_per_night'] ?? '8500')) ?>" required></label><label>Description<textarea name="description" rows="3" maxlength="500"><?= e($editRoom['description'] ?? '') ?></textarea></label><button class="button button-block" type="submit"><?= $editRoom ? 'Save changes' : 'Add room' ?></button><?php if ($editRoom): ?><a class="clear-link center-link" href="<?= e(url('admin/rooms.php')) ?>">Cancel edit</a><?php endif; ?></form></aside></div></section>
<?php require dirname(__DIR__) . '/includes/footer.php'; ?>
