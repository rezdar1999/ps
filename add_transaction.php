<?php
require_once '../config/database.php';

// السماح بالطلبات من نفس النطاق فقط (للأمان)
header('Content-Type: application/json; charset=utf-8');

// التحقق من طريقة الطلب
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendResponse(false, 'طريقة الطلب غير صحيحة');
}

try {
    // جلب البيانات من JSON
    $input = json_decode(file_get_contents('php://input'), true);
    
    // التحقق من وجود البيانات المطلوبة
    $required_fields = ['type', 'description', 'amount', 'category', 'date'];
    foreach ($required_fields as $field) {
        if (!isset($input[$field]) || empty($input[$field])) {
            sendResponse(false, "الحقل '$field' مطلوب");
        }
    }
    
    // تنظيف البيانات
    $type = trim($input['type']);
    $description = trim($input['description']);
    $amount = floatval($input['amount']);
    $category = trim($input['category']);
    $date = trim($input['date']);
    
    // التحقق من صحة النوع
    if (!in_array($type, ['income', 'expense'])) {
        sendResponse(false, 'نوع المعاملة غير صحيح');
    }
    
    // التحقق من صحة المبلغ
    if ($amount <= 0) {
        sendResponse(false, 'المبلغ يجب أن يكون أكبر من صفر');
    }
    
    // التحقق من صحة التاريخ
    if (!DateTime::createFromFormat('Y-m-d', $date)) {
        sendResponse(false, 'التاريخ غير صحيح');
    }
    
    // الاتصال بقاعدة البيانات
    $pdo = getDBConnection();
    
    // تحضير استعلام الإدراج
    $sql = "INSERT INTO transactions (type, description, amount, category, transaction_date) 
            VALUES (:type, :description, :amount, :category, :date)";
    
    $stmt = $pdo->prepare($sql);
    
    // ربط المتغيرات
    $stmt->bindParam(':type', $type, PDO::PARAM_STR);
    $stmt->bindParam(':description', $description, PDO::PARAM_STR);
    $stmt->bindParam(':amount', $amount, PDO::PARAM_STR);
    $stmt->bindParam(':category', $category, PDO::PARAM_STR);
    $stmt->bindParam(':date', $date, PDO::PARAM_STR);
    
    // تنفيذ الاستعلام
    if ($stmt->execute()) {
        $transaction_id = $pdo->lastInsertId();
        
        sendResponse(true, 'تم إضافة المعاملة بنجاح', [
            'id' => $transaction_id,
            'type' => $type,
            'description' => $description,
            'amount' => $amount,
            'category' => $category,
            'date' => $date
        ]);
    } else {
        sendResponse(false, 'فشل في إضافة المعاملة');
    }
    
} catch (PDOException $e) {
    sendResponse(false, 'خطأ في قاعدة البيانات: ' . $e->getMessage());
} catch (Exception $e) {
    sendResponse(false, 'حدث خطأ: ' . $e->getMessage());
}
?>