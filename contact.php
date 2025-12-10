<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تواصل معنا - مدرسة الاتحاد</title>
    <link rel="icon" type="image/png" href="صور/transport.png" />
    
    <link rel="stylesheet" href="bootstrap-5.3.8-dist/css/bootstrap.min.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
    body {
        background-color: #e9ecef;
        font-family: "Cairo", sans-serif;
        margin: 0;
    }

    .page-title {
        background-color: #b71c1c;
        color: white;
        padding: 25px 0;
        text-align: center;
        font-size: 32px;
        font-weight: bold;
        box-shadow: 0px 3px 10px rgba(0,0,0,0.2);
    }

    .map-container {
        width: 100%;
        max-width: 900px;
        margin: 30px auto;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0px 4px 12px rgba(0,0,0,0.25);
    }

    iframe {
        width: 100%;
        height: 450px;
        border: 0;
    }

    .info-wrapper {
        display: flex;
        justify-content: center;
        gap: 25px;
        flex-wrap: wrap;
        max-width: 900px;
        margin: 30px auto;
    }

    .info-box {
        background: #fff;
        padding: 25px;
        flex: 1;
        min-width: 320px;
        border-radius: 10px;
        box-shadow: 0px 4px 10px rgba(0,0,0,0.15);
    }

    .info-title {
        color: #b71c1c;
        font-weight: bold;
        font-size: 22px;
        margin-bottom: 15px;
    }

    .trainer {
        background: #f4f4f4;
        padding: 15px;
        border-radius: 8px;
        border-right: 5px solid #8e0000;
        margin-bottom: 15px;
        font-size: 18px;
    }

    .trainer .label {
        color: #b71c1c;
        font-weight: bold;
    }

    .location-text {
        font-size: 18px;
        line-height: 1.7;
        background: #f4f4f4;
        padding: 18px;
        border-radius: 8px;
        border-right: 5px solid #8e0000;
        margin-top: 10px;
    }

    footer a:hover {
        color: #ffd6dd !important;
        transform: scale(1.1);
        transition: 0.3s;
    }

    @media (max-width: 480px) {
        .container {
            padding: 20px;
        }
        footer p {
            font-size: 12px !important;
        }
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


<div class="page-title">تواصل معنا</div>

<div class="map-container">
    <iframe 
      src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d338.8061964530411!2d35.029245!3d32.316291!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMzLCsDE5JzAwLjYiTiAzNcKwMDEnNDUuMyJF!5e0!3m2!1sar!2sps!4v1733680000000"
      allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">
    </iframe>
</div>

<div class="info-wrapper">

    <div class="info-box">
        <div class="info-title">مدربي السياقة</div>

        <div class="trainer">
            <div class="label">أ. ماجد خليل</div>
            0599812755
        </div>

        <div class="trainer">
            <div class="label">أ. محمد ماجد</div>
            0569723019
        </div>
    </div>

    <div class="info-box">
        <div class="info-title">موقع مدرسة الاتحاد</div>

        <div class="location-text">
            طولكرم – شارع الحدادين – مقابل صيدلية الرحمة
        </div>
    </div>

</div>

<?php include 'footer.php'; ?>


<script src="bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>