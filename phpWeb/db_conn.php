<?php

$host = 'localhost:3307';
$db_user = 'root';    
$db_pass = '';        
$db_name = 'my_blog'; 

$conn = mysqli_connect($host, $db_user, $db_pass, $db_name);

if (!$conn) {
    die("DB 연결 실패: " . mysqli_connect_error());
}
?>