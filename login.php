<?php
// ==========================================
// LOGIN FORM PROCESSING
// ==========================================

session_start(); 

if (isset($_POST['Login'])) {
    
    // Include database connection
    include("db.php");

    // ==========================================
    // Get Form Input
    // ==========================================
    $Email = mysqli_real_escape_string($conn, trim($_POST['user-email'])); 
    $Password = mysqli_real_escape_string($conn, trim($_POST['user-password']));

    $errors = 0;
    $email_error = $password_error = $login_error = "";

    // ==========================================
    // Validate Input Fields
    // ==========================================
    if (empty($Email)) {
        $email_error = '<p id="errors" style="color:red">Please enter your email</p>';
        $errors = 1;
    }

    if (empty($Password)) {
        $password_error = '<p id="errors" style="color:red">Please enter your password</p>';
        $errors = 1;
    }

    // ==========================================
    // Verify Credentials
    // ==========================================
    if ($errors == 0) {
        $query = "SELECT * FROM users WHERE email = '$Email'"; 
        $result = mysqli_query($conn, $query);

        if (mysqli_num_rows($result) == 1) {
            $user = mysqli_fetch_assoc($result);

            // Check if password matches
            if (password_verify($Password, $user['password']) || $Password == $user['password']) { 
                
                // ==========================================
                // Set Session Data
                // ==========================================
                $_SESSION['user_id'] = $user['user_id'];
                $_SESSION['user_name'] = $user['username'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['role'] = $user['role'];

                // ==========================================
                // Redirect Based on Role
                // ==========================================
                if($user['role'] == 'admin'){
                    header("Location: Admin Dashboard/admin_panel.php");
                } else {
                    header("Location: index.php");
                }
                exit;

            } else {
                $login_error = '<p id="errors" style="color:red">Incorrect password</p>';
            }
        } else {
            $login_error = '<p id="errors" style="color:red">Email not found</p>';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="CSS/login.css">
    <link rel="stylesheet" href="CSS/bootstrap.min.css">
</head>
<body>
    <section class="main-sec">
        <h2>E-learning <span><i class="fa-solid fa-circle"></i></span></h2>
        
        <?php if(!empty($login_error)) echo $login_error; ?>
        
        <form action="" method="post">
            <input type="email" name="user-email" id="user-email" placeholder="Email Address" value="<?php if(isset($Email)) echo htmlspecialchars($Email); ?>">
            <?php if(!empty($email_error)) echo $email_error; ?>

            <input type="password" name="user-password" id="user-password" placeholder="Password">
            <?php if(!empty($password_error)) echo $password_error; ?>

            <p> 
               Continue as a  <a href="index.php" class="reg-link">guest</a>
            </p>
            <input class="submit-btn" type="submit" name="Login" value="Login">
        </form>
        
        <a href="register.php" class="reg-link">Sign up</a>
    </section>
</body>
</html>