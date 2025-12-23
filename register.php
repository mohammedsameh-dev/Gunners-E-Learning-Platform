<!DOCTYPE html>
<html lang="en">
<head>
    <!-- ==========================================
         Head Section
         ========================================== -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="CSS/register.css">
    <link rel="stylesheet" href="CSS/bootstrap.min.css">
    
    <script src="https://accounts.google.com/gsi/client" async defer></script>
    
    <title>Sign up</title>
</head>
<body>
    <!-- ==========================================
         Registration Form
         ========================================== -->
    <section class="main-sec">
        <h2>E-learning <span><i class="fa-solid fa-circle"></i></span></h2>
        <form action="register_logic.php" method="post">
            <input type="text" placeholder="Name" name="user-name" 
                   value="<?php if(isset($_POST['user-name'])) echo htmlspecialchars($_POST['user-name']); ?>"><br>
            <?php if(isset($name_error)) echo $name_error; ?>

            <input type="email" placeholder="Email" name="user-email" 
                   value="<?php if(isset($_POST['user-email'])) echo htmlspecialchars($_POST['user-email']); ?>"><br>
            <?php if(isset($email_error)) echo $email_error; ?>

            <input type="password" placeholder="Password" name="user-password" ><br>
            <?php if(isset($password_error)) echo $password_error; ?>

            <input type="Submit" name="Submit" value="Sign Up" class="submit-btn"><br>
        </form>
        
        <p>By creating an account you are agree with our <a href="#">Privacy</a> and <a href="#">Policy</a></p>
        
        <p>I'am Already Have an Account</p>
        <a href="login.php" class="login-link">Login</a>
    </section>
</body>
</html>