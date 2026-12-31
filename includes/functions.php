<?php
declare(strict_types=1);

function e(?string $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function url(string $path = ''): string
{
    $base = APP_BASE_PATH;
    return $base . ($path !== '' ? '/' . ltrim($path, '/') : '/');
}

function redirect(string $path): never
{
    header('Location: ' . url($path));
    exit;
}

function current_user(): ?array
{
    return isset($_SESSION['user']) && is_array($_SESSION['user']) ? $_SESSION['user'] : null;
}

function is_logged_in(): bool
{
    return current_user() !== null;
}

function require_login(): void
{
    if (!is_logged_in()) {
        set_flash('info', 'Please sign in to continue with your reservation.');
        redirect('login.php');
    }
}

function require_admin(): void
{
    require_login();
    if ((current_user()['role'] ?? '') !== 'admin') {
        http_response_code(403);
        exit('403 Forbidden — administrator access required.');
    }
}

function set_flash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function get_flash(): ?array
{
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return is_array($flash) ? $flash : null;
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function verify_csrf(): void
{
    $submitted = $_POST['csrf_token'] ?? '';
    if (!is_string($submitted) || !hash_equals(csrf_token(), $submitted)) {
        http_response_code(419);
        exit('Your session token has expired. Refresh the page and try again.');
    }
}

function text_length(string $value): int
{
    if (function_exists('mb_strlen')) { return mb_strlen($value, 'UTF-8'); }
    preg_match_all('/./us', $value, $matches);
    return count($matches[0]);
}

function text_substr(string $value, int $start, int $length): string
{
    if (function_exists('mb_substr')) { return mb_substr($value, $start, $length, 'UTF-8'); }
    preg_match_all('/./us', $value, $matches);
    return implode('', array_slice($matches[0], $start, $length));
}

function safe_return_path(string $path, string $default = 'index.php'): string
{
    $path = trim($path);
    if (str_starts_with($path, 'room.php?') && !str_contains($path, '://') && !str_contains($path, '\\') && !str_contains($path, "\n")) {
        return $path;
    }
    return $default;
}

function money(float|int|string $amount): string
{
    return 'KES ' . number_format((float)$amount, 2);
}

function nights_between(string $checkIn, string $checkOut): int
{
    $start = new DateTimeImmutable($checkIn);
    $end = new DateTimeImmutable($checkOut);
    return (int)$start->diff($end)->days;
}

function valid_date_range(string $checkIn, string $checkOut): bool
{
    $start = DateTimeImmutable::createFromFormat('!Y-m-d', $checkIn);
    $end = DateTimeImmutable::createFromFormat('!Y-m-d', $checkOut);
    $today = new DateTimeImmutable('today');
    return $start !== false && $end !== false
        && $start->format('Y-m-d') === $checkIn
        && $end->format('Y-m-d') === $checkOut
        && $start >= $today
        && $end > $start;
}

function booking_reference(): string
{
    return 'AC' . date('ym') . '-' . strtoupper(bin2hex(random_bytes(3)));
}

function status_class(string $status): string
{
    return match ($status) {
        'confirmed', 'paid', 'checked_in' => 'status-success',
        'pending', 'unpaid' => 'status-warning',
        'cancelled', 'refunded', 'maintenance' => 'status-danger',
        'checked_out' => 'status-muted',
        default => 'status-muted',
    };
}
function room_image_filename(int $roomTypeId): string
{
    return match ($roomTypeId) {
        1 => 'classic-single.jpg',
        2 => 'deluxe-double.jpg',
        3 => 'family-suite.jpg',
        default => 'classic-single.jpg',
    };
}

