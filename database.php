<?php
// إعدادات قاعدة البيانات
define('DB_HOST', 'localhost');
define('DB_NAME', 'accounting_system');
define('DB_USER', 'root');  // غيّرها حسب إعداداتك
define('DB_PASS', '');      // غيّرها حسب إعداداتك
define('DB_CHARSET', 'utf8mb4');

// دالة الاتصال بقاعدة البيانات
function getDBConnection() {
    try {
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
        
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
            PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4"
        ];
        
        $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        return $pdo;
        
    } catch (PDOException $e) {
        // في بيئة الإنتاج، لا تعرض رسالة الخطأ مباشرة
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'فشل الاتصال بقاعدة البيانات'
        ]);
        exit;
    }
}

// دالة مساعدة لإرجاع استجابة JSON
function sendResponse($success, $message, $data = null) {
    header('Content-Type: application/json; charset=utf-8');
    
    $response = [
        'success' => $success,
        'message' => $message
    ];
    
    if ($data !== null) {
        $response['data'] = $data;
    }
    
    echo json_encode($response, JSON_UNESCAPED_UNICODE);
    exit;
}
?>