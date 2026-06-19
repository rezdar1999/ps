<?php
require_once '../config/database.php';

header('Content-Type: application/json; charset=utf-8');

// السماح بالطلبات GET فقط
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    sendResponse(false, 'طريقة الطلب غير صحيحة');
}

try {
    $pdo = getDBConnection();
    
    // جلب الفلاتر (اختياري)
    $type = isset($_GET['type']) ? $_GET['type'] : null;
    $category = isset($_GET['category']) ? $_GET['category'] : null;
    $date_from = isset($_GET['date_from']) ? $_GET['date_from'] : null;
    $date_to = isset($_GET['date_to']) ? $_GET['date_to'] : null;
    $limit = isset($_GET['limit']) ? intval($_GET['limit']) : 100;
    $offset = isset($_GET['offset']) ? intval($_GET['offset']) : 0;
    
    // بناء الاستعلام
    $sql = "SELECT id, type, description, amount, category, transaction_date, created_at 
            FROM transactions WHERE 1=1";
    
    $params = [];
    
    // إضافة الفلاتر
    if ($type && in_array($type, ['income', 'expense'])) {
        $sql .= " AND type = :type";
        $params[':type'] = $type;
    }
    
    if ($category) {
        $sql .= " AND category = :category";
        $params[':category'] = $category;
    }
    
    if ($date_from) {
        $sql .= " AND transaction_date >= :date_from";
        $params[':date_from'] = $date_from;
    }
    
    if ($date_to) {
        $sql .= " AND transaction_date <= :date_to";
        $params[':date_to'] = $date_to;
    }
    
    // ترتيب حسب التاريخ (الأحدث أولاً)
    $sql .= " ORDER BY transaction_date DESC, created_at DESC";
    
    // إضافة LIMIT
    $sql .= " LIMIT :limit OFFSET :offset";
    
    $stmt = $pdo->prepare($sql);
    
    // ربط المتغيرات
    foreach ($params as $key => $value) {
        $stmt->bindValue($key, $value, PDO::PARAM_STR);
    }
    
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    
    $stmt->execute();
    $transactions = $stmt->fetchAll();
    
    // تحويل المبالغ إلى أرقام (وليس نصوص)
    foreach ($transactions as &$transaction) {
        $transaction['amount'] = floatval($transaction['amount']);
    }
    
    sendResponse(true, 'تم جلب المعاملات بنجاح', $transactions);
    
} catch (PDOException $e) {
    sendResponse(false, 'خطأ في قاعدة البيانات: ' . $e->getMessage());
} catch (Exception $e) {
    sendResponse(false, 'حدث خطأ: ' . $e->getMessage());
}
?>