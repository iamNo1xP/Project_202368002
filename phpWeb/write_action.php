<?php
session_start();
include 'db_conn.php';

if(!isset($_SESSION['user_id'])) {
    die("로그인이 필요합니다.");
}

$writer = $_SESSION['user_name']; // 로그인한 사람 이름
$content = $_POST['content'];

$sql = "INSERT INTO guestbook (writer, content) VALUES ('$writer', '$content')";
mysqli_query($conn, $sql);

echo "<script>location.href='index.php';</script>";
?>
