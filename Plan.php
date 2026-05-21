<?php
session_start();

// ================= CONNECT DATABASE =================
$conn = new mysqli("localhost", "root", "", "web_insurance");

// ================= CHECK CONNECTION =================
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// ================= GET PROFILE =================
$sql_profile = "SELECT * FROM profile LIMIT 1";
$result_profile = $conn->query($sql_profile);
$profile = $result_profile->fetch_assoc();

// ================= SEARCH VALUE =================
$keyword = $_GET['keyword'] ?? '';
$type = $_GET['type'] ?? '';
$startprice = $_GET['startprice'] ?? '';
$startime = $_GET['startime'] ?? '';
$age = $_GET['age'] ?? '';
$endtime = $_GET['endtime'] ?? '';
$endprice = $_GET['endprice'] ?? '';

// ================= SQL =================
$sql = "SELECT * FROM insrance WHERE 1";

// ================= SEARCH =================
if($keyword != ""){
    $sql .= " AND NameIns LIKE '%$keyword%'";
}

if($type != ""){
    $sql .= " AND Type LIKE '%$type%'";
}

if($startprice != ""){
    $sql .= " AND startprice <= '$startprice'";
}

if($startime != ""){
    $sql .= " AND startime LIKE '%$startime%'";
}

if($age != ""){
    $sql .= " AND Age <= '$age'";
}

if($endtime != ""){
    $sql .= " AND endtime LIKE '%$endtime%'";
}

if($endprice != ""){
    $sql .= " AND endprice >= '$endprice'";
}

$sql .= " ORDER BY startprice ASC";

$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="th">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Insurance Plans</title>

<link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Prompt',sans-serif;
}

body{
    background:#dcecff;
    color:#222;
}

/* ================= NAVBAR ================= */

.navbar{
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:25px 60px;
    background:#fff;
    box-shadow:0 2px 10px rgba(0,0,0,0.05);
}

.logo{
    font-size:30px;
    font-weight:700;
    color:#1e73be;
}

.menu{
    display:flex;
    gap:25px;
    align-items:center;
}

.menu a{
    text-decoration:none;
    color:#333;
    font-weight:500;
}

.menu a:hover{
    color:#1e73be;
}

.login-btn{
    background:#1e73be;
    color:#fff !important;
    padding:12px 22px;
    border-radius:12px;
}

/* ================= BANNER ================= */

.top-banner{
    position:relative;
    width:100%;
    height:380px;
    overflow:hidden;
}

.top-banner img{
    width:100%;
    height:100%;
    object-fit:cover;
}

.overlay{
    position:absolute;
    inset:0;
    background:rgba(0,0,0,0.45);
}

.banner-content{
    position:absolute;
    inset:0;
    display:flex;
    flex-direction:column;
    justify-content:center;
    align-items:center;
    color:#fff;
    text-align:center;
    padding:20px;
}

.banner-content h1{
    font-size:60px;
    margin-bottom:15px;
}

.banner-content p{
    font-size:18px;
}

/* ================= CONTAINER ================= */

.container{
    max-width:1450px;
    margin:auto;
    padding:50px 30px;
}

/* ================= GRID ================= */

.grid{
    display:grid;
    grid-template-columns:350px 1fr;
    gap:35px;
    align-items:start;
}

/* ================= LEFT ================= */

.left-side{
    position:sticky;
    top:30px;
}

/* ================= SEARCH BOX ================= */

.search-box{
    background:#fff;
    padding:35px;
    border-radius:30px;
    box-shadow:0 10px 30px rgba(0,0,0,0.08);
}

.search-title{
    font-size:32px;
    font-weight:700;
    margin-bottom:30px;
    color:#1e73be;
}

.search-grid{
    display:grid;
    gap:20px;
}

.input-group label{
    display:block;
    margin-bottom:8px;
    font-weight:600;
}

.input-group input,
.input-group select{
    width:100%;
    padding:15px;
    border:none;
    border-radius:14px;
    background:#eef5ff;
    outline:none;
    font-size:15px;
}

/* ================= RIGHT ================= */

.right-side{
    width:100%;
}

/* ================= CARD AREA ================= */

.card-area{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(320px,1fr));
    gap:30px;
}

/* ================= CARD ================= */

.card{
    background:#fff;
    border-radius:28px;
    overflow:hidden;
    box-shadow:0 10px 30px rgba(0,0,0,0.08);
    transition:0.3s;
}

