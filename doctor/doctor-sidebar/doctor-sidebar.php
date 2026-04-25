<?php

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../doctor-sidebar/doctor-sidebar.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
    <title>Doctor Sidebar</title>
</head>
<body>
    <div class="sidebar">

        <div class="title">
            <div class="logo">
                <i class="fa-solid fa-house-medical"></i>
            </div>
            <p>عيادة الشفاء</p>
        </div>

        <div class="content">
            <div class="links">
                <i class="fa-solid fa-magnifying-glass-chart"></i>
                <a href="../doctor/doctor-dashboard.php">لوحة التحكم</a>
            </div>
            <div class="links">
                <i class="fa-solid fa-calendar-days"></i>
                <a href="../doctor/doctor-appointments.php">المواعيد</a>
            </div>
            <div class="links">
                <i class="fa-solid fa-hospital-user"></i>
                <a href="../doctor/patients-list.php">المرضى</a>
            </div>
            <div class="links">
                <i class="fa-solid fa-pills"></i>
                <a href="../doctor/med-list.php">الادوية</a>
            </div>
            <div class="links">
                <i class="fa-solid fa-comments-medical"></i>
                <a href="../doctor/consultations.php">الاستشارات</a>
            </div>
            <div class="links">
                <i class="fa-regular fa-circle-user"></i>
                <a href="../doctor/doctor-profile.php">الشخصي</a>
            </div>
        </div>

        <div class="profile">
            <div class="pro">
                <div class="prologo">
                    <i class="fa-solid fa-user-doctor"></i>
                </div>
                <p>اسم الطبيب</p>
            </div>
            <div class="logout">
                <button type="submit">تسجيل الخروج  <i class="fa-solid fa-arrow-right-from-bracket"></i></button>
            </div>
        </div>

    </div>
</body>
</html>