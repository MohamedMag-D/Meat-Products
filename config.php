<?php
/**
 * ملف إعدادات الاتصال بقاعدة البيانات
 * عدّل القيم حسب إعدادات الخادم المحلي
 */

// إعدادات قاعدة البيانات
$host = 'localhost';        // اسم الخادم
$username = 'root';         // اسم المستخدم
$password = '';             // كلمة المرور (فارغة في XAMPP)
$database = 'shipments_db'; // اسم قاعدة البيانات

// إنشاء الاتصال
$conn = new mysqli($host, $username, $password, $database);

// التحقق من الاتصال
if ($conn->connect_error) {
    die(json_encode([
        'success' => false,
        'message' => 'فشل الاتصال بقاعدة البيانات: ' . $conn->connect_error
    ]));
}

// ضبط ترميز الأحرف
$conn->set_charset('utf8mb4');

// دالة للتنظيف والحماية من الحقن
function sanitize($conn, $data) {
    return $conn->real_escape_string(trim($data));
}

// دالة لإرجاع JSON
function jsonResponse($success, $message = '', $data = null) {
    header('Content-Type: application/json; charset=utf-8');
    $response = ['success' => $success];
    if ($message) $response['message'] = $message;
    if ($data !== null) $response['data'] = $data;
    echo json_encode($response, JSON_UNESCAPED_UNICODE);
    exit;
}
?>
