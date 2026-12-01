<?php
// Thay đổi theo cấu hình MySQL và địa chỉ truy cập từ điện thoại.
$db = new PDO('mysql:host=127.0.0.1;dbname=qr_attendance;charset=utf8mb4','root','',array(PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC));
$baseUrl = '';
$db->exec("SET time_zone = '+07:00'");