<?php
session_start();
require_once 'connect/connect.php';
if (isset($_SESSION['user_id'])) {
  header('Location: main.php');
  exit();
}

?>
<?php
$department = $_SESSION['department'];


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  if ($_POST['registerf']) {
    $stdCodeerr = $ssnerr = $uniemailerr = '';
    $deperr = '';

    $stdCode = filter_var($_POST['stdCode'], FILTER_SANITIZE_STRING);
    $SSN = filter_var($_POST['SSN'], FILTER_SANITIZE_STRING);
    $uniemail = filter_var($_POST['uniEmail'], FILTER_SANITIZE_EMAIL);
    if (!isset($_POST['special'])) {
      $deperr = 'please enter your department';
    } else {
      $specialization = $_POST['special'];
    }
    if (empty($stdCode) or strlen($stdCode) < 5) {
      $stdCodeerr = 'you must add valid student code';
    }
    if (empty($SSN) or strlen($SSN) < 12) {
      $ssnerr = 'you must add valid notionail id';
    }
    if (empty($uniemail) or strlen($uniemail) < 6) {
      $uniemailerr = 'you must add valid emai';
    }
    if ($deperr=='' and $stdCodeerr == '' and $ssnerr == '' and $uniemailerr == '') {
      $_SESSION['stdcode'] = $stdCode;
      $_SESSION['ssn'] =$SSN;
      $_SESSION['uniemail'] = $uniemail;
      $_SESSION['specia'] = $specialization;
      header('Location: stdAcc2.php');
      exit();
    }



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

  <link rel="stylesheet" href="css/cursor.css">
  <link rel="stylesheet" href="css/stdAcc.css">
  <link rel="icon" type="image/x-icon" href="images/logo.ico">
  <title>انشاء حساب</title>

</head>

<body>
  <!-- START HEADER -->
  <header>
    <ul>
      <li><a href="main.php">الرئيسية</a></li>
      <li><a href="main.php#navabout">من نحن</a></li>
      <li><a href="main.php#navteam">فريق العمل</a></li>
      <li><a href="main.php#navcont">تواصل معنا</a></li>
    </ul>
    <div class="BUTT">
      <button type="button"><a class="first" href="login.php">تسجيل الدخول</a></button>
      <button type="button"><a class="second" href="register.php">إنشاء حساب</a></button>
    </div>
  </header>

  <!-- END HEADER -->
  <section id="swup" class="form-section transition-fade">
    <!-- (swup, transition-fade) both are related to page transitions -->
    <div class="login wrapper col-4">
      <div class="form-box login">
        <h2>البيانات الجامعيه</h2>
        <form action="<?= $_SERVER['PHP_SELF'] ?>" method="POST">
          <div class="input-box">
            <input id="firstNameBtn" name="stdCode" type="text" class="" aria-label="Maximum 10 char" required>
            <label>Student code</label>
            <i class="bi bi-person-vcard-fill"></i>
            <p class="wrongInput">
              <?= isset($stdCodeerr) ? $stdCodeerr : '' ?>
            </p>
          </div>
          <div class="input-box">
            <input id="secondNameBtn" name="SSN" type="text" class="" aria-label="Maximum 10 char" required>
            <label>National ID</label>
            <i class="bi bi-person-vcard-fill"></i>
            <p class="wrongInput">
              <?= isset($ssnerr) ? $ssnerr : '' ?>
            </p>
          </div>
          <div class="input-box">
            <input id="emailBtn" name="uniEmail" type="email" class="" aria-label="Maximum 10 char" required>
            <label>University Email</label>
            <i class="bi bi-envelope-fill"></i>
            <p class="wrongInput">
              <?= isset($uniemailerr) ? $uniemailerr : '' ?>
            </p>
          </div>
          <div class="input-box grade-department">
            <div class="department">
              <select class="form-select" id="inputGroupSelect01" name="special" value="special">
                <option value="" selected disabled>specialization</option>
                <?php
                $spec = $con->prepare('select * from specialization where depart_id = ?');
                $spec->execute(array($department));
                $specs = $spec->fetchAll();
                foreach ($specs as $special) {
                  ?>
                  <option value="<?= $special['id']; ?>">
                    <?= $special['name']; ?>
                  </option>
                <?php } ?>
              </select>
              <p class="wrongInput">
                <?= isset($deperr) ? $deperr : '' ?>
              </p>
            </div>
          </div>
          <input type="submit" name="registerf" id="loginBtn" class="btn" value="تابع"></input>
        </form>
        <div class="logregister-link">
          <p>لديك حساب بالفعل؟ <br><a href="login.php" class="register-link">سجل دخولك</a></p>
        </div>
      </div>
    </div>
  </section>
</body>
<!-- java script -->
<script src="assets/bootstrap/bootstrap.bundle.min.js"></script>
<div class="cursor"></div>
<script src="js/cursor.js"></script>
<script>
  function togglePasswordVisibility() {
    var passwordInput = document.getElementById('passwordInput');
    var iconEye = document.getElementById('iconEye');

    if (passwordInput.type === 'password') {
      passwordInput.type = 'text';
      iconEye.classList.remove('fa-eye-slash');
      iconEye.classList.add('fa-eye');
    } else {
      passwordInput.type = 'password';
      iconEye.classList.remove('fa-eye');
      iconEye.classList.add('fa-eye-slash');
    }
  }
</script>

</html>