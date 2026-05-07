<?php
/**
 * API لحذف سجل
 */
require_once '../config.php';

// التحقق من طريقة الطلب
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(false, 'طريقة طلب غير صحيحة');
}

// استلام البيانات
$data = json_decode(file_get_contents('php://input'), true);

// التحقق من وجود ID
if (empty($data['id'])) {
    jsonResponse(false, 'معرف السجل مطلوب');
}

$id = intval($data['id']);

// حذف السجل
$sql = "DELETE FROM shipments WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $id);

if ($stmt->execute()) {
    if ($stmt->affected_rows > 0) {
        jsonResponse(true, 'تم حذف السجل بنجاح');
    } else {
        jsonResponse(false, 'السجل غير موجود');
    }
} else {
    jsonResponse(false, 'فشل في حذف السجل: ' . $stmt->error);
}

$stmt->close();
$conn->close();
?>
