<?php
session_start();
require_once 'connect/connect.php';
if (!isset($_SESSION['user_id'])) {
  header('Location: login.php');
  exit();
}
?>
<?php

$subjectid = $_GET['subjectID'];
$departid = $_GET['departID'];
$levelid = $_GET['levelID'];
$term = $_GET['term'];
$year = $_GET['year'];

$datay = $con->prepare(' 
      SELECT * FROM yos where yos =? 
                    ');
$datay->execute(array($year));
$datasy = $datay->fetchAll();
$yearid = $datasy[0]['id'];





if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  //check if data from the login form
  if (isset($_POST['search'])) {
    $year = $_POST['yoss'];
    $_SESSION['yoss'] = $year;
    echo $_SESSION['yoss'];
    header('Location: courses2.php');
    exit();


  }
}
?>







<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <link rel="stylesheet" href="assets/fontawesome/font-awesome.min.css" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@200;300;400;500;600;700;800;900;1000&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="assets/animate/animate.css" />

    <link rel="stylesheet" href="css/cards-styles.css">
    <link rel="stylesheet" href="css/header.css">
    <link rel="stylesheet" href="css/cursor.css">
    <link rel="stylesheet" href="css/Recording.css" />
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
    <!-- start  main NAV -->
    <section class="nav">
        <ul class="wow fadeInLeft" data-wow-duration="2s" data-wow-delay="1.1s">
            <a
                href="videos.php?subjectID=<?= $subjectid ?>& departID=<?= $departid ?> & levelID=<?= $levelid ?> & term=<?= $term ?> & year=<?= $year ?>">
                <li class="elements">Videos</li>
            </a>
            <a href="">
                <li class="elements active">Recordings</li>
            </a>
            <a
                href="Books.php?subjectID=<?= $subjectid ?>& departID=<?= $departid ?> & levelID=<?= $levelid ?> & term=<?= $term ?> & year=<?= $year ?>">
                <li class="elements">Books</li>
            </a>
            <a
                href="summaries.php?subjectID=<?= $subjectid ?>& departID=<?= $departid ?> & levelID=<?= $levelid ?> & term=<?= $term ?> & year=<?= $year ?>">
                <li class="elements">Summaries</li>
                <!-- هنربط الحاجه الشغاله مع الكلاس اللي اسمه أكتيف -->
            </a>
            <a
                href="Exams.php?subjectID=<?= $subjectid ?>& departID=<?= $departid ?> & levelID=<?= $levelid ?> & term=<?= $term ?> & year=<?= $year ?>">
                <li class="elements">Exams</li>
            </a>
        </ul>
    </section>

    <!-- start cards -->
    <section class="summaries" style="display: grid">
        <div class="container" style="
          display: flex;
          justify-content: center;
          align-items: center;
          flex-direction: column;
        ">
            <!-- start row  -->
            <div class="row">
                <?php
        $rec = $con->prepare('
        SELECT records.* ,yos, subject_name ,subject_description
        from records
        inner join yos on records.year = yos.id
        INNER join subjects on records.subject_id = subjects.subID
        where subject_id=? and year=? and depart_id=? and level_id=?');
        $rec->execute(array($subjectid, $yearid, $departid, $levelid));
        $records = $rec->fetchAll();
        foreach ($records as $record) {
          ?>
                  <div class="recording-card-wrapper">
                      <div class="data-wrapper">
                          <div class="record-name"><?= $record['subject_name'] ?> - Leacture <?= $record['lecture no'] ?></div>
                          <div class="record-description"><?= $record['size'] ?></div>
                      </div>
                      <div class="btns-wrapper">
                          <a href='<?= $record['src'] ?>' download>
                              <div class="download-btn">
                                  <img src="images/cards-download-icon.svg" alt="">
                                  <h6>تحميل</h6>
                              </div>
                          </a>
                          <a href='recordPage.php?id=<?= $record['id'] ?>'>
                              <div class="download-btn">
                                  <img src="images/fluent_mic-record-20-regular.svg" alt="">
                                  <h6>سماع</h6>
                              </div>
                          </a>
                      </div>
                  </div>
                <?php } ?>
            </div>
        </div>
    </section>

    <!-- start notes -->
    <div class="notes" style="margin-bottom: 120px">
        <div class="molahza">
            <h3 class="n1">Notes</h3>
            <h3 class="n2">ملاحظات</h3>
        </div>
        <pre> <?= isset($record['term']) ? 'الترم' . ' ' . $record['term'] : ''; ?> 
 <?= isset($record['subject_name']) ? 'لماده' . ' ' . $record['subject_name'] : ''; ?> 
.
.
.
<?= isset($record['subject_description']) ? $record['subject_description'] : ''; ?>
</pre>
    </div>
    <!-- End notes -->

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
    <div class="cursor"></div>
    <script src="js/cursor.js"></script>
    <script src="assets/bootstrap/bootstrap.bundle.min.js"></script>
</body>

</html>