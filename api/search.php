<?php
/**
 * API للبحث في السجلات
 * MODIFIED: Added date range filter support
 */
require_once '../config.php';

// استلام معاملات البحث
$term = isset($_GET['term']) ? sanitize($conn, $_GET['term']) : '';
$field = isset($_GET['field']) ? sanitize($conn, $_GET['field']) : 'all';
$dateFrom = isset($_GET['date_from']) ? $_GET['date_from'] : '';
$dateTo = isset($_GET['date_to']) ? $_GET['date_to'] : '';
$branch = isset($_GET['branch']) ? sanitize($conn, $_GET['branch']) : '';
$product = isset($_GET['product']) ? sanitize($conn, $_GET['product']) : '';

// بناء استعلام البحث
$sql = "SELECT * FROM shipments WHERE 1=1";
$params = [];
$types = '';

if (!empty($term)) {
    $searchTerm = "%$term%";
    
    if ($field === 'all') {
        $sql .= " AND (
            branch LIKE ? OR 
            product LIKE ? OR 
            quality_engineer LIKE ? OR 
            car_number LIKE ? OR 
            unit LIKE ? OR 
            storage_type LIKE ? OR 
            notes LIKE ?
        )";
        $params = array_merge($params, [$searchTerm, $searchTerm, $searchTerm, $searchTerm, $searchTerm, $searchTerm, $searchTerm]);
        $types .= 'sssssss';

        // Date range filter
        if (!empty($dateFrom)) {
            $sql .= " AND loading_date >= ?";
            $params[] = $dateFrom;
            $types .= 's';
        }

        if (!empty($dateTo)) {
            $sql .= " AND loading_date <= ?";
            $params[] = $dateTo;
            $types .= 's';
        }

        // Branch filter
        if (!empty($branch)) {
            $sql .= " AND branch = ?";
            $params[] = $branch;
            $types .= 's';
        }

        // Product filter
        if (!empty($product)) {
            $sql .= " AND product = ?";
            $params[] = $product;
            $types .= 's';
        }
    } else {
        // التحقق من أن الحقل صالح
        $allowedFields = ['branch', 'product', 'quality_engineer', 'car_number', 'unit', 'storage_type'];
        if (!in_array($field, $allowedFields)) {
            jsonResponse(false, 'حقل بحث غير صالح');
        }
        
        $sql .= " AND $field LIKE ?";
        $params[] = $searchTerm;
        $types .= 's';
        
    }
}

$sql .= " ORDER BY created_at DESC";

$stmt = $conn->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();

$shipments = [];
while ($row = $result->fetch_assoc()) {
    $shipments[] = $row;
}

jsonResponse(true, '', $shipments);

$stmt->close();
$conn->close();
?>
