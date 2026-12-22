<?php
session_start();
require_once 'connect/connect.php';

?>


<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  //check if data from the login form
  if (isset($_POST['send'])) {
    $name = filter_var($_POST['name'], FILTER_SANITIZE_STRING);
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $message = filter_var($_POST['message'], FILTER_SANITIZE_STRING);
    // if ($name != 'a'and $email != 'a' and $message != 'a'){
    $data = $con->prepare('
      INSERT INTO `contuctus` ( `name`, `email`, `message`) 
      VALUES (?,?,?)');
    $data->execute(array($name, $email, $message));
    sleep(4);
    header('Location: main.php');
    exit();
    // $name = $email = $message = 'a';
    // }
  }
}

?>



<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <link rel="stylesheet" href="assets/bootstrap/bootstrap.min.css" />
  <link rel="stylesheet" href="assets/bootstrap-icons-1.10.5/font/bootstrap-icons.min.css" />
  <link rel="stylesheet" href="assets/animate/animate.css" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@200;300;400;500;600;700;800;900;1000&display=swap"
    rel="stylesheet" />

  <link rel="stylesheet" href="css/style.css" />
  <link rel="icon" type="image/x-icon" href="images/logo.ico" />
  <title>الرئيسية</title>
</head>

<body>
  <header id="header">
    <ul>
      <li><a href="" style="--i: 1">الرئيسية</a></li>
      <li><a href="#navabout" style="--i: 2">من نحن</a></li>
      <li><a href="#navteam" style="--i: 3">فريق العمل</a></li>
      <li><a href="#navcont" style="--i: 4">تواصل معنا</a></li>
    </ul>
    <div class="BUTT">
      <?php
      if (isset($_SESSION['user_id'])) { ?>
        <button type="button"><a class="first" href="login.php" style="--d:1">صفحتي</a></button>
        <button type="button"><a class="second" href="logout.php" style="--d:2">تسجيل الخروج</a></button>
      <?php } else { ?>
        <button type="button"><a class="first" href="login.php" style="--d:1">تسجيل الدخول</a></button>
        <button type="button"><a class="second" href="register.php" style="--d:2">إنشاء حساب</a></button>

      <?php } ?>
    </div>
  </header>
  <div class="hero" id>
    <!-- Start Header -->

    <!-- End Header -->

    <!-- Start Hero -->
    <div class="herostart pagesection" id="herosection">
      <div class="right-column">
        <div class="title">
          <span id="eng">Eng</span>
          <span id="cloud">Cloud</span>
        </div>
        <div class="text wow">
          <div class="ftext" data-wow-duration="2.5s">
            بوابتك إلى عالم التميز الهندسي
          </div>
          <div class="ltext" data-wow-duration="1s">
            اغمر نفسك في تجربة تعلم ديناميكية وشيقة مصممة خصيصًا لمجال
            الهندسة. أطلق إمكانياتك، استكشف المفاهيم الرائدة، واحترف المهارات
            التي ستشكل المستقبل.
          </div>
          <div class="siugnup-holder">
            <a class="SignUp wow fadeInUp" href="" data-wow-duration="2.5s">ابدأ رحلتك الان</a>
          </div>
        </div>
      </div>
      <div id="fimg" class="wow">
        <img class="wow fadeInLeft" data-wow-delay="1s" data-wow-duration="2.7s" src="images/amico.png" />
      </div>
      <div class="ellipses">
        <img id="Ellipse1" src="images/Ellipse1.png" />
        <div id="frame6"></div>
        <img id="Ellipse2" src="images/Ellipse2.png" />
        <img id="Ellipse3" src="images/Ellipse3.png" />
        <img id="shape1" src="images/shape1.png" />
        <img id="blur" src="images/sparkle.png" />
      </div>
    </div>
    <!-- End Hero -->
    <!-- start who us -->
    <div class="whous wow pagesection" id="navabout">
      <div id="who" class="wow fadeIn" data-wow-duration="2s">
        <span class="highlighted">من</span> نحن ؟
      </div>
      <div class="about-container">
        <div class="info-container">
          <div id="info1" class="wow fadeInLeft" data-wow-duration="2s">
            نحن مجموعة من طلاب الهندسة الذين يشاركون في تقديم خدمات مفيدة
            لزملائهم الطلاب في سبيل العلم والتعلم، نجتهد لتوفير ملخصات شاملة
            للمحاضرات، وشروحات مفصلة للمفاهيم، وموارد أخرى قيمة، بهدف دعم رحلة
            الطلاب في دراستهم الهندسية
          </div>
          <div id="info2" class="wow fadeInLeft" data-wow-duration="2s" data-wow-delay="1.1s">
            ندرك تمامًا التحديات التي يواجهها طلاب الهندسة، ونؤمن بأهمية توفير
            أدوات تعليمية تسهم في تسليط الضوء على التفاصيل الأساسية وتبسيط
            العمق الهندسي. بفضل فريقنا المؤلف من طلاب متفانين، نسعى جاهدين
            لتقديم محتوى مميز يسهم في تعزيز تجربة التعلم الخاصة بكم.
          </div>
        </div>
        <div class="vector-container">
          <img id="vector" class="wow fadeInRight" data-wow-delay="2.1s" data-wow-duration="1.5s"
            src="images/Vector.png" alt="" />
          <img id="whoimg" class="wow fadeInRight" data-wow-delay="2.6s" data-wow-duration="2.5s" src="images/cuate.png"
            alt="" />
        </div>
      </div>
      <div>
        <img id="ornament1" src="images/Ornament 66.png" alt="" />
        <img id="ornament2" src="images/Ornament 53.png" alt="" />
        <img id="points" src="images/Ornament 11.png" alt="" />

        <img id="Ellipse32" src="images/Ellipse3.png" />
      </div>
    </div>
  </div>
  <!-- end hero -->

  <!-- start team -->
  <div class="team wow pagesection" id="navteam">
    <div class="text wow fadeIn" data-wow-duration="2s">
      <span class="heighlighted2">فريق</span> العمل
    </div>
    <div class="team-wrapper">
      <div class="container wow fadeInUp" data-wow-duration="2s" style="margin: 20px auto">
        <img class="top-image" src="images/ui.jpg" />
        <img class="profile-image" src="images/khalid.jpg" />
        <div class="text-content">
          <div class="name">
            <span>Khalid Metwally</span>
          </div>
          <div class="designation">Team Leader</div>
        </div>
      </div>
      <div class="cards-row wow fadeInUp" data-wow-duration="2s" style="margin: 20px auto">
        <div class="container">
          <img class="top-image" src="images/back.jpg" />
          <img class="profile-image" src="images/abdelrahman.jpg" />
          <div class="text-content">
            <div class="name">
              <span>Abdelrahman Mohamed</span>
            </div>
            <div class="designation">Back-End Leader</div>
          </div>
        </div>
        <div class="container">
          <img class="top-image" src="images/ui.jpg" />
          <img class="profile-image" src="images/ahmed.jpg" />
          <div class="text-content">
            <div class="name">
              <span>Ahmed Hussain</span>
            </div>
            <div class="designation">UI Designer</div>
          </div>
        </div>
        <div class="container">
          <img class="top-image" src="images/back.jpg" />
          <img class="profile-image" src="images/omar.jpg" />
          <div class="text-content">
            <div class="name">
              <span>Omar Al-Sharqawy</span>
            </div>
            <div class="designation">Back-End Developer</div>
          </div>
        </div>
      </div>
      <div class="cards-row wow fadeInUp" data-wow-duration="2s" style="margin: 20px auto">
        <div class="container">
          <img class="top-image" src="images/front.jpg" />
          <img class="profile-image" src="images/hager.jpg" />
          <div class="text-content">
            <div class="name">
              <span>Hager Aymen</span>
            </div>
            <div class="designation">Front-End Developer</div>
          </div>
        </div>
        <div class="container">
          <img class="top-image" src="images/front.jpg" />
          <img class="profile-image" src="images/shrouk.JPEG" />
          <div class="text-content">
            <div class="name">
              <span>Sherok Bosila</span>
            </div>
            <div class="designation">Front-End Developer</div>
          </div>
        </div>
        <div class="container">
          <img class="top-image" src="images/front.jpg" />
          <img class="profile-image" src="images/hananhamdy.jpg" />
          <div class="text-content">
            <div class="name">
              <span>Hanan Hamdy</span>
            </div>
            <div class="designation">Front-End Developer</div>
          </div>
        </div>
      </div>
      <div class="cards-row wow fadeInUp" data-wow-duration="2s" style="margin: 20px auto">
        <div class="container">
          <img class="top-image" src="images/back.jpg" />
          <img class="profile-image" src="images/marwa.jpg" />
          <div class="text-content">
            <div class="name">
              <span>Marwa Sameh</span>
            </div>
            <div class="designation">Back-End Developer</div>
          </div>
        </div>
        <div class="container">
          <img class="top-image" src="images/back.jpg" />
          <img class="profile-image" src="images/omnia.jpg" />
          <div class="text-content">
            <div class="name">
              <span>Omnia Mohamed</span>
            </div>
            <div class="designation">Back-End Developer</div>
          </div>
        </div>
        <div class="container">
          <img class="top-image" src="images/back.jpg" />
          <img class="profile-image" src="images/hanan.jpg" />
          <div class="text-content">
            <div class="name">
              <span>Hanan Nabil</span>
            </div>
            <div class="designation">Back-End Developer</div>
          </div>
        </div>
      </div>
      <div class="items">
        <img id="item1" src="images/Ornament 66.png" alt="" />
        <img id="item2" src="images/Ornament 58.png" alt="" />
        <img id="item3" src="images/Ornament 2.png" alt="" />
        <img id="item4" src="images/Ornament 61.png" alt="" />
      </div>
    </div>
    <img id="square" src="images/square.jpg" alt="" />
  </div>
  <!-- end team -->

  <!-- start contact us -->
  <div class="contact wow pagesection" id="navcont">
    <div class="text wow fadeIn" data-wow-duration="2s">
      <span class="highlighted">تواصل</span> معنا
    </div>
    <div class="form-container wow fadeInUp" data-wow-duration="2s">
      <div class="let">دعنا نساعدك !</div>
      <div class="input-sections">
        <div class="input-field">
          <div class="input-bg"></div>
          <form action="<?= $_SERVER['PHP_SELF'] ?>" method="POST">
            <input type="text" class="input-label" name="name" placeholder="Name" />
        </div>
        <div class="input-field">
          <div class="input-bg"></div>
          <input type="email" class="input-label" name="email" placeholder=" Your email" />
        </div>
        <div class="input-field textarea-field">
          <div class="input-bg"></div>
          <textarea class="input-label" id="message" name="message" placeholder="Your message"></textarea>
        </div>
      </div>
      <div class="send-button">
        <button onclick="showOverlay()" type="submit" name="send" style="border: none;background: none;"
          class="button-text">ارسال</button>
        </form>
      </div>
    </div>
    <!-- the message -->
    <div class="overlay" id="overlay" style="display: none">
      <div class="centered-div">
        <div id="a1">
          <div id="a2">
            <div onclick="hideOverlay()">
              <img id="a4" src="images/true.png" alt="" />
            </div>
          </div>
          <div id="a5">
            <div id="a6">!شكرًا لك على رسالتك</div>
            <div id="a7">
              تم استلامها بنجاح. سنقوم بمراجعتها في أقرب وقت ممكن والرد عليك
              قريبًا. نقدر تواصلك معنا
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="contactimg">
      <img id="img1" class="wow fadeInLeft" data-wow-duration="2s" src="images/blob.png" alt="" />
      <img id="img2" class="wow fadeInLeft" data-wow-duration="2s" src="images/rafiki.png" alt="" />
    </div>
  </div>
  <!-- end contact us -->

  <!-- start footer -->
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
            <img src="images/Twitter.png" />
            <img src="images/instagram.png" />
            <img src="images/linkedin.png" />
          </div>
        </div>
      </div>
      <div class="logo">
        <img src="images/logo-removebg.png" alt="" class="team-logo" />
        <img src="images/logo-removebg.png" alt="" class="team-logo2" />
      </div>
    </div>
  </footer>

  <script src="assets/bootstrap/bootstrap.bundle.min.js"></script>

  <!-- animation wow -->
  <script src="assets/wow/wow.min.js"></script>
  <script>
    new WOW().init();
  </script>
  <script src="js/main.js"></script>
</body>

</html>