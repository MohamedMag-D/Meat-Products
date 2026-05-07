<?php
/**
 * API لقراءة جميع السجلات
 */
require_once '../config.php';

// جلب جميع السجلات مرتبة من الأحدث
$sql = "SELECT * FROM shipments ORDER BY created_at DESC";
$result = $conn->query($sql);

$shipments = [];
while ($row = $result->fetch_assoc()) {
    $shipments[] = $row;
}

jsonResponse(true, '', $shipments);

$conn->close();
?>