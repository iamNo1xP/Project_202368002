<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"><title>회원가입</title></head>
<body>
    <h2>회원가입</h2>
    <form action="signup_action.php" method="post">
        아이디: <input type="text" name="id" required><br>
        비밀번호: <input type="password" name="pw" required><br>
        이름: <input type="text" name="name" required><br><br>
        <button type="submit">가입완료</button>
        <button type="button" onclick="location.href='index.php'">취소</button>
    </form>
</body>
</html>