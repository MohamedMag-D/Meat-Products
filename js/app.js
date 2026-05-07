/**
 * نظام إدارة الشحنات - JavaScript/jQuery
 * MODIFIED: Fixed PDF export and restructured code
 */

$(document).ready(function() {
    // تفعيل Select2 على القوائم المنسدلة
    initSelect2();
    
    // تحميل البيانات عند بدء الصفحة
    loadShipments();
    
    // إرسال النموذج
    $('#shipmentForm').on('submit', handleFormSubmit);
    
    // البحث الفوري
    $('#searchTerm, #searchFieldو #dateFrom, #dateTo, #filterBranch, #filterProduct').on('input change', debounce(handleSearch, 300));
    
    // فلتر التاريخ
    $('#dateFrom, #dateTo').on('change', debounce(handleSearch, 300));
    
    // إعادة تعيين النموذج
    $('#resetBtn').on('click', resetForm);
    
    // تأكيد الحذف
    $('#confirmDeleteBtn').on('click', handleDelete);
    
    // ========= MODIFIED: PDF Export Button =========
    $('#exportPdfBtn').on('click', exportToPdf);
});

// تفعيل Select2 على القوائم المنسدلة
function initSelect2() {
    $('.form-select').select2({
        theme: 'bootstrap-5',
        dir: 'rtl',
        language: {
            noResults: function() {
                return 'لا توجد نتائج';
            },
            searching: function() {
                return 'جاري البحث...';
            }
        },
        allowClear: false,
        width: '100%'
    });
    
    $('#branch, #product').on('select2:open', function() {
        document.querySelector('.select2-search__field').focus();
    });
    
    $(document).on('focus', '.select2-selection', function() {
        $(this).closest('.select2-container').siblings('select').select2('open');
    });
}

// متغيرات عامة
let editingId = null;
let deleteId = null;

// ========================================
// دوال CRUD
// ========================================

function loadShipments() {
    showLoading(true);
    
    $.ajax({
        url: 'api/read.php',
        method: 'GET',
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                renderTable(response.data);
            } else {
                showToast('خطأ في تحميل البيانات', 'error');
            }
        },
        error: function() {
            showToast('فشل الاتصال بالخادم', 'error');
        },
        complete: function() {
            showLoading(false);
        }
    });
}

function handleFormSubmit(e) {
    e.preventDefault();
    
    if (!validateForm()) return;
    
    const formData = getFormData();
    const url = editingId ? 'api/update.php' : 'api/create.php';
    
    if (editingId) {
        formData.id = editingId;
    }
    
    setSubmitLoading(true);
    
    $.ajax({
        url: url,
        method: 'POST',
        contentType: 'application/json',
        data: JSON.stringify(formData),
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                showToast(editingId ? 'تم تحديث السجل بنجاح' : 'تم إضافة السجل بنجاح', 'success');
                resetForm();
                loadShipments();
            } else {
                showToast(response.message || 'حدث خطأ', 'error');
            }
        },
        error: function() {
            showToast('فشل الاتصال بالخادم', 'error');
        },
        complete: function() {
            setSubmitLoading(false);
        }
    });
}

function editShipment(id) {
    const row = $(`tr[data-id="${id}"]`);
    
    editingId = id;
    
    $('#branch').val(row.data('branch')).trigger('change');
    $('#loading_date').val(row.data('loading_date'));
    $('#product').val(row.data('product')).trigger('change');
    $('#production_date').val(row.data('production_date'));
    $('#quantity').val(row.data('quantity'));
    $('#unit').val(row.data('unit')).trigger('change');
    $('#storage_type').val(row.data('storage_type')).trigger('change');
    $('#car_number').val(row.data('car_number'));
    $('#quality_engineer').val(row.data('quality_engineer')).trigger('change');
    $('#notes').val(row.data('notes') || '');
    
    $('#formTitle').html('<i class="bi bi-pencil-square me-2"></i>تعديل السجل');
    $('#submitBtn').html('<i class="bi bi-check-lg me-1"></i> تحديث');
    $('#resetBtn').show();
    
    $('html, body').animate({ scrollTop: 0 }, 'smooth');
}

function confirmDelete(id) {
    deleteId = id;
    $('#deleteModal').modal('show');
}

