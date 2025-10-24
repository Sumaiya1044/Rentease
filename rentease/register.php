<?php
session_start();
include "dbconfig.php"; // expect $conn = new mysqli(...)

// --- PHPMailer autoload ---
require 'vendor/autoload.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

function sendVerificationEmail($toEmail, $token) {
    //http://localhost/x/rentease/index.php
    $verifyLink = "http://localhost/x/rentease/verify.php?token=" . urlencode($token);
    $mail = new PHPMailer(true);
    try {
        // SMTP settings - সম্পূর্ণ তোমার SMTP সার্ভিসের তথ্য বসাও
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'info.sharmin360@gmail.com';
        $mail->Password = 'xfysjmqbnfxvusdf';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; // or PHPMailer::ENCRYPTION_SMTPS
        $mail->Port = 587;

        $mail->setFrom('info.sharmin360@gmail.com', 'Rent Ease');
        $mail->addAddress($toEmail);

        $mail->isHTML(true);
        $mail->Subject = 'Verify your email for Rent Ease';
        $mail->Body    = "<p>Thank you for registering. Please click the link below to verify your email:</p>
                          <p><a href='$verifyLink'>$verifyLink</a></p>
                          <p>If you didn't register, ignore this email.</p>";
        $mail->AltBody = "Visit $verifyLink to verify your email.";

        $mail->send();
        return true;
    } catch (Exception $e) {
        // error log for debugging (do not echo in production)
        error_log("Mail error: " . $mail->ErrorInfo);
        return false;
    }
}

function insert_ownerOrResident($account_table, $conn, $user_id, $username, $phone_num) {
    // use prepared statement
    $stmt = $conn->prepare("INSERT INTO $account_table (user_id, username, phone_num) VALUES (?, ?, ?)");
    if ($stmt) {
        $stmt->bind_param("iss", $user_id, $username, $phone_num);
        $stmt->execute();
        $stmt->close();
    } else {
        error_log("Insert owner/resident prepare failed: " . $conn->error);
    }
}

// --- initialize error flags ---
$errName = 0; $errPass = 0; $errEmail = 0; $flag = 1;

if (isset($_POST['submit'])) {
    if (empty($_POST['account_type'])) {
        $errName = 1;
    } else {
        $username = trim($_POST['username']);
        $phone_num = trim($_POST['phone_num']);
        $email = trim(strtolower($_POST['email']));
        $password = $_POST['password'];
        $confirm_password = $_POST['confirm_password'];
        $account_type = $_POST['account_type'] === 'Owner' ? 'Owner' : 'Resident';

        // server-side validations (additional to HTML pattern)
        if ($password !== $confirm_password) {
            $errPass = 1;
            $flag = 0;
        }
        if (strlen($password) < 8 || strlen($password) > 32) {
            $errPass = 2;
            $flag = 0;
        }

        // email already exists?
        $stmt = $conn->prepare("SELECT user_id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $errEmail = 1;
            $flag = 0;
        }
        $stmt->close();

        if ($flag) {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            // create a random token
            $token = bin2hex(random_bytes(16)); // 32 char hex

            // insert user with prepared statement
            $stmt = $conn->prepare("INSERT INTO users (email, passwords, account_type, verification_token, is_verified) VALUES (?, ?, ?, ?, 0)");
            if (!$stmt) {
                die("Prepare failed: " . $conn->error);
            }
            $stmt->bind_param("ssss", $email, $hashed_password, $account_type, $token);
            $exec = $stmt->execute();
            if (!$exec) {
                error_log("Insert user failed: " . $stmt->error);
                echo "Error: Could not register user.";
            } else {
                $new_user_id = $stmt->insert_id;
                $stmt->close();

                // insert into owner/resident table
                if ($account_type === 'Owner') {
                    insert_ownerOrResident('owner', $conn, $new_user_id, $username, $phone_num);
                } else {
                    insert_ownerOrResident('resident', $conn, $new_user_id, $username, $phone_num);
                }

                // send verification email
                $mailSent = sendVerificationEmail($email, $token);
                if ($mailSent) {
                    $_SESSION['registration_success'] = true;
                    // optionally store email to show resend link on next page
                    $_SESSION['unverified_email'] = $email;
                    header("Location: register.php");
                    exit();
                } else {
                    // If mail fails, you might want to delete the user or prompt to resend
                    echo "<p style='color:red'>Registration saved but failed to send verification email. Please contact admin or try resend verification.</p>";
                    // optionally keep token in DB for resend
                }
            }
        }
    }
    $conn->close();
}
?>
<!-- rest of your HTML (form) follows exactly as before -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rent Ease - Registration</title>
    <!-- css file link -->
    <link rel="stylesheet" href="index.css">
    <!-- Bootstrap link -->
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <script src="js/bootstrap.bundle.min.js"></script>
    <!-- font awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body>
