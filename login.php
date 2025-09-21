<form action="" method="post">
   email <input type="text" name="email" id="">
   Password <input type="text" name="password" id="">
    <input type="submit" name="login" value="login">
</form>

<?php
$con = new PDO("mysql:host=localhost;dbname=users", "root", "");

if(isset($_POST["login"]))
{
$email = $_POST['email']; 
$password = $_POST['password']; 
$sql =$con->prepare("SELECT * FROM users WHERE email = :email ");
$sql->bindParam(':email', $email, PDO::PARAM_STR);
$sql->execute();
$users=$sql->fetchAll();
if(!empty($users))
{
    foreach ($users as $user)
    {
        if(password_verify($password, $user['password']))
            echo "Logged in!";
        else
        echo "NO";
    }  
}
}
?>
