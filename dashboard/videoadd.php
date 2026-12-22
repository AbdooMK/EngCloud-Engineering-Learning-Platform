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

        if ($_POST['urllink'] != null) {
            $urllink = $_POST['urllink'];

            $url = $urllink;
            $shortUrlRegex = '/youtu.be\/([a-zA-Z0-9_]+)\??/i';
            $longUrlRegex = '/youtube.com\/((?:embed)|(?:watch))((?:\?v\=)|(?:\/))(\w+)/i';

            if (preg_match($longUrlRegex, $url, $matches)) {
                $youtube_id = $matches[count($matches) - 1];
            }

            if (preg_match($shortUrlRegex, $url, $matches)) {
                $youtube_id = $matches[count($matches) - 1];
            }
            $src = 'https://www.youtube.com/embed/' . $youtube_id;
        } elseif ($_POST['urllink'] == null) {
            print_r($_FILES['file']);
            $name = $_FILES['file']['name'];
            $size = $_FILES['file']['size'];
            $tmp_name = $_FILES['file']['tmp_name'];
            $sizemb = round($size / pow(1024, 2), 2);
            $nmf = rand(0, 1000000) . $name;
            $upf = 'videos';
            $movef = move_uploaded_file($tmp_name, "../$upf/$nmf");
            $src = $upf . '/' . $nmf;

        }
        $namethmp = $_FILES['thmp']['name'];

        $tmp_namethmp = $_FILES['thmp']['tmp_name'];

        $nmfthmp = rand(0, 1000000) . $namethmp;
        $upfthmp = 'videos/thmp';
        $movefthmp = move_uploaded_file($tmp_namethmp, "../$upfthmp/$nmfthmp");
        $srcthmp = $upfthmp . '/' . $nmfthmp;

        $vidname = $_POST['vidtitle'];
        $lecno = $_POST['lecture_no'];

        if (!isset($_POST['subid'])) {
            $suberr = 'من فضلك اختر ماده';
        } else {
            $subid = $_POST['subid'];
        }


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

        if (!isset($_POST['profid'])) {
            $proferr = 'من فضلك اختر تخصص';
        } else {
            $profid = $_POST['profid'];
        }

        if (!isset($_POST['yosid'])) {
            $yoserr = 'من فضلك اختر تخصص';
        } else {
            $yosid = $_POST['yosid'];
        }

        if (!isset($_POST['term'])) {
            $termerr = 'من فضلك اختر تخصص';
        } else {
            $termid = $_POST['term'];
        }

        $add = $con->prepare('
        INSERT INTO `videos` ( `src`, `thump_src`, `name`, `lecture no`, `size`, `year`, `term`, `subject_id`, `prof_id`, `depart_id`, `level_id`, `users_id`) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ');
        $add->execute(array($src, $srcthmp, $vidname, $lecno, $sizemb, $yosid, $termid, $subid, $profid, $specid, $levelid, $_SESSION['user_id']));

        header('Location: videos.php');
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
                            <div class="input-box">
                                <input id="nameBtn" name="urllink" type="text" class="" aria-label="Maximum 10 char">
                                <label>رابط يوتيوب </label>
                                <i class="bi bi-pen"></i>
                                <p class="wrongInput"></p>
                            </div>
                            <p>او</p>
                            <div class="" dir="rtl">
                                <p>إضافه من جهازك</p>
                                <input class="form-control" name="file" accept="video/mp4,video/x-m4v,video/*"
                                    type="file" id="formFile">
                            </div>
                            <hr>
                            <div class="" dir="rtl">
                                <p>صوره توضيحيه</p>
                                <input class="form-control" name="thmp" accept="image/png, image/gif, image/jpeg"
                                    type="file" id="formFile">
                            </div>
                            <hr>
                            <div class="input-box">
                                <input id="nameBtn" name="vidtitle" type="text" class="" aria-label="Maximum 10 char"
                                    required>
                                <label>عنوان الفيديو</label>
                                <i class="bi bi-pen"></i>
                                <p class="wrongInput"></p>
                            </div>
                            <div class="input-box">
                                <input id="nameBtn" name="lecture_no" type="number" class=""
                                    aria-label="Maximum 10 char" required>
                                <label>رقم المحاضره</label>
                                <i class="bi bi-pen"></i>
                                <p class="wrongInput"></p>
                            </div>
                            <div class="filter">
                                <select class="form-select" name="subid" value="subid" id="inputGroupSelect01"
                                    style="direction:ltr;">
                                    <option selected style="direction:rtl;" disabled value="">المادة</option>
                                    <?php
                                    foreach ($datasy as $datayy) {
                                        ?>
                                        <option value="<?= $datayy['subID'] ?>">
                                            <?= $datayy['subject_name'] ?>
                                        </option>

                                    <?php } ?>
                                </select>
                            </div>
                            <div class="input-box filter double-field">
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
                            <div class="filter">
                                <select class="form-select" name="profid" value="profid" id="inputGroupSelect01">
                                    <option selected disabled value="" style="direction: rtl;">اسم الدكتور </option>
                                    <?php
                                    foreach ($datasprof as $prof) {
                                        ?>

                                        <option style="direction: ltr;" value="<?= $prof['id'] ?>">
                                            <?= $prof['profname'] ?>
                                        </option>
                                    <?php } ?>
                                </select>
                            </div>
                            <div class="input-box filter double-field">

                                <div class="first-field">
                                    <select class="form-select" name="yosid" value="yosid" id="inputGroupSelect01">
                                        <option selected disabled value="">السنه</option>
                                        <?php
                                        foreach ($datasyos as $yos) {
                                            ?>
                                            <option value="<?= $yos['id'] ?>">
                                                <?= $yos['yos'] ?>
                                            </option>
                                        <?php } ?>
                                    </select>
                                </div>
                                <div class="second-field">
                                    <select class="form-select" name="term" value="term" id="inputGroupSelect01">
                                        <option selected disabled value="">الترم</option>
                                        <option value="1">الاول</option>
                                        <option value="2">التاني</option>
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