<?php
session_start();
require_once 'connect/connect.php';
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}
?>
<?php

$data = $con->prepare('select * from users where id=?');
$data->execute(array($_SESSION['user_id']));
$datas = $data->fetchAll();
$special = $datas['0']['depart_id'];
$level = $datas['0']['level_id'];
$_SESSION['departnews'] = $special;
$_SESSION['levelnews'] = $level;


$data3 = $con->prepare(' 
SELECT * FROM yos ORDER BY id DESC LIMIT 2
');
$data3->execute();
$datas3 = $data3->fetchAll();
$yos = $datas3['0']['yos'];
$yosid = $datas3['0']['id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    //check if data from the login form
    if (isset($_POST['search'])) {
        $err = '';

        if (!isset($_POST['yoss'])) {
            $err = 'من فضلك اختر سنه';
        } else {
            $year = $_POST['yoss'];
            $_SESSION['yoss'] = $year;
            header('Location: courses2.php');
            exit();
        }
    }
}
$admin = '<a href="dashboard/dashboard.php"><li>لوحه التحكم</li></a>'

    ?>







<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <link rel="stylesheet" href="assets/bootstrap/bootstrap.min.css" />
    <link rel="stylesheet" href="assets/fontawesome/all.min.css">
    <link rel="stylesheet" href="assets/fontawesome/fontawesome.min.css">
    <link rel="stylesheet" href="assets/bootstrap-icons-1.10.5/font/bootstrap-icons.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@200;300;400;500;600;700;800;900;1000&display=swap"
        rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">

    <link rel="stylesheet" href="css/header.css">
    <link rel="stylesheet" href="css/cursor.css">
    <link rel="stylesheet" href="css/courses.css">
    <link rel="icon" type="image/x-icon" href="images/logo.ico">
    <title>كورسات</title>

</head>

<body>
    <!-- start header -->
    <header>
        <div style="display: flex; flex-wrap: wrap">
            <ul>
                <a href="courses.php">
                    <li class="active">الكورسات</li>
                </a>
                <a href="examPage.html">
                    <li>الامتحانات</li>
                </a>
                <a href="news.php">
                    <li style="width: 114px">اخر الاخبار</li>
                </a>
                <a href="subrep.php">
                    <li>التسليمات</li>
                </a>
                <?= isset($datas['0']['type']) ? $admin : '' ?>
            </ul>
        </div>
        <div class="box">
            <img src="images/logo.png" class="img2" />
            <div class="group">
                <a href="logout.php">
                    <img src="images/logout.png" alt="">
                </a>
            </div>
        </div>
    </header>
    <!-- end header -->
    <div class="year">
        <div class="input-box grade-department">
            <div class="department">
                <form action="<?= $_SERVER['PHP_SELF'] ?>" method="post">
                    <select class="form-select" name="yoss" value="yoss" id="inputGroupSelect01">
                        <option value="<?= $yosid ?>" selected disabled>
                            <?= $yos ?>
                        </option>

                        <?php

                        $data2 = $con->prepare(' 
                    SELECT * FROM yos ORDER BY id DESC 
                    ');
                        $data2->execute();
                        $datas2 = $data2->fetchAll();
                        foreach ($datas2 as $data22) {
                            ?>
                            <option value="<?= $data22['id'] ?>">
                                <?= $data22['yos'] ?>
                            </option>
                        <?php } ?>
                    </select>
                    <input type="submit" name="search" value="بحث">
                </form>
            </div>
        </div>
    </div>

    <p class='wrongInput'>
        <?= isset($err) ? $err : '' ?>
    </p>

    <div class="courses-body">
        <section class="main-courses active">
            <div class="title">
                <h3>كورسات الترم الاول</h3>
                <i class="bi bi-chevron-down dropdown-arrow"></i>
            </div>
            <div class="courses-container">
                <?php
                $course = $con->prepare('
                        SELECT `first_term`.* , subject_name , subject_description , profname 
                        FROM `first_term` INNER join subjects 
                        on `first_term`.subject_id=subjects.subID
                        INNER JOIN professors  on `first_term`.prof_id=professors.id
                        WHERE depart_id=? AND level_id=? AND yos=?');
                $course->execute(array($special, $level, $yosid));
                $courses = $course->fetchAll();
                if ($courses != null) {
                    foreach ($courses as $cour) {
                        ?>
                        <a
                            href="videos.php?subjectID=<?= $cour['subject_id']; ?>& departID=<?= $cour['depart_id']; ?> & levelID=<?= $cour['level_id']; ?> & term=1 & year=<?= $yos; ?>">
                            <div class="card">
                                <i class="bi bi-shield-check"></i>
                                <div class="course-doctor">
                                    <h1 class="course">
                                        <?= $cour['subject_name']; ?>
                                    </h1>
                                    <h3 class="doctor">Dr.
                                        <?= $cour['profname']; ?>
                                    </h3><br>
                                </div>
                                <p class="sub-p">
                                    <?= substr($cour['subject_description'], 0, 40000);
                                    ?>
                                </p>
                            </div>
                        </a>

                    <?php }
                } else {
                    ?>
                    <h2>لا يوجد محتوي لعرضه حاليا</h2>
                <?php } ?>
            </div>
        </section>
        <section class="main-courses">
            <div class="title">
                <h3>كورسات الترم الثاني</h3>
                <i class="bi bi-chevron-down dropdown-arrow"></i>

            </div>
            <div class="courses-container">

                <?php
                $course = $con->prepare('
                        SELECT `sec_term`.* , subject_name , subject_description , profname 
                        FROM `sec_term` INNER join subjects 
                        on `sec_term`.subject_id=subjects.subID
                        INNER JOIN professors  on `sec_term`.prof_id=professors.id
                        WHERE depart_id=? AND level_id=? and yos=?');
                $course->execute(array($special, $level, $yosid));
                $courses = $course->fetchAll();
                if ($courses != null) {
                    foreach ($courses as $cour) {
                        ?>
                        <div class="card">
                            <i class="bi bi-shield-check"></i>
                            <div class="course-doctor">
                                <h1 class="course">
                                    <?= $cour['subject_name']; ?>
                                </h1>
                                <h3 class="doctor">Dr.
                                    <?= $cour['profname']; ?>
                                </h3><br>
                            </div>
                            <p class="sub-p">
                                <?= substr($cour['subject_description'], 0, 40000);
                                ?>
                            </p>
                            <div class="btn">
                                <a href="videos.php?subjectID=<?= $cour['subject_id']; ?>& departID=<?= $cour['depart_id']; ?> & levelID=<?= $cour['level_id']; ?> & term=2 & year=<?= $yos; ?>"
                                    class="shodata">show data</a>
                            </div>
                        </div>
                    <?php }
                } else {
                    ?>
                    <h2>لا يوجد محتوي لعرضه حاليا</h2>
                <?php } ?>
            </div>
        </section>
    </div>
    <!-- Start Footer -->
    <footer>
        <div class="another-container">
            <div class="text-section">
                <div class="header">
                    <div class="shorts"><a href="#navcont">تواصل معنا</a></div>
                    <div>-</div>
                    <div class="shorts"><a href="#navteam">فريق العمل</a></div>
                    <div>-</div>
                    <div class="shorts"><a href="#navabout">من نحن </a></div>
                    <div>-</div>
                    <div class="shorts"><span class="main-link">الرئيسيه</span><span> </span></div>
                </div>
                <div class="icons">
                    <div id="icon">
                        <img src="images/facebook.png" alt="" />
                        <img src="images/Twitter.png" />
                        <img src="images/instagram.png" />
                        <img src="images/linkedin.png" />
                    </div>
                </div>
            </div>
            <div class="logo">
                <img src="images/logo-removebg.png" alt="" class="team-logo">
                <img src="images/logo-removebg.png" alt="" class="team-logo2">
            </div>
        </div>
    </footer>
    <!-- End Footer -->
    <div class="cursor"></div>
    <script src="js/cursor.js"></script>
    <script src="assets/bootstrap/bootstrap.bundle.min.js"></script>
    <script src="js/courses-script.js"></script>
    <script src="assets/fontawesome/all.min.js"></script>
    <script src="assets/fontawesome/fontawesome.min.js"></script>
</body>

</html>