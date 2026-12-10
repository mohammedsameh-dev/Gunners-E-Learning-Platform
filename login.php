<?php
session_start();

if (isset($_SESSION['user_id'])) {
    if (($_SESSION['role'] ?? '') === 'admin') {
        header("Location: Admin Dashboard/admin_panel.php");
    } else {
        header("Location: index.php");
    }
    exit;
}

$email = "";
$email_error = $password_error = $login_error = "";
$success_msg = isset($_GET['registered']) ? "Account created successfully! Please login." : "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['Login'])) {
    require_once("db.php");

    $email = strtolower(trim($_POST['user-email'] ?? ''));
    $password = $_POST['user-password'] ?? '';
    $is_valid = true;

    if (empty($email)) {
        $email_error = "Please enter your email";
        $is_valid = false;
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $email_error = "Please enter a valid email format";
        $is_valid = false;
    }

    if (empty($password)) {
        $password_error = "Please enter your password";
        $is_valid = false;
    }

    if ($is_valid) {
        $stmt = $conn->prepare("SELECT user_id, username, email, password, role FROM users WHERE email = ? LIMIT 1");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();

            if (password_verify($password, $user['password'])) {
                session_regenerate_id(true);

                $_SESSION['user_id'] = $user['user_id'];
                $_SESSION['user_name'] = $user['username'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['role'] = $user['role'];

                if ($user['role'] === 'admin') {
                    header("Location: Admin Dashboard/admin_panel.php");
                } else {
                    header("Location: index.php");
                }
                exit;
            }
        }

        $login_error = "Invalid email or password";
        $stmt->close();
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
    <link rel="stylesheet" href="CSS/bootstrap.min.css">
    <link rel="stylesheet" href="CSS/login.css">
</head>
<body>
    <section class="main-sec">
        <h2>E-learning <span><i class="fa-solid fa-circle"></i></span></h2>
        
        <?php if (!empty($success_msg)): ?>
            <p class="success-msg" style="color:green"><?= htmlspecialchars($success_msg) ?></p>
        <?php endif; ?>

        <?php if (!empty($login_error)): ?>
            <p class="error-msg" style="color:red"><?= htmlspecialchars($login_error) ?></p>
        <?php endif; ?>
        
        <form action="" method="post">
            <input type="email" name="user-email" id="user-email" placeholder="Email Address" value="<?= htmlspecialchars($email) ?>">
            <?php if (!empty($email_error)): ?>
                <p class="error-msg" style="color:red"><?= htmlspecialchars($email_error) ?></p>
            <?php endif; ?>

            <input type="password" name="user-password" id="user-password" placeholder="Password">
            <?php if (!empty($password_error)): ?>
                <p class="error-msg" style="color:red"><?= htmlspecialchars($password_error) ?></p>
            <?php endif; ?>

            <p>Continue as a <a href="index.php" class="reg-link">guest</a></p>
            <input class="submit-btn" type="submit" name="Login" value="Login">
        </form>
        
        <a href="register.php" class="reg-link">Sign up</a>
    </section>
</body>
</html>
