 <?php
    include "config.php";
    session_start();

    if (!isset($_SESSION['student_id'])) {
        header("Location: login.php");
        exit();
    }

    $student_id = $_SESSION['student_id'];

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $car_id = $_POST['car_id'];
        $date = $_POST['date'];
        $start_hour = $_POST['start_hour'];
        $start_time = $start_hour . ":00";

        if (empty($car_id) || empty($date) || empty($start_time)) {
            echo "<script>alert('يجب تعبئة جميع الحقول.');</script>";
        } else {
            $selectedDate = new DateTime($date);
            $today = new DateTime();
            $today->setTime(0, 0, 0);

            if ($selectedDate < $today) {
                echo "<script>alert('لا يمكنك اختيار تاريخ سابق!');</script>";
            } else {
                $start = new DateTime($start_time);
                $end = clone $start;
                $end->modify('+50 minutes');
                $end_time = $end->format('H:i');

                $sql = "SELECT booking_id FROM booking 
                                    WHERE car_id = '$car_id' AND date = '$date' 
                                    AND ((start_time <= '$start_time' AND end_time > '$end_time') 
                                    OR (start_time < '$start_time' AND end_time >= '$end_time'))";
                $res = $conn->query($sql);


                if ($res->num_rows > 0) {
                    echo "<script>alert('السيارة غير متاحة في هذا الوقت.');</script>";
                } else {
                    $insert = $conn->prepare("INSERT INTO booking (student_id, car_id, date, start_time, end_time) 
                                          VALUES (?, ?, ?, ?, ?)");
                    $insert->bind_param("iisss", $student_id, $car_id, $date, $start_time, $end_time);
                    if ($insert->execute()) {
                        echo "<script>alert('تم حجز السيارة بنجاح!');</script>";
                    } else {
                        echo "<script>alert('حدث خطأ أثناء الحجز.');</script>";
                    }
                }
                $res->close();
            }
        }
    }
    ?>


<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <title>حجز موعد</title>
    <link rel="stylesheet" href="bootstrap-5.3.8-dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        body {
            background-color: #f8f9fa;
            font-family: "Cairo", sans-serif;
        }

        .navbar .nav-link.active,
        .navbar .nav-link:focus,
        .navbar .nav-link:hover {
            background-color: #b03749;
            color: white !important;
            border-radius: 5px;
        }

        .booking-card {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.12);
            border-top: 6px solid #911c28;
        }

        .dropdown-menu .dropdown-item:hover {
            background-color: #770f20 !important;
            color: #fff !important;
        }


        footer a:hover {
            color: #ffd6dd !important;
            transform: scale(1.1);
            transition: 0.3s;
        }

        label {
            font-weight: bold;
            color: #911c28;
        }

        .form-control,
        .form-select {
            border-color: #911c28;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #b03749;
            box-shadow: 0 0 5px rgba(145, 28, 40, 0.4);
        }

        .btn-book {
            background-color: #911c28;
            color: white;
            font-weight: bold;
            transition: 0.3s;
        }

        .btn-book:hover {
            background-color: #770f20;
            color: #fff;
        }
    </style>
</head>

<body>
   

    <?php include 'theheader.php'; ?>

    <div class="container">
        <h2 class="text-center mb-4 fw-bold" style="color:#911c28;">حجز سيارة</h2>

        <div class="booking-card mx-auto" style="max-width: 550px;">
            <form method="POST">
                <label>اختر السيارة</label>
                <select name="car_id" class="form-select mb-3" required>
                    <option value="">-- اختر السيارة --</option>
                    <?php
                    $car_query = "SELECT car_id, car_name, model FROM car";
                    $car_result = $conn->query($car_query);
                    while ($car = $car_result->fetch_assoc()) {
                        echo "<option value='" . $car['car_id'] . "'>" . $car['car_name'] . " - " . $car['model'] . "</option>";
                    }
                    ?>
                </select>

                <label>تاريخ الحجز</label>
                <input type="date" name="date" class="form-control mb-3" required>

                <label>وقت البداية</label>
                <select name="start_hour" class="form-select mb-3" required>
                    <option value="">-- اختر الساعة --</option>
                    <?php
                    for ($h = 6; $h <= 20; $h++) {
                        $hour = str_pad($h, 2, '0', STR_PAD_LEFT);
                        echo "<option value='{$hour}'>{$hour}:00</option>";
                    }
                    ?>
                </select>
                <p class="text-muted">مدة الحجز: 50 دقيقة تلقائيًا</p>

                <button type="submit" class="btn btn-book w-100">احجز السيارة</button>
            </form>
        </div>
    </div>

    <?php include 'footer.php'; ?>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js"></script>