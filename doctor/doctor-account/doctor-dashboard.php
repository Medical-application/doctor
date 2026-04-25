<?php ?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="doctor-dashboard.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <title>لوحة تحكم الطبيب</title>
</head>
<body>
    <div class="main">
        <?php include '../doctor-sidebar/doctor-sidebar.php' ?>
        <div class="dashboard">

            <div class="welcome">
                <h2>مرحبا، د. اسم الطبيب</h2>
                <p>إليك ملخص يومك في العيادة</p>
            </div>

            <div class="stats">
                <div class="mini-container">
                    <p>إجمالي المواعيد</p>
                    <span>24</span>
                    <div class="holder"><i class="fa-solid fa-calendar-plus"></i></div>
                </div>
                <div class="mini-container">
                    <p>مواعيد اليوم</p>
                    <span>6</span>
                    <div class="holder"><i class="fa-solid fa-business-time"></i></div>
                </div>
                <div class="mini-container">
                    <p>إجمالي المرضى</p>
                    <span>18</span>
                    <div class="holder"><i class="fa-solid fa-hospital-user"></i></div>
                </div>
                <div class="mini-container">
                    <p>الاستشارات</p>
                    <span>5</span>
                    <div class="holder"><i class="fa-solid fa-comments-medical"></i></div>
                </div>
            </div>

            <div class="myappointments">
                <div class="recent-appointments">
                    <div class="title">
                        <p>مواعيد اليوم</p>
                        <div class="more">
                            <button><i class="fa-solid fa-arrow-left-long"></i> عرض المزيد</button>
                        </div>
                    </div>
                    <div class="appointments-infos">
                        <div class="doctor-infos">
                            <div class="doc-logo"><i class="fa-solid fa-user"></i></div>
                            <div class="doc-intro">
                                <p>أحمد محمد</p>
                                <span>فحص عام</span>
                            </div>
                        </div>
                        <div class="time">
                            <span>02-05-2026</span>
                            <span>10:00 ص</span>
                        </div>
                        <div class="app-stat"><p>مقبول</p></div>
                    </div>
                    <div class="appointments-infos">
                        <div class="doctor-infos">
                            <div class="doc-logo"><i class="fa-solid fa-user"></i></div>
                            <div class="doc-intro">
                                <p>سارة علي</p>
                                <span>استشارة</span>
                            </div>
                        </div>
                        <div class="time">
                            <span>02-05-2026</span>
                            <span>11:30 ص</span>
                        </div>
                        <div class="app-stat"><p>مقبول</p></div>
                    </div>
                    <div class="take-appointment">
                        <button><i class="fa-solid fa-calendar-days"></i> عرض جميع المواعيد</button>
                    </div>
                </div>
            </div>

            <div class="others">
                <div class="serv">
                    <div class="serv-logo"><i class="fa-solid fa-calendar-days"></i></div>
                    <p>المواعيد</p>
                </div>
                <div class="serv">
                    <div class="serv-logo"><i class="fa-solid fa-hospital-user"></i></div>
                    <p>المرضى</p>
                </div>
                <div class="serv">
                    <div class="serv-logo"><i class="fa-solid fa-pills"></i></div>
                    <p>الادوية</p>
                </div>
                <div class="serv">
                    <div class="serv-logo"><i class="fa-solid fa-comments-medical"></i></div>
                    <p>الاستشارات</p>
                </div>
            </div>

        </div>
    </div>
</body>
</html>