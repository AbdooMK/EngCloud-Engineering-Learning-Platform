<?php
session_start();
require_once 'connect/connect.php';
if (isset($_SESSION['user_id'])) {
  header('Location: main.php');
  exit();
}
?>
<?php
// check if request method == post
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  //check if data from the register form
  if (isset($_POST['register'])) {


    //collect data
    $firstnameError = $secondnameError = $usernameError = $emailError = $passwordError = $vpassError = '';
    $firstname = filter_var($_POST['firstname'], FILTER_SANITIZE_STRING);
    $secondname = filter_var($_POST['secondname'], FILTER_SANITIZE_STRING);
    $username = filter_var($_POST['username'], FILTER_SANITIZE_STRING);
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $password = filter_var($_POST['password'], FILTER_SANITIZE_STRING);
    $vpass = filter_var($_POST['vpass'], FILTER_SANITIZE_STRING);

    //validation & restriction
    if (empty($firstname) or strlen($firstname) < 3) {
      $firstnameError = 'you must add valid name';
    }
    if (empty($secondname) or strlen($secondname) < 3) {
      $secondnameError = 'you must add valid name';
    }
    if (empty($password) or strlen($password) < 6) {
      $passwordError = 'you must add valid password';
    }
    if (empty($username) or strlen($username) < 6) {
      $usernameError = 'you must add valid username more than 6 charachters';
    }
    //get user name if matched 
    $data2 = $con->prepare('select id from users where username = ?');
    $data2->execute(array($username));
    $row = $data2->fetch();
    if (isset($row['id'])) {
      $usernameError = 'username is already used';

    }
    if (empty($email)) {
      $emailError = 'you must add valid email';
    }
    //get email name if matched 
    $data3 = $con->prepare('select id from users where email = ?');
    $data3->execute(array($email));
    $row1 = $data3->fetch();
    if (isset($row1['id'])) {
      $emailError = 'email is already used';

    }
    if (empty($password) or strlen($password) < 6) {
      $passwordError = 'you must add valid password';
    }
    if (empty($vpass) or $vpass != $password) {

      $vpassError = 'password must be the same';
    }
    if ($vpassError == '' and $passwordError == '' and $emailError == '' and $usernameError == '' and $secondnameError == '' and $firstnameError == '') {

      $_SESSION['fname'] = $firstname;
      $_SESSION['secname'] = $secondname;
      $_SESSION['username'] = $username;
      $_SESSION['email'] = $email;
      $_SESSION['pass'] = $password;


      header('Location: register2.php');
      exit();

    }
    //prepare
    //execute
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
  <link rel="stylesheet" href="css/register.css">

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
        <form action="<?= $_SERVER['PHP_SELF'] ?>" method="POST">
          <div class="input-box">
            <input id="firstNameBtn" name="firstname" type="text" class="" aria-label="Maximum 10 char" required>
            <label>First name</label>
            <i class="bi bi-person-vcard-fill"></i>
            <p class="wrongInput">
              <?= isset($firstnameError) ? $firstnameError : '' ?>
            </p>
          </div>
          <div class="input-box">
            <input id="secondNameBtn" name="secondname" type="text" class="" aria-label="Maximum 10 char" required>
            <label>Second name</label>
            <i class="bi bi-person-vcard-fill"></i>
            <p class="wrongInput">
              <?= isset($secondnameError) ? $secondnameError : '' ?>
            </p>
          </div>
          <div class="input-box">
            <input id="nameBtn" name="username" type="text" class="" aria-label="Maximum 10 char" required>
            <label>Username</label>
            <i class="bi bi-person-fill"></i>
            <p class="wrongInput">
              <?= isset($usernameError) ? $usernameError : '' ?>
            </p>
          </div>
          <div class="input-box">
            <input id="emailBtn" name="email" type="email" class="" aria-label="Maximum 10 char" required>
            <label>Email</label>
            <i class="bi bi-envelope-fill"></i>
            <p class="wrongInput">
              <?= isset($emailError) ? $emailError : '' ?>
            </p>
          </div>
          <div id="passBtn" class="input-box">
            <input type="password" name="password" required>
            <label>Password</label>
            <i class="bi bi-shield-lock-fill"></i>
            <p class="wrongInput">
              <?= isset($passwordError) ? $passwordError : '' ?>
            </p>
          </div>
          <div id="verPassBtn" class="input-box">
            <input type="password" name="vpass" required>
            <label>Verify password</label>
            <i class="bi bi-shield-lock-fill"></i>
            <p class="wrongInput">
              <?= isset($vpassError) ? $vpassError : '' ?>
            </p>
          </div>
          <button type="submit" name="register" id="loginBtn" class="btn">تابع</button>
        </form>
        <div class="logregister-link">
          <p>لديك حساب بالفعل؟ <br><a href="login.php" class="register-link">سجل دخولك</a></p>
        </div>

      </div>
    </div>
  </section>
</body>

<!-- java script -->
<div class="cursor"></div>
<script src="js/cursor.js"></script>
<script src="assets/bootstrap/bootstrap.bundle.min.js"></script>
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