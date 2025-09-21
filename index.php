
<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';  //  المسار لمكتبة PHPMailer

$mail = new PHPMailer(true);

try {
    // إعدادات SMTP
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';  // خادم SMTP لجيميل
    $mail->SMTPAuth = true;
    $mail->Username = 'm772204247@gmail.com';  // بريد جيميل
    $mail->Password = 'patr libh kjbt tdoe';  // كلمة مرور جيميل أو رمز التطبيق
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = 587;

    // مستلم ومرسل الرسالة
    $mail->setFrom('m772204247@gmail.com', 'Your Name');
    $mail->addAddress('ahmedengnerr@gmail.com', 'Recipient Name');

    // محتوى الرسالة
    $mail->isHTML(true);
    $mail->Subject = 'moh';
    $mail->Body    = 'wellllcom';

    // إرسال البريد
    $mail->send();
    echo 'تم إرسال الرسالة بنجاح.';
} catch (Exception $e) {
    echo "فشل في إرسال الرسالة. خطأ: {$mail->ErrorInfo}";
}
?>
