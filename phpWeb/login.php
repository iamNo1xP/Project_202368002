<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"><title>로그인</title></head>
<body>
    <h2>로그인</h2>
    <form action="login_action.php" method="post">
        아이디: <input type="text" name="id"><br>
        비밀번호: <input type="password" name="pw"><br><br>
        <button type="submit">로그인</button>
        <button type="button" onclick="location.href='index.php'">메인으로</button>
    </form>
</body>
</html>