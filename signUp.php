<?php
include "config.php";
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $user_name = trim($_POST['user_name']);
    $email = trim($_POST['email']);
    $password  = trim($_POST['password']);  

    $check = "SELECT account_id FROM account WHERE email = '$email'";
    $res = $conn->query($check);

    if ($res->num_rows > 0) {
        $error = "البريد الإلكتروني مسجل مسبقاً";
    } else {

        $sql = "INSERT INTO account (user_name, email, password) VALUES ('$user_name', '$email', '$password')";
        $stmt = $conn->query($sql);

        if ($stmt) {

            $_SESSION['account_id'] = $conn->insert_id;
            $_SESSION['email'] = $email;

            header("Location: information.php");
        } else {
            $error = "حدث خطأ أثناء إنشاء الحساب";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إنشاء حساب</title>

    <link rel="stylesheet" href="bootstrap-5.3.8-dist/css/bootstrap.min.css">

    <style>
        body {
            background-color: #f2f2f2;
            font-family: 'Cairo', sans-serif;
        }

        .container-box {
            background: #fff;
            max-width: 450px;
            margin: 60px auto;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        h2 {
            text-align: center;
            color: #7a0a0a;
            margin-bottom: 25px;
        }
    </style>
</head>

<body>

    <?php include "theheader.php"; ?>

    <div class="container-box">

        <h2>إنشاء حساب</h2>

        <?php if (isset($error)): ?>
            <div class="alert alert-danger text-center">
                <?= $error ?>
            </div>
        <?php endif; ?>

        <form method="POST">

            <label class="mt-2">اسم المستخدم</label>
            <input type="text" name="user_name" class="form-control" required>

            <label class="mt-3">البريد الإلكتروني</label>
            <input type="email" name="email" class="form-control" required>

            <label class="mt-3">كلمة المرور</label>
            <input type="password" name="password" class="form-control" required minlength="4">

            <button type="submit" class="btn btn-danger w-100 mt-4">
                إنشاء حساب
            </button>

        </form>

    </div>

    <?php include "footer.php"; ?>

    <script src="bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>