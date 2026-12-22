<?php
session_start();
require_once 'connect/connect.php';
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}
?>
<?php

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if ($_POST['send']) {
        $id = $_POST['id'];
        $title = $_POST['name'];
        $spec = $_POST['spec'];
        $level = $_POST['level'];
        $update = $con->prepare('
        UPDATE `news` SET news = ?, depart_id=? , level_id=? where `news`.`id` = ?
        ');
        $update->execute(array($title, $spec, $level, $id));
        header('Location: dashnews.php');
        exit();


    }
}

?>
<?php
$id = $_GET['id'];


$data = $con->prepare("
SELECT news.*,specialization.name as specname,level.year as levname, concat(users.`first name`,' ',users.`second name`) as pup
from news
inner join level on news.level_id = level.id

inner join specialization on news.depart_id = specialization.id
INNER join users on news.user_id = users.id
where news.id=?

");
$data->execute(array($id));
$datas = $data->fetchAll();

$data2 = $con->prepare("select * from yos where 1 order by id desc");
$data2->execute();
$datas2 = $data2->fetchAll();

$data3 = $con->prepare("select * from specialization where 1 ");
$data3->execute();
$datas3 = $data3->fetchAll();

$data4 = $con->prepare("select * from level where 1 ");
$data4->execute();
$datas4 = $data4->fetchAll();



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
                <li><a href="allstd.php" style="--i: 5;">جميع الطلاب</a></li>
                <li><a href="" style="--i: 4;">الامتحانات</a></li>
                <li><a href="rep1.php" style="--i: 3;">التسليمات</a></li>
                <li><a href="dashnews.php" class="active" style="--i: 2;">اخر الاخبار</a></li>
                <li><a href="dashboard.php"  style="--i: 1;">المواد الدراسيه</a></li>


            </ul>
            <a href="main.html"><img src="images/logo-white.png" alt=""></a>
        </div>
    </header>
    <section class="dashboard-body">
        <div class="row" style="flex-direction: row-reverse;">
            <section class="form-section">
                <div class="login wrapper col-4">
                    <div class="form-box login" style="height: 45rem;">
                        <div class="title">
                            <h2>تعديل</h2>
                            <img src="images/table-exams-icon.svg" alt="">
                        </div>
                        <div class="container">
                            <form action="<?= $_SERVER['PHP_SELF'] ?>" method="POST" enctype="multipart/form-data">
                                <input type="hidden" name="id" value="<?= $datas[0]['id'] ?>">
                                <div class="input-box" style="margin-bottom: 15rem;">
                                    <textarea id="nameBtn" name="name" type="text" class="" aria-label="Maximum 10 char"
                                        required value="" style="width: 100%; height: 15rem;">
                                        <?= $datas[0]['news'] ?></textarea>

                                    <label>الخبر</label>
                                    <i class="bi bi-pen"></i>
                                    <p class="wrongInput"></p>
                                </div>
                                <div class="input-box">


                                    <div class="input-box filter double-field">
                                        <div class="first-field">
                                            <select class="form-select" id="inputGroupSelect01" name="spec">
                                                <option selected value="<?= $datas[0]['depart_id'] ?>">
                                                    <?= $datas[0]['specname'] ?>
                                                </option>
                                                <?php
                                                foreach ($datas3 as $data33) {
                                                    ?>
                                                    <option value="<?= $data33['id'] ?>">
                                                        <?= $data33['name'] ?>
                                                    </option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                        <div class="second-field">
                                            <select class="form-select" id="inputGroupSelect01" name="level">
                                                <option selected value="<?= $datas[0]['level_id'] ?>">
                                                    <?= $datas[0]['levname'] ?>
                                                </option>
                                                <?php
                                                foreach ($datas4 as $data44) {
                                                    ?>
                                                    <option value="<?= $data44['id'] ?>">
                                                        <?= $data44['year'] ?>
                                                    </option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                    </div>
                                    <button type="submit" name="send" value="send" id="loginBtn"
                                        class="btn">حفظ</button>
                            </form>
                        </div>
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