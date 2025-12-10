<?php
session_start();
include "config.php";

if (!isset($_SESSION['roleId']) || $_SESSION['roleId'] != 1) {
    header("Location: login.php");
    exit();
}

$addStudentError = "";
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_student'])) {
    $student_id = $_POST['student_id'];
    $student_name = $_POST['student_name'];
    $birth_date = $_POST['birth_date'];
    $gender = $_POST['gender'];
    $email = $_POST['email'];

    $checkStmt = $conn->prepare("SELECT * FROM student WHERE student_id = ? OR email = ?");
    $checkStmt->bind_param("ss", $student_id, $email);
    $checkStmt->execute();
    $checkResult = $checkStmt->get_result();

    if ($checkResult->num_rows > 0) {
        $addStudentError = "رقم الهوية أو البريد الإلكتروني موجود مسبقًا!";
    } else {
        $insertStmt = $conn->prepare("INSERT INTO student (student_id, student_name, birth_date, gender, email) VALUES (?, ?, ?, ?, ?)");
        $insertStmt->bind_param("sssss", $student_id, $student_name, $birth_date, $gender, $email);
        $insertStmt->execute();
        $insertStmt->close();
        header("Location: admin.php");
        exit();
    }
}

$result = $conn->query("SELECT * FROM student");
$students = $result->fetch_all(MYSQLI_ASSOC);

