<?php
session_start();

// ================= CONNECT DATABASE =================
$conn = new mysqli("localhost", "root", "", "web_insurance");

// ================= CHECK CONNECTION =================
if ($conn->connect_error) {

    die("Connection failed: " . $conn->connect_error);

}

// ================= LOGIN CHECK =================
if(!isset($_SESSION['admin_login'])){

    header("Location: login.php");
    exit();

}

// ================= USER LOGIN =================
$login_user = $_SESSION['user'];

// ================= GET DATA =================
$sql = "SELECT * FROM profile WHERE user='$login_user' LIMIT 1";

$result = $conn->query($sql);

$row = $result->fetch_assoc();

// ================= UPDATE DATA =================
if(isset($_POST['update'])){

    $name = $_POST['Name'];
    $position = $_POST['Position'];
    $phone = $_POST['Phone'];
    $social = $_POST['Social'];
    $intro = $_POST['Intro'];
    $work = $_POST['work'];
    $license = $_POST['license'];

    // ================= PROFILE IMAGE =================
    $pic = $row['pic'];

    if(!empty($_FILES['pic']['name'])){

        $pic = time() . "_" . $_FILES['pic']['name'];

        move_uploaded_file(
            $_FILES['pic']['tmp_name'],
            "uploads/" . $pic
        );

    }

    // ================= BANNER IMAGE =================
    $banner = $row['banner'];

    if(!empty($_FILES['banner']['name'])){

        $banner = time() . "_" . $_FILES['banner']['name'];

        move_uploaded_file(
            $_FILES['banner']['tmp_name'],
            "uploads/" . $banner
        );

    }

    // ================= UPDATE QUERY =================
    $update = "
    UPDATE profile SET

    Name='$name',
    Position='$position',
    Phone='$phone',
    Social='$social',
    Intro='$intro',
    work='$work',
    license='$license',
    pic='$pic',
    banner='$banner'

    WHERE user='$login_user'
    ";

    if($conn->query($update) === TRUE){

        $msg = "บันทึกข้อมูลสำเร็จ";

        header("Refresh:1");

    }else{

        $msg = "อัปเดตไม่สำเร็จ";

    }

}

// ================= REFRESH DATA =================
$sql = "SELECT * FROM profile WHERE user='$login_user' LIMIT 1";

$result = $conn->query($sql);

$row = $result->fetch_assoc();

?>

<!DOCTYPE html>
<html lang="th">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Admin Dashboard</title>

<link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Prompt',sans-serif;
}

body{
    background:#dfefff;
    padding:40px;
}

.container{
    max-width:1200px;
    margin:auto;
}

.top-bar{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:30px;
}

.title{
    font-size:34px;
    color:#1e73be;
    font-weight:700;
}

.logout-btn{
    background:#ff4d4d;
    color:#fff;
    padding:12px 20px;
    border-radius:12px;
    text-decoration:none;
}

.home-btn{
    background:#1e73be;
    color:#fff;
    padding:12px 20px;
    border-radius:12px;
    text-decoration:none;
    transition:0.3s;
}

.home-btn:hover{
    background:#155a96;
}

.grid{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:40px;
}

.card{
    background:#fff;
    border-radius:25px;
    padding:35px;
    box-shadow:0 10px 30px rgba(0,0,0,0.08);
}

.card h2{
    margin-bottom:25px;
    color:#1e73be;
}

.input-group{
    margin-bottom:20px;
}

.input-group label{
    display:block;
    margin-bottom:8px;
    font-weight:600;
}

.input-group input,
.input-group textarea{
    width:100%;
    padding:14px;
    border:none;
    border-radius:12px;
    background:#f4f9ff;
    outline:none;
    resize:none;
}

textarea{
    min-height:120px;
}

.save-btn{
    width:100%;
    padding:15px;
    border:none;
    border-radius:12px;
    background:#1e73be;
    color:#fff;
    font-size:16px;
    cursor:pointer;
}

.save-btn:hover{
    background:#155a96;
}

.preview-banner{
    width:100%;
    height:220px;
    border-radius:20px;
    object-fit:cover;
    margin-bottom:25px;
}

.preview-profile{
    width:180px;
    height:180px;
    border-radius:50%;
    object-fit:cover;
    display:block;
    margin:auto;
    margin-bottom:25px;
    border:5px solid #eee;
}

.profile-name{
    text-align:center;
    font-size:30px;
    font-weight:700;
    margin-bottom:10px;
}

.position{
    text-align:center;
    color:#1e73be;
    margin-bottom:20px;
}

