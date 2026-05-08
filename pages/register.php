<?php
include("../includes/header.php");
include("../db/connection.php");

$name = $email = $password = "";
$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (empty($name)) {
        $errors['name'] = "Name required";
    }

    if (empty($email)) {
        $errors['email'] = "Email required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Invalid email";
    } else {
        $check = pg_query_params($conn, "SELECT * FROM users WHERE email=$1", array($email));
        if (pg_num_rows($check) > 0) {
            $errors['email'] = "Email already exists";
        }
    }

    if (empty($password)) {
        $errors['password'] = "Password required";
    } elseif (strlen($password) < 6) {
        $errors['password'] = "Min 6 characters";
    }

    if (empty($errors)) {
        $hashed = password_hash($password, PASSWORD_DEFAULT);

        $query = "INSERT INTO users (name, email, password) VALUES ($1, $2, $3)";
        $result = pg_query_params($conn, $query, array($name, $email, $hashed));

        if ($result) {
    header("Location: login.php?msg=registered");
    exit();
} else {
    echo "<p class='error'>Error!</p>";
}
    }
}
?>

<h2>Register Account</h2>

<div class="login-container">

<form method="POST" class="login-form">

    <!-- NAME -->
    <label>Name</label>
    <input type="text" name="name" placeholder="Enter your name"
        value="<?php echo htmlspecialchars($name); ?>">
    <small class="error"><?php echo $errors['name'] ?? ''; ?></small>

    <!-- EMAIL -->
    <label>Email</label>
    <input type="text" name="email" placeholder="Enter your email"
        value="<?php echo htmlspecialchars($email); ?>">
    <small class="error"><?php echo $errors['email'] ?? ''; ?></small>

    <!-- PASSWORD WITH EYE -->
    <label>Password</label>
    <div class="password-box">
        <input type="password" name="password" id="password" placeholder="Enter your password">
        <span class="eye" onclick="togglePassword()">👁</span>
    </div>
    <small class="error"><?php echo $errors['password'] ?? ''; ?></small>

    <button type="submit">Register</button>

</form>

<!-- LOGIN LINK -->
<p style="text-align:center; margin-top:15px;">
    Already have an account? 
    <a href="login.php" class="register-link">Login here</a>
</p>

</div>

<!-- JS -->
<script>
function togglePassword() {
    var pass = document.getElementById("password");

    if (pass.type === "password") {
        pass.type = "text";
    } else {
        pass.type = "password";
    }
}
</script>

<?php include("../includes/footer.php"); ?>
