<?php
session_start();
require_once 'connect/connect.php';
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}
?>

<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if ($_POST['up']) {
        $name = $_FILES['file']['name'];
        $size = $_FILES['file']['size'];
        $tmp_name = $_FILES['file']['tmp_name'];
        $sizemb = round($size / pow(1024, 2), 2);
        $nmf = rand(0, 1000000) . $name;
        $upf = 'reports';
        $movef = move_uploaded_file($tmp_name, "$upf/$nmf");
        $src = $upf . '/' . $nmf;
        $special = $_SESSION['departnews'];
        $level = $_SESSION['levelnews'];
        $user = $_SESSION['user_id'];

        $upload = $con->prepare('
        INSERT INTO `reports` ( `src`, `name`, `user_id`, `depart_id`, `level_id`) 
        VALUES ( ? , ? , ? , ? , ? )
        ');
        $upload->execute(array($src, $name, $user, $special, $level));
        header('Location: courses.php');
        exit();
    }
}



?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="bootstrap.min.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/bootstrap/bootstrap.min.css">
    <link rel="stylesheet" href="assets/bootstrap-icons-1.10.5/font/bootstrap-icons.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@200;300;400;500;600;700;800;900;1000&display=swap"
        rel="stylesheet">

    <link rel="stylesheet" href="css/cursor.css">
    <link rel="stylesheet" href="css/submit-report.css">
    <link rel="icon" type="image/x-icon" href="images/logo.ico">
    <title>التسليمات</title>
</head>

<body>
    <!-- start header -->
    <header>
        <div style="display: flex; flex-wrap: wrap">
            <ul>
                <a href="courses.php">
                    <li>الكورسات</li>
                </a>
                <a href="#">
                    <li>الامتحانات</li>
                </a>
                <a href="news.php">
                    <li style="width: 114px">اخر الاخبار</li>
                </a>
                <a href="#">
                    <li class="active">التسليمات</li>
                </a>
            </ul>
        </div>
        <img src="images/logo.png" class="img2" />
    </header>

    <!-- Start main page -->
    <section class="body-wrapper">
        <div class="box">
            <div class="group">
                <form action="<?= $_SERVER['PHP_SELF'] ?>" method="POST" enctype="multipart/form-data">
                    <div class="frame">
                        <div class="text-wrapper">تسليم ريبورت </div>

                        <div class="" dir="ltr">
                            <input class="form-control" type="file" name="file" accept="application/pdf" id="formFile">
                        </div>
                    </div>
                    <button type="submit" name="up" value="up" class="action-btn">رفع الملف</button>
                </form>
            </div>
        </div>
    </section>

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
                    <div class="shorts">
                        <span class="main-link">الرئيسيه</span><span> </span>
                    </div>
                </div>
                <div class="icons">
                    <div id="icon">
                        <img src="images/facebook.png" alt="" />
                        <img src="images/twitter.png" />
                        <img src="images/instagram.png" />
                        <img src="images/linkedin.png" />
                    </div>
                </div>
            </div>
            <div class="logo">
                <img src="images/logo-removebg 1.png" alt="" class="team-logo" />
                <div>
                    <h2>&copy 2023 Team Tesla .All rights reserved</h2>
                </div>
                <img src="images/logo-removebg 2.png" alt="" class="team-logo2" />
            </div>
        </div>
    </footer>
    <!-- End Footer -->
    <script src="assets/bootstrap/bootstrap.bundle.min.js"></script>
    <div class="cursor"></div>
    <script src="js/cursor.js"></script>
    <script src="assets/bootstrap/bootstrap.bundle.min.js"></script>
</body>

</html>