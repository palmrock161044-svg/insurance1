<?php
session_start();

// ================= CONNECT DATABASE =================
$conn = new mysqli("localhost", "root", "", "web_insurance");

// ================= CHECK CONNECTION =================
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// ================= GET PROFILE =================
$sql = "SELECT * FROM profile LIMIT 1";
$result = $conn->query($sql);
$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="th">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Insurance Landing</title>

<link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style> *{ margin:0; padding:0; box-sizing:border-box; font-family:'Prompt',sans-serif; } body{ background:#dfefff; color:#222; } /* ================= NAVBAR ================= */ .navbar{ display:flex; justify-content:space-between; align-items:center; padding:25px 60px; background:#fff; box-shadow:0 2px 10px rgba(0,0,0,0.05); } .logo{ font-size:28px; font-weight:700; color:#1e73be; } .menu{ display:flex; gap:30px; align-items:center; } .menu a{ text-decoration:none; color:#333; font-weight:500; transition:0.3s; } .menu a:hover{ color:#1e73be; } .login-btn{ background:#1e73be; color:#fff !important; padding:12px 20px; border-radius:12px; } .login-btn:hover{ background:#155a96; } /* ================= TOP BANNER ================= */ .top-banner{ position:relative; width:100%; height:380px; overflow:hidden; } .top-banner img{ width:100%; height:100%; object-fit:cover; } .banner-overlay{ position:absolute; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.40); display:flex; flex-direction:column; justify-content:center; align-items:center; text-align:center; color:#fff; padding:20px; } .banner-overlay h1{ font-size:52px; margin-bottom:15px; } .banner-overlay p{ font-size:18px; } /* ================= HERO ================= */ .hero{ display:flex; justify-content:space-between; align-items:flex-start; gap:50px; padding:60px; } .left{ flex:1; } .right{ flex:1; } /* ================= SEARCH BOX ================= */ .search-box{ background:#ffffff; border:2px solid #d9e9f7; padding:40px; border-radius:25px; box-shadow:0 10px 30px rgba(0,0,0,0.08); } .small-text{ color:#1e73be; margin-bottom:10px; font-size:15px; } .search-box h1{ font-size:42px; line-height:1.3; margin-bottom:20px; } .search-box p{ color:#666; line-height:1.8; margin-bottom:30px; } .input-group{ margin-bottom:20px; } .input-group label{ display:block; margin-bottom:8px; font-weight:600; } .input-group input, .input-group select{ width:100%; padding:14px; border:none; border-radius:12px; background:#f4f9ff; outline:none; font-size:15px; } .search-btn{ width:100%; padding:15px; border:none; border-radius:12px; background:#1e73be; color:#fff; font-size:16px; cursor:pointer; transition:0.3s; } .search-btn:hover{ background:#155a96; } /* ================= PROFILE CARD ================= */ .profile-card{ background:#fff; border-radius:25px; padding:35px; box-shadow:0 10px 30px rgba(0,0,0,0.08); } .profile-image{ text-align:center; margin-bottom:25px; } .profile-image img{ width:180px; height:180px; object-fit:cover; border-radius:50%; border:5px solid #f2f2f2; } .profile-content h2{ font-size:34px; margin-bottom:10px; text-align:center; } .position{ color:#1e73be; text-align:center; margin-bottom:25px; font-size:18px; font-weight:500; } .info-box{ margin-bottom:18px; } .label{ font-weight:600; margin-bottom:5px; } .value{ color:#555; line-height:1.8; } .work-box{ margin-top:20px; background:#edf5fc; padding:20px; border-radius:15px; } /* ================= FOOTER ================= */ .footer{ text-align:center; padding:30px; color:#777; } /* ================= RESPONSIVE ================= */ @media(max-width:900px){ .navbar{ flex-direction:column; gap:20px; padding:25px; } .menu{ flex-wrap:wrap; justify-content:center; } .hero{ flex-direction:column; padding:30px; } .search-box h1{ font-size:34px; } .profile-card{ width:100%; } .banner-overlay h1{ font-size:34px; } } </style>

</head>

<body>

<!-- ================= NAVBAR ================= -->

<div class="navbar">

    <div class="logo">Insurance</div>

    <div class="menu">

        <a href="main.php">หน้าแรก</a>
        <a href="Plan.php">แผนประกัน</a>

        <?php if(isset($_SESSION['admin_login'])){ ?>
            <a href="upload.php" class="login-btn">จัดการข้อมูล</a>
        <?php }else{ ?>
            <a href="login.php" class="login-btn">เข้าสู่ระบบ</a>
        <?php } ?>

    </div>

</div>

<!-- ================= BANNER ================= -->

<div class="top-banner">

    <?php
    $banner = !empty($row['banner'])
        ? "uploads/" . $row['banner']
        : "https://images.unsplash.com/photo-1450101499163-c8848c66ca85";
    ?>

    <img src="<?php echo $banner; ?>">

</div>

<!-- ================= HERO ================= -->

<div class="hero">

    <!-- ================= LEFT SEARCH ================= -->

    <div class="left">

        <div class="search-box">

            <h2>ค้นหาแผนประกัน</h2>

            <form action="plan.php" method="GET" id="searchForm">

                <div class="input-group">
                    <label>ประเภทประกัน</label>
                    <select name="type" onchange="autoSearch()">
                        <option value="">ทั้งหมด</option>
                        <option value="สุขภาพ">สุขภาพ</option>
                        <option value="ชีวิต">ชีวิต</option>
                        <option value="ออมทรัพย์">ออมทรัพย์</option>
                    </select>
                </div>

                <div class="input-group">
                    <label>งบประมาณ</label>
                    <input type="number" name="budget" placeholder="เช่น 3000" onkeyup="autoSearch()">
                </div>

                <div class="input-group">
                    <label>อายุ</label>
                    <select name="age" onchange="autoSearch()">
                        <option value="">ทั้งหมด</option>
                        <option value="25">18-25</option>
                        <option value="35">26-35</option>
                        <option value="45">36-45</option>
                        <option value="60">46+</option>
                    </select>
                </div>

                <button type="submit" class="search-btn">
                    ค้นหา
                </button>

            </form>

        </div>

    </div>

    <!-- ================= RIGHT PROFILE ================= -->

<div class="right"> <?php if($row){ ?> <div class="profile-card"> <div class="profile-image"> <?php $profilePic = !empty($row['pic']) ? "uploads/" . $row['pic'] : "https://via.placeholder.com/180"; ?> <img src="<?php echo $profilePic; ?>" alt="profile"> </div> <div class="profile-content"> <h2> <?php echo $row['Name']; ?> </h2> <div class="position"> ตำแหน่ง : <?php echo $row['Position']; ?> <div class="info"> หมายเลขใบอนุญาต : <?php echo $row['license']; ?> </div> </div> </div> <div class="info-box"> <div class="label"> เบอร์โทรศัพท์ </div> <div class="value"> <?php echo $row['Phone']; ?> </div> </div> <div class="info-box"> <div class="label"> Social </div> <div class="value"> <?php echo $row['Social']; ?> </div> </div> <div class="info-box"> <div class="label"> แนะนำตัว </div> <div class="value"> <?php echo $row['Intro']; ?> </div> </div> <div class="work-box"> <div class="label"> ประสบการณ์ / ผลงาน </div> <div class="value"> <?php echo $row['work']; ?> </div> </div> </div> </div> <?php } ?> </div> </div> <!-- ================= FOOTER ================= --> <div class="footer"> © 2026 Insurance Website - All Rights Reserved </div> </body> </html> <?php $conn->close(); ?>


</body>
</html>