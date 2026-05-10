<?php
require 'config.php';
require 'PHPMailer/PHPMailerAutoload.php';

$username = $_POST['username'];
$email = $_POST['email'];
$password = password_hash($_POST['password'], PASSWORD_BCRYPT);
$token = bin2hex(random_bytes(50));

$stmt = $conn->prepare("INSERT INTO users (username, email, password, verification_token) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $username, $email, $password, $token);
$stmt->execute();

$mail = new PHPMailer;
$mail->isSMTP();
$mail->Host = 'smtp.example.com';  // your SMTP
$mail->SMTPAuth = true;
$mail->Username = 'your@email.com';
$mail->Password = 'yourpassword';
$mail->SMTPSecure = 'tls';
$mail->Port = 587;

$mail->setFrom('your@email.com', 'Mental Health Site');
$mail->addAddress($email);
$mail->Subject = 'Verify your email';
$mail->Body = "Click this link to verify your email: http://localhost/registration-system/verify.php?token=$token";

if ($mail->send()) {
    echo "Registration successful. Check your email to verify your account.";
} else {
    echo "Mailer Error: " . $mail->ErrorInfo;
}
?>
