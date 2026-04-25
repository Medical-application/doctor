<?php ?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="consultations.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <title>الاستشارات</title>
</head>
<body>
    <div class="main">
        <?php include '../doctor-sidebar/doctor-sidebar.php' ?>
        <div class="container">

            <div class="page-header">
                <h2>الاستشارات</h2>
                <p>استشارات المرضى المرسلة إليك</p>
            </div>

            <div class="consultations-list">

                <div class="consult-card">
                    <div class="consult-left">
                        <div class="pat-avatar"><i class="fa-solid fa-user"></i></div>
                        <div class="consult-info">
                            <h3>أحمد محمد</h3>
                            <p>أعاني من ألم في الصدر منذ يومين، هل يجب أن أراجع الطوارئ؟</p>
                        </div>
                    </div>
                    <div class="consult-right">
                        <span class="consult-date"><i class="fa-solid fa-clock"></i> 02-05-2026</span>
                        <span class="badge pending"><i class="fa-solid fa-hourglass-half"></i> قيد الانتظار</span>
                        <button class="btn-reply"><i class="fa-solid fa-reply"></i> رد</button>
                    </div>
                </div>

                <div class="consult-card">
                    <div class="consult-left">
                        <div class="pat-avatar"><i class="fa-solid fa-user"></i></div>
                        <div class="consult-info">
                            <h3>سارة علي</h3>
                            <p>هل يمكنني أخذ الباراسيتامول مع الإيبوبروفين في نفس الوقت؟</p>
                        </div>
                    </div>
                    <div class="consult-right">
                        <span class="consult-date"><i class="fa-solid fa-clock"></i> 01-05-2026</span>
                        <span class="badge answered"><i class="fa-solid fa-circle-check"></i> تم الرد</span>
                        <button class="btn-reply"><i class="fa-solid fa-eye"></i> عرض</button>
                    </div>
                </div>

                <div class="consult-card">
                    <div class="consult-left">
                        <div class="pat-avatar"><i class="fa-solid fa-user"></i></div>
                        <div class="consult-info">
                            <h3>يوسف خالد</h3>
                            <p>متابعة بعد العملية — هل الأعراض التي أشعر بها طبيعية؟</p>
                        </div>
                    </div>
                    <div class="consult-right">
                        <span class="consult-date"><i class="fa-solid fa-clock"></i> 28-04-2026</span>
                        <span class="badge closed"><i class="fa-solid fa-lock"></i> مغلقة</span>
                        <button class="btn-reply"><i class="fa-solid fa-eye"></i> عرض</button>
                    </div>
                </div>

            </div>
        </div>
    </div>
</body>
</html>