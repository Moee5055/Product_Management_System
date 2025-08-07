<?php session_start();
if (isset($_SESSION['admin_login_status']) == true) header("location: /admin") ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Admin/Vendor Registration</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="/public/css/register_form.css">
    <style>
        :root {
            --bg-color: #181820;
            --card-bg: #242435;
            --primary: #ff7b54;
            --secondary: #ff9671;
            --text: #ffffff;
            --input-bg: #3a3a50;
        }

        h2 {
            margin-bottom: 20px;
            color: var(--secondary);
        }

        button {
            background: var(--primary);
        }

        button:hover {
            background: var(--secondary);
        }

        .link {
            color: var(--primary);
        }

        .link:hover {
            color: var(--secondary);
        }
    </style>
</head>

<body>
    <div class="register-card">
        <?php if (!empty($_SESSION['msg'])) {
            echo "<p>{$_SESSION['msg']}</p>";
            unset($_SESSION['msg']);
        } ?>
        <h2>Admin/Vendor Register</h2>
        <form action="./admin_insert.php" method="POST" name="user_form" enctype="multipart/form-data" novalidate>
            <div class="input-group">
                <input type="text" id="fname" name="fullname" placeholder="Full name" value="">
            </div>
            <div class="input-group">
                <input type="text" id="phone" name="phone" placeholder="Phone" value="">
            </div>
            <div class="input-group">
                <input type="text" id="email" name="email" placeholder="Email" value="">
            </div>
            <div class="input-group">
                <input type="password" id="pwd" name="password" placeholder="Password" value="">
            </div>
            <div class="input-group">
                <input type="password" id="cpwd" name="cpassword" placeholder="Confirm Password" value="">
            </div>
            <div class="input-group">
                <input type="text" id="addr" name="address" placeholder="Address" value="">
            </div>
            <div class="input-group" style="display: flex;">
                <input type="checkbox" style="width:auto; font-size: auto;" id="agree" name="agree" value="1" />
                <label for="agree">I agree with the <a href="#" title="" style="color: white;">Terms &amp; Conditions</a></label>
            </div>
            <button type="submit" name="submit">Register Now</button>
        </form>
        <a class="link" href="admin_login.php">Already have an account? Login</a>
        <a class="link" href="./register.php">Register as Customer</a>
    </div>
</body>

</html>