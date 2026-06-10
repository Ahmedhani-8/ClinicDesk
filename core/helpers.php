<?php
function redirect(string $url)
{
    header('Location: ' . $url);
    exit;
}

function sanitize(?string $value): string
{
    return trim((string) $value);
}

function formatDate(?string $value): string
{
    if (!$value) {
        return '';
    }

    return date('M d, Y', strtotime($value));
}

function formatTime(?string $value): string
{
    if (!$value) {
        return '';
    }

    return date('h:i A', strtotime($value));
}

function assetUrl(string $path): string
{
    return ASSETS_URL . ltrim($path, '/');
}

function flash(string $key, ?string $message = null)
{
    if ($message === null) {
        $m = $_SESSION['flash'][$key] ?? null;
        unset($_SESSION['flash'][$key]);
        return $m;
    }
    $_SESSION['flash'][$key] = $message;
}

function statusBadge(string $status): string
{
    $map = [
        'pending' => 'warning',
        'confirmed' => 'info',
        'completed' => 'success',
        'cancelled' => 'danger',
    ];
    $class = $map[$status] ?? 'secondary';
    return '<span class="badge badge-' . $class . '">' . htmlspecialchars($status, ENT_QUOTES, 'UTF-8') . '</span>';
}

function appointmentTimeSlots(): array
{
    $slots = [];
    for ($h = 9; $h <= 16; $h++) {
        foreach (['00', '30'] as $m) {
            if ($h === 16 && $m === '30') {
                break;
            }
            $slots[] = sprintf('%02d:%s:00', $h, $m);
        }
    }
    return $slots;
}

function validateImageUpload(array $file, int $maxBytes = MAX_AVATAR_BYTES): string|false|null
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
        return false;
    }

    if (($file['size'] ?? 0) > $maxBytes) {
        return false;
    }

    $info = @getimagesize($file['tmp_name']);
    if ($info === false) {
        return false;
    }

    $allowed = [
        IMAGETYPE_JPEG => 'jpg',
        IMAGETYPE_PNG => 'png',
    ];
    if (!isset($allowed[$info[2]])) {
        return false;
    }

    return $allowed[$info[2]];
}

function saveUploadedImage(array $file, string $destDir, string $prefix): string|false|null
{
    $ext = validateImageUpload($file);
    if ($ext === null) {
        return null;
    }
    if ($ext === false) {
        return false;
    }

    if (!is_dir($destDir)) {
        mkdir($destDir, 0755, true);
    }

    $filename = $prefix . '_' . bin2hex(random_bytes(8)) . '.' . $ext;
    $dest = rtrim($destDir, '/\\') . DIRECTORY_SEPARATOR . $filename;
    if (!move_uploaded_file($file['tmp_name'], $dest)) {
        return false;
    }

    return str_replace('\\', '/', $destDir . '/' . $filename);
}

function uploadPublicPath(string $absolutePath): string
{
    $normalized = str_replace('\\', '/', $absolutePath);
    $pos = strpos($normalized, 'public/');
    return $pos === false ? $normalized : substr($normalized, $pos);
}

function uploadUrl(?string $path): string
{
    if ($path === null || $path === '') {
        return '';
    }

    return 'index.php?page=file&action=avatar&path=' . rawurlencode($path);
}
