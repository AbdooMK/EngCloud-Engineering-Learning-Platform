<?php
ob_start();
session_start();
require 'connect/connect.php';

if (isset($_SESSION['user_id'])) {
  header('Location: main.php');
  exit();
}
// check if request method == post
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  //check if data from the login form
  if (isset($_POST['login'])) {
    //collect data
    $passwordError = $usernameError = $notFound = '';
    $username = filter_var($_POST['username'], FILTER_SANITIZE_STRING);
    $password = filter_var($_POST['password'], FILTER_SANITIZE_STRING);
    //validation & restriction
    if (empty($username)) {
      $usernameError = 'you must add valid username';
    }
    if (empty($password) or strlen($password) < 6) {
      $passwordError = 'you must add valid password';
    }
    //now log him in if valid
    if ($usernameError == '' and $passwordError == '') {
      //prepare
      $data = $con->prepare('select * from users where username = ? and password = ?');
      //execute
      $data->execute(array($username, md5($password)));
      $count = $data->rowCount(); //عدد الصفوف اللي الداتا دي بتمثلها فالداتابيز
      if ($count > 0) {
        $user = $data->fetch(); //save user data row into $user
        $_SESSION['user_id'] = $user['id']; //insert the user data into the session named user_id
        header('Location: courses.php');
        exit();
      } else {
        $notFound = '<div class="notFound">Sorry, User not found.</div>';
      }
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
    <link rel="stylesheet" href="css/login.css">
    <link rel="icon" type="image/x-icon" href="images/logo.ico">
    <title>تسجيل الدخول</title>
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
       <button type="button" ><a class="first" href="login.php">تسجيل الدخول</a></button>
       <button type="button" ><a  class="second" href="register.php">إنشاء حساب</a></button>
    </div>
  </header>

  <!-- END HEADER -->
  <section class="form-section">
    <div class="login wrapper col-4">
      <div class="form-box login">
        <h2>تسجيل الدخول</h2>
        <?= isset($notFound) ? $notFound : '' ?> <!-- if account not logged in -->
        <form action="<?= $_SERVER['PHP_SELF'] ?>" method="POST">
          <div class="input-box">
            <input id="nameBtn" name="username" type="text" class="" aria-label="Maximum 10 char" required>
            <label>Username</label>
            <i class="bi bi-person-fill"></i>
            <p class="wrongInput">
              <?= isset($usernameError) ? $usernameError : '' ?>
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
          <button type="submit" name="login" id="loginBtn" class="btn">Login</button>
        </form>
        <div class="logregister-link">
          <p>ليس لديك حساب ؟ <br><a href="register.php" class="register-link">انشئ حسابك الان</a></p>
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