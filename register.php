<?php
require 'config.php';
if(isset($_POST['register'])){
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);

    $stmt = $conn->prepare("INSERT INTO users (username,email,password) VALUES (:username,:email,:password)");
    $stmt->execute(['username'=>$username, 'email'=>$email, 'password'=>$password]);
    echo "تم إنشاء الحساب بنجاح! <a href='index.php'>تسجيل دخول</a>";
}
?>
<form method="POST">
<input type="text" name="username" placeholder="الاسم">
<input type="email" name="email" placeholder="البريد">
<input type="password" name="password" placeholder="كلمة المرور">
<button name="register">إنشاء حساب</button>
</form>
