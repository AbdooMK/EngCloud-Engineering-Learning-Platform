<?php
session_start();
require_once 'connect/connect.php';
if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit();
}
?>
<?php
$datay = $con->prepare('
select * from subjects where 1 order by subject_name
');
$datay->execute();
$datasy = $datay->fetchAll();

$dataspec = $con->prepare('
select * from specialization where 1 
');
$dataspec->execute();
$datasspec = $dataspec->fetchAll();

$datalevel = $con->prepare('
select * from level where 1 
');
$datalevel->execute();
$dataslevel = $datalevel->fetchAll();


$dataprof = $con->prepare('
select * from professors where 1 order by profname 
');
$dataprof->execute();
$datasprof = $dataprof->fetchAll();

$datayos = $con->prepare('
select * from yos where 1 order by id desc
');
$datayos->execute();
$datasyos = $datayos->fetchAll();


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if ($_POST['send']) {

        $vidname = $_POST['vidtitle'];


        if (!isset($_POST['specialid'])) {
            $specerr = 'من فضلك اختر تخصص';
        } else {
            $specid = $_POST['specialid'];
        }


        if (!isset($_POST['levelid'])) {
            $levelerr = 'من فضلك اختر الفرقه';
        } else {
            $levelid = $_POST['levelid'];
        }


        $add = $con->prepare('
        INSERT INTO `news` ( `news`,`depart_id`, `level_id`, `user_id`) 
        VALUES ( ?, ?, ?, ?)
        ');
        $add->execute(array($vidname, $specid, $levelid, $_SESSION['user_id']));

        header('Location: dashnews.php');
        exit();


    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/bootstrap/bootstrap.min.css">
    <link rel="stylesheet" href="assets/bootstrap-icons-1.10.5/font/bootstrap-icons.css" />
    <link rel="stylesheet" href="assets/fontawesome/font-awesome.min.css" />
    <link rel="stylesheet" href="assets/animate/animate.css" />


    <link rel="stylesheet" href="css/cursor.css">
    <link rel="stylesheet" href="css/dashboard-table-add.css">
    <link rel="icon" type="image/x-icon" href="images/logo.ico">
    <title>لوحة التحكم</title>
</head>

<body>
    <header>
        <div class="navBar">
        <ul>
                <li><a href="allprof.php" style="--i: 6;">جميع الدكاتره</a></li>
                <li><a href="allstd.php"  style="--i: 5;">جميع الطلاب</a></li>
                <li><a href="" style="--i: 4;">الامتحانات</a></li>
                <li><a href="rep1.php" style="--i: 3;">التسليمات</a></li>
                <li><a href="dashnews.php" style="--i: 2;">اخر الاخبار</a></li>
                <li><a href="dashboard.php" class="active" style="--i: 1;">المواد الدراسيه</a></li>


            </ul>
            <a href="main.html"><img src="images/logo-white.png" alt=""></a>
        </div>
    </header>
    <section class="dashboard-body">
        <div class="row" style="flex-direction: row-reverse;">
            <section class="form-section">
                <div class="login wrapper col-4">
                    <div class="form-box login">
                        <div class="title">
                            <h2>اضافة</h2>
                            <img src="images/table-exams-icon.svg" alt="">
                        </div>
                        <form action="<?= $_SERVER['PHP_SELF'] ?>" method="POST" enctype="multipart/form-data">
                            
                            <div class="input-box" style="margin-bottom:15rem;">
                                <h4 style="color:white;">اضف خبر</h4>
                                <textarea id="nameBtn" name="vidtitle" type="text" class="" aria-label="Maximum 10 char"
                                    required style="width:100%; height:15rem;"></textarea>
                                <!-- <label>اضف خبر</label> -->
                                <i class="bi bi-pen"></i>
                                <p class="wrongInput"></p>
                            </div>
                            
                            <<div class="input-box filter double-field">
                                <div class="first-field">
                                    <select class="form-select" name="specialid" value="specialid"
                                        id="inputGroupSelect01">
                                        <option selected disabled value="">التخصص</option>
                                        <?php
                                        foreach ($datasspec as $dataspec1) {
                                            ?>
                                            <option value="<?= $dataspec1['id'] ?>">
                                                <?= $dataspec1['name'] ?>
                                            </option>
                                        <?php } ?>
                                    </select>
                                </div>
                                <div class="second-field">
                                    <select class="form-select" name="levelid" value="levelid" id="inputGroupSelect01">
                                        <option selected disabled value="">الفرقه</option>
                                        <?php
                                        foreach ($dataslevel as $datalevel1) {
                                            ?>
                                            <option value="<?= $datalevel1['id'] ?>">
                                                <?= $datalevel1['year'] ?>
                                            </option>
                                        <?php } ?>
                                    </select>
                                </div>
                            </div>
                            <button type="submit" name="send" value="send" id="loginBtn" class="btn">حفظ</button>
                        </form>
                    </div>
                </div>
            </section>
        </div>
    </section>
    <div class="cursor"></div>
    <script src="js/cursor.js"></script>
    <script src="assets/bootstrap/bootstrap.bundle.min.js"></script>
</body>

</html>