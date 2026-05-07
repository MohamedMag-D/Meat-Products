<?php
/**
 * تصدير PDF مع الفلاتر باستخدام TCPDF
 * Export filtered report to PDF using TCPDF
 */

// منع أي مخرجات قبل PDF
ob_start();

// اتصال قاعدة البيانات
require_once '../config.php';

// تحميل مكتبة TCPDF
require_once '../vendor/tcpdf/tcpdf.php';

// @var mysqli $conn 
if (!isset($conn) || !($conn instanceof mysqli)) {
    http_response_code(500);
    exit('Database connection not initialized.');
}

// FIX: avoid Arabic encoding issues
$conn->set_charset('utf8mb4');

// ========= استلام الفلاتر =========
$dateFrom = isset($_GET['date_from']) ? trim($_GET['date_from']) : '';
$dateTo = isset($_GET['date_to']) ? trim($_GET['date_to']) : '';
$branch = isset($_GET['branch']) ? trim($_GET['branch']) : '';
$product = isset($_GET['product']) ? trim($_GET['product']) : '';
$term = isset($_GET['term']) ? trim($_GET['term']) : '';
$isValidDate = function(string $d): bool {
    // YYYY-MM-DD
    return (bool)preg_match('/^\d{4}-\d{2}-\d{2}$/', $d);
};

if ($dateFrom !== '' && !$isValidDate($dateFrom)) $dateFrom = '';
if ($dateTo   !== '' && !$isValidDate($dateTo))   $dateTo = '';
if ($dateFrom !== '' && $dateTo !== '' && $dateFrom > $dateTo) {
    // safeguard against broken ranges
    $tmp = $dateFrom; $dateFrom = $dateTo; $dateTo = $tmp;
}

// ========= بناء استعلام SQL =========
$sql = "SELECT * FROM shipments WHERE 1=1";
$params = [];
$types = '';

if ($dateFrom !== '') {
    $sql .= " AND loading_date >= ?";
    $params[] = $dateFrom;
    $types .= "s";
}
if ($dateTo !== '') {
    $sql .= " AND loading_date < DATE_ADD(?, INTERVAL 1 DAY)";
    $params[] = $dateTo;
    $types .= "s";
}

if ($branch !== '') {
    $sql .= " AND branch = ?";
    $params[] = $branch;
    $types .= "s";
}

if ($product !== '') {
    $sql .= " AND product = ?";
    $params[] = $product;
    $types .= "s";
}

if ($term !== '') {
    $like = "%{$term}%";
    $sql .= " AND (branch LIKE ? OR product LIKE ? OR quality_engineer LIKE ? OR car_number LIKE ? OR notes LIKE ?)";
    array_push($params, $like, $like, $like, $like, $like);
    $types .= "sssss";
}


$sql .= " ORDER BY loading_date DESC";

// تنفيذ الاستعلام
$stmt = $conn->prepare($sql);
if (!$stmt) {
    http_response_code(500);
    exit("SQL prepare failed: " . $conn->error);
}

if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}

if (!$stmt->execute()) {
    http_response_code(500);
    exit("SQL execute failed: " . $stmt->error);
}

$result = $stmt->get_result();
$shipments = [];
while ($row = $result->fetch_assoc()) $shipments[] = $row;
$stmt->close();

// ========= إنشاء PDF =========
class MYPDF extends TCPDF {
    public function Header() {
        // Logo
        $logo = dirname(__FILE__) . '/../Logo.png';
        if (file_exists($logo)) {
            $this->Image($logo, 160, 8, 40, '', 'PNG');
        }
        
        // عنوان التقرير
        $this->SetFont('dejavusans', 'B', 18);
        $this->SetTextColor(46, 125, 50);
        $this->Cell(0, 15, 'تقرير الشحنات', 0, 1, 'R');
        
        $this->SetFont('dejavusans', '', 10);
        $this->SetTextColor(100, 100, 100);
        $this->Cell(0, 5, 'تاريخ التقرير: ' . date('Y-m-d'), 0, 1, 'R');
        
        $this->Ln(5);
    }
    
    public function Footer() {
        $this->SetY(-15);
        $this->SetFont('dejavusans', 'I', 8);
        $this->SetTextColor(128, 128, 128);
        $this->Cell(0, 10, 'Page ' . $this->getAliasNumPage() . ' From ' . $this->getAliasNbPages(), 0, 0, 'C');
    }
}

// إنشاء PDF
$pdf = new MYPDF('L', 'mm', 'A4', true, 'UTF-8', false);

// إعدادات PDF
$pdf->SetCreator('نظام الشحنات');
$pdf->SetAuthor('Almarai');
$pdf->SetTitle('تقرير الشحنات');
$pdf->SetSubject('تقرير الشحنات المفلترة');

// إعدادات RTL للعربية
$pdf->setRTL(true);
$pdf->SetFont('dejavusans', '', 10);

// إعدادات الصفحة
$pdf->SetMargins(10, 40, 10);
$pdf->SetHeaderMargin(10);
$pdf->SetFooterMargin(10);
$pdf->SetAutoPageBreak(true, 20);
$pdf->AddPage();

