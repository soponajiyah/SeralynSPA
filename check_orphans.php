<?php
$dsn = 'mysql:host=127.0.0.1;port=3306;dbname=seralyn_db;charset=utf8mb4';
$pdo = new PDO($dsn, 'root', '', [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

// 1) reservation_items whose reservation_id does not exist in reservations
$orphanedItems = $pdo->query("SELECT ri.* FROM reservation_items ri LEFT JOIN reservations r ON r.reservation_id = ri.reservation_id WHERE r.reservation_id IS NULL")->fetchAll();
echo 'reservation_items with missing reservation_id: ' . count($orphanedItems) . "\n";

// 2) reservations whose schedule_id does not exist in schedules
$orphanedRes = $pdo->query("SELECT r.* FROM reservations r LEFT JOIN schedules s ON s.schedule_id = r.schedule_id WHERE s.schedule_id IS NULL")->fetchAll();
echo 'reservations with missing schedule_id: ' . count($orphanedRes) . "\n";

// 3) reservation_items whose treatment_id does not exist in treatments
$orphanedTreat = $pdo->query("SELECT ri.* FROM reservation_items ri LEFT JOIN treatments t ON t.treatment_id = ri.treatment_id WHERE t.treatment_id IS NULL")->fetchAll();
echo 'reservation_items with missing treatment_id: ' . count($orphanedTreat) . "\n";

// 4) schedules whose room_id does not exist in rooms
$orphanedSched = $pdo->query("SELECT s.* FROM schedules s LEFT JOIN rooms rm ON rm.room_id = s.room_id WHERE rm.room_id IS NULL")->fetchAll();
echo 'schedules with missing room_id: ' . count($orphanedSched) . "\n";
