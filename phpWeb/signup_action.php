<?php
include 'db_conn.php';

$id = $_POST['id'];
$pw = $_POST['pw']; // 실무에서는 password_hash()로 암호화해야 안전함
$name = $_POST['name'];

$sql = "INSERT INTO members (id, pw, name) VALUES ('$id', '$pw', '$name')";
mysqli_query($conn, $sql);

echo "<script>alert('가입되었습니다.'); location.href='index.php';</script>";
?>