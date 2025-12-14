<?php
session_start(); // 세션 시작 (로그인 유지 확인용)
include 'db_conn.php';
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>PHP 방명록</title>
</head>
<body>
    <h1>PHP 방명록 게시판</h1>

    <div style="text-align:right; margin-bottom:20px;">
        <?php if(isset($_SESSION['user_id'])) { ?>
            <b><?php echo $_SESSION['user_name']; ?></b>님 환영합니다!
            <button onclick="location.href='logout.php'">로그아웃</button>
        <?php } else { ?>
            <button onclick="location.href='login.php'">로그인</button>
            <button onclick="location.href='signup.php'">회원가입</button>
        <?php } ?>
    </div>

    <hr>

    <?php if(isset($_SESSION['user_id'])) { ?>
        <form action="write_action.php" method="post">
            <textarea name="content" cols="50" rows="3" placeholder="남길 말을 적어주세요" required></textarea>
            <button type="submit">등록</button>
        </form>
    <?php } else { ?>
        <p>※ 글을 작성하려면 로그인이 필요합니다.</p>
    <?php } ?>

    <hr>

    <h3>남겨진 글들</h3>
    <ul>
        <?php
        $sql = "SELECT * FROM guestbook ORDER BY no DESC";
        $result = mysqli_query($conn, $sql);

        while($row = mysqli_fetch_array($result)) {
            echo "<li>";
            echo "<b>" . $row['writer'] . "</b>: " . $row['content'];
            echo " <small>(" . $row['reg_date'] . ")</small>";
            echo "</li>";
        }
        ?>
    </ul>
</body>
</html>