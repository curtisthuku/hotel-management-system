<?php
require_once __DIR__ . '/includes/bootstrap.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { redirect('my-bookings.php'); }
verify_csrf();
require_login();
$id = filter_input(INPUT_POST, 'booking_id', FILTER_VALIDATE_INT) ?: 0;
$stmt = db()->prepare("UPDATE bookings SET status = 'cancelled' WHERE id = ? AND user_id = ? AND status IN ('pending','confirmed') AND check_in > CURDATE()");
$stmt->execute([$id, current_user()['id']]);
set_flash($stmt->rowCount() ? 'success' : 'error', $stmt->rowCount() ? 'Your reservation has been cancelled.' : 'That reservation could not be cancelled.');
redirect('my-bookings.php');
