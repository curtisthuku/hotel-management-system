<?php
require_once __DIR__ . '/includes/bootstrap.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { redirect('rooms.php'); }
verify_csrf();
require_login();
if ((current_user()['role'] ?? '') !== 'customer') { set_flash('error', 'Only customer accounts can make reservations.'); redirect('rooms.php'); }

$roomId = filter_input(INPUT_POST, 'room_id', FILTER_VALIDATE_INT) ?: 0;
$checkIn = trim((string)($_POST['check_in'] ?? ''));
$checkOut = trim((string)($_POST['check_out'] ?? ''));
$guests = filter_input(INPUT_POST, 'guests', FILTER_VALIDATE_INT) ?: 0;
$requests = trim((string)($_POST['special_requests'] ?? ''));
$requests = text_substr($requests, 0, 500);
if (!valid_date_range($checkIn, $checkOut)) { set_flash('error', 'Please choose valid check-in and check-out dates.'); redirect('room.php?id=' . $roomId); }

$pdo = db();
try {
    $pdo->beginTransaction();
    $roomStmt = $pdo->prepare("SELECT * FROM rooms WHERE id = ? AND status = 'available' FOR UPDATE");
    $roomStmt->execute([$roomId]);
    $room = $roomStmt->fetch();
    if (!$room || $guests < 1 || $guests > (int)$room['capacity']) {
        throw new RuntimeException('That room is not available for the selected number of guests.');
    }
    $overlap = $pdo->prepare("SELECT COUNT(*) FROM bookings WHERE room_id = ? AND status IN ('pending','confirmed','checked_in') AND check_in < ? AND check_out > ?");
    $overlap->execute([$roomId, $checkOut, $checkIn]);
    if ((int)$overlap->fetchColumn() > 0) {
        throw new RuntimeException('That room has just been reserved for overlapping dates. Please choose another room or dates.');
    }
    $nights = nights_between($checkIn, $checkOut);
    $total = $nights * (float)$room['price_per_night'];
    $insert = $pdo->prepare("INSERT INTO bookings (booking_reference, user_id, room_id, check_in, check_out, guests, nights, price_per_night, total_amount, status, payment_status, special_requests) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending', 'unpaid', ?)");
    $insert->execute([booking_reference(), current_user()['id'], $roomId, $checkIn, $checkOut, $guests, $nights, $room['price_per_night'], $total, $requests !== '' ? $requests : null]);
    $bookingId = (int)$pdo->lastInsertId();
    $pdo->commit();
    set_flash('success', 'Your reservation request has been saved. The hotel team can confirm it from the admin dashboard.');
    redirect('my-bookings.php');
} catch (Throwable $error) {
    if ($pdo->inTransaction()) { $pdo->rollBack(); }
    set_flash('error', $error instanceof RuntimeException ? $error->getMessage() : 'We could not complete your reservation. Please try again.');
    redirect('room.php?id=' . $roomId);
}
