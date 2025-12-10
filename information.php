<?php
include "config.php";
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $student_name = $_POST['student_name'];
    $student_id = $_POST['student_id'];
    $birth_date = $_POST['birth_date'];
    $phone = $_POST['phone'];
    $gender = $_POST['gender'];
    $email = $_SESSION['email'];
    $account_id = $_SESSION['account_id'];

    $check_student = "SELECT student_id FROM student WHERE student_id = '$student_id'";
    $res = $conn->query($check_student);
    if($res->num_rows > 0){
        echo "رقم الهوية مسجل مسبقاً!";
        exit();
    }

    $sql_student = "INSERT INTO student (student_id, student_name, birth_date, phone, gender, email, account_id)
                VALUES ('$student_id','$student_name', '$birth_date', '$phone', '$gender', '$email', '$account_id')";
    $stmt = $conn->query($sql_student);

    if ($stmt) {
        $_SESSION["student_id"] = $student_id;
        $_SESSION["student_name"] = $student_name;

        header("Location: main.php");
        exit();
    } else {
        echo "حدث خطأ أثناء حفظ بيانات الطالب: " . $conn->error;
    }
}
?>


<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>معلومات الطالب</title>

    <link rel="stylesheet" href="bootstrap-5.3.8-dist/css/bootstrap.min.css" />

    <style>
        body {
            background: #f2f2f2;
            font-family: Cairo, sans-serif;
        }

        .container-box {
            background: #fff;
            width: 90%;
            max-width: 450px;
            margin: 50px auto;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #7a0a0a;
        }
    </style>
</head>

<body>

    <?php include "theheader.php"; ?>

    <div class="container-box">

        <h2>معلومات الطالب</h2>

        <form method="POST" onsubmit="return validateForm();">



            <label>اسم الطالب:</label>
            <input type="text" name="student_name" id="student_name" class="form-control" required>
            <br>

            <label>رقم الهوية:</label>
            <input type="number" name="student_id" id="student_id" class="form-control" required>
            <br>

            <label>تاريخ الميلاد:</label>
            <input type="date" name="birth_date" id="birth_date" class="form-control">
            <br>

            <label>رقم الهاتف:</label>
            <input type="tel" name="phone" id="phone" class="form-control">
            <br>

            <label>الجنس:</label>
            <select name="gender" id="gender" class="form-control">
                <option value="male">ذكر</option>
                <option value="female">انثى</option>
            </select>
            <br>

            <button class="btn btn-danger w-100 mt-3">تأكيد المعلومات</button>

        </form>

    </div>

    <?php include "footer.php"; ?>

    <script>
        function validateForm() {
            let sid = document.getElementById("sid").value;

            if (isNaN(sid) || sid.length !== 9) {
                alert("رقم الهوية يجب أن يكون 9 أرقام");
                return false;
            }


            return true;
        }
    </script>

    <script src="bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>