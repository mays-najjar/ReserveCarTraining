<?php
session_start();
?>

<header>
    <nav class="navbar navbar-expand-lg navbar-dark flex-wrap px-3" style="background-color:#911c28;">
    <a class="navbar-brand fw-bold text-white" href="Main.php">
        <img src="img/transport.png" width="30" height="30" class="me-2" style="margin-left:8px;">
        مدرسة الاتحاد
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
        <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navMenu">
        <ul class="navbar-nav ms-auto">
            <li class="nav-item"><a class="nav-link text-white" href="Main.php">الصفحة الرئيسية</a></li>

            <?php if(isset($_SESSION['aid'])): ?>
                <!-- المستخدم مسجل الدخول -->
                <li class="nav-item"><a class="nav-link text-white" href="logout.php">خروج</a></li>
            <?php else: ?>
                <!-- المستخدم غير مسجل الدخول -->
                <li class="nav-item"><a class="nav-link text-white" href="login.php">دخول</a></li>
                <li class="nav-item"><a class="nav-link text-white" href="SignUp.php">انشاء حساب</a></li>
            <?php endif; ?>

            <li class="nav-item"><a class="nav-link text-white" href="Contact.php">تواصل معنا</a></li>

            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle text-white" href="#" id="est3lamDropdown" role="button"
                   data-bs-toggle="dropdown" aria-expanded="false">
                    استعلام
                </a>
                <ul class="dropdown-menu text-end" aria-labelledby="est3lamDropdown" 
                    style="background-color:#911c28; border:none;">
                    <li><a class="dropdown-item text-white" href="https://www.mot.gov.ps/theoretical-exam">نتائج الامتحان النظري</a></li>
                    <li><a class="dropdown-item text-white" href="https://www.mot.gov.ps/practical-exam">نتائج الامتحان العملي</a></li>
                    <li><a class="dropdown-item text-white" href="signs.php">شرح التؤوريا</a></li>
                </ul>
            </li>
        </ul>
    </div>
</nav>
</header>
