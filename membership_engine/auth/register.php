<?php
require_once __DIR__ . "/../config/db.php";

$message = "";
$message_class = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $full_name = $conn->real_escape_string($_POST['full_name']);
    $email = $conn->real_escape_string($_POST['email']);
    $phone = $conn->real_escape_string($_POST['phone']);
    $password = $_POST['password'];

    // Check if email already exists
    $check = $conn->query("SELECT * FROM users WHERE email='$email'");

    if ($check->num_rows > 0) {
        $message = "Email already registered!";
        $message_class = "failed";
    } else {

        $password_hash = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO users (full_name, email, phone, password_hash)
                VALUES ('$full_name', '$email', '$phone', '$password_hash')";

        if ($conn->query($sql) === TRUE) {
            $message = "Registration Successful! You can now login.";
            $message_class = "paid";
        } else {
            $message = "Something went wrong!";
            $message_class = "failed";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register | Movie Membership Engine</title>
</head>
<body>

<?php include __DIR__ . "/../includes/header.php"; ?>

<div class="container" style="max-width:450px; margin-top:6vh;">
    <div class="card">
        <h2 style="text-align:center; margin-bottom: 20px;">Create Account</h2>

        <?php if($message){ ?>
            <div style="text-align:center; margin-bottom:15px;">
                <span class="badge <?php echo $message_class; ?>"><?php echo htmlspecialchars($message); ?></span>
            </div>
        <?php } ?>

        <form class="form" method="POST">
            <label>Full Name</label>
            <input type="text" name="full_name" placeholder="John Doe" required>

            <label>Email Address</label>
            <input type="email" name="email" placeholder="name@example.com" required>

            <label>Phone Number</label>
            <input type="text" name="phone" placeholder="Optional mobile number">

            <label>Password</label>
            <input type="password" name="password" placeholder="Create a strong password" required>

            <button type="submit" class="btn primary" style="width:100%; margin-top:10px;">Sign Up Now</button>
        </form>

        <div style="text-align:center; margin-top:20px; font-size:14px; color:var(--muted);">
            Already have an account? <a href="login.php" style="color:var(--brand); text-decoration:none; font-weight:700;">Log in here</a>
        </div>
    </div>
</div>

<?php include __DIR__ . "/../includes/footer.php"; ?>

</body>
</html>
