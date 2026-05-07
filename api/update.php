<?php
/**
 * API لتحديث سجل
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

// التحقق من البيانات المطلوبة
$required = ['branch', 'loading_date', 'product', 'production_date', 'quantity', 'unit', 'storage_type', 'car_number', 'quality_engineer'];

foreach ($required as $field) {
    if (empty($data[$field])) {
        jsonResponse(false, "الحقل $field مطلوب");
    }
}

// تنظيف البيانات
$id = intval($data['id']);
$branch = sanitize($conn, $data['branch']);
$loading_date = sanitize($conn, $data['loading_date']);
$product = sanitize($conn, $data['product']);
$production_date = sanitize($conn, $data['production_date']);
$quantity = floatval($data['quantity']);
$unit = sanitize($conn, $data['unit']);
$storage_type = sanitize($conn, $data['storage_type']);
$car_number = sanitize($conn, $data['car_number']);
$quality_engineer = sanitize($conn, $data['quality_engineer']);
$notes = isset($data['notes']) ? sanitize($conn, $data['notes']) : '';

// إعداد الاستعلام
$sql = "UPDATE shipments SET 
        branch = ?, 
        loading_date = ?, 
        product = ?, 
        production_date = ?, 
        quantity = ?, 
        unit = ?, 
        storage_type = ?, 
        car_number = ?, 
        quality_engineer = ?, 
        notes = ?
        WHERE id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param('ssssdsssssi', $branch, $loading_date, $product, $production_date, $quantity, $unit, $storage_type, $car_number, $quality_engineer, $notes, $id);

if ($stmt->execute()) {
    // جلب السجل المحدث
    $result = $conn->query("SELECT * FROM shipments WHERE id = $id");
    $shipment = $result->fetch_assoc();
    
    jsonResponse(true, 'تم تحديث السجل بنجاح', $shipment);
} else {
    jsonResponse(false, 'فشل في تحديث السجل: ' . $stmt->error);
}

$stmt->close();
$conn->close();
?>
