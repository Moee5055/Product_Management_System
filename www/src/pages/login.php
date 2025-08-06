<?php session_start();
if (isset($_POST['submit'])) {
    $email = $_POST['email'];
    $pwd = $_POST['password'];
    include "../connection.php";
    $sql = "SELECT email, password FROM customers WHERE email='$email'";
    $res = mysqli_query($conn, $sql);
    $hashedPwd = $pwd;
    if ($res->num_rows > 0) {
        while ($data = mysqli_fetch_assoc($res)) {
            if ($hashedPwd == $data['password']) {
                $_SESSION['login_status'] = true;
                header("location: /pages/customer");
            } else {
                $_SESSION['msg'] = "Password doesn't match";
            }
        }
    } else {
        $_SESSION['msg'] = "E-Mail/Username doesn't match";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Customer Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --bg-color: #1e1e2f;
            --card-bg: #2b2b3c;
            --primary: #4e9eff;
            --secondary: #6c63ff;
            --text: #ffffff;
            --input-bg: #3c3c4e;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: var(--bg-color);
            color: var(--text);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .login-card {
            background: var(--card-bg);
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
            width: 350px;
            text-align: center;
        }

        .login-card h2 {
            margin-bottom: 20px;
        }

        .input-group {
            position: relative;
            margin-bottom: 15px;
        }

        .input-group input {
            width: 100%;
            padding: 10px 0px 10px 10px;
            /* extra padding-right for icon */
            border: none;
            border-radius: 5px;
            background: var(--input-bg);
            color: var(--text);
            font-size: 14px;
        }

        .input-group i {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #bbb;
            font-size: 16px;
        }

        button {
            width: 100%;
            padding: 12px;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        button:hover {
            background: var(--secondary);
        }

        .link {
            display: block;
            margin-top: 12px;
            color: var(--primary);
            text-decoration: none;
            font-size: 14px;
        }

        .link:hover {
            color: var(--secondary);
        }
    </style>
</head>

<body>
    <div class="login-card">
        <?php echo isset($_SESSION['msg']) ? "<p class='msg-box'>" . $_SESSION['msg'] . "</p>" : '';  ?>
        <h2>Customer Login</h2>
        <form action="#" method="POST">
            <div class="input-group">
                <input type="email" name="email" placeholder="Email" required>
                <i class="fa fa-envelope"></i>
            </div>
            <div class="input-group">
                <input type="password" name="password" placeholder="Password" required>
                <i class="fa fa-lock"></i>
            </div>
            <button type="submit" name="submit">Login</button>
        </form>
        <a class="link" href="register.php">Don’t have an account? Register</a>
        <a class="link" href="/pages/admin_login.php">Login as Admin/Vendor</a>
    </div>
</body>

</html>
<?php $_SESSION['msg'] = ''; ?>