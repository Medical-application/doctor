<?php ?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="doctor-appointments.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <title>المواعيد</title>
</head>
<body>
    <div class="main">
        <?php include '../doctor-sidebar/doctor-sidebar.php' ?>
        <div class="container">

            <div class="page-header">
                <div class="header-text">
                    <h2>المواعيد</h2>
                    <p>إدارة وقبول مواعيد المرضى</p>
                </div>
            </div>

            <div class="filters">
                <button class="filter active">الكل</button>
                <button class="filter">مقبول</button>
                <button class="filter">قيد الانتظار</button>
                <button class="filter">مكتمل</button>
                <button class="filter">مرفوض</button>
            </div>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>المريض</th>
                            <th>الخدمة</th>
                            <th>التاريخ</th>
                            <th>الوقت</th>
                            <th>الحالة</th>
                            <th>الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <div class="patient-cell">
                                    <div class="pat-avatar"><i class="fa-solid fa-user"></i></div>
                                    <div>
                                        <p>أحمد محمد</p>
                                        <span>مريض</span>
                                    </div>
                                </div>
                            </td>
                            <td>فحص عام</td>
                            <td>2026-05-02</td>
                            <td>10:00 ص</td>
                            <td><span class="badge pending"><i class="fa-solid fa-clock"></i> قيد الانتظار</span></td>
                            <td>
                                <div class="actions">
                                    <button class="btn-accept" title="قبول"><i class="fa-solid fa-check"></i></button>
                                    <button class="btn-reject" title="رفض"><i class="fa-solid fa-xmark"></i></button>
                                    <button class="btn-view" title="عرض"><i class="fa-solid fa-eye"></i></button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <div class="patient-cell">
                                    <div class="pat-avatar"><i class="fa-solid fa-user"></i></div>
                                    <div>
                                        <p>سارة علي</p>
                                        <span>مريضة</span>
                                    </div>
                                </div>
                            </td>
                            <td>استشارة</td>
                            <td>2026-05-02</td>
                            <td>11:30 ص</td>
                            <td><span class="badge accepted"><i class="fa-solid fa-circle-check"></i> مقبول</span></td>
                            <td>
                                <div class="actions">
                                    <button class="btn-view" title="عرض"><i class="fa-solid fa-eye"></i></button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <div class="patient-cell">
                                    <div class="pat-avatar"><i class="fa-solid fa-user"></i></div>
                                    <div>
                                        <p>يوسف خالد</p>
                                        <span>مريض</span>
                                    </div>
                                </div>
                            </td>
                            <td>متابعة</td>
                            <td>2026-05-03</td>
                            <td>09:00 ص</td>
                            <td><span class="badge completed"><i class="fa-solid fa-circle-check"></i> مكتمل</span></td>
                            <td>
                                <div class="actions">
                                    <button class="btn-view" title="عرض"><i class="fa-solid fa-eye"></i></button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

        </div>
    </div>

    <script>
        document.querySelectorAll('.filter').forEach(btn => {
            btn.addEventListener('click', () => {
                document.querySelectorAll('.filter').forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
            });
        });
    </script>
</body>
</html>