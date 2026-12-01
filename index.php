<?php

// Website Information
$siteName = "وب سایت آموزشی مباحث PHP";
$studentName = "فاطمه کاظمی";

// Menu Associative Array
$menu = [
    "home" => "صفحه اصلی",
    "about" => "معرفی سایت",
    "students" => "دانشجویان",
    "lessons" => "جلسات آموزشی"
];

// Students Multidimensional Array
$students = [
    [
        "name" => "فاطمه",
        "family" => "کاظمی",
        "field" => "مهندسی کامپیوتر"
    ],
    [
        "name" => "علی",
        "family" => "محمدی",
        "field" => "مهندسی کامپیوتر"
    ],
    [
        "name" => "سارا",
        "family" => "احمدی",
        "field" => "مهندسی کامپیوتر"
    ],
    [
        "name" => "رضا",
        "family" => "کریمی",
        "field" => "مهندسی کامپیوتر"
    ],
    [
        "name" => "نگار",
        "family" => "حسینی",
        "field" => "مهندسی کامپیوتر"
    ]
];

// Lessons Multidimensional Array
$lessons = [
    [
        "number" => 1,
        "title" => "آشنایی با PHP",
        "description" => "معرفی زبان PHP و کاربردهای آن"
    ],
    [
        "number" => 2,
        "title" => "متغیرها در PHP",
        "description" => "نحوه تعریف متغیرها و ذخیره اطلاعات"
    ],
    [
        "number" => 3,
        "title" => "آرایه های عددی",
        "description" => "آشنایی با آرایه های اندیس دار"
    ],
    [
        "number" => 4,
        "title" => "آرایه های انجمنی",
        "description" => "ذخیره اطلاعات با استفاده از کلید و مقدار"
    ],
    [
        "number" => 5,
        "title" => "آرایه های چندبعدی",
        "description" => "قرار دادن آرایه ها درون یک آرایه اصلی"
    ],
    [
        "number" => 6,
        "title" => "حلقه های for و foreach",
        "description" => "تکرار دستورات و پیمایش آرایه ها"
    ]
];

?>

<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?php echo $siteName; ?></title>

    <link rel="stylesheet" href="css/style.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>

<body>

    <div class="website">

        <!-- Header -->
        <header class="header" id="home">
            <h1><?php echo $siteName; ?></h1>
        </header>

        <!-- Main Content -->
        <main class="main-content">

            <!-- Navigation Menu -->
            <nav class="menu-area">
                <span class="menu-title">دسترسی سریع</span>

                <div class="menu-links">
                    <?php foreach ($menu as $link => $title) { ?>
                        <a href="#<?php echo $link; ?>">
                            <?php echo $title; ?>
                        </a>
                    <?php } ?>
                </div>
            </nav>

            <!-- Section 1: About -->
            <section class="section about-section" id="about">
                <h2>به وب سایت آموزشی ما خوش آمدید</h2>

                <p>
                    این وب سایت با هدف آموزش مفاهیم پایه زبان برنامه نویسی PHP
                    طراحی شده است. در این سایت با متغیرها، آرایه ها،
                    آرایه های انجمنی، آرایه های چندبعدی و حلقه های تکرار آشنا می شویم.
                </p>
            </section>

            <!-- Section 2: Students -->
            <section class="section" id="students">
                <h2>بخش اول: اطلاعات دانشجویان</h2>

                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>ردیف</th>
                                <th>نام</th>
                                <th>نام خانوادگی</th>
                                <th>رشته تحصیلی</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php foreach ($students as $index => $student) { ?>
                                <tr>
                                    <td><?php echo $index + 1; ?></td>
                                    <td><?php echo $student["name"]; ?></td>
                                    <td><?php echo $student["family"]; ?></td>
                                    <td><?php echo $student["field"]; ?></td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </section>

            <!-- Section 3: Lessons -->
            <section class="section" id="lessons">
                <h2>بخش دوم: جلسات آموزشی PHP</h2>

                <div class="lesson-list">
                    <?php foreach ($lessons as $lesson) { ?>
                        <div class="lesson-item">
                            <span class="lesson-number">
                                جلسه <?php echo $lesson["number"]; ?>
                            </span>

                            <div>
                                <h3><?php echo $lesson["title"]; ?></h3>
                                <p><?php echo $lesson["description"]; ?></p>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            </section>

        </main>

        <!-- Footer -->
        <footer class="footer">
            <p>
                طراحی شده توسط
                <strong><?php echo $studentName; ?></strong>
            </p>

            <p>تمامی حقوق محفوظ است. &copy; 2026</p>
        </footer>

    </div>

</body>
</html>
