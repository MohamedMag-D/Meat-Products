<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تحميل المراعي</title>
    
    <!-- Bootstrap RTL -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.rtl.min.css" rel="stylesheet">
    <!-- Custom Styles -->
    <link href="css/style.css" rel="stylesheet">
    <link rel="icon" type="image/png" href="Logo.png">
</head>
<body>
    <!-- Toast Container -->
    <div id="toastContainer" class="toast-container"></div>
    
    <!-- Header -->
    <header class="header">
        <div class="container">
            <h1>
                <i class="bi bi-truck"></i>
                تحميل منتجات اللحوم
            </h1>
            <p>تسجيل ومتابعة بيانات الشحنات</p>
        </div>
    </header>
    
    <!-- Main Content -->
    <main class="container py-4">
        <!-- نموذج الإدخال -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 id="formTitle">
                    <i class="bi bi-plus-circle"></i>
                    إضافة سجل جديد
                </h5>
            </div>
            <div class="card-body">
                <form id="shipmentForm">
                    <div class="row g-3">
                        <!-- الفرع -->
                        <div class="col-md-6 col-lg-4 col-xl-2">
                            <label class="form-label">الفرع <span class="required">*</span></label>
                            <select class="form-select" id="branch" required>
                                <option value="" hidden>اختر الفرع</option>
                                 <?php
                                    require_once 'config.php';
                                    $result = $conn->query("SELECT branch_name FROM branchs ORDER BY branch_name ASC");
                                    while ($row = $result->fetch_assoc()) {
                                        echo '<option value="' . htmlspecialchars($row['branch_name'], ENT_QUOTES, 'UTF-8') . '">' . htmlspecialchars($row['branch_name'], ENT_QUOTES, 'UTF-8') . '</option>';
                                    }
                                ?>
                            </select>
                            <div class="invalid-feedback">يجب اختيار الفرع</div>
                        </div>
                        
                        <!-- تاريخ التحميل -->
                        <div class="col-md-6 col-lg-4 col-xl-2">
                            <label class="form-label">تاريخ التحميل <span class="required">*</span></label>
                            <input type="date" class="form-control" id="loading_date" required>
                            <div class="invalid-feedback">يجب تحديد تاريخ التحميل</div>
                        </div>
                        
                        <!-- الصنف -->
                        <div class="col-md-6 col-lg-4 col-xl-2">
                            <label class="form-label">الصنف <span class="required">*</span></label>
                            <select class="form-select" id="product" required>
                                <option value="" hidden>اختر الصنف</option>
                                <?php
                                    require_once 'config.php';
                                    $result = $conn->query("SELECT product_name FROM products ORDER BY product_name ASC");
                                    while ($row = $result->fetch_assoc()) {
                                        echo '<option value="' . htmlspecialchars($row['product_name'], ENT_QUOTES, 'UTF-8') . '">' . htmlspecialchars($row['product_name'], ENT_QUOTES, 'UTF-8') . '</option>';
                                    }
                                ?>
                            </select>
                            <div class="invalid-feedback">يجب اختيار الصنف</div>
                        </div>
                        
                        <!-- تاريخ الإنتاج -->
                        <div class="col-md-6 col-lg-4 col-xl-2">
                            <label class="form-label">تاريخ الإنتاج <span class="required">*</span></label>
                            <input type="date" class="form-control" id="production_date" required>
                            <div class="invalid-feedback">يجب تحديد تاريخ الإنتاج</div>
                        </div>
                        
                        <!-- الكمية -->
                        <div class="col-md-6 col-lg-4 col-xl-2">
                            <label class="form-label">الكمية <span class="required">*</span></label>
                            <input type="number" class="form-control" id="quantity" min="0.01" step="0.01" placeholder="0" required>
                            <div class="invalid-feedback">يجب إدخال كمية صحيحة</div>
                        </div>
                        
                        <!-- الوحدة -->
                        <div class="col-md-6 col-lg-4 col-xl-2">
                            <label class="form-label">الوحدة <span class="required">*</span></label>
                            <select class="form-select" id="unit" required>
                                <option value="" hidden>اختر الوحدة</option>
                                <option>كرتونة</option>
                                <option>كيلو</option>
                            </select>
                            <div class="invalid-feedback">يجب اختيار الوحدة</div>
                        </div>
                        
                        <!-- نوع الحفظ -->
                        <div class="col-md-6 col-lg-4 col-xl-2">
                            <label class="form-label">نوع الحفظ <span class="required">*</span></label>
                            <select class="form-select" id="storage_type" required>
                                <option value="" hidden>اختر نوع الحفظ</option>
                                <option>تجميد</option>
                                <option>تبريد</option>
                            </select>
                            <div class="invalid-feedback">يجب اختيار نوع الحفظ</div>
                        </div>
                        
                        <!-- رقم السيارة -->
                        <div class="col-md-6 col-lg-4 col-xl-2">
                            <label class="form-label">رقم السيارة <span class="required">*</span></label>
                            <input type="text" class="form-control" id="car_number" placeholder="أدخل رقم السيارة" required>
                            <div class="invalid-feedback">يجب إدخال رقم السيارة</div>
                        </div>
                        
                        <!-- مهندس الجودة -->
                        <div class="col-md-6 col-lg-4 col-xl-2">
                            <label class="form-label">مهندس الجودة <span class="required">*</span></label>
                            <select class="form-select" id="quality_engineer" required>
                                <option value="" hidden>اختر المهندس</option>
                                <option value="م. محمود العلاف">م. محمود العلاف</option>
                                <option value="م. شحاتة خالد">م. شحاتة خالد</option>
                                <option value="م. مؤمن أيمن">م. مؤمن أيمن</option>
                                <option value="م. مصطفى محمود">م. مصطفى محمود</option>
                                <option value="م. محمد مجدي">م. محمد مجدي</option>
                                <option value="م. أحمد عبد العظيم">م. أحمد عبد العظيم</option>
                                <option value="م. محمد هاني">م. محمد هاني</option>
                                <option value="م. محمود جمال">م. محمود جمال</option>
                                <option value="م. أحمد عبد العال">م. أحمد عبد العال</option>
                                <option value="م. أحمد مجدي زادة">م. أحمد مجدي زادة</option>
                                <option value="م. محمد العطيفي">م. محمد العطيفي</option>
                                <option value="م. محمد شعبان">م. محمد شعبان</option>
                                <option value="م. محمود حسن">م. محمود حسن</option>
                            </select>
                            <div class="invalid-feedback">يجب اختيار مهندس الجودة</div>
                        </div>
                        
                        <!-- ملاحظات -->
                        <div class="col-12">
                            <label class="form-label">ملاحظات</label>
                            <textarea class="form-control" id="notes" rows="2" placeholder="أدخل أي ملاحظات إضافية..."></textarea>
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                        <button type="button" class="btn btn-outline-secondary" id="resetBtn" style="display: none;">
                            <i class="bi bi-x-lg me-1"></i> إلغاء
                        </button>
                        <button type="submit" class="btn btn-primary" id="submitBtn">
                            <i class="bi bi-floppy me-1"></i> حفظ
                        </button>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- شريط البحث -->
        <div class="search-box mb-4">
            <div class="row g-3">
                <div class="col-md-8">
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="bi bi-search"></i>
                        </span>
                        <input type="text" class="form-control" id="searchTerm" placeholder="ابحث هنا...">
                    </div>
                </div>
                <div class="col-md-4">
                    <select class="form-select" id="searchField">
                        <option value="all">كل الحقول</option>
                        <option value="branch">الفرع</option>
                        <option value="product">الصنف</option>
                        <option value="quality_engineer">مهندس الجودة</option>
                        <option value="car_number">رقم السيارة</option>
                        <option value="unit">الوحدة</option>
                        <option value="storage_type">نوع الحفظ</option>
                    </select>
                </div>
            </div>
        </div>
        
        <!-- Export PDF File Start -->
        <!-- شريط الفلاتر والتصدير -->
        <div class="card mb-3">
            <div class="card-body py-2">
                <div class="row g-2 align-items-end">
                    <!-- من تاريخ -->
                    <div class="col-md-2">
                        <label class="form-label small mb-1">من تاريخ</label>
                        <input type="date" class="form-control form-control-sm" id="dateFrom" name="date_from">
                    </div>
                    <!-- إلى تاريخ -->
                    <div class="col-md-2">
                        <label class="form-label small mb-1">إلى تاريخ</label>
                        <input type="date" class="form-control form-control-sm" id="dateTo" name="date_to">
                    </div>
                    <!-- الفرع -->
                    <div class="col-md-2">
                        <label class="form-label small mb-1">الفرع</label>
                        <select class="form-select form-select-sm" id="filterBranch" name="branch">
                            <option value="">الكل</option>
                            <?php
                                $result = $conn->query("SELECT branch_name FROM branchs ORDER BY branch_name ASC");
                                while ($row = $result->fetch_assoc()) {
                                    echo '<option value="' . htmlspecialchars($row['branch_name'], ENT_QUOTES, 'UTF-8') . '">' . htmlspecialchars($row['branch_name'], ENT_QUOTES, 'UTF-8') . '</option>';
                                }
                            ?>
                        </select>
                    </div>
                    <!-- الصنف -->
                    <div class="col-md-2">
                        <label class="form-label small mb-1">الصنف</label>
                        <select class="form-select form-select-sm" id="filterProduct" name="product">
                            <option value="">الكل</option>
                            <?php
                                $result = $conn->query("SELECT product_name FROM products ORDER BY product_name ASC");
                                while ($row = $result->fetch_assoc()) {
                                    echo '<option value="' . htmlspecialchars($row['product_name'], ENT_QUOTES, 'UTF-8') . '">' . htmlspecialchars($row['product_name'], ENT_QUOTES, 'UTF-8') . '</option>';
                                }
                            ?>
                        </select>
                    </div>
                    <!-- زر التصدير -->
                    <div class="col-md-2 col-lg-4 text-start">
                        <button type="button" class="btn btn-success btn-sm" id="exportPdfBtn">
                            <i class="bi bi-file-earmark-pdf me-1"></i>
                            تصدير PDF
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <!-- جدول البيانات -->
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5>
                    <i class="bi bi-box-seam"></i>
                    سجلات الشحنات
                </h5>
                <span class="badge badge-count" id="recordCount">0</span>
            </div>
            <div class="card-body p-0">
                <!-- حالة التحميل -->
                <div id="loadingSpinner" class="loading">
                    <div class="spinner-border mb-2" role="status"></div>
                    <span>جاري تحميل البيانات...</span>
                </div>
                
                <!-- الجدول -->
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>الفرع</th>
                                <th>تاريخ التحميل</th>
                                <th>الصنف</th>
                                <th>تاريخ الإنتاج</th>
                                <th class="text-center">الكمية</th>
                                <th>الوحدة</th>
                                <th>نوع الحفظ</th>
                                <th>رقم السيارة</th>
                                <th>مهندس الجودة</th>
                                <th>ملاحظات</th>
                                <th class="text-center" style="width: 100px;">الإجراءات</th>
                            </tr>
                        </thead>
                        <tbody id="shipmentsTableBody">
                            <!-- سيتم ملؤها بـ JavaScript -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>
    
    <!-- Footer -->
    <footer class="footer">
        <div class="container text-center">
            Marai by Mohamed Magdy&copy; <?php echo date('Y'); ?>
        </div>
    </footer>
    
    <!-- مودال تأكيد الحذف -->
    <div class="modal fade" id="deleteModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        تأكيد الحذف
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>هل أنت متأكد من حذف هذا السجل؟</p>
                    <p class="text-muted small">لا يمكن التراجع عن هذا الإجراء.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">إلغاء</button>
                    <button type="button" class="btn btn-danger" id="confirmDeleteBtn">حذف</button>
                </div>
            </div>
        </div>
    </div>
    
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <!-- Bootstrap Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Select2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <!-- Custom JavaScript -->
    <script src="js/app.js"></script>
</body>
</html>
