<?php
session_start();
require_once 'connect/connect.php';
if (!isset($_SESSION['user_id'])) {
  header('Location: login.php');
  exit();
}
?>
<?php

$vidid = $_GET['id'];
$subjectid = $_GET['subjectID'];
$departid = $_GET['departID'];
$levelid = $_GET['levelID'];
$term = $_GET['term'];
$year = $_GET['year'];

$data33 = $con->prepare(' 
      SELECT * FROM yos where yos =? 
                    ');
$data33->execute(array($year));
$datas33 = $data33->fetchAll();
$yearid = $datas33[0]['id'];

$datay = $con->prepare(' 
SELECT videos.* ,yos, subject_name ,subject_description
from videos
inner join yos on videos.year = yos.id
INNER join subjects on videos.subject_id = subjects.subID
where videos.id=?
                    ');
$datay->execute(array($vidid));
$datasy = $datay->fetchAll();


$url = $datasy[0]['src'];

?>









<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <link rel="stylesheet" href="assets/bootstrap/bootstrap.min.css" />
    <link rel="stylesheet" href="assets/fontawesome/font-awesome.min.css" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@200;300;400;500;600;700;800;900;1000&display=swap"
        rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="assets/animate/animate.css" />

    <link rel="stylesheet" href="css/cards-styles.css">
    <link rel="stylesheet" href="css/header.css">
    <link rel="stylesheet" href="css/videoPage.css" />
    <link rel="stylesheet" type="text/css" href="https://unpkg.com/swiper/swiper-bundle.min.css" />
    <title>VideoPage</title>
</head>

<body>
    <!-- start header -->
    <header>
        <div style="display: flex; flex-wrap: wrap">
            <ul>
                <a href="courses.php">
                    <li class="active">الكورسات</li>
                </a>
                <a href="#">
                    <li>الامتحانات</li>
                </a>
                <a href="news.php">
                    <li style="width: 114px">اخر الاخبار</li>
                </a>
                <a href="subrep.php">
                    <li>التسليمات</li>
                </a>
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

    <!-- Start Main Video -->
    <section class="mainvid">
        <div class="vid">
            <iframe width="997" height="561" src="<?= $url ?>" title="" frameborder="0"
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                allowfullscreen></iframe>
            <div class="description">
                <h3>
                    <?= $datasy[0]['subject_name']; ?> - Lecture
                    <?= $datasy[0]['lecture no']; ?>
                </h3>
                <h5>
                    <?= $datasy[0]['name']; ?>
                </h5>
            </div>
        </div>



        <!-- start slider -->
        <?php

    $vid = $con->prepare('
        SELECT videos.* ,yos, subject_name ,subject_description
        from videos
        inner join yos on videos.year = yos.id
        INNER join subjects on videos.subject_id = subjects.subID
        where subject_id=? and year=? and depart_id=? and level_id=? and term= ? ');
    $vid->execute(array($subjectid, $yearid, $departid, $levelid, $term));
    $videos = $vid->fetchAll();


    ?>
        <section class="data">
            <div class="title">
                <h1>Related Data</h1>
                <hr>
            </div>
            <div class="swiper-container">
                <div class="swiper-wrapper" style="display: flex;">
                    <!-- start slider video -->
                    <div class="swiper-slide">
                        <div class="books-card-wrapper">
                            <div class="img-holder" style="background-image: url(images/Rectangle\ 23.png);"></div>
                            <div class="textarea-wrapper">
                                <div class="data-wrapper">
                                    <div class="record-name">Math III - leacture 1</div>
                                    <div class="record-description">Complex Numbers</div>
                                </div>
                                <div class="btns-wrapper">
                                    <a href="">
                                        <div class="download-btn">
                                            <img src="images/cards-download-icon.svg" alt="">
                                            <h6>تحميل</h6>
                                        </div>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- start slider  book  -->
                    <div class="swiper-slide">
                        <div class="recording-card-wrapper">
                            <div class="data-wrapper">
                                <div class="record-name">Math III - leacture 1</div>
                                <div class="record-description">Complex Numbers</div>
                            </div>
                            <div class="btns-wrapper">
                                <a href="">
                                    <div class="download-btn">
                                        <img src="images/cards-download-icon.svg" alt="">
                                        <h6>تحميل</h6>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>
                    <!-- start slider summary 1-->
                    <div class="swiper-slide">

                    </div>
                    <!-- start slider summary2 -->
                    <div class="swiper-slide">

                    </div>
                </div>
            </div>

        </section>
        <!-- end slider -->
    </section>
    <!-- end Main Video -->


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

    <!-- java script for carousel -->
    <script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>
    <script>
    var swiper = new Swiper('.swiper-container', {
        slidesPerView: 'auto',
        centeredSlides: true,
        spaceBetween: 20,
        grabCursor: true,
        mousewheel: true,
        keyboard: true,
        navigation: {
            nextEl: null,
            prevEl: null,
        },
    });
    </script>
</body>

</html>