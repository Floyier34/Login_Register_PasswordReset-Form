<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Password Changed | Login & Register</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="container">
        <div class="form-box active">
            <div style="text-align: center;">
                <h2>Password Changed Successfully</h2>
                <?php 
                    session_start();
                    if(isset($_SESSION['info'])){
                        echo "<p class='success-message'>".$_SESSION['info']."</p>";
                    }
                ?>
                <!-- <p style="font-size: 14px; margin: 20px 0;">Your password has been reset successfully. You can now login with your new password.</p> -->
                <button onclick="window.location.href='index.php'" style="width: 100%; padding: 12px; background: #007bff; color: #fff; border: none; border-radius: 6px; cursor: pointer; font-size: 16px;">Back to Login</button>
            </div>
        </div>
    </div>
</body>

</html>