<?php include "navbar.php"; ?>
<div class="bg d-flex justify-content-center align-items-center">
  <div class="login-container">
    <h1 class="text-center mb-4" style="color:white"><i class="fas fa-user-plus me-2"></i> Registration</h1>

    <?php
    if (isset($_SESSION['registration_success']) && $_SESSION['registration_success']) {
        echo '<p style="color: Yellow; font-weight: bold;">Registration successful! A verification email has been sent. Please check your email.</p>';
        unset($_SESSION['registration_success']);
    }
    ?>

    <form action="" method="POST">
                <div>
                    <b><span style="color:white">Are you Owner or Resident?</span></b>
                </div>
                <div>
                    <input type="radio" name="account_type" value="Owner">
                    <label><p style="color:white">Owner</p></label>
                    <input type="radio" name="account_type" value="Resident">
                    <label><p style="color:white">Resident</p></label>
                    <?php
                    if ($errName == 1) {
                        echo '<p style="color:red">Please select account type</p>';
                    }
                    ?>
                </div>
                <div class="mb-3">
                    <input type="text" name="username" class="form-control form-control-lg" placeholder="Username" required pattern="^[a-zA-Z0-9_]{3,20}$" title="Username should be 3-20 characters and contain only letters, numbers, or underscores">
                </div>
                <div class="mb-3">
                    <input type="tel" name="phone_num" class="form-control form-control-lg" placeholder="Phone Number" required pattern="^(?:\+88|88)?01[3-9]\d{8}$" title="Enter a valid 11-digit phone number">
                </div>
                <div class="mb-3">
                    <input type="email" name="email" class="form-control form-control-lg" placeholder="Email address" required pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$" title="Enter a valid email address">
                    <?php
                    if ($errEmail == 1) {
                        echo '<p style="color:red">Email address already exists.</p>';
                    }
                    ?>
                </div>
                <div class="mb-3">
                    <input type="password" name="password" class="form-control form-control-lg" placeholder="Password" required pattern=".{8,32}" title="Password must be between 8 and 32 characters">
                    <?php
                    if ($errPass == 2) {
                        echo '<p style="color:red">Password must be between 8 and 32 characters.</p>';
                    }
                    ?>
                </div>
                <div class="mb-3">
                    <input type="password" name="confirm_password" class="form-control form-control-lg" placeholder="Confirm Password" required pattern=".{8,32}" title="Password must be between 8 and 32 characters">
                    <?php
                    if ($errPass == 1) {
                        echo '<p style="color:red">Passwords do not match.</p>';
                    }
                    ?>
                </div>
                <div class="mb-4">
                    <button type="submit" name="submit" class="btn btn-primary btn-lg w-100">Register</button>
                </div>
                <div class="text-center register-link">
                    <small style="color:white">Already have an account? <a href="login.php">Login</a></small>
                </div>
            </form>

    <?php
    if (isset($_SESSION['unverified_email'])) {
        $uemail = $_SESSION['unverified_email'];
        echo "<div class='mt-3'><small style='color:white'>Didn't receive email? <a href='resend_verification.php?email=" . urlencode($uemail) . "'>Resend verification</a></small></div>";
    }
    ?>
  </div>
</div>
</body>
</html>











