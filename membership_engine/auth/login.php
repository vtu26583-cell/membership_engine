<?php
session_start();
require_once __DIR__ . "/../config/db.php";

$message = "";
$message_class = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST['email'];
    $password = $_POST['password'];

    $result = $conn->query("SELECT * FROM users WHERE email='$email' LIMIT 1");

    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();

        if ($user['status'] !== 'active') {
            $message = "Your account is blocked!";
            $message_class = "failed";
        } else if (password_verify($password, $user['password_hash'])) {

            // Save session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['full_name'] = $user['full_name'];
            $_SESSION['role'] = $user['role'];

            header("Location: ../dashboard/index.php");
            exit;
        } else {
            $message = "Invalid password!";
            $message_class = "failed";
        }
    } else {
        $message = "Email not found!";
        $message_class = "failed";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login | Movie Membership Engine</title>
</head>
<body>

<?php include __DIR__ . "/../includes/header.php"; ?>

<div class="container" style="max-width:400px; margin-top:8vh;">
    <div class="card">
        <h2 style="text-align:center; margin-bottom: 20px;">Login Access</h2>

        <?php if($message){ ?>
            <div style="text-align:center; margin-bottom:15px;">
                <span class="badge <?php echo $message_class; ?>"><?php echo htmlspecialchars($message); ?></span>
            </div>
        <?php } ?>

        <form class="form" method="POST">
            <label>Email Address</label>
            <input type="email" name="email" placeholder="Enter your email" required>
            
            <label>Password</label>
            <input type="password" name="password" placeholder="Enter password" required>
            
            <button type="submit" class="btn primary" style="width:100%; margin-top:10px;">Login to Account</button>
        </form>

        <div style="text-align:center; margin-top:20px; font-size:14px; color:var(--muted);">
            New user? <a href="register.php" style="color:var(--brand); text-decoration:none; font-weight:700;">Create an account</a>
        </div>
    </div>
</div>

<?php include __DIR__ . "/../includes/footer.php"; ?>

</body>
</html>