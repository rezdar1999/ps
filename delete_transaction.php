<?php
require_once '../config/database.php';

header('Content-Type: application/json; charset=utf-8');

// السماح بـ POST فقط (للأمان)
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendResponse(false, 'طريقة الطلب غير صحيحة');
}

try {
    // جلب البيانات
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!isset($input['id']) || empty($input['id'])) {
        sendResponse(false, 'معرف المعاملة مطلوب');
    }
    
    $id = intval($input['id']);
    
    if ($id <= 0) {
        sendResponse(false, 'معرف المعاملة غير صحيح');
    }
    
    $pdo = getDBConnection();
    
    // التحقق من وجود المعاملة أولاً
    $check_sql = "SELECT id, type, description, amount, category, transaction_date 
                  FROM transactions WHERE id = :id";
    $check_stmt = $pdo->prepare($check_sql);
    $check_stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $check_stmt->execute();
    
    $transaction = $check_stmt->fetch();
    
    if (!$transaction) {
        sendResponse(false, 'المعاملة غير موجودة');
    }
    
    // حفظ البيانات القديمة في سجل التدقيق (اختياري)
    $audit_sql = "INSERT INTO audit_log (action, table_name, record_id, old_values) 
                  VALUES ('DELETE', 'transactions', :record_id, :old_values)";
    $audit_stmt = $pdo->prepare($audit_sql);
    $audit_stmt->bindValue(':record_id', $id, PDO::PARAM_INT);
    $audit_stmt->bindValue(':old_values', json_encode($transaction), PDO::PARAM_STR);
    $audit_stmt->execute();
    
    // حذف المعاملة
    $delete_sql = "DELETE FROM transactions WHERE id = :id";
    $delete_stmt = $pdo->prepare($delete_sql);
    $delete_stmt->bindParam(':id', $id, PDO::PARAM_INT);
    
    if ($delete_stmt->execute()) {
        sendResponse(true, 'تم حذف المعاملة بنجاح');
    } else {
        sendResponse(false, 'فشل في حذف المعاملة');
    }
    
} catch (PDOException $e) {
    sendResponse(false, 'خطأ في قاعدة البيانات: ' . $e->getMessage());
} catch (Exception $e) {
    sendResponse(false, 'حدث خطأ: ' . $e->getMessage());
}
?>