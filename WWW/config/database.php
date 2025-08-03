// config/database.php
<?php
// 本地 MySQL 配置
$servername = 'localhost';
$username   = 'scrm';
$password   = '123456';
$dbname     = 'scrm';

// 创建连接
$conn = new mysqli($servername, $username, $password, $dbname);

// 检查连接
if ($conn->connect_error) {
    die('数据库连接失败: ' . $conn->connect_error);
}

// 设置字符集
$conn->set_charset('utf8mb4');

// 返回连接对象
return $conn;