function handleDelete() {
    if (!deleteId) return;
    
    $('#confirmDeleteBtn').prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span> جاري الحذف...');
    
    $.ajax({
        url: 'api/delete.php',
        method: 'POST',
        contentType: 'application/json',
        data: JSON.stringify({ id: deleteId }),
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                showToast('تم حذف السجل بنجاح', 'success');
                $('#deleteModal').modal('hide');
                loadShipments();
            } else {
                showToast(response.message || 'حدث خطأ', 'error');
            }
        },
        error: function() {
            showToast('فشل الاتصال بالخادم', 'error');
        },
        complete: function() {
            deleteId = null;
            $('#confirmDeleteBtn').prop('disabled', false).html('حذف');
        }
    });
}

// البحث
function handleSearch() {
    const term = $('#searchTerm').val().trim();
    const field = $('#searchField').val();
    const dateFrom = $('#dateFrom').val();
    const dateTo = $('#dateTo').val();
    const branch = $('#filterBranch').val();
    const product = $('#filterProduct').val();
    
    showLoading(true);
    
    $.ajax({
        url: 'api/search.php',
        method: 'GET',
        data: { 
            term: term, 
            field: field,
            date_from: dateFrom,
            date_to: dateTo,
            branch: branch,
            product: product
        },
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                renderTable(response.data);
            }
        },
        error: function() {
            showToast('فشل البحث', 'error');
        },
        complete: function() {
            showLoading(false);
        }
    });
}

// ========= MODIFIED: PDF Export with all filters =========
function exportToPdf() {
    const term = $('#searchTerm').val().trim();
    const dateFrom = $('#dateFrom').val();
    const dateTo = $('#dateTo').val();
    const branch = $('#filterBranch').val();
    const product = $('#filterProduct').val();
    
    // التحقق من صحة نطاق التاريخ
    if (dateFrom && dateTo && dateFrom > dateTo) {
        showToast('تاريخ البداية يجب أن يكون قبل تاريخ النهاية', 'error');
        return;
    }
    
    const params = new URLSearchParams();
    
    if (term) params.append('term', term);
    if (dateFrom) params.append('date_from', dateFrom);
    if (dateTo) params.append('date_to', dateTo);
    if (branch) params.append('branch', branch);
    if (product) params.append('product', product);
    
    const url = 'api/export_pdf.php?' + params.toString();
    
    window.open(url, '_blank');
    showToast('جاري تحميل ملف PDF...', 'success');
}


// ========================================
// دوال العرض
// ========================================

// عرض الجدول
function renderTable(shipments) {
    const tbody = $('#shipmentsTableBody');
    tbody.empty();
    
    $('#recordCount').text(shipments.length);
    
    if (shipments.length === 0) {
        tbody.html(`
            <tr>
                <td colspan="11" class="empty-state">
                    <i class="bi bi-box-seam d-block"></i>
                    <p class="mb-1">لا توجد سجلات</p>
                    <small>ابدأ بإضافة سجل جديد</small>
                </td>
            </tr>
        `);
        return;
    }
    
    shipments.forEach(function(shipment, index) {
        const row = createTableRow(shipment, index);
        tbody.append(row);
    });
}

function createTableRow(shipment, index) {
    const storageTypeBadge = getStorageTypeBadge(shipment.storage_type);
    const formattedLoadingDate = formatDate(shipment.loading_date);
    const formattedProductionDate = formatDate(shipment.production_date);
    
    return `
        <tr data-id="${shipment.id}" 
            data-branch="${shipment.branch}"
            data-loading_date="${shipment.loading_date}"
            data-product="${shipment.product}"
            data-production_date="${shipment.production_date}"
            data-quantity="${shipment.quantity}"
            data-unit="${shipment.unit}"
            data-storage_type="${shipment.storage_type}"
            data-car_number="${shipment.car_number}"
            data-quality_engineer="${shipment.quality_engineer}"
            data-notes="${shipment.notes || ''}"
            class="fade-in" style="animation-delay: ${index * 50}ms">
            <td>${shipment.branch}</td>
            <td>${formattedLoadingDate}</td>
            <td>${shipment.product}</td>
            <td>${formattedProductionDate}</td>
            <td class="text-center">${shipment.quantity}</td>
            <td>${shipment.unit}</td>
            <td>${storageTypeBadge}</td>
            <td>${shipment.car_number}</td>
            <td>${shipment.quality_engineer}</td>
            <td class="text-truncate" style="max-width: 150px;" title="${shipment.notes || ''}">${shipment.notes || '-'}</td>
            <td class="text-center">
                <button class="btn btn-sm btn-outline-primary me-1" style="border: none" onclick="editShipment(${shipment.id})" title="تعديل">
                    <i class="bi bi-pencil"></i>
                </button>
                <button class="btn btn-sm btn-outline-danger me-1" style="border: none" onclick="confirmDelete(${shipment.id})" title="حذف">
                    <i class="bi bi-trash"></i>
                </button>
            </td>
        </tr>
    `;
}

