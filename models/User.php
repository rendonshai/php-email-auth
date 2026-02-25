<?php
require  __DIR__  . '/../PHPMailer-master/src/Exception.php';
require  __DIR__  . '/../PHPMailer-master/src/PHPMailer.php';
require  __DIR__  . '/../PHPMailer-master/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class User {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    // REGISTER USER
    public function register($email, $password) {
        // Check if email already exists
        $stmt = $this->conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $stmt->close();
            return "Email already registered!";
        }
        $stmt->close();

        // Hash password and generate verification code
        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
        $verificationCode = bin2hex(random_bytes(16));

        // Insert user
        $stmt = $this->conn->prepare(
            "INSERT INTO users (email, password, verification_code, is_verified) VALUES (?, ?, ?, 0)"
        );
        $stmt->bind_param("sss", $email, $hashedPassword, $verificationCode);

        if ($stmt->execute()) {
            $stmt->close();

            // Send verification email
            $mail = new PHPMailer(true);
            try {
                $mail->isSMTP();
                $mail->Host = 'smtp.gmail.com';
                $mail->SMTPAuth = true;
                $mail->Username = 'rendonshaira230@gmail.com'; // your Gmail
                $mail->Password = 'hchcsykmnnelssmp';   // Gmail app password
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                $mail->Port = 587;

                $mail->setFrom('yourgmail@gmail.com', 'Email Auth System');
                $mail->addAddress($email);

                $verificationLink = "http://localhost/php-email-auth/index.php?action=verify&code=$verificationCode";

                $mail->isHTML(true);
                $mail->Subject = 'Verify Your Email';
                $mail->Body = "
                    <h3>Email Verification</h3>
                    <p>Click below to verify your account:</p>
                    <a href='$verificationLink'>Verify Account</a>
                ";

                $mail->send();
                return true;
            } catch (Exception $e) {
                return "Mailer Error: {$mail->ErrorInfo}";
            }
        }

        return "Registration failed.";
    }

    // VERIFY ACCOUNT
    public function verify($code) {
        $stmt = $this->conn->prepare(
            "UPDATE users SET is_verified = 1 WHERE verification_code = ?"
        );
        $stmt->bind_param("s", $code);
        if ($stmt->execute() && $stmt->affected_rows > 0) {
            $stmt->close();
            return true;
        }
        $stmt->close();
        return false;
    }

    // LOGIN USER
    public function login($email, $password) {
        $stmt = $this->conn->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            $stmt->close();
            if (password_verify($password, $user['password'])) {
                if ($user['is_verified'] == 1) {
                    return $user;
                } else {
                    return "Please verify your email first.";
                }
            } else {
                return "Incorrect password.";
            }
        }
        $stmt->close();
        return "Email not found.";
    }
}
?>