<?php require_once("register_logic.php"); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="CSS/bootstrap.min.css">
    <link rel="stylesheet" href="CSS/register.css">
    <script src="https://accounts.google.com/gsi/client" async defer></script>
    <title>Sign up</title>
</head>
<body>
    <section class="main-sec">
        <h2>E-learning <span><i class="fa-solid fa-circle"></i></span></h2>

        <?php if (!empty($general_error)): ?>
            <p class="error-msg" style="color:red"><?= htmlspecialchars($general_error) ?></p>
        <?php endif; ?>

        <form action="" method="post">
            <input type="text" placeholder="Name" name="user-name" value="<?= htmlspecialchars($name) ?>"><br>
            <?php if (!empty($name_error)): ?>
                <p id="errors" style="color:red"><?= htmlspecialchars($name_error) ?></p>
            <?php endif; ?>

            <input type="email" placeholder="Email" name="user-email" value="<?= htmlspecialchars($email) ?>"><br>
            <?php if (!empty($email_error)): ?>
                <p id="errors" style="color:red"><?= htmlspecialchars($email_error) ?></p>
            <?php endif; ?>

            <input type="password" placeholder="Password" name="user-password"><br>
            <?php if (!empty($password_error)): ?>
                <p id="errors" style="color:red"><?= htmlspecialchars($password_error) ?></p>
            <?php endif; ?>

            <input type="submit" name="Submit" value="Sign Up" class="submit-btn"><br>
        </form>
        
        <p>By creating an account you agree to our <a href="#">Privacy</a> and <a href="#">Policy</a></p>
        <p>Already have an account?</p>
        <a href="login.php" class="login-link">Login</a>
    </section>
</body>
</html>