function getStorageTypeBadge(type) {
    const badges = {
        'تجميد': '<span class="badge badge-frozen">تجميد</span>',
        'تبريد': '<span class="badge badge-chilled">تبريد</span>',
    };
    return badges[type] || `<span class="badge bg-secondary">${type}</span>`;
}

// ========================================
// دوال مساعدة
// ========================================

function getFormData() {
    return {
        branch: $('#branch').val(),
        loading_date: $('#loading_date').val(),
        product: $('#product').val(),
        production_date: $('#production_date').val(),
        quantity: parseFloat($('#quantity').val()) || 0,
        unit: $('#unit').val(),
        storage_type: $('#storage_type').val(),
        car_number: $('#car_number').val(),
        quality_engineer: $('#quality_engineer').val(),
        notes: $('#notes').val()
    };
}

function validateForm() {
    let isValid = true;
    const required = ['branch', 'loading_date', 'product', 'production_date', 'quantity', 'unit', 'storage_type', 'car_number', 'quality_engineer'];
    
    $('.form-control, .form-select').removeClass('is-invalid');
    
    required.forEach(function(field) {
        const element = $(`#${field}`);
        const value = element.val();
        
        if (!value || (field === 'quantity' && parseFloat(value) <= 0)) {
            element.addClass('is-invalid');
            isValid = false;
        }
    });
    
    if (!isValid) {
        showToast('يرجى ملء جميع الحقول المطلوبة', 'error');
    }
    
    return isValid;
}

function resetForm() {
    editingId = null;
    $('#shipmentForm')[0].reset();
    $('.form-control, .form-select').removeClass('is-invalid');
    $('#formTitle').html('<i class="bi bi-plus-circle me-2"></i>إضافة سجل جديد');
    $('#submitBtn').html('<i class="bi bi-floppy me-1"></i> حفظ');
    $('#resetBtn').hide();
    
    // إعادة تعيين Select2
    $('#branch, #product, #unit, #storage_type, #quality_engineer').val('').trigger('change');
}

function showLoading(show) {
    if (show) {
        $('#loadingSpinner').show();
        $('#shipmentsTableBody').hide();
    } else {
        $('#loadingSpinner').hide();
        $('#shipmentsTableBody').show();
    }
}

function setSubmitLoading(loading) {
    const btn = $('#submitBtn');
    if (loading) {
        btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span> جاري الحفظ...');
    } else {
        btn.prop('disabled', false).html(editingId ? '<i class="bi bi-check-lg me-1"></i> تحديث' : '<i class="bi bi-floppy me-1"></i> حفظ');
    }
}

function formatDate(dateString) {
    if (!dateString) return '-';
    const date = new Date(dateString);
    return date.toLocaleDateString('ar-EG');
}

function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

function showToast(message, type = 'success') {
    $('.toast').remove();
    const toastId = 'toast-' + Date.now();
    const toastClass = type === 'success' ? 'toast-success' : 'toast-error';
    const icon = type === 'success' ? 'check-circle' : 'exclamation-circle';
    
    const toastHtml = `
        <div id="${toastId}" class="toast ${toastClass} fade-in" role="alert">
            <div class="toast-body">
                <i class="bi bi-${icon}-fill me-2"></i>
                <span>${message}</span>
            </div>
        </div>
    `;
    
    if ($('#toastContainer').length === 0) {
        $('body').prepend('<div id="toastContainer" class="toast-container"></div>');
    }
    
    $('#toastContainer').append(toastHtml);
    
    const $toast = $(`#${toastId}`);
    $toast.show();
    
    setTimeout(function() {
        $toast.fadeOut(300, function() {
            $(this).remove();
        });
    }, 3000);
}
