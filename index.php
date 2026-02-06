<?php
session_start();
require 'config.php';
if(isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE email=:email");
    $stmt->execute(['email'=>$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if($user && password_verify($password, $user['password'])){
        $_SESSION['user_id'] = $user['id'];
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "البريد أو كلمة المرور غير صحيحة";
    }
}
?>
<form method="POST">
<input type="email" name="email" placeholder="البريد">
<input type="password" name="password" placeholder="كلمة المرور">
<button name="login">تسجيل دخول</button>
</form>
<?php if(isset($error)) echo $error; ?>
<p><a href="register.php">إنشاء حساب جديد</a></p>
