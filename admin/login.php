<?php
session_start();
include("../includes/header.php");
include("../db/connection.php");

$error = "";
$email = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    // ✅ VALIDATION
    if (empty($email)) {
        $error = "Email is required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format";
    } elseif (empty($password)) {
        $error = "Password is required";
    } elseif (!preg_match("/^(?=.*[A-Z])(?=.*[0-9]).{6,}$/", $password)) {
        $error = "Password must contain at least 1 uppercase letter and 1 number";
    } else {

        // ✅ SAFE QUERY
        $query = "SELECT * FROM admin WHERE email = $1";
        $result = pg_query_params($conn, $query, array($email));

        if ($result && pg_num_rows($result) == 1) {

            $admin = pg_fetch_assoc($result);

            // 🔐 PASSWORD CHECK
            if ($password === $admin['password']) {

                $_SESSION['admin'] = true;
                $_SESSION['admin_id'] = $admin['admin_id'];
                $_SESSION['admin_email'] = $admin['email'];

                header("Location: dashboard.php");
                exit();

            } else {
                $error = "Incorrect password";
            }

        } else {
            $error = "Admin not found";
        }
    }
}
?>

<h2>Admin Login</h2>

<form method="POST">

    <label>Email</label><br>
    <input type="text" name="email" placeholder="Enter admin email"
           value="<?php echo htmlspecialchars($email); ?>"><br><br>

    <label>Password</label><br>
    <input type="password" name="password" placeholder="Enter password"><br><br>

    <span style="color:red;"><?php echo $error; ?></span><br><br>

    <button type="submit">Login</button>

</form>

<?php include("../includes/footer.php"); ?>
