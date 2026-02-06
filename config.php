<?php
$servername = "localhost"; // غالبًا يبقى localhost
$dbname = "earn_tasks";     // اسم قاعدة البيانات على الاستضافة
$username = "root";          // اسم مستخدم قاعدة البيانات
$password = "";              // كلمة مرور قاعدة البيانات

try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
    exit();
}
?>
