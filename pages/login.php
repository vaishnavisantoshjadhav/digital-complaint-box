<?php
session_start();
include("../includes/header.php");
include("../db/connection.php");

$email = $password = "";
$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    // Validation
    if (empty($email)) {
        $errors['email'] = "Email required";
    }

    if (empty($password)) {
        $errors['password'] = "Password required";
    }

    // If no validation errors
    if (empty($errors)) {

        $query = "SELECT * FROM users WHERE email=$1";
        $result = pg_query_params($conn, $query, array($email));

        if (pg_num_rows($result) == 1) {

            $user = pg_fetch_assoc($result);

            if (password_verify($password, $user['password'])) {

                $_SESSION['user_id'] = $user['user_id'];
                $_SESSION['email'] = $user['email'];

                header("Location: complaint.php");
                exit();

            } else {
                $errors['password'] = "Wrong password";
            }

        } else {
            $errors['email'] = "User not found";
        }
    }
}
?>
<?php
if(isset($_GET['msg']) && $_GET['msg'] == 'registered'){
    echo "<p class='success' style='text-align:center; color:green;'>
            Registered Successfully! Please login ✅
          </p>";
}
?>
<h2>User Login</h2>


<div class="login-container">

<form method="POST" class="login-form">

    <!-- EMAIL -->
    <label>Email</label>
    <input type="text" name="email" placeholder="Enter your email"
        value="<?php echo htmlspecialchars($email); ?>">
    <small class="error"><?php echo $errors['email'] ?? ''; ?></small>

    <!-- PASSWORD WITH EYE ICON -->
    <label>Password</label>
    <div class="password-box">
        <input type="password" name="password" id="password" placeholder="Enter your password">
        <span class="eye" onclick="togglePassword()">👁</span>
    </div>
    <small class="error"><?php echo $errors['password'] ?? ''; ?></small>

    <button type="submit">Login</button>

</form>

<!-- REGISTER LINK -->
<p style="text-align:center; margin-top:15px;">
    Don't have an account? 
    <a href="register.php" class="register-link">Register here</a>
</p>

</div>

<!-- JS FUNCTION -->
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
