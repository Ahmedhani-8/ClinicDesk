<?php
require_once __DIR__ . '/../core/Database.php';

$db = Database::getInstance();
$conn = $db->getConnection();

$specializations = [
    'General Practice', 'Cardiology', 'Dermatology',
    'Pediatrics', 'Orthopedics', 'Neurology',
    'Ophthalmology', 'ENT', 'Psychiatry',
];
foreach ($specializations as $spec) {
    $stmt = $conn->prepare('INSERT IGNORE INTO specializations (name) VALUES (?)');
    $stmt->bind_param('s', $spec);
    $stmt->execute();
    $stmt->close();
}

$seedUsers = [
    ['Admin', 'admin@clinic.local', 'Admin@1234', 'admin'],
];

foreach ($seedUsers as [$name, $email, $plain, $role]) {
    $password = password_hash($plain, PASSWORD_BCRYPT);
    $stmt = $conn->prepare('INSERT IGNORE INTO users (name, email, password, role) VALUES (?, ?, ?, ?)');
    $stmt->bind_param('ssss', $name, $email, $password, $role);
    $stmt->execute();
    $stmt->close();
}

echo "Seed completed.\n";
