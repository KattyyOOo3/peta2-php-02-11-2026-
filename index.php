<?php 
    session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

    <?php 
        if(isset($_POST["submit"])){
            $_SESSION['name'] = $_POST['fullname'];
            $_SESSION['age'] = $_POST['age'];
            $_SESSION['citizen'] = $_POST['citizenship'];
            $_SESSION['grade'] = $_POST['gardeLevel'];
            $_SESSION['sex'] = $_POST['sex'];
            $_SESSION['address'] = $_POST['address'];
            $_SESSION['email'] = $_POST['email'];
            $_SESSION['password'] = $_POST['password'];
        }
    ?>

    <center>
        <h1>Register</h1>
        <form method="post">

            <input type="text" name="fullname" placeholder="Enter your full name:">
            <input type="number" name="age" placeholder="Enter your age:">
            <select name="citizenship">
                <option value="pinoy">Filipino</option>
                <option value="cano">Americano</option>
                <option value="hapon">Japanese</option>
                <option value="indiano">Indian</option>
                <option value="spanyol">Spanish</option>
                <option value="korean">Korean</option>
            </select>

            <select name="gardeLevel">
                <option value="11">Grade 11</option>
                <option value="12">Grade 12</option>
            </select>

            <input type="radio" name="sex" value="Male" id="male">
            <label for="male">Male</label>

            <input type="radio" name="sex" value="Female" id="female">
            <label for="female">Female</label>

            <input type="text" name="address" placeholder="Enter your address:">
            
            <input type="email" name="email" placeholder="Enter your email:">
            <input type="password" name="password" placeholder="Enter your password:">

            <br>
            <br>

            <input type="submit" name="sumit">

        </form>

            <hr>
        <?php 
            if(isset($_POST['logon-submit'])){
                $login_email = $_POST['login-email'];
                $login_password = $_POST['login-password'];
                $stored_email = $_POST['email'];
                $stored_password = $_POST['password'];

                if ($login_email === $stored_email && $login_password === $stored_password){
                    $remarks = "Login succesful!";
                }
                else{
                    $remarks = "Login failed!";
                }
            }
        ?>

        <h1>LOGIN</h1>
        <br>
        <form method="post">
            <input type="email" name="login-email" placeholder="Enter your email">
            <input type="password" name="login-password" placeholder="Enter your password">
            <input type="submit" name="login-submit">
        </form>

        <br>
        <br>

        <h2>
            <?= $remarks ?>
        </h2>

    </center>
</body>
</html>