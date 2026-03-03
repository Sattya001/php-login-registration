<?php
include "db.php";

if(isset($_POST['register'])){

    $email = $_POST['email'];
    $password = $_POST['password'];

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO member (email,password) 
            VALUES ('$email','$hashed_password')";

    if(mysqli_query($conn,$sql)){
        header("Location: login.php");
        exit();
    }
    else{
        echo "Account already exists";
    }
}
?>

<!DOCTYPE html>
<html>
<body>

<h2>Registration Form</h2>

<form method="POST">
    Email: <input type="email" name="email" required><br><br>
    Password: <input type="password" name="password" required><br><br>
    <button type="submit" name="register">Register</button>
</form>

<p>Already have an account? 
<a href="login.php">Login here</a></p>

</body>
</html>
