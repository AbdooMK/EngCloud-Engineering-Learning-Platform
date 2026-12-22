<?php
session_start();
require_once 'connect/connect.php';
if (!isset($_SESSION['user_id'])) {
  header('Location: login.php');
  exit();
}
?>
<?php

$recid = $_GET['id'];


$datay = $con->prepare(' 
SELECT records.* ,yos, subject_name ,subject_description
from records
inner join yos on records.year = yos.id
INNER join subjects on records.subject_id = subjects.subID
where records.id=?
                    ');
$datay->execute(array($recid));
$datasy = $datay->fetchAll();


$src = $datasy[0]['src'];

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
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/animate/animate.css" />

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
        <a href="#">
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
      <audio controls autoplay muted>>
        <source src="records/micro_1st_lec4.2.wav" type="">
      </audio>
    </div>

    <div class="description">
      <h3>
        <?= $yearid = $datasy[0]['subject_name']; ?> - Lecture
        <?= $yearid = $datasy[0]['lecture no']; ?>
      </h3>
      <h5>
        <?= $yearid = $datasy[0]['name']; ?>
      </h5>
    </div>

    <!-- start slider -->
    <section class="data">
      <h1>Related Data</h1>
      <hr>
      <div class="swiper-container">
        <div class="swiper-wrapper" style="display: flex;">
          <!-- start slider video -->
          <div class="swiper-slide">
            <video controls>
              <source src="" type="video/mp4">
            </video>
            <div class="card-body">
              <div>
                <h5>Math III - Lecture 1</h5>
                <p>Complex Numbers</p>
              </div>
            </div>
          </div>

          <!-- start slider  book  -->
          <div class="swiper-slide">
            <img id="myimg" class="card-img-top custom-img" src="images/Rectangle 23 (1).png" />
            <div class="card-body">
              <div>
                <h5>Math III Book</h5>
                <p class="book">55 MB</p>
              </div>
              <div class="content">
                <button id="Download">
                  <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 40 40" fill="none">
                    <path
                      d="M12.9683 37.6776H27.443C32.5598 37.6776 35.12 37.6776 36.7086 36.089C38.299 34.4968 38.299 31.9402 38.299 26.8216V25.0123C38.299 19.8955 38.299 17.3371 36.7086 15.7467C35.319 14.3571 33.1876 14.1816 29.2523 14.1599M11.159 14.1599C7.22368 14.1816 5.09228 14.3571 3.70271 15.7467C2.1123 17.3371 2.1123 19.8955 2.1123 25.0123V26.8216C2.1123 31.9402 2.1123 34.4986 3.70271 36.089C4.24551 36.6318 4.90049 36.9883 5.73097 37.2235"
                      stroke="white" stroke-width="2.714" stroke-linecap="round" />
                    <path d="M20.2053 1.49097V25.0123M20.2053 25.0123L14.7773 18.6796M20.2053 25.0123L25.6334 18.6796"
                      stroke="white" stroke-width="2.714" stroke-linecap="round" stroke-linejoin="round" />
                  </svg>
                  <h6>Download</h6>
                </button>
              </div>
            </div>
          </div>

          <!-- start slider summary 1-->
          <div class="swiper-slide">
            <img id="myimg" class="card-img-top custom-img" src="images/Rectangle 23.png" />
            <div class="card-body">
              <div>
                <h5>chapter 1</h5>
                <p class="summ1">55 MB</p>
              </div>
              <div class="content">
                <button id="studied">
                  <svg xmlns="http://www.w3.org/2000/svg" width="36" height="39" viewBox="0 0 36 39" fill="none">
                    <path
                      d="M33.9343 26.627C33.9343 31.608 33.9343 34.0976 32.3867 35.6452C30.8408 37.1911 28.3495 37.1911 23.3703 37.1911H12.8062C7.82704 37.1911 5.33569 37.1911 3.78982 35.6452C2.24219 34.0958 2.24219 31.608 2.24219 26.627V21.345M25.1309 5.50247C28.9604 5.5236 31.0345 5.69439 32.3867 7.04658C33.9343 8.59422 33.9343 11.0838 33.9343 16.063V19.5843M11.0456 5.50247C7.21609 5.5236 5.14202 5.69439 3.78982 7.04658C2.43586 8.39878 2.26684 10.4729 2.24571 14.3023M12.8062 29.268H23.3703"
                      stroke="white" stroke-width="2.64101" stroke-linecap="round" />
                    <path
                      d="M11.0449 4.61861C11.0449 3.91817 11.3232 3.24642 11.8185 2.75113C12.3137 2.25585 12.9855 1.9776 13.6859 1.9776H22.4893C23.1897 1.9776 23.8615 2.25585 24.3568 2.75113C24.8521 3.24642 25.1303 3.91817 25.1303 4.61861V6.37929C25.1303 7.07972 24.8521 7.75148 24.3568 8.24676C23.8615 8.74205 23.1897 9.0203 22.4893 9.0203H13.6859C12.9855 9.0203 12.3137 8.74205 11.8185 8.24676C11.3232 7.75148 11.0449 7.07972 11.0449 6.37929V4.61861Z"
                      stroke="white" stroke-width="2.64101" />
                    <path
                      d="M11.0458 23.1057H12.8065M25.1312 23.1057H18.0885M26.8919 16.9433H23.3705M18.0885 16.9433H9.28516"
                      stroke="white" stroke-width="2.64101" stroke-linecap="round" />
                  </svg>
                  <h6>Mark as Studied</h6>
                </button>
                <button id="Download">
                  <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 40 40" fill="none">
                    <path
                      d="M12.9683 37.6776H27.443C32.5598 37.6776 35.12 37.6776 36.7086 36.089C38.299 34.4968 38.299 31.9402 38.299 26.8216V25.0123C38.299 19.8955 38.299 17.3371 36.7086 15.7467C35.319 14.3571 33.1876 14.1816 29.2523 14.1599M11.159 14.1599C7.22368 14.1816 5.09228 14.3571 3.70271 15.7467C2.1123 17.3371 2.1123 19.8955 2.1123 25.0123V26.8216C2.1123 31.9402 2.1123 34.4986 3.70271 36.089C4.24551 36.6318 4.90049 36.9883 5.73097 37.2235"
                      stroke="white" stroke-width="2.714" stroke-linecap="round" />
                    <path d="M20.2053 1.49097V25.0123M20.2053 25.0123L14.7773 18.6796M20.2053 25.0123L25.6334 18.6796"
                      stroke="white" stroke-width="2.714" stroke-linecap="round" stroke-linejoin="round" />
                  </svg>
                  <h6>Download</h6>
                </button>
              </div>
            </div>
          </div>

          <!-- start slider summary2 -->
          <div class="swiper-slide">
            <img id="myimg" class="card-img-top custom-img" src="images/Rectangle 23 (4).png" />
            <div class="card-body">
              <div>
                <h5>chapter 2</h5>
                <p class="summ2">55 MB</p>
              </div>
              <div class="content">
                <button id="studied">
                  <svg xmlns="http://www.w3.org/2000/svg" width="36" height="39" viewBox="0 0 36 39" fill="none">
                    <path
                      d="M33.9343 26.627C33.9343 31.608 33.9343 34.0976 32.3867 35.6452C30.8408 37.1911 28.3495 37.1911 23.3703 37.1911H12.8062C7.82704 37.1911 5.33569 37.1911 3.78982 35.6452C2.24219 34.0958 2.24219 31.608 2.24219 26.627V21.345M25.1309 5.50247C28.9604 5.5236 31.0345 5.69439 32.3867 7.04658C33.9343 8.59422 33.9343 11.0838 33.9343 16.063V19.5843M11.0456 5.50247C7.21609 5.5236 5.14202 5.69439 3.78982 7.04658C2.43586 8.39878 2.26684 10.4729 2.24571 14.3023M12.8062 29.268H23.3703"
                      stroke="white" stroke-width="2.64101" stroke-linecap="round" />
                    <path
                      d="M11.0449 4.61861C11.0449 3.91817 11.3232 3.24642 11.8185 2.75113C12.3137 2.25585 12.9855 1.9776 13.6859 1.9776H22.4893C23.1897 1.9776 23.8615 2.25585 24.3568 2.75113C24.8521 3.24642 25.1303 3.91817 25.1303 4.61861V6.37929C25.1303 7.07972 24.8521 7.75148 24.3568 8.24676C23.8615 8.74205 23.1897 9.0203 22.4893 9.0203H13.6859C12.9855 9.0203 12.3137 8.74205 11.8185 8.24676C11.3232 7.75148 11.0449 7.07972 11.0449 6.37929V4.61861Z"
                      stroke="white" stroke-width="2.64101" />
                    <path
                      d="M11.0458 23.1057H12.8065M25.1312 23.1057H18.0885M26.8919 16.9433H23.3705M18.0885 16.9433H9.28516"
                      stroke="white" stroke-width="2.64101" stroke-linecap="round" />
                  </svg>
                  <h6>Mark as Studied</h6>
                </button>
                <button id="Download">
                  <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 40 40" fill="none">
                    <path
                      d="M12.9683 37.6776H27.443C32.5598 37.6776 35.12 37.6776 36.7086 36.089C38.299 34.4968 38.299 31.9402 38.299 26.8216V25.0123C38.299 19.8955 38.299 17.3371 36.7086 15.7467C35.319 14.3571 33.1876 14.1816 29.2523 14.1599M11.159 14.1599C7.22368 14.1816 5.09228 14.3571 3.70271 15.7467C2.1123 17.3371 2.1123 19.8955 2.1123 25.0123V26.8216C2.1123 31.9402 2.1123 34.4986 3.70271 36.089C4.24551 36.6318 4.90049 36.9883 5.73097 37.2235"
                      stroke="white" stroke-width="2.714" stroke-linecap="round" />
                    <path d="M20.2053 1.49097V25.0123M20.2053 25.0123L14.7773 18.6796M20.2053 25.0123L25.6334 18.6796"
                      stroke="white" stroke-width="2.714" stroke-linecap="round" stroke-linejoin="round" />
                  </svg>
                  <h6>Download</h6>
                </button>
              </div>
            </div>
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