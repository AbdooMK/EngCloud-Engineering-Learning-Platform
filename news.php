<?php
session_start();
require_once 'connect/connect.php';
if (!isset($_SESSION['user_id'])) {
  header('Location: login.php');
  exit();
}
?>
<?php
$special = $_SESSION['departnews'];
$level = $_SESSION['levelnews'];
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
  <link rel="stylesheet" href="assets/animate/animate.css" />

  <link rel="stylesheet" href="css/cursor.css">
  <link rel="stylesheet" href="css/news.css" />
  <link rel="icon" type="image/x-icon" href="images/logo.ico">
  <title>اخر الاخبار</title>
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
        <a href="#">
          <li class="active" style="width: 114px">اخر الاخبار</li>
        </a>
        <a href="subrep.php">
          <li>التسليمات</li>
        </a>
      </ul>
    </div>
    <img src="images/logo.png" class="img2" />
  </header>
  <!-- end header -->
  <div class="frame">
    <div class="div">
      <?php
      $new = $con->prepare('
        select news.* , users.`first name` as fname, users.`second name` as secname from news
        inner join users on news.user_id=users.id
        where news.depart_id = ? and news.level_id =? order by id desc
        ');
      $new->execute(array($special, $level));
      $news = $new->fetchAll();
      foreach ($news as $row) {
        ?>
        <div class="div-2">
          <div class="group">
            <div class="div-3">
              <div class="text-wrapper">
                <?= $row['craeted at'] ?>
              </div>
              <div class="div-4">
                <div class="div-5">
                  <div class="div-6">
                    <div class="eos-icons-admin"><img class="vector" src="images/admin-badge.svg" /></div>
                    <div class="text-wrapper-2">ادمن</div>
                  </div>
                  <div class="text-wrapper-3">
                    <?= $row['fname'] . ' ' . $row['secname'] ?>
                  </div>
                </div>
                <div class="solar-user-outline-wrapper"><img class="solar-user-outline" src="images/Group 22.png" /></div>
              </div>
            </div>
          </div>
          <div class="overlap-group-wrapper">
            <div class="overlap-group">
              <p class="p">
                <?= $row['news'] ?>
              </p>
            </div>
          </div>
        </div>
      <?php } ?>
    </div>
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
  <script src="assets/bootstrap/bootstrap.bundle.min.js"></script>
  <div class="cursor"></div>
  <script src="js/cursor.js"></script>
</body>

</html>