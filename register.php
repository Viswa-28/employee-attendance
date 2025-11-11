<?php 

include('./config/config.php');
include('./include/header.php');

$username_err = $email_err = $password_err = "";

if (isset($_POST['register'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    if (empty($name)) {
        $name_err = "Name is required";
    }
    if (empty($email)) {
        $email_err = "Email is required";
    }
    if (empty($password)) {
        $password_err = "Password is required";
    }
    if (empty($name_err) && empty($email_err) && empty($password_err)) {
        $sql = "INSERT INTO users (name, email, password, role) VALUES ('$name', '$email', '$password', 'employee')";
        echo $sql;
        $result = mysqli_query($conn, $sql);
        if ($result) {
            header("Location: index.php");
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    }
}

?>

<div class="container rounded p-5 mt-5    ">
    <h1 class="text-white mt-5 text-center">Register</h1>

   <div class="form-container mx-auto w-50 mt-4 p-4  rounded">
     <form action="register.php" method="POST">
        <div class="mb-3 w-50 mx-auto">
            <label for="name" class="form-label text-white">name</label>
            <input type="text" class="form-control" id="name" name="name" >
            <span class="text-danger"><?php echo $username_err; ?></span>
        </div>
        <div class="mb-3 w-50 mx-auto">
            <label for="email" class="form-label text-white">Email</label>
            <input type="email" class="form-control" id="email" name="email" >
            <span class="text-danger"><?php echo $email_err; ?></span>
        </div>
        <div class="mb-3 w-50 mx-auto">
            <label for="password" class="form-label text-white">Password</label>
            <input type="password" class="form-control" id="password" name="password" >
            <span class="text-danger"><?php echo $password_err; ?></span>
        </div>
        <button type="submit" name="register" class="btn-accent mx-auto d-block">Register</button>
        <p class="text-center text-white mt-3">Already have an account? <a href="index.php" class="text-primary">Login here</a></p>
    </form>
   </div>