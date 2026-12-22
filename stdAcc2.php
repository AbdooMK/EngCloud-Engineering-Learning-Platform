<?php
session_start();
require_once 'connect/connect.php';
if (isset($_SESSION['user_id'])) {
    header('Location: main.php');
    exit();
}
?>
<?php
$firstname = $_SESSION['fname'];
$secondname = $_SESSION['secname'];
$username = $_SESSION['username'];
$email = $_SESSION['email'];
$password = $_SESSION['pass'];
$department = $_SESSION['department'];
$stdCode = $_SESSION['stdcode'];
$SSN = $_SESSION['ssn'];
$uniemail = $_SESSION['uniemail'];
$specialization = $_SESSION['specia'];
// check if request method == post
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    //check if data from the register form
    if (isset($_POST['register'])) {

        $deperr = '';

        if (!isset($_POST['level'])) {
            $deperr = 'please enter your department';
        } else {
            $levely = $_POST['level'];
            $data7 = $con->prepare('
                INSERT INTO `users` ( `first name`, `second name`, `username`, `email`, `password`, `std code`, `uni email`, `depart_id`, `level_id`) 
                VALUES              ( ?, ?, ?, ?, ?, ?, ?,  ?, ?)');
            $data7->execute(array($firstname, $secondname, $username, $email, md5($password), $stdCode, $uniemail, $specialization, $levely));
            $data2 = $con->prepare('select id from users where email = ? ');
            $data2->execute(array($email));
            $row = $data2->fetch();
            $_SESSION['user_id'] = $row['id'];
            header('Location: courses.php');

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
    <link rel="stylesheet" href="css/register2.css">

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
                <h2>إختر فرقتك</h2>
                <form action="<?= $_SERVER['PHP_SELF'] ?>" method="POST">
                    <div class="input-box grade-department" style="display: block;">
                        <div class="department" style="margin-bottom: 1rem;">
                            <select class="form-select" id="inputGroupSelect01" name="special" value="special">
                                <?php
                                $spec = $con->prepare('select * from specialization where id = ?');
                                $spec->execute(array($specialization));
                                $specs = $spec->fetchAll();
                                foreach ($specs as $special) {
                                    ?>
                                    <option selected disabled value="<?= $special['id']; ?>">
                                        <?= $special['name']; ?>
                                    </option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="department">
                            <select class="form-select" id="inputGroupSelect01" name="level" value="level">
                                <option value="" selected disabled>level</option>
                                <?php
                                if ($specialization == 1) {
                                    $level = $con->prepare('select * from level where id=1 ');
                                    $level->execute();
                                    $levels = $level->fetchAll();
                                    foreach ($levels as $lev) {
                                        ?>
                                        <option value="<?= $lev['id']; ?>">
                                            <?= $lev['year']; ?>
                                        </option>
                                    <?php }
                                } elseif ($specialization == 2 or $specialization == 6) {
                                    $level = $con->prepare('select * from level where id=2 or id=3 ');
                                    $level->execute();
                                    $levels = $level->fetchAll();
                                    foreach ($levels as $lev) {
                                        ?>
                                        <option value="<?= $lev['id']; ?>">
                                            <?= $lev['year']; ?>
                                        </option>
                                    <?php }
                                } elseif ($specialization == 3 or $specialization == 4 or $specialization == 5 or $specialization == 7 or $specialization == 8) {
                                    $level = $con->prepare('select * from level where id=4 or id=5 ');
                                    $level->execute();
                                    $levels = $level->fetchAll();
                                    foreach ($levels as $lev) {
                                        ?>
                                        <option value="<?= $lev['id']; ?>">
                                            <?= $lev['year']; ?>
                                        </option>
                                    <?php }
                                } else {
                                    $level = $con->prepare('select * from level where id>1');
                                    $level->execute();
                                    $levels = $level->fetchAll();
                                    foreach ($levels as $lev) {
                                        ?>
                                        <option value="<?= $lev['id']; ?>">
                                            <?= $lev['year']; ?>
                                        </option>
                                    <?php }
                                } ?>
                            </select>
                            <p class="wrongInput">
                                <?= isset($deperr) ? $deperr : '' ?>
                            </p>
                        </div>
                    </div>
                    <button style="margin-top: 3rem;" type="submit" name="register" id="loginBtn" class="btn">تسجيل
                        الدخول</button>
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