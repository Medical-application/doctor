<?php ?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="patients-list.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <title>المرضى</title>
</head>
<body>
    <div class="main">
        <?php include '../doctor-sidebar/doctor-sidebar.php' ?>
        <div class="container">

            <div class="page-header">
                <h2>المرضى</h2>
                <p>قائمة جميع المرضى المسجلين</p>
            </div>

            <div class="search-box">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="text" placeholder="ابحث عن مريض...">
            </div>

            <div class="patients-grid">
                <div class="patient-card">
                    <div class="pat-avatar"><i class="fa-solid fa-user"></i></div>
                    <h3>أحمد محمد</h3>
                    <p class="info">العمر: 32 سنة</p>
                    <p class="phone"><i class="fa-solid fa-phone"></i> 0555123456</p>
                    <button class="btn-view"><i class="fa-solid fa-eye"></i> عرض الملف</button>
                </div>
                <div class="patient-card">
                    <div class="pat-avatar"><i class="fa-solid fa-user"></i></div>
                    <h3>سارة علي</h3>
                    <p class="info">العمر: 27 سنة</p>
                    <p class="phone"><i class="fa-solid fa-phone"></i> 0661234567</p>
                    <button class="btn-view"><i class="fa-solid fa-eye"></i> عرض الملف</button>
                </div>
                <div class="patient-card">
                    <div class="pat-avatar"><i class="fa-solid fa-user"></i></div>
                    <h3>يوسف خالد</h3>
                    <p class="info">العمر: 45 سنة</p>
                    <p class="phone"><i class="fa-solid fa-phone"></i> 0770987654</p>
                    <button class="btn-view"><i class="fa-solid fa-eye"></i> عرض الملف</button>
                </div>
            </div>

        </div>
    </div>
</body>
</html>