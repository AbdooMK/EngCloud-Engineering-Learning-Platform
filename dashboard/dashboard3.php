<?php
session_start();
require_once 'connect/connect.php';
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}
?>
<?php

$departid = $_GET['depID'];
$specid = $_GET['specID'];
// user data
// for header
$head = $con->prepare('
SELECT * FROM `specialization` where depart_id=? 
');
$head->execute(array($departid));
$heads = $head->fetchAll();

// for admin
$admin = $con->prepare('
select * from users where id=? and  type = 1
');
$admin->execute(array($_SESSION['user_id']));
$admins = $admin->fetchAll();
$name = $admins[0]['first name'] . ' ' . $admins[0]['second name'];

// for side bar
// $side = $con->prepare('
// select specialization.* , depart.name as depname from specialization
// inner join depart on specialization.depart_id=depart.id
// where specialization.depart_id=?
// ');
// $side->execute(array($departid));
// $sides = $side->fetchAll() ;
$specialization = $con->prepare('
select * from specialization where id=?
');
$specialization->execute(array($specid));
$specs = $specialization->fetchAll() ;

?>






<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/bootstrap/bootstrap.min.css">
    <link rel="stylesheet" href="assets/bootstrap/bootstrap.min.css" />
    <link rel="stylesheet" href="assets/fontawesome/font-awesome.min.css" />
    <link rel="stylesheet" href="assets/animate/animate.css" />


    <link rel="stylesheet" href="css/cursor.css">
    <link rel="stylesheet" href="css/dashboard.css">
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
            <div class="right-navbar">
                <div class="user">
                    <div class="img-holder">
                        <a href=""><img src="images/dashboard-profile-photo-white.svg" class="change-photo" alt=""></a>
                    </div>
                    <h1 class="name">
                        <?= $name ?>
                    </h1>
                    <div class="role">
                        <h2 class="role-name">ادمن</h2>
                        <img src="images/admin-badge.svg" alt="" class="role-badge">
                    </div>
                </div>
                <ul class="specializations">
                    <?php
                    foreach ($heads as $hed) {
                        ?>
                        <li><a href="dashboard3.php?depID=<?= $hed['depart_id'] ?>&specID=<?= $hed['id'] ?>">
                                <?= $hed['name'] ?>
                            </a></li>
                    <?php } ?>
                </ul>
            </div>
            <div class="left-container">
                <div class="welcome-container">
                    <div class="frame">
                        <div class="group-wrapper">
                            <div class="group">
                                <div class="div">
                                    <img class="img" src="images/3d-icon-bg.svg" />
                                    <div class="overlap-group-wrapper">
                                        <div class="overlap-group">
                                            <div class="ellipse"></div>
                                            <img class="element" src="images/3d-welcome-icon.svg" />
                                        </div>
                                    </div>
                                    <div class="div-2">
                                        <p>أهلا بك في لوحة التحكم الخاصه بنا</p>
                                        <p class="p">
                                            هنا تستطيع اضافه امتحانات, اخبار, تسليمات جديده و ايضا تحديث مصادر جميع
                                            المواد الدراسية و متابعة جميع التفاصيل الاخرى </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="cards-container">
                    <?php
                    if ($specid == 1) {
                        $level = $con->prepare('select * from level where id=1 ');
                        $level->execute();
                        $levels = $level->fetchAll();
                        foreach ($levels as $lev) {
                            ?>
                            <a href="dashboard4.php?depID=<?= $departid ?>&specID=<?= $specid ?>&levelID=<?=$lev['id']?>">
                                <div class="dash-card">
                                    <div class="show-data">
                                        <div class="text-wrapper">Show Data</div>
                                    </div>
                                    <div class="icon"><img class="fluent-people-team" src="images/dashboard-card-icon.svg" />
                                    </div>
                                    <div class="text-frame">
                                        <h4 class="title">
                                            <?= $lev['year'] ?>
                                        </h4>
                                        <h5 class="description"> تخصص
                                            <?= $specs['0']['name'] ?>
                                        </h5>
                                    </div>
                                </div>
                            </a>
                        <?php }
                    } elseif ($specid == 2 or $specid == 6) {
                        $level = $con->prepare('select * from level where id=2 or id=3 ');
                        $level->execute();
                        $levels = $level->fetchAll();
                        foreach ($levels as $lev) {
                            ?>
                            <a href="dashboard4.php?depID=<?= $departid ?>&specID=<?= $specid ?>&levelID=<?=$lev['id']?>">
                                <div class="dash-card">
                                    <div class="show-data">
                                        <div class="text-wrapper">Show Data</div>
                                    </div>
                                    <div class="icon"><img class="fluent-people-team" src="images/dashboard-card-icon.svg" />
                                    </div>
                                    <div class="text-frame">
                                        <h4 class="title">
                                            <?= $lev['year'] ?>
                                        </h4>
                                        <h5 class="description"> تخصص
                                            <?= $specs['0']['name'] ?>
                                        </h5>
                                    </div>
                                </div>
                            </a>
                        <?php }
                    } elseif ($specid == 3 or $specid == 4 or $specid == 5 or $specid == 7 or $specialization == 8) {
                        $level = $con->prepare('select * from level where id=4 or id=5 ');
                        $level->execute();
                        $levels = $level->fetchAll();
                        foreach ($levels as $lev) {
                            ?>
                            <a href="dashboard4.php?depID=<?= $departid ?>&specID=<?= $specid ?>&levelID=<?=$lev['id']?>">
                                <div class="dash-card">
                                    <div class="show-data">
                                        <div class="text-wrapper">Show Data</div>
                                    </div>
                                    <div class="icon"><img class="fluent-people-team" src="images/dashboard-card-icon.svg" />
                                    </div>
                                    <div class="text-frame">
                                        <h4 class="title">
                                            <?= $lev['year'] ?>
                                        </h4>
                                        <h5 class="description"> تخصص
                                            <?= $specs['0']['name'] ?>
                                        </h5>
                                    </div>
                                </div>
                            </a>
                        <?php }
                    } else {
                        $level = $con->prepare('select * from level where id>1');
                        $level->execute();
                        $levels = $level->fetchAll();
                        foreach ($levels as $lev) {
                            ?>
                            <a href="dashboard4.php?depID=<?= $departid ?>&specID=<?= $specid ?>&levelID=<?=$lev['id']?>">
                                <div class="dash-card">
                                    <div class="show-data">
                                        <div class="text-wrapper">Show Data</div>
                                    </div>
                                    <div class="icon"><img class="fluent-people-team" src="images/dashboard-card-icon.svg" />
                                    </div>
                                    <div class="text-frame">
                                        <h4 class="title">
                                            <?= $lev['year'] ?>
                                        </h4>
                                        <h5 class="description"> تخصص
                                            <?= $specs['0']['name'] ?>
                                        </h5>
                                    </div>
                                </div>
                            </a>
                        <?php }
                    } ?>
                </div>
            </div>
        </div>
        </div>
    </section>
    <div class="cursor"></div>
    <script src="js/cursor.js"></script>
    <script src="assets/bootstrap/bootstrap.bundle.min.js"></script>
</body>

</html>