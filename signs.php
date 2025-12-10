<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>شرح التؤوريا</title>
<link rel="icon" type="image/png" href="img/transport.png" />

<link rel="stylesheet" href="bootstrap-5.3.8-dist/css/bootstrap.min.css" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
    body {
        font-family: Cairo, sans-serif;
        background: #f2f2f2;
        margin: 0;
        padding: 0;
    }
    .container-box {
        background: #ffffff;
        width: 90%;
        max-width: 800px;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 6px 20px rgba(0,0,0,0.1);
        margin: 40px auto;
        text-align: center;
    }
    iframe {
        width: 100%;
        height: 600px;
        border-radius: 10px;
        border: none;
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


<div class="container-box">
    <h2 style="color:#7a0a0a; margin-bottom:20px;">شرح إشارات السير</h2>

    <iframe src="https://mekkawe.com/assets/files/signs.pdf"></iframe>
</div>
 <?php include 'footer.php'; ?>

     <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>