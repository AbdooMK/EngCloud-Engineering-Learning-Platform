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
    if (isset($_POST['delete'])) {
        $product_id = $_POST['video_id'];
        $data = $con->prepare('delete from reports where id = ?');
        $data->execute(array($product_id));


    }
}
?>
<?php
$departid = $_SESSION['depID'];
$specid = $_SESSION['specID'];
$levelid = $_SESSION['levelID'];
// $departid = $_GET['depID'];
// $specid = $_GET['specID'];
// $levelid = $_GET['levelID'];
// // user data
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
$specs = $specialization->fetchAll();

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
    <link rel="stylesheet" href="css/dashboard-table.css">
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
                <li><a href="rep1.php" class="active" style="--i: 3;">التسليمات</a></li>
                <li><a href="dashnews.php" style="--i: 2;">اخر الاخبار</a></li>
                <li><a href="dashboard.php" style="--i: 1;">المواد الدراسيه</a></li>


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
                        <li><a href="rep3.php?depID=<?= $hed['depart_id'] ?>&specID=<?= $hed['id'] ?>">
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
                <div class="table-container">
                    <div class="table-info">
                        <div class="table-title">
                            <h3>التسليمات</h3>
                            <img src="images/report.png" alt="">
                        </div>
                        <div class="buttons-wrapper">
                            <a href="videoadd.php">
                                <div class="add-btn">
                                    <h4>اضافة</h3>
                                        <img src="images/dashboard-table-addbtn.svg" alt="">
                                </div>
                            </a>
                            <!--
                            عرض الفلتر على حسب اكبر عنصر فالأوبشنز,
                            لو العناصر صغيره ادي الديفايه ويدث علشان تحفظ على ظهور السهم 
                            -->


                        </div>
                    </div>
                    <div class="table-wrapper table-responsive-sm">
                        <table class="table table-hover table-borderless">
                            <thead>
                                <tr>
                                    <th scope="col">id</th>
                                    <th scope="col">اسم التسليم</th>
                                    <th scope="col">القسم</th>
                                    <th scope="col">الفرقه</th>
                                    <th scope="col">المسلم</th>
                                    <th scope="col">التفاعلات</th>
                                    <th scope="col">تاريخ التسليم</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $vid = $con->prepare("
                                
                                SELECT reports.* ,specialization.name as specname ,level.year as lev, concat(users.`first name`,' ',users.`second name`) as pup
                                from reports
                                INNER join level on reports.level_id = level.id
                                INNER join specialization on reports.depart_id = specialization.id
                                INNER join users on reports.user_id = users.id
                                where reports.depart_id=? and reports.level_id=?
                                                        ");
                                $vid->execute(array($departid, $levelid));
                                $videos = $vid->fetchAll();
                                foreach ($videos as $video) {
                                    ?>
                                    <tr class="align-middle">
                                        <th scope="row">
                                            <?= $video['id'] ?>
                                        </th>
                                        <td>
                                            <?= $video['name'] ?>
                                        </td>
                                        <td>
                                            <?= $video['specname'] ?>
                                        </td>
                                        <td>
                                            <?= $video['lev'] ?>
                                        </td>
                                        <td>
                                            <?= $video['pup'] ?>
                                        </td>
                                        <td class="align-middle">
                                            <div class="btns-holder">
                                                <a href="../<?= $video['src'] ?>" download class="action-btns-wrapper">
                                                    <p class="action edit">تحميل</p>
                                                    <img class="icon" src="images/dashboard-table-edit-icon.svg"
                                                        style="width: 26px;" alt="">
                                                </a>
                                                <button class="action-btns-wrapper"
                                                    onclick="video_id.value = <?= $video['id'] ?>" data-bs-toggle="modal"
                                                    data-bs-target="#exampleModal">
                                                    <p class="action delete">ازاله</p>
                                                    <img class="icon" src="images/dashboard-table-delete-icon.svg"
                                                        style="width: 30px;" alt="">
                                                </button>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="date-holder">
                                                <span>
                                                    <?= $video['created at'] ?>
                                                </span>

                                            </div>
                                        </td>

                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        </div>
        </div>
    </section>
    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Modal title</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="<?= $_SERVER['PHP_SELF'] ?>" method="post">
                    <div class="modal-body">
                        <input type="hidden" name="video_id" id="video_id">
                        <h2>are you sure you want to delete this product?</h2>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" name="delete" value="button" class="btn btn-primary">Save changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="cursor"></div>
    <script src="js/cursor.js"></script>
    <script src="assets/bootstrap/bootstrap.bundle.min.js"></script>
</body>

</html>