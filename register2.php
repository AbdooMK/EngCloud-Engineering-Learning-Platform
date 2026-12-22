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

        $deperr = '';

        if (!isset($_POST['depart'])) {
            $deperr = 'please enter your department';
        } else {
            $department = $_POST['depart'];
            $_SESSION['department'] = $department;
            header('Location: stdAcc.php');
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
                <h2>إختر قسمك</h2>
                <form action="<?= $_SERVER['PHP_SELF'] ?>" method="POST">
                    <div class="input-box grade-department">
                        <div class="department">
                            <select class="form-select" id="inputGroupSelect01" name="depart" value="depart">
                                <option value="" selected disabled>Department</option>
                                <?php
                                $depart = $con->prepare('select * from depart where 1 limit 8');
                                $depart->execute();
                                $departs = $depart->fetchAll();
                                foreach ($departs as $depar) {
                                    ?>
                                    <option value="<?= $depar['id']; ?>">
                                        <?= $depar['name']; ?>
                                    </option>
                                <?php } ?>
                            </select>
                            <p class="wrongInput">
                                <?= isset($deperr) ? $deperr : '' ?>
                            </p>
                        </div>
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