<?php
// Test script: generate a small PNG, save to uploads, and set as avatar for the first doctor user.
require_once __DIR__ . '/../core/Database.php';

$destDir = __DIR__ . '/../public/uploads/avatars';
if (!is_dir($destDir)) mkdir($destDir, 0777, true);

// A tiny 64x64 PNG placeholder (base64)
$base64 = 'iVBORw0KGgoAAAANSUhEUgAAAEAAAABACAYAAACqaXHeAAABFklEQVR4nO3XsQ0AIBAEQfb/6d2hGQwQkq3lLlj1mT2bNmyZMmTZs2bNmzZs2bNmzZs2bNmzZs2bNn2l6k7gQAAAAAAAAAAAAAA8I8Fv4j+g4Qw0w4Qw0w4Qw0w4Qw0w4Qw0w4Qw0w4Qw0w4Qw0w4Qw0w4Qw0w4Qw0w4Qw0w4Qw0w4Qw0w4Qw0w4Qw0w4Qw0w4Qw0w4Qw0w4Qw0w4Qw0w4Qw0w4Qw0w4Qw0w4Qw0w4Qw0w4Qw0w4Qw0w4Qw0w4Qw0w4Qw0w4Qw0w4Qw0w4Qw0w4Qw0w4Qw0w4Qw0w4Qw0w4Qz2A0I3xkKAm8cAAAAASUVORK5CYII=';
$filename = 'doctor_test_' . bin2hex(random_bytes(6)) . '.png';
$path = $destDir . '/' . $filename;
file_put_contents($path, base64_decode($base64));
$rel = 'public/uploads/avatars/' . $filename;

$db = Database::getInstance();
// find a user with role doctor
$res = $db->query('SELECT id,email FROM users WHERE role = ?', 's', ['doctor']);
if ($res instanceof mysqli_result) {
    $row = $res->fetch_assoc();
    $res->free();
} else {
    echo "No doctor user found or query failed\n";
    exit(1);
}
if (empty($row['id'])) {
    echo "No doctor user found\n";
    exit(1);
}
$uid = (int) $row['id'];
$db->query('UPDATE users SET avatar = ? WHERE id = ?', 'si', [$rel, $uid]);

echo "Wrote image to: $rel\n";
echo "Updated user id: $uid (" . ($row['email'] ?? '') . ")\n";
exit(0);
