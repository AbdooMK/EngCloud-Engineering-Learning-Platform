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
        $product_id = $_POST['user_id'];
        $data = $con->prepare('delete from news where id = ?');
        $data->execute(array($product_id));


    }
}
?>
<?php
// user data
$user = $con->prepare('
select * from users where id=?
');
$user->execute(array($_SESSION['user_id']));
$users = $user->fetchAll();
$special = $users[0]['depart_id'];

$data = $con->prepare('
SELECT * FROM `specialization` where id=?
');
$data->execute(array($special));
$datas = $data->fetchAll();
$departid = $datas[0]['depart_id'];

// for header
$head = $con->prepare('
SELECT * FROM `depart` where 1 order by id limit 8 
');
$head->execute();
$heads = $head->fetchAll();

// for admin
$admin = $con->prepare('
select * from users where id=? and  type = 1
');
$admin->execute(array($_SESSION['user_id']));
$admins = $admin->fetchAll();
$name = $admins[0]['first name'] . ' ' . $admins[0]['second name'];

// for side bar
$side = $con->prepare('
select * from specialization where depart_id=?
');
$side->execute(array($departid));
$sides = $side->fetchAll();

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
                <li><a href="rep1.php" style="--i: 3;">التسليمات</a></li>
                <li><a href="dashnews.php" class="active" style="--i: 2;">اخر الاخبار</a></li>
                <li><a href="dashboard.php" style="--i: 1;">المواد الدراسيه</a></li>


            </ul>
            <a href="main.html"><img src="images/logo-white.png" alt=""></a>
        </div>
    </header>
    <section class="dashboard-body">

        <div class="table-container" style="width:100%;">
            <div class="table-info">
                <div class="table-title">
                    <h3>اخر الاخبار</h3>
                    <img src="images/news.png" alt="">
                </div>
                <div class="buttons-wrapper">
                    <a href="newsadd.php">
                        <div class="add-btn">
                            <h4>اضافة</h3>
                                <img src="images/dashboard-table-addbtn.svg" alt="">
                        </div>
                    </a>
</div>
                </div>
                <div class="table-wrapper table-responsive-sm" style="overflow-x: hidden;">
                    <table style="width:100%;" class="table table-hover table-borderless">
                        <thead>
                            <tr>
                                <th scope="col">id</th>
                                <th scope="col">الخبر</th>
                                <th scope="col">اسم الناشر</th>
                                <th scope="col">القسم</th>
                                <th scope="col">الفرقه</th>
                                <th scope="col">التفاعلات</th>
                                <th scope="col">تاريخ النشر</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $user = $con->prepare("
                        SELECT news.* ,specialization.name as specname, level.year as lev , users.`first name` as fname, users.`second name` as secname  FROM news
                        inner join specialization on news.depart_id=specialization.id
                        inner join level on news.level_id=level.id
                        inner join users on news.user_id=users.id
                        WHERE 1 order by depart_id
                        ");
                            $user->execute();
                            $users = $user->fetchAll();
                            foreach ($users as $user1) {
                                ?>
                                <tr class="align-middle">
                                    <th scope="row">
                                        <?= $user1['id'] ?>
                                    </th>
                                    <td>
                                        <?= $user1['news'] ?>
                                    </td>
                                    <td>
                                        <?= $user1['fname'] . ' ' . $user1['secname'] ?>
                                    </td>
                                    <td>
                                        <?= $user1['specname'] ?>
                                    </td>
                                    <td>
                                        <?= $user1['lev'] ?>

                                    <td class="align-middle">
                                        <div class="btns-holder">
                                            <a href="dashnewsed.php?id=<?= $user1['id'] ?>" class="action-btns-wrapper">
                                                <p class="action edit">تعديل</p>
                                                <img class="icon" src="images/dashboard-table-edit-icon.svg"
                                                    style="width: 26px;" alt="">
                                            </a>
                                            <button class="action-btns-wrapper"
                                                onclick="video_id.value = <?= $user1['id'] ?>" data-bs-toggle="modal"
                                                data-bs-target="#exampleModal">
                                                <p class="action delete">حذف</p>
                                                <img class="icon" src="images/dashboard-table-delete-icon.svg"
                                                    style="width: 30px;" alt="">
                                            </button>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="date-holder">
                                            <span>
                                                <?= $user1['craeted at'] ?>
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
                        <input type="hidden" name="user_id" id="video_id">
                        <h2>are you sure you want to delete this user?</h2>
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