<?php
session_start(); 
include 'config.php';

if (isset($_POST['signup'])) {
    $fullname = mysqli_real_escape_string($conn, $_POST['fullname']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);

    $checkEmail = mysqli_query($conn, "SELECT email FROM users WHERE email='$email'");
    
    if (mysqli_num_rows($checkEmail) > 0) {
        $error = "Email already registered!";
    } else {
        $query = "INSERT INTO users (fullname, email, password) VALUES ('$fullname', '$email', '$password')";
        
        if (mysqli_query($conn, $query)) {
            $new_user_id = mysqli_insert_id($conn);
            $_SESSION['user_id'] = $new_user_id;
            $_SESSION['fullname'] = $fullname;
            $success = "Account registered! ";
        } else {
            $error = "Database Error: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="login.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@300;400;500&display=swap" rel="stylesheet">
    <title>Join the Bakery</title>
</head>
<body class="auth-bg">
    <div class="auth-wrapper">
        <div class="glass-card">

            <h2>Join the Bakery</h2>
            <p>Create an account to start ordering.</p>

            <?php if(isset($success)): ?>
                <p class="success-msg"><?php echo $success; ?><a href="login.php">Login here</a></p>
            <?php endif; ?>

            <?php if(isset($error)): ?>
                <p class="error-msg"><?php echo $error; ?></p>
            <?php endif; ?>

            <form method="POST">
                <div class="input-group">
                    <input type="text" name="fullname" id="fullname" required placeholder=" ">
                    <label for="fullname">Full Name</label>
                </div>
                <div class="input-group">
                    <input type="email" name="email" id="email" required placeholder=" ">
                    <label for="email">Email Address</label>
                </div>
                <div class="input-group">
                    <input type="password" name="password" id="password" required placeholder=" ">
                    <label for="password">Password</label>
                </div>
                <button type="submit" name="signup" class="btn-primary">Create Account</button>
            </form>

            <p class="login-link">Already a member? <a href="login.php">Login here</a></p>

            <a href="index.php" class="back-to-portal">← Back to Portal</a>

        </div>
    </div>
</body>
</html>