.info{
    margin-bottom:15px;
}

.label{
    font-weight:600;
    margin-bottom:5px;
}

.value{
    color:#555;
    line-height:1.7;
}

.work-box{
    background:#edf5fc;
    padding:20px;
    border-radius:15px;
    margin-top:20px;
}

.success{
    background:#d9ffd9;
    color:green;
    padding:15px;
    border-radius:12px;
    margin-bottom:20px;
}

@media(max-width:900px){

    .grid{
        grid-template-columns:1fr;
    }

    body{
        padding:20px;
    }

}

</style>

</head>

<body>

<div class="container">

    <!-- ================= TOP ================= -->

    <div class="top-bar">

        <div class="title">
            Admin Dashboard
        </div>

        <div style="display:flex; gap:15px;">

            <a href="main.php" class="home-btn">
                กลับหน้าหลัก
            </a>
            <a href="uploadplan.php" class="home-btn">
                อัพโหลดข้อมูลแบบประกัน
            </a>
            <a href="logout.php" class="logout-btn">
                ออกจากระบบ
            </a>

        </div>

    </div>

    <?php if(isset($msg)){ ?>

        <div class="success">
            <?php echo $msg; ?>
        </div>

    <?php } ?>

    <div class="grid">

        <!-- ================= LEFT : FORM ================= -->

        <div class="card">

            <h2>แก้ไขข้อมูล</h2>

            <form method="POST" enctype="multipart/form-data">

                <div class="input-group">

                    <label>ชื่อ</label>

                    <input type="text"
                           name="Name"
                           value="<?php echo $row['Name']; ?>"
                           required>

                </div>

                <div class="input-group">

                    <label>ตำแหน่ง</label>

                    <input type="text"
                           name="Position"
                           value="<?php echo $row['Position']; ?>"
                           required>

                </div>

                <div class="input-group">

                    <label>เบอร์โทร</label>

                    <input type="text"
                           name="Phone"
                           value="<?php echo $row['Phone']; ?>"
                           required>

                </div>

                <div class="input-group">

                    <label>หมายเลขใบอนุญาต</label>

                    <input type="text"
                           name="license"
                           value="<?php echo $row['license']; ?>"
                           required>

                </div>

                <div class="input-group">

                    <label>Social</label>

                    <input type="text"
                           name="Social"
                           value="<?php echo $row['Social']; ?>"
                           required>

                </div>

                <div class="input-group">

                    <label>แนะนำตัว</label>

                    <textarea name="Intro"><?php echo $row['Intro']; ?></textarea>

                </div>

                <div class="input-group">

                    <label>ประสบการณ์ / ผลงาน</label>

                    <textarea name="work"><?php echo $row['work']; ?></textarea>

                </div>

                <div class="input-group">

                    <label>รูปโปรไฟล์</label>

                    <input type="file" name="pic">

                </div>

                <div class="input-group">

                    <label>รูปแบนเนอร์</label>

                    <input type="file" name="banner">

                </div>

                <button type="submit"
                        name="update"
                        class="save-btn">

                    บันทึกข้อมูล

                </button>

            </form>

        </div>

        <!-- ================= RIGHT : PREVIEW ================= -->

        <div class="card">

            <h2>ตัวอย่างหน้าเว็บไซต์</h2>

            <img src="uploads/<?php echo $row['banner']; ?>"
                 class="preview-banner">

            <img src="uploads/<?php echo $row['pic']; ?>"
                 class="preview-profile">

            <div class="profile-name">
                <?php echo $row['Name']; ?>
            </div>

            <div class="position">
                ตำแหน่ง : <?php echo $row['Position']; ?>
                <div class="info">

                    หมายเลขใบอนุญาต : <?php echo $row['license']; ?>
                </div>
            </div>

            <div class="info">

                <div class="label">
                    เบอร์โทรศัพท์
                </div>

                <div class="value">
                    <?php echo $row['Phone']; ?>
                </div>

            </div>

            

            <div class="info">

                <div class="label">
                    Social
                </div>

                <div class="value">
                    <?php echo $row['Social']; ?>
                </div>

            </div>

            <div class="info">

                <div class="label">
                    แนะนำตัว
                </div>

                <div class="value">
                    <?php echo $row['Intro']; ?>
                </div>

            </div>

            <div class="work-box">

                <div class="label">
                    ประสบการณ์ / ผลงาน
                </div>

                <div class="value">
                    <?php echo $row['work']; ?>
                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>

<?php
$conn->close();
?>