.card:hover{
    transform:translateY(-8px);
}

.card-top{
    position:relative;
    height:220px;
}

.card-top img{
    width:100%;
    height:100%;
    object-fit:cover;
}

.card-overlay{
    position:absolute;
    inset:0;
    background:linear-gradient(
        to top,
        rgba(0,0,0,0.8),
        rgba(0,0,0,0.2)
    );
}

.badge{
    position:absolute;
    top:18px;
    left:18px;
    background:#fff;
    color:#1e73be;
    padding:8px 14px;
    border-radius:30px;
    font-size:13px;
    font-weight:600;
}

.card-title{
    position:absolute;
    left:25px;
    bottom:25px;
    color:#fff;
}

.card-title h2{
    font-size:30px;
    margin-bottom:8px;
}

.card-title p{
    font-size:16px;
}

/* ================= CARD BODY ================= */

.card-body{
    padding:28px;
}

.price{
    color:#1e73be;
    font-size:22px;
    font-weight:700;
    margin-bottom:18px;
}

.info{
    margin-bottom:15px;
    line-height:1.8;
    color:#555;
}

.label{
    font-weight:700;
    color:#222;
}

.detail-btn{
    display:inline-block;
    margin-top:15px;
    background:#ff7b2c;
    color:#fff;
    padding:12px 20px;
    border-radius:14px;
    text-decoration:none;
    transition:0.3s;
}

.detail-btn:hover{
    background:#e5671c;
}

/* ================= NO DATA ================= */

.no-data{
    background:#fff0f0;
    color:#d60000;
    padding:20px;
    border-radius:15px;
    font-size:18px;
}

/* ================= FOOTER ================= */

.footer{
    text-align:center;
    padding:30px;
    color:#777;
}

/* ================= MOBILE ================= */

@media(max-width:1000px){

    .grid{
        grid-template-columns:1fr;
    }

    .left-side{
        position:relative;
        top:0;
    }

}

@media(max-width:900px){

    .navbar{
        flex-direction:column;
        gap:20px;
        padding:25px;
    }

    .banner-content h1{
        font-size:38px;
    }

}

</style>

</head>

<body>

<!-- ================= NAVBAR ================= -->

<div class="navbar">

    <div class="logo">
        Insurance
    </div>

    <div class="menu">

        <a href="main.php">
            หน้าแรก
        </a>

        <a href="Plan.php">
            แผนประกัน
        </a>

        <?php if(isset($_SESSION['admin_login'])){ ?>

            <a href="upload.php" class="login-btn">
                จัดการข้อมูล
            </a>

        <?php }else{ ?>

            <a href="login.php" class="login-btn">
                เข้าสู่ระบบ
            </a>

        <?php } ?>

    </div>

</div>

<!-- ================= TOP BANNER ================= -->

<div class="top-banner">

    <?php
    $banner = !empty($profile['banner'])
        ? "uploads/" . $profile['banner']
        : "https://images.unsplash.com/photo-1450101499163-c8848c66ca85?q=80&w=1600";
    ?>

    <img src="<?php echo $banner; ?>">

</div>

<!-- ================= CONTAINER ================= -->

