<?php require_once "reset-password-handler.php"; ?>
<?php 
$email = $_SESSION['verified_email'] ?? null;
if(!$email){
    header('Location: forgot-password.php');
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create New Password | Login & Register</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="container">
        <div class="form-box active">
            <form action="new-password-reset.php" method="post">
                <h2>Create New Password</h2>
                
                <?php 
                    if(isset($_SESSION['info'])){
                        echo "<p class='success-message'>".$_SESSION['info']."</p>";
                        unset($_SESSION['info']);
                    }
                ?>
                
                <?php 
                    if(!empty($errors)){
                        foreach($errors as $error){
                            echo "<p class='error-message'>$error</p>";
                        }
                    }
                ?>
                
                <input type="password" name="password" placeholder="Create new password" required>
                
                <input type="password" name="cpassword" placeholder="Confirm new password" required>
                
                <button type="submit" name="change-password">Change Password</button>
                
                <p style="text-align: center; margin-top: 15px;">
                    <a href="forgot-password.php">Back to Login</a>
                </p>
            </form>
        </div>
    </div>
</body>

</html>
