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
        $subname = $_POST['subject'];
        $yos = $_POST['yos'];
        $spec = $_POST['spec'];
        $level = $_POST['level'];
        $data5 = $con->prepare("select * from subjects where subject_name=? ");
        $data5->execute(array($subname));
        $datas5 = $data5->fetchAll();
        $subid = $datas5[0]["subID"];
        $update = $con->prepare('
        UPDATE `records` SET name = ? , subject_id=? ,year=? , depart_id=? , level_id=? where `records`.`id` = ?
        ');
        $update->execute(array($title, $subid, $yos, $spec, $level, $id));
        header('Location: records.php');
        exit();


    }
}

?>
<?php
$id = $_GET['id'];


$data = $con->prepare("
SELECT records.* ,yos,specialization.name as specname,level.year as levname, subject_name ,subject_description , concat(users.`first name`,' ',users.`second name`) as pup
from records
inner join level on records.level_id = level.id

inner join yos on records.year = yos.id
inner join specialization on records.depart_id = specialization.id
INNER join subjects on records.subject_id = subjects.subID
INNER join users on records.users_id = users.id
where records.id=?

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
                            <h2>تعديل</h2>
                            <img src="images/table-exams-icon.svg" alt="">
                        </div>
                        <div class="container">
                            <form action="<?= $_SERVER['PHP_SELF'] ?>" method="POST" enctype="multipart/form-data">
                                <input type="hidden" name="id" value="<?= $datas[0]['id'] ?>">
                                <div class="input-box">
                                    <input id="nameBtn" name="name" type="text" class="" aria-label="Maximum 10 char"
                                        required value="<?= $datas[0]['name'] ?>">
                                    <label>العنوان</label>
                                    <i class="bi bi-pen"></i>
                                    <p class="wrongInput"></p>
                                </div>
                                <div class="input-box">
                                    <input id="nameBtn" name="subject" type="text" class="" aria-label="Maximum 10 char"
                                        required value="<?= $datas[0]['subject_name'] ?>">
                                    <label>الماده</label>
                                    <i class="bi bi-link"></i>
                                    <p class="wrongInput"></p>
                                </div>
                                <div class="filter">
                                    <select class="form-select" id="inputGroupSelect01" name="yos">
                                        <option selected value="<?= $datas[0]['year'] ?>">
                                            <?= $datas[0]['yos'] ?>
                                            <?php
                                            foreach ($datas2 as $data22) {
                                                ?>
                                            <option value="<?= $data22['id'] ?>">
                                                <?= $data22['yos'] ?>
                                            </option>
                                        <?php } ?>
                                    </select>
                                </div>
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
                                <button type="submit" name="send" value="send" id="loginBtn" class="btn">حفظ</button>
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