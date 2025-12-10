<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>مدرسة الاتحاد</title>
    <link rel="icon" type="image/png" href="img/transport.png" />
    

    <link rel="stylesheet" href="bootstrap-5.3.8-dist/css/bootstrap.min.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">




     <style>
      body {
        background-color: #f8f9fa;
        font-family: "Cairo", sans-serif;
     }

    .hero-section {
        height: 70vh;
        position: relative;
        overflow: hidden;
    }

    .hero-section img {
        width: 100%;
        height: 70vh;
        object-fit: cover;
        position: absolute;
        animation: slide 18s infinite;
    }

    @keyframes slide {
        0% { opacity: 1; }
        33% { opacity: 0; }

        33.01% { opacity: 0; }
        66% { opacity: 1; }

        66.01% { opacity: 0; }
        100% { opacity: 0; }
    }

    .hero-btn {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
    }

  
    .flip-card {
        background-color: transparent;
        width: 100%;
        height: 250px;
        perspective: 1000px;
    }
    .flip-card-inner {
        position: relative;
        width: 100%;
        height: 100%;
        text-align: center;
        transition: transform 0.8s;
        transform-style: preserve-3d;
    }
    .flip-card:hover .flip-card-inner {
        transform: rotateY(180deg);
    }
    .flip-card-front, .flip-card-back {
        position: absolute;
        width: 100%;
        height: 100%;
        backface-visibility: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        padding: 10px;
    }
    .flip-card-front {
        background-color: #911c28;
        color: white;
        flex-direction: column;
    }
    .flip-card-back {
        background-color: #6c757d;
        color: white;
        transform: rotateY(180deg);
        font-size: 14px;
        line-height: 1.7;
    }

 
    .navbar .nav-link.active,
    .navbar .nav-link:focus,
    .navbar .nav-link:hover {
        background-color: #b03749;
        color: white !important;
        border-radius: 5px;
    }

  
    .btn-custom {
        background-color: #911c28 !important;
        border: 2px solid #911c28 !important;
        color: #f8f9fa !important;
        transition: background-color 0.3s ease;
    }
    .btn-custom:hover {
        background-color: #770f20 !important;
        border-color: #770f20 !important;
        color: #f8f9fa !important;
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


    @media (max-width: 768px) {

        
        .hero-section {
            height: 45vh;
        }
        .hero-section img {
            height: 45vh;
        }
        .hero-btn {
            top: 55%;
        }

        .flip-card {
            height: 320px;
        }
        .flip-card-back {
            font-size: 13px;
        }

       
        body {
            font-size: 14px;
        }

        footer p {
            font-size: 12px !important;
        }
    }
    

     @media screen and(max-width: 480px) {
  .container {
        padding: 20px;
    }}
</style>

</head>
<body>
    <?php include 'theheader.php'; ?>

    
    <section class="hero-section">
        <img src="img/blackcar.jpg" style="animation-delay:0s;">
        <img src="img/truck.jpg" style="animation-delay:6s;">
        <img src="img/redcar.jpg" style="animation-delay:12s;">

        <div class="hero-btn text-center">
    <a href="Appointments.php" class="btn btn-lg px-4 py-2 fw-bold btn-custom">احجز موعدك</a>
</div>

    </section>

 
    <div class="container my-5">
        <div class="row g-4">

            <div class="col-md-4">
                <div class="flip-card">
  <div class="flip-card-inner">
    <div class="flip-card-front" style="display:flex; flex-direction:column; align-items:center; justify-content:center;">
      <i class="fa-solid fa-stethoscope fa-fade" style="color:white; font-size:40px; margin-bottom:10px;"></i>  
      <div>الفحص الطبي</div>
    </div>
    <div class="flip-card-back">
      الفحص الطبي هو الخطوة الأولى بعد عمل المعاملة في مدرسة السياقة، ويمكن التقدم للفحص الطبي في دائرة الصحة أيام الأحد، الاثنين والخميس من الساعة 08:00 صباحاً إلى 10:30 صباحاً ويفضل الذهاب مبكراً قدر المستطاع، ويجب عدم تناول الفطور قبل الفحص لطلاب رخصة الشحن وما فوق.
    </div>
  </div>
</div>

            </div>

            <div class="col-md-4">
                <div class="flip-card">
  <div class="flip-card-inner">
    <div class="flip-card-front" style="display:flex; flex-direction:column; align-items:center; justify-content:center;">
      <i class="fa-solid fa-book-open fa-fade" style="color:white; font-size:40px; margin-bottom:10px;"></i>
      <div>الفحص النظري (التؤوريا) </div>
    </div>
    <div class="flip-card-back">بعد دراسة التؤوريا جيداً والتدرب على الامتحانات التدريبية للتؤوريا الموجودة على موقعنا الاتحاد لتعليم السياقة، يمكن التقدم لامتحان التؤوريا الرسمي في أي يوم من الأحد إلى الخميس ، وفي اليوم المحدد للامتحان يجب التواجد في الدائرة من الساعة 08:30 صباحاً وانتظار الدور.
    </div>
  </div>
</div>

            </div>

            <div class="col-md-4">
                <div class="flip-card">
  <div class="flip-card-inner">
    <div class="flip-card-front" style="display:flex; flex-direction:column; align-items:center; justify-content:center;">
      <i class="fa-solid fa-id-card fa-fade" style="color:white; font-size:40px; margin-bottom:10px;"></i> 
      <div> الحصول على رخصة</div>
    </div>
    <div class="flip-card-back">بعد النجاح بالامتحان العملي (التست) يمكنك الحصول على رخصة السياقة من سلطة الترخيص (دائرة السير) في أي يوم من الأحد إلى الخميس من الساعة 08:00 صباحاً إلى 01:00 مساءً مع ضرورة احضار بطاقة الهوية الشخصية والذهاب شخصياً لاستلام الرخصة.
    </div>
  </div>
</div>

            </div>

        </div>
    </div>

    <?php include 'footer.php'; ?>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>