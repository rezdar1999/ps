<?php
require_once '../config/database.php';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    sendResponse(false, 'طريقة الطلب غير صحيحة');
}

try {
    $pdo = getDBConnection();
    
    // جلب الفلاتر (اختياري)
    $date_from = isset($_GET['date_from']) ? $_GET['date_from'] : null;
    $date_to = isset($_GET['date_to']) ? $_GET['date_to'] : null;
    
    // بناء شرط التاريخ
    $date_condition = "";
    $params = [];
    
    if ($date_from) {
        $date_condition .= " AND transaction_date >= :date_from";
        $params[':date_from'] = $date_from;
    }
    
    if ($date_to) {
        $date_condition .= " AND transaction_date <= :date_to";
        $params[':date_to'] = $date_to;
    }
    
    // حساب إجمالي الإيرادات
    $income_sql = "SELECT COALESCE(SUM(amount), 0) as total 
                   FROM transactions 
                   WHERE type = 'income' $date_condition";
    $income_stmt = $pdo->prepare($income_sql);
    foreach ($params as $key => $value) {
        $income_stmt->bindValue($key, $value, PDO::PARAM_STR);
    }
    $income_stmt->execute();
    $total_income = floatval($income_stmt->fetch()['total']);
    
    // حساب إجمالي المصروفات
    $expense_sql = "SELECT COALESCE(SUM(amount), 0) as total 
                    FROM transactions 
                    WHERE type = 'expense' $date_condition";
    $expense_stmt = $pdo->prepare($expense_sql);
    foreach ($params as $key => $value) {
        $expense_stmt->bindValue($key, $value, PDO::PARAM_STR);
    }
    $expense_stmt->execute();
    $total_expense = floatval($expense_stmt->fetch()['total']);
    
    // حساب عدد المعاملات
    $count_sql = "SELECT COUNT(*) as total FROM transactions WHERE 1=1 $date_condition";
    $count_stmt = $pdo->prepare($count_sql);
    foreach ($params as $key => $value) {
        $count_stmt->bindValue($key, $value, PDO::PARAM_STR);
    }
    $count_stmt->execute();
    $total_count = intval($count_stmt->fetch()['total']);
    
    // حساب صافي الربح
    $net_profit = $total_income - $total_expense;
    
    // إرجاع الإحصائيات
    sendResponse(true, 'تم جلب الإحصائيات بنجاح', [
        'total_income' => $total_income,
        'total_expense' => $total_expense,
        'net_profit' => $net_profit,
        'total_count' => $total_count
    ]);
    
} catch (PDOException $e) {
    sendResponse(false, 'خطأ في قاعدة البيانات: ' . $e->getMessage());
} catch (Exception $e) {
    sendResponse(false, 'حدث خطأ: ' . $e->getMessage());
}
?>