$result_bookings = $conn->query("SELECT b.*, s.student_name, c.car_name 
    FROM booking b 
    JOIN student s ON b.student_id = s.student_id 
    JOIN car c ON b.car_id = c.car_id 
    ORDER BY b.date DESC, b.start_time DESC");
$bookings = $result_bookings->fetch_all(MYSQLI_ASSOC);

$result_cars = $conn->query("SELECT car_id, car_name FROM car");
$cars = $result_cars->fetch_all(MYSQLI_ASSOC);


if (isset($_POST['add_booking'])) {

    $student_id = $_POST['student_id'];
    $car_id = $_POST['car_id'];
    $date = $_POST['date'];
    $start_time = $_POST['start_time'];
    $end_time = $_POST['end_time'];

    if (empty($student_id) || empty($car_id) || empty($date) || empty($start_time) || empty($end_time)) {
        echo "<script>alert('الرجاء تعبئة جميع الحقول');</script>";
    } else {

        $check = "SELECT booking_id FROM booking
                  WHERE car_id = '$car_id'
                  AND date = '$date'
                  AND (
                        (start_time < '$end_time' AND end_time > '$start_time')
                      )";

        $result = $conn->query($check);

        if ($result->num_rows > 0) {
            echo "<script>alert('السيارة محجوزة في هذا الوقت');</script>";
        } else {

            $sql = "INSERT INTO booking (student_id, car_id, date, start_time, end_time)
                    VALUES ('$student_id', '$car_id', '$date', '$start_time', '$end_time')";

            if ($conn->query($sql)) {
                echo "<script>alert('✅ تم إضافة الحجز بنجاح'); window.location.href='admin.php';</script>";
            } else {
                echo "<script>alert('❌ خطأ أثناء إضافة الحجز');</script>";
            }
        }
    }
}

if (isset($_POST['update_booking'])) {

    $booking_id = $_POST['booking_id'];
    $student_id = $_POST['student_id'];
    $car_id = $_POST['car_id'];
    $date = $_POST['date'];
    $start_time = $_POST['start_time'];
    $end_time = $_POST['end_time'];

    if (empty($booking_id) || empty($student_id) || empty($car_id) || empty($date) || empty($start_time) || empty($end_time)) {
        echo "<script>alert('الرجاء تعبئة جميع الحقول');</script>";
    } else {

        $check = "SELECT booking_id FROM booking
                  WHERE car_id = '$car_id'
                  AND date = '$date'
                  AND booking_id != '$booking_id'
                  AND (start_time < '$end_time' AND end_time > '$start_time')";

        $result = $conn->query($check);

        if ($result->num_rows > 0) {
            echo "<script>alert('يوجد تعارض في وقت الحجز');</script>";
        } else {

            $sql = "UPDATE booking SET
                        student_id = '$student_id',
                        car_id = '$car_id',
                        date = '$date',
                        start_time = '$start_time',
                        end_time = '$end_time'
                    WHERE booking_id = '$booking_id'";

            if ($conn->query($sql)) {
                echo "<script>alert('✅ تم تحديث الحجز بنجاح'); window.location.href='admin.php';</script>";
                header("Location: admin.php");
            } else {
                echo "<script>alert('❌ خطأ أثناء التحديث');</script>";
            }
        }
    }
}

if (isset($_POST['delete_booking'])) {

    $booking_id = $_POST['delete_booking_id'];

    if (!empty($booking_id)) {

        $sql = "DELETE FROM booking WHERE booking_id = '$booking_id'";

        if ($conn->query($sql)) {
            header("Location: admin.php?deleted=1");
            exit();
        } else {
            echo "<script>alert('خطأ أثناء حذف الحجز');</script>";
        }
    }
}

$search = "";

if (isset($_GET['search_student']) && $_GET['search_student'] != "") {
    $search = $_GET['search_student'];
    $stmt = $conn->prepare("
        SELECT b.*, s.student_name, c.car_name
        FROM booking b
        JOIN student s ON b.student_id = s.student_id
        JOIN car c ON b.car_id = c.car_id
        WHERE s.student_name LIKE ?
        ORDER BY b.date DESC, b.start_time DESC
    ");
    $searchParam = "%" . $search . "%";
    $stmt->bind_param("s", $searchParam);
    $stmt->execute();
    $result_bookings = $stmt->get_result();
} else {
    $result_bookings = $conn->query("
        SELECT b.*, s.student_name, c.car_name
        FROM booking b
        JOIN student s ON b.student_id = s.student_id
        JOIN car c ON b.car_id = c.car_id
        ORDER BY b.date DESC, b.start_time DESC
    ");
}

$bookings = $result_bookings->fetch_all(MYSQLI_ASSOC);


?>



<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة الإدارة</title>
    <link rel="stylesheet" href="bootstrap-5.3.8-dist/css/bootstrap.min.css" />
    <link rel="stylesheet" href="bootstrap-icons/font/bootstrap-icons.css">
    <style>
        body {
            font-family: Cairo, sans-serif;
            background: #f2f2f2;
        }

        .container {
            margin-top: 50px;
        }

        .table th,
        .table td {
            text-align: center;
        }
    </style>
</head>

<body>
    <?php include "theheader.php"; ?>

    <div class="container">
        <h2 class="text-center mb-4">إدارة الطلاب</h2>

        <div class="mb-3">
            <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addStudentModal">
                <i class="bi bi-person-plus"></i> إضافة طالب جديد
            </button>
        </div>

        <?php if ($addStudentError != ""): ?>
            <div class="alert alert-danger"><?php echo $addStudentError; ?></div>
        <?php endif; ?>

        <table class="table table-striped table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>رقم الهوية</th>
                    <th>الاسم الكامل</th>
                    <th>تاريخ الميلاد</th>
                    <th>الجنس</th>
                    <th>البريد الإلكتروني</th>
                    <th>الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($students as $student): ?>
                    <tr>
                        <td><?php echo $student['student_id']; ?></td>
                        <td><?php echo $student['student_name']; ?></td>
                        <td><?php echo $student['birth_date']; ?></td>
                        <td><?php echo $student['gender'] == 'Male' ? 'ذكر' : 'أنثى'; ?></td>
                        <td><?php echo $student['email']; ?></td>
                        <td>
                            <!-- زر تعديل -->
                            <form method="GET" action="edit_student.php" style="display:inline;">
                                <input type="hidden" name="student_id" value="<?php echo $student['student_id']; ?>">
                                <button type="submit" class="btn btn-primary btn-sm">تعديل</button>
                            </form>
                            <!-- زر حذف -->
                            <form method="POST" action="delete_student.php" style="display:inline;">
                                <input type="hidden" name="student_id" value="<?php echo $student['student_id']; ?>">
                                <button type="submit" class="btn btn-danger btn-sm"
                                    onclick="return confirm('هل أنت متأكد من حذف هذا الطالب؟')">حذف</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="modal fade" id="addStudentModal" tabindex="-1" aria-labelledby="addStudentModalLabel"
            aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form method="POST" action="">
                        <div class="modal-header">
                            <h5 class="modal-title" id="addStudentModalLabel">إضافة طالب جديد</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-2">
                                <label>رقم الهوية</label>
                                <input type="text" name="student_id" class="form-control" required>
                            </div>
                            <div class="mb-2">
                                <label>الاسم الكامل</label>
                                <input type="text" name="student_name" class="form-control" required>
                            </div>
                            <div class="mb-2">
                                <label>تاريخ الميلاد</label>
                                <input type="date" name="birth_date" class="form-control" required>
                            </div>
                            <div class="mb-2">
                                <label>الجنس</label>
                                <select name="gender" class="form-control" required>
                                    <option value="">اختر الجنس</option>
                                    <option value="Male">ذكر</option>
                                    <option value="Female">أنثى</option>
                                </select>
                            </div>
                            <div class="mb-2">
                                <label>البريد الإلكتروني</label>
                                <input type="email" name="email" class="form-control" required>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" name="add_student" class="btn btn-success">إضافة</button>
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <h2 class="text-center mb-4 mt-5">إدارة الحجوزات</h2>

        <div class="d-flex justify-content-between align-items-center mb-3">

            <!-- زر إضافة حجز -->
            <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addBookingModal">
                <i class="bi bi-plus-circle"></i> إضافة حجز جديد
            </button>

            <!-- مربع البحث -->
            <form method="GET" class="d-flex" style="max-width: 280px;">
                <input type="text" name="search_student" class="form-control form-control-sm me-2"
                    placeholder="بحث باسم الطالب"
                    value="<?php echo isset($_GET['search_student']) ? $_GET['search_student'] : ''; ?>">
                <button class="btn btn-primary btn-sm px-3" type="submit">
                    <i class="bi bi-search"></i> بحث
                </button>

            </form>

        </div>

        <table class="table table-striped table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>الطالب</th>
                    <th>السيارة</th>
                    <th>التاريخ</th>
                    <th>وقت البداية</th>
                    <th>وقت النهاية</th>
                    <th>الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($bookings as $booking): ?>
                    <tr>
                        <td><?php echo $booking['student_name']; ?></td>
                        <td><?php echo $booking['car_name']; ?></td>
                        <td><?php echo $booking['date']; ?></td>
                        <td><?php echo $booking['start_time']; ?></td>
                        <td><?php echo $booking['end_time']; ?></td>
                        <td>
                            <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#editBookingModal"
                                onclick="editBooking(<?php echo $booking['booking_id']; ?>, <?php echo $booking['student_id']; ?>, <?php echo $booking['car_id']; ?>, '<?php echo $booking['date']; ?>', '<?php echo $booking['start_time']; ?>', '<?php echo $booking['end_time']; ?>')">
                                تعديل
                            </button>
                            <button class="btn btn-danger btn-sm" data-bs-toggle="modal"
                                data-bs-target="#deleteBookingModal"
                                onclick="setDeleteBookingId(<?php echo $booking['booking_id']; ?>)">
                                حذف
                            </button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>


    <!-- Add Booking Modal -->
    <div class="modal fade" id="addBookingModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">إضافة حجز جديد</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <select name="student_id" class="form-control mb-2" required>
                            <option value="">اختر الطالب</option>
                            <?php foreach ($students as $student): ?>
                                <option value="<?php echo $student['student_id']; ?>">
                                    <?php echo $student['student_name']; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <select name="car_id" class="form-control mb-2" required>
                            <option value="">اختر السيارة</option>
                            <?php foreach ($cars as $car): ?>
                                <option value="<?php echo $car['car_id']; ?>"><?php echo $car['car_name']; ?></option>
                            <?php endforeach; ?>
                        </select>
                        <input type="date" name="date" class="form-control mb-2" required>
                        <input type="time" name="start_time" class="form-control mb-2" required>
                        <input type="time" name="end_time" class="form-control mb-2" required>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" name="add_booking" class="btn btn-success">إضافة</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="editBookingModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">تعديل الحجز</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <form method="POST">
                    <div class="modal-body">

                        <input type="hidden" name="booking_id" id="edit_booking_id">

                        <select name="student_id" id="edit_student_id" class="form-control mb-2" required>
                            <?php foreach ($students as $student): ?>
                                <option value="<?= $student['student_id']; ?>">
                                    <?= $student['student_name']; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>

                        <select name="car_id" id="edit_car_id" class="form-control mb-2" required>
                            <?php foreach ($cars as $car): ?>
                                <option value="<?= $car['car_id']; ?>">
                                    <?= $car['car_name']; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>

                        <input type="date" name="date" id="edit_date" class="form-control mb-2" required>
                        <input type="time" name="start_time" id="edit_start_time" class="form-control mb-2" required>
                        <input type="time" name="end_time" id="edit_end_time" class="form-control mb-2" required>

                    </div>

                    <div class="modal-footer">
                        <button type="submit" name="update_booking" class="btn btn-primary">
                            تحديث
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>


    <div class="modal fade" id="deleteBookingModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">حذف الحجز</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <p>هل أنت متأكد من حذف هذا الحجز؟</p>
                        <input type="hidden" name="delete_booking_id" id="delete_booking_id">
                    </div>
                    <div class="modal-footer">
                        <button type="submit" name="delete_booking" class="btn btn-danger">حذف</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <?php include "footer.php"; ?>
    <script src="bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function editBooking(booking_id, student_id, car_id, date, start_time, end_time) {
            document.getElementById('edit_booking_id').value = booking_id;
            document.getElementById('edit_student_id').value = student_id;
            document.getElementById('edit_car_id').value = car_id;
            document.getElementById('edit_date').value = date;
            document.getElementById('edit_start_time').value = start_time;
            document.getElementById('edit_end_time').value = end_time;
        }

        function setDeleteBookingId(booking_id) {
            document.getElementById('delete_booking_id').value = booking_id;
        }
    </script>
</body>

</html>