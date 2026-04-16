<?php
require_once "reset-password-handler.php";

// Ensure variables are always defined
$email = $email ?? "";
$errors = $errors ?? array();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password | Login & Register</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="container">
        <div class="form-box active">
            <form action="forgot-password.php" method="post">
                <h2>Forgot Password</h2>
                <p style="text-align: center; font-size: 14px; margin-bottom: 20px;">Enter your email address to receive a reset code</p>

                <?php
                    if(!empty($errors)){
                        foreach($errors as $error){
                            echo "<p class='error-message'>$error</p>";
                        }
                    }
                ?>

                <input type="email" name="email" placeholder="Enter your email address" required value="<?php echo htmlspecialchars($email); ?>">

                <button type="submit" name="check-email">Reset password</button>

                <p style="text-align: center; margin-top: 15px;">
                <a href="#" onclick="window.location.href='index.php'">Back to Login</a>
                </p>
            </form>
        </div>
    </div>
</body>

</html>