<div class="container">

    <div class="grid">

        <!-- ================= LEFT ================= -->

        <div class="left-side">

            <div class="search-box">

                <div class="search-title">
                    ค้นหาแผนประกัน
                </div>

                <form method="GET" id="searchForm">

                    <div class="search-grid">

                        <div class="input-group">

                            <label>
                                ชื่อแบบประกัน
                            </label>

                            <input type="text"
                                   name="keyword"
                                   value="<?php echo $keyword; ?>"
                                   placeholder="ค้นหาชื่อประกัน"
                                   onkeyup="autoSearch()">

                        </div>

                        <div class="input-group">

                            <label>
                                ประเภท
                            </label>

                            <select name="type"
                                    onchange="autoSearch()">

                                <option value="">
                                    ทั้งหมด
                                </option>

                                <option value="สุขภาพ"
                                <?php if($type=="สุขภาพ"){ echo "selected"; } ?>>
                                    สุขภาพ
                                </option>

                                <option value="ชีวิต"
                                <?php if($type=="ชีวิต"){ echo "selected"; } ?>>
                                    ชีวิต
                                </option>

                                <option value="รถยนต์"
                                <?php if($type=="รถยนต์"){ echo "selected"; } ?>>
                                    รถยนต์
                                </option>

                                <option value="บ้าน"
                                <?php if($type=="บ้าน"){ echo "selected"; } ?>>
                                    บ้าน
                                </option>

                            </select>

                        </div>

                        <div class="input-group">

                            <label>
                                เบี้ยประกันสูงสุด
                            </label>

                            <input type="number"
                                   name="startprice"
                                   value="<?php echo $startprice; ?>"
                                   placeholder="เช่น 30000"
                                   onkeyup="autoSearch()">

                        </div>

                        <div class="input-group">

                            <label>
                                ระยะเวลาส่งเบี้ย
                            </label>

                            <input type="text"
                                   name="startime"
                                   value="<?php echo $startime; ?>"
                                   placeholder="เช่น 20"
                                   onkeyup="autoSearch()">

                        </div>

                        <div class="input-group">

                            <label>
                                อายุ
                            </label>

                            <input type="number"
                                   name="age"
                                   value="<?php echo $age; ?>"
                                   placeholder="เช่น 25"
                                   onkeyup="autoSearch()">

                        </div>

                        <div class="input-group">

                            <label>
                                ระยะเวลาคุ้มครอง
                            </label>

                            <input type="text"
                                   name="endtime"
                                   value="<?php echo $endtime; ?>"
                                   placeholder="เช่น 99"
                                   onkeyup="autoSearch()">

                        </div>

                        <div class="input-group">

                            <label>
                                ทุนประกันขั้นต่ำ
                            </label>

                            <input type="number"
                                   name="endprice"
                                   value="<?php echo $endprice; ?>"
                                   placeholder="เช่น 1000000"
                                   onkeyup="autoSearch()">

                        </div>

                    </div>

                </form>

            </div>

        </div>

        <!-- ================= RIGHT ================= -->

        <div class="right-side">

            <div class="card-area">

                <?php
                if($result->num_rows > 0){

                    while($row = $result->fetch_assoc()){

                        $startprice_show = !empty($row['startprice'])
                            ? number_format((float)$row['startprice'])
                            : 0;

                        $endprice_show = !empty($row['endprice'])
                            ? number_format((float)$row['endprice'])
                            : 0;
                ?>

               <div class="card">

    <div class="card-top">

        <?php
        $img = !empty($row['img'])
            ? "uploads/" . $row['img']
            : "https://images.unsplash.com/photo-1521791136064-7986c2920216?q=80&w=1200";
        ?>

        <img src="<?php echo htmlspecialchars($img); ?>" alt="insurance image">

        <div class="card-overlay"></div>

        <div class="badge">
            <?php echo htmlspecialchars($row['Type']); ?>
        </div>

        <div class="card-title">

            <h2>
                <?php echo htmlspecialchars($row['NameIns']); ?>
            </h2>

            <p>
                เริ่มต้น <?php echo $startprice_show; ?> บาท
            </p>

        </div>

    </div>

                    <div class="card-body">

                        <div class="price">
                            <?php echo $startprice_show; ?> บาท / ปี
                        </div>

                        <div class="info">
                            <span class="label">ประเภท :</span>
                            <?php echo $row['Type']; ?>
                        </div>

                        <div class="info">
                            <span class="label">ส่งเบี้ย :</span>
                            <?php echo $row['startime']; ?> ปี
                        </div>

                        <div class="info">
                            <span class="label">อายุ :</span>
                            <?php echo $row['Age']; ?> ปี
                        </div>

                        <div class="info">
                            <span class="label">คุ้มครอง :</span>
                            <?php echo $row['endtime']; ?> ปี
                        </div>

                        <div class="info">
                            <span class="label">ทุนประกัน :</span>
                            <?php echo $endprice_show; ?> บาท
                        </div>

                        <a href="#" class="detail-btn">
                            ดูรายละเอียด
                        </a>

                    </div>

                </div>

                <?php
                    }

                }else{
                ?>

                <div class="no-data">
                    ไม่พบข้อมูลประกัน
                </div>

                <?php } ?>

            </div>

        </div>

    </div>

</div>

<!-- ================= FOOTER ================= -->

<div class="footer">
    © 2026 Insurance Website
</div>

<!-- ================= AUTO SEARCH ================= -->

<script>

function autoSearch(){

    clearTimeout(window.delaySearch);

    window.delaySearch = setTimeout(function(){

        document.getElementById("searchForm").submit();

    }, 300);

}

</script>

</body>
</html>

<?php
$conn->close();
?>