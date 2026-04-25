<?php ?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="med-list.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <title>الادوية</title>
</head>
<body>
    <div class="main">
        <?php include '../doctor-sidebar/doctor-sidebar.php' ?>
        <div class="container">

            <div class="page-header">
                <div class="header-text">
                    <h2>الادوية</h2>
                    <p>إدارة قائمة الأدوية المتاحة في العيادة</p>
                </div>
                <button class="btn-add">
                    <i class="fa-solid fa-plus"></i> إضافة دواء
                </button>
            </div>

            <div class="search-box">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="text" placeholder="ابحث عن دواء...">
            </div>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>الدواء</th>
                            <th>النوع</th>
                            <th>الجرعة</th>
                            <th>الكمية</th>
                            <th>الحالة</th>
                            <th>الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <div class="med-cell">
                                    <div class="med-icon"><i class="fa-solid fa-pills"></i></div>
                                    <span>أموكسيسيلين</span>
                                </div>
                            </td>
                            <td>مضاد حيوي</td>
                            <td>500 مغ</td>
                            <td>120 حبة</td>
                            <td><span class="badge available">متوفر</span></td>
                            <td>
                                <div class="actions">
                                    <button class="btn-edit"><i class="fa-solid fa-pen"></i></button>
                                    <button class="btn-delete"><i class="fa-solid fa-trash"></i></button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <div class="med-cell">
                                    <div class="med-icon"><i class="fa-solid fa-pills"></i></div>
                                    <span>باراسيتامول</span>
                                </div>
                            </td>
                            <td>مسكن</td>
                            <td>1000 مغ</td>
                            <td>15 حبة</td>
                            <td><span class="badge low">كمية منخفضة</span></td>
                            <td>
                                <div class="actions">
                                    <button class="btn-edit"><i class="fa-solid fa-pen"></i></button>
                                    <button class="btn-delete"><i class="fa-solid fa-trash"></i></button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <div class="med-cell">
                                    <div class="med-icon"><i class="fa-solid fa-pills"></i></div>
                                    <span>إيبوبروفين</span>
                                </div>
                            </td>
                            <td>مضاد التهاب</td>
                            <td>400 مغ</td>
                            <td>0 حبة</td>
                            <td><span class="badge unavailable">غير متوفر</span></td>
                            <td>
                                <div class="actions">
                                    <button class="btn-edit"><i class="fa-solid fa-pen"></i></button>
                                    <button class="btn-delete"><i class="fa-solid fa-trash"></i></button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</body>
</html>