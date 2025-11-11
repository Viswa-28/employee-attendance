<?php 

include('./config/config.php');
include('./include/header.php');

$username_err = $password_err = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['login'])) {

    $email = $_POST['email'];
    $password = $_POST['password'];
    if (empty($email)) {
        $email_err = "Email is required";
    }
    if (empty($password)) {
        $password_err = "Password is required";
    }
    if (empty($email_err) && empty($password_err)) {
        $sql = "SELECT * FROM users WHERE email='$email' AND password='$password'";
        $result = mysqli_query($conn, $sql);
        if (mysqli_num_rows($result) == 1) {
            session_start();
            $_SESSION['email'] = $email;
            $_SESSION['role'] = mysqli_fetch_assoc($result)['role'];
            if ($_SESSION['role'] == 'admin') {
                $_SESSION['is_admin'] = true;
                header("Location: admin-dashboard.php");
            }
            else {
                $_SESSION['is_admin'] = false;
                header("Location: user-dashboard.php");
            }
        } else {
            $password_err = "Invalid username or password";
        }
    }
}

?>

<div class="container   rounded p-5 mt-5    ">
    <h1 class="text-white mt-5 text-center">Login</h1>

   <div class="form-container mx-auto w-50 mt-4 p-4 rounded">
     <form action="index.php" method="POST" class="border-3">
        <div class="mb-3 w-50 mx-auto">
            <label for="email" class="form-label text-white">email</label>
            <input type="text" class="form-control" id="email" name="email" >
            <span class="text-danger"><?php echo $username_err; ?></span>
        </div>
        <div class="mb-3 w-50 mx-auto">
            <label for="password" class="form-label text-white">Password</label>
            <input type="password" class="form-control" id="password" name="password" >
            <span class="text-danger"><?php echo $password_err; ?></span>
        </div>
        <button type="submit" name="login" class="btn-accent mx-auto d-block">Login</button>
    </form>
    <p class="text-center text-white mt-3">Don't have an account? <a href="register.php" class="text-primary">Register here</a></p>
   </div>
</div>