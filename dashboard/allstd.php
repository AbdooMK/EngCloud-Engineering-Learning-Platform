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
        $data = $con->prepare('delete from users where id = ?');
        $data->execute(array($product_id));


    }
}
$admin = '<img src="images/admin.png" alt="" srcset="" style="width:2rem;">';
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
                <li><a href="allstd.php" class="active" style="--i: 5;">جميع الطلاب</a></li>
                <li><a href="" style="--i: 4;">الامتحانات</a></li>
                <li><a href="rep1.php" style="--i: 3;">التسليمات</a></li>
                <li><a href="dashnews.php" style="--i: 2;">اخر الاخبار</a></li>
                <li><a href="dashboard.php" style="--i: 1;">المواد الدراسيه</a></li>


            </ul>
            <a href="main.html"><img src="images/logo-white.png" alt=""></a>
        </div>
    </header>
    <section class="dashboard-body">

        <div class="table-container" style="width:100%;">
            <div class="table-info">
                <div class="table-title">
                    <h3>الطلاب</h3>
                    <img src="images/std.png" alt="">
                </div>
            </div>
            <div class="table-wrapper table-responsive-sm">
                <table class="table table-hover table-borderless">
                    <thead>
                        <tr>
                            <th scope="col">id</th>
                            <th scope="col">الاسم</th>
                            <th scope="col">اسم المستخدم</th>
                            <th scope="col">الايميل</th>
                            <th scope="col">الايميل الجامعي</th>
                            <th scope="col">الكود الجامعي</th>
                            <th scope="col">الرقم القومي</th>
                            <th scope="col">الفرقه</th>
                            <th scope="col">التخصص</th>
                            <th scope="col">التفاعلات</th>
                            <th scope="col">تاريخ النشر</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $user = $con->prepare("
                        SELECT users.* ,specialization.name as specname, level.year as lev  FROM users
                        inner join specialization on users.depart_id=specialization.id
                        inner join level on users.level_id=level.id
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
                                    <?= $user1['first name'] . ' ' . $user1['second name'] ?>
                                    <?= isset($user1['type']) ? $admin : '' ?>

                                </td>
                                <td>
                                    <?= $user1['username'] ?>
                                </td>
                                <td>
                                    <?= $user1['email'] ?>
                                </td>
                                <td>
                                    <?= $user1['uni email'] ?>
                                </td>
                                <td>
                                    <?= $user1['std code'] ?>
                                </td>
                                <td>
                                    <?= $user1['ssn'] ?>
                                </td>
                                <td>
                                    <?= $user1['lev'] ?>
                                </td>
                                <td>
                                    <?= $user1['specname'] ?>
                                </td>

                                <td class="align-middle">
                                    <div class="btns-holder">
                                        <button class="action-btns-wrapper" onclick="video_id.value = <?= $user1['id'] ?>"
                                            data-bs-toggle="modal" data-bs-target="#exampleModal">
                                            <p class="action delete">Block user</p>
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