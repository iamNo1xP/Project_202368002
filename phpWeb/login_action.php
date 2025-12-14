<?php
session_start();
include 'db_conn.php';

$id = $_POST['id'];
$pw = $_POST['pw'];

// DB에서 아이디와 비번이 일치하는지 확인
$sql = "SELECT * FROM members WHERE id='$id' AND pw='$pw'";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_array($result);

if($row) { // 일치하는 회원이 있다면
    $_SESSION['user_id'] = $row['id'];
    $_SESSION['user_name'] = $row['name'];
    echo "<script>location.href='index.php';</script>";
} else {
    echo "<script>alert('아이디 또는 비밀번호가 틀렸습니다.'); history.back();</script>";
}
?>