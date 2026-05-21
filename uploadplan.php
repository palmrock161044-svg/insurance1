<?php
session_start();

// ================= CONNECT DATABASE =================
$conn = new mysqli("localhost", "root", "", "web_insurance");

if ($conn->connect_error) {
    die("DB Error: " . $conn->connect_error);
}

// ================= INSERT DATA =================
if(isset($_POST['submit'])){

    $NameIns = $_POST['NameIns'];
    $Type = $_POST['Type'];
    $startprice = $_POST['startprice'];
    $startime = $_POST['startime'];
    $Age = $_POST['Age'];
    $endtime = $_POST['endtime'];
    $endprice = $_POST['endprice'];

    // ================= IMAGE UPLOAD =================
    $imgName = $_FILES['img']['name'];
    $tmpName = $_FILES['img']['tmp_name'];

    $folder = "uploads/" . $imgName;
    move_uploaded_file($tmpName, $folder);

    // ================= SQL INSERT =================
    $sql = "INSERT INTO insrance 
    (NameIns, Type, startprice, startime, Age, endtime, endprice, img)
    VALUES 
    ('$NameIns','$Type','$startprice','$startime','$Age','$endtime','$endprice','$imgName')";

    if($conn->query($sql)){
        echo "<script>alert('บันทึกข้อมูลสำเร็จ'); window.location='main.php';</script>";
    }else{
        echo "Error: " . $conn->error;
    }
}

?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>Upload Insurance</title>

<style>

body{
    font-family:Prompt;
    background:#eef5ff;
    padding:40px;
}

.container{
    max-width:600px;
    margin:auto;
    background:#fff;
    padding:30px;
    border-radius:20px;
    box-shadow:0 10px 30px rgba(0,0,0,0.1);
}

h2{
    text-align:center;
    margin-bottom:20px;
    color:#1e73be;
}

input,select{
    width:100%;
    padding:12px;
    margin-bottom:15px;
    border-radius:10px;
    border:1px solid #ddd;
}

button{
    width:100%;
    padding:15px;
    border:none;
    background:#1e73be;
    color:#fff;
    border-radius:10px;
    cursor:pointer;
}

button:hover{
    background:#155a96;
}

.preview{
    text-align:center;
    margin-bottom:15px;
}

.preview img{
    width:120px;
    height:120px;
    object-fit:cover;
    border-radius:10px;
}

</style>
</head>

<body>

<div class="container">

    <h2>เพิ่มข้อมูลประกัน</h2>

    <form method="POST" enctype="multipart/form-data">

        <input type="text" name="NameIns" placeholder="ชื่อประกัน" required>

        <select name="Type" required>
            <option value="">-- ประเภทประกัน --</option>
            <option value="สุขภาพ">สุขภาพ</option>
            <option value="ชีวิต">ชีวิต</option>
            <option value="ออมทรัพย์">ออมทรัพย์</option>
            <option value="รถยนต์">รถยนต์</option>
            <option value="บ้าน">บ้าน</option>
        </select>

        <input type="number" name="startprice" placeholder="เบี้ยต่อปี" >

        <input type="text" name="startime" placeholder="ระยะเวลาส่งเบี้ย (ปี)" >

        <input type="number" name="Age" placeholder="อายุที่เหมาะสม" >

        <input type="text" name="endtime" placeholder="ระยะเวลาคุ้มครอง" >

        <input type="number" name="endprice" placeholder="ทุนประกัน" >

        <input type="file" name="img" >

        <button type="submit" name="submit">
            บันทึกข้อมูล
        </button>

    </form>

</div>

</body>
</html>