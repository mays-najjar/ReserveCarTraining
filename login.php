<?php
include "config.php";
$user = "";
$pass = "";
$flag = 0;
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["email"])) {
        $email = $_POST["email"];
    }
    if (isset($_POST["password"])) {
        $pass = $_POST["password"];
    }

    $sql = "Select * from account where email= '$email' and password = '$pass'";
    $res = $conn->query($sql);
    if ($res->num_rows > 0) {
        $row = $res->fetch_assoc();
        session_start();
        if ($row['role_id'] == "1") {

            $_SESSION['userId'] = $row['account_id'];
            $_SESSION['username'] = $row['user_name'];
            $_SESSION['email'] = $row['email'];
            $_SESSION['roleId'] = $row['role_id'];
            header("Location: admin.php");
        } else if ($row['role_id'] == "2") {
            $_SESSION['userId'] = $row['account_id'];
            $_SESSION['username'] = $row['user_name'];
            $_SESSION['email'] = $row['email'];
            $_SESSION['roleId'] = $row['role_id'];

            header("Location: main.php");
        }


    } else {
        $flag = 1;
    }
}
?>


<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول</title>
    <link rel="stylesheet" href="bootstrap-5.3.8-dist/css/bootstrap.min.css" />
    <link rel="stylesheet" href="bootstrap-icons/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Cairo, sans-serif;
            background: #f2f2f2;
            min-height: 100vh;
        }


        .login-container {
            background: #ffffff;
            width: 90%;
            max-width: 400px;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
            margin: 60px auto;
        }


        h2 {
            text-align: center;
            margin-bottom: 25px;
            color: #7a0a0a;
            font-size: 24px;
        }

        label {
            font-weight: 600;
            margin-bottom: 5px;
            display: block;
            color: #7a0a0a;
            font-size: 15px;
        }

        input {
            width: 100%;
            padding: 12px;
            border-radius: 6px;
            border: 1px solid #bbb;
            margin-bottom: 15px;
            font-size: 14px;
        }

        .login-btn {
            border-radius: 25px;
            margin-top: 15px;
            width: 100%;
        }


        button:hover {
            background: #b80000;
        }

        .link {
            margin-top: 15px;
            text-align: center;
            color: #8d0000;
            font-weight: 600;
            font-size: 14px;
        }

        .link a {
            text-decoration: none;
            color: #b80000;
        }

        @media screen and (max-width: 480px) {
            .container {
                padding: 20px;
            }

            h2 {
                font-size: 22px;
            }

            input,
            button {
                font-size: 15px;
            }
        }

        @media screen and (min-width: 768px) and (max-width: 1024px) {
            .container {
                width: 70%;
            }
        }

        footer {
            display: block;
            width: 100%;
        }

        .navbar .nav-link.active,
        .navbar .nav-link:focus,
        .navbar .nav-link:hover {
            background-color: #b03749;
            color: white !important;
            border-radius: 5px;
        }
    </style>

</head>

<body>
    <?php include 'theheader.php'; ?>


    <div class="login-container">

        <h2>تسجيل الدخول</h2>
        <form method="POST" action="login.php">
            <label>البريد الإلكتروني</label>
            <input type="text" id="email" name="email" placeholder="example@email.com">

            <label>كلمة المرور</label>
            <input type="password" id="pass" name="password" placeholder="أدخل كلمة المرور">
            <?php if ($flag == 1): ?>
                <div>
                    <h5>Incorrect Password or Username</h5>
                </div>
            <?php endif; ?>
            <button class="btn btn-danger login-btn" onclick="loginNow()">تسجيل دخول</button>

        </form>

        <div class="link">
            هل لديك حساب؟ <a href="SignUp.html">قم بإنشاء حسابك الآن</a>
        </div>

    </div>

    <script>
        function loginNow() {
            var email = document.getElementById("email").value;
            var pass = document.getElementById("pass").value;

            var arr = email.split("@");

            if (arr.length === 2 && arr[0].length > 0 && arr[1].length > 0) {

                var domain = arr[1].split('.');

                if (domain.length === 2 && domain[0].length > 0 && domain[1].length >= 2) {

                    if (pass.length >= 4) {
                        alert("تم تسجيل الدخول بنجاح!");
                    } else {
                        alert("كلمة المرور قصيرة جدًا");
                    }

                } else {
                    alert("البريد الإلكتروني غير صالح");
                }

            } else {
                alert("البريد الإلكتروني غير صالح");
            }
        }
    </script>

    <?php include 'footer.php'; ?>

    <script src="bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>