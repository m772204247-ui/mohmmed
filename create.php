<?php
$pdo = new PDO("mysql:host=localhost;dbname=users", "root", "");

$code= rand(100000,99999);
echo $code;
if (isset($_POST['create'])) {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    
    // تشفير كلمة المرور  
    $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
    
    $stmt = $pdo->prepare("INSERT INTO users (name, email, password) VALUES (:name, :email, :password)");
    $stmt->bindParam(':name',$username,PDO::PARAM_STR);
    $stmt->bindParam(':email',$email,PDO::PARAM_STR);
    $stmt->bindParam(':password',$hashedPassword,PDO::PARAM_STR);

        if($stmt->execute())
        {
         echo "تم إنشاء الحساب بنجاح!";
         $_SESSION['email']=$email;
         $_SESSION['code']=$code;

        }
        else echo "error";
}?>
<form method="POST">
    <label>اسم المستخدم:</label>
    <input type="text" name="username" required>
    <br>
    <label>البريد الإلكتروني:</label>
    <input type="email" name="email" required>
    <br>
    <label>كلمة المرور:</label>
    <input type="password" name="password" required>
    <br>
    <input name="create" type="submit" value="Create">
</form>