// ========= عرض الفلاتر المحددة =========
$pdf->SetFont('dejavusans', 'B', 11);
$pdf->SetTextColor(46, 125, 50);
$pdf->Cell(0, 8, 'الفلاتر المحددة:', 0, 1, 'R');

$pdf->SetFont('dejavusans', '', 10);
$pdf->SetTextColor(0, 0, 0);

$filterText = '';
if (!empty($dateFrom)) $filterText .= "من تاريخ: $dateFrom | ";
if (!empty($dateTo)) $filterText .= "إلى تاريخ: $dateTo | ";
if (!empty($branch)) $filterText .= "الفرع: $branch | ";
if (!empty($product)) $filterText .= "الصنف: $product | ";
if (!empty($term)) $filterText .= "بحث: $term | ";

if (empty($filterText)) {
    $filterText = 'جميع السجلات (بدون فلتر)';
} else {
    $filterText = rtrim($filterText, ' | ');
}

$pdf->MultiCell(0, 6, $filterText, 0, 'R');
$pdf->Ln(5);

// عدد السجلات
$pdf->SetFont('dejavusans', 'B', 10);
$pdf->Cell(0, 6, 'عدد السجلات: ' . count($shipments), 0, 1, 'R');
$pdf->Ln(3);

// ========= رسم الجدول =========
// عناوين الأعمدة
$headers = ['الفرع', 'تاريخ التحميل', 'الصنف', 'تاريخ الإنتاج', 'الكمية', 'الوحدة', 'نوع الحفظ', 'رقم السيارة', 'مهندس الجودة', 'ملاحظات'];
$colWidths = [25, 25, 35, 25, 18, 18, 20, 25, 35, 51];

// دالة لرسم رأس الجدول
function drawTableHeader($pdf, $colWidths, $headers) {
    $pdf->SetFillColor(46, 125, 50);
    $pdf->SetTextColor(255, 255, 255);
    $pdf->SetFont('dejavusans', 'B', 9);
    
    for ($i = 0; $i < count($headers); $i++) {
        $pdf->Cell($colWidths[$i], 8, $headers[$i], 1, 0, 'C', true);
    }
    $pdf->Ln();
    
    $pdf->SetTextColor(0, 0, 0);
    $pdf->SetFont('dejavusans', '', 8);
}

// رسم رأس الجدول
drawTableHeader($pdf, $colWidths, $headers);

// إعدادات للتحقق من الصفحات
$pageHeight = $pdf->getPageHeight();
$bottomMargin = 25;
$rowHeight = 7;
$fill = false;

// رسم صفوف البيانات
foreach ($shipments as $row) {
    // التحقق من الحاجة لصفحة جديدة
    $currentY = $pdf->GetY();
    if ($currentY + $rowHeight > $pageHeight - $bottomMargin) {
        $pdf->AddPage();
        drawTableHeader($pdf, $colWidths, $headers);
    }
    
    // تناوب ألوان الصفوف
    if ($fill) {
        $pdf->SetFillColor(240, 248, 240);
    } else {
        $pdf->SetFillColor(255, 255, 255);
    }
    
    $pdf->Cell($colWidths[0], $rowHeight, $row['branch'], 1, 0, 'C', true);
    $pdf->Cell($colWidths[1], $rowHeight, $row['loading_date'], 1, 0, 'C', true);
    $pdf->Cell($colWidths[2], $rowHeight, $row['product'], 1, 0, 'C', true);
    $pdf->Cell($colWidths[3], $rowHeight, $row['production_date'], 1, 0, 'C', true);
    $pdf->Cell($colWidths[4], $rowHeight, $row['quantity'], 1, 0, 'C', true);
    $pdf->Cell($colWidths[5], $rowHeight, $row['unit'], 1, 0, 'C', true);
    $pdf->Cell($colWidths[6], $rowHeight, $row['storage_type'], 1, 0, 'C', true);
    $pdf->Cell($colWidths[7], $rowHeight, $row['car_number'], 1, 0, 'C', true);
    $pdf->Cell($colWidths[8], $rowHeight, $row['quality_engineer'], 1, 0, 'C', true);
    
    // الملاحظات - قص النص الطويل
    $notes = mb_strlen($row['notes']) > 25 ? mb_substr($row['notes'], 0, 25) . '...' : $row['notes'];
    $pdf->Cell($colWidths[9], $rowHeight, $notes, 1, 0, 'C', true);
    
    $pdf->Ln();
    $fill = !$fill;
}

// إذا لا توجد بيانات
if (count($shipments) == 0) {
    $pdf->SetFillColor(255, 255, 200);
    $pdf->Cell(array_sum($colWidths), 10, 'لا توجد سجلات مطابقة للفلاتر المحددة', 1, 1, 'C', true);
}

// ========= إخراج PDF =========
ob_end_clean();
$pdf->Output(' تحميل مراعي' . date('Y-m-d') . '.pdf', 'D');
exit;
?>
