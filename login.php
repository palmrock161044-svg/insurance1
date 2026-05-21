<?php
session_start();

$conn = new mysqli("localhost", "root", "", "web_insurance");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if(isset($_POST['login'])){

    $user = $_POST['user'];
    $pass = $_POST['pass'];

    $sql = "SELECT * FROM profile 
            WHERE user='$user'
            LIMIT 1";

    $result = $conn->query($sql);

    if($result->num_rows > 0){

        $row = $result->fetch_assoc();

        if($pass == $row['pass']){

            $_SESSION['admin_login'] = true;
            $_SESSION['user'] = $row['user'];

            header("Location: upload.php");
            exit();

        }else{

            $error = "รหัสผ่านไม่ถูกต้อง";

        }

    }else{

        $error = "ไม่พบชื่อผู้ใช้";

    }

}
?>

<!DOCTYPE html>
<html lang="th">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Login</title>

<link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Prompt',sans-serif;
}

body{
    background:linear-gradient(135deg,#dfefff,#b7d9ff);
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
}

.login-box{
    width:420px;
    background:#fff;
    padding:40px;
    border-radius:30px;
    box-shadow:0 15px 40px rgba(0,0,0,0.12);
}

.logo{
    text-align:center;
    font-size:38px;
    font-weight:700;
    color:#1e73be;
    margin-bottom:10px;
}

.sub{
    text-align:center;
    color:#666;
    margin-bottom:35px;
}

.input-group{
    margin-bottom:20px;
}

.input-group label{
    display:block;
    margin-bottom:8px;
    font-weight:600;
    color:#333;
}

.input-group input{
    width:100%;
    padding:15px;
    border:none;
    border-radius:14px;
    background:#f4f9ff;
    outline:none;
    font-size:15px;
}

.input-group input:focus{
    border:2px solid #1e73be;
    background:#fff;
}

.login-btn{
    width:100%;
    padding:15px;
    border:none;
    border-radius:14px;
    background:#1e73be;
    color:#fff;
    font-size:16px;
    font-weight:600;
    cursor:pointer;
    transition:0.3s;
}

.login-btn:hover{
    background:#155a96;
}

.error{
    background:#ffe5e5;
    color:#d60000;
    padding:14px;
    border-radius:12px;
    margin-bottom:20px;
    text-align:center;
}

.footer{
    margin-top:25px;
    text-align:center;
    color:#888;
    font-size:14px;
}

</style>

</head>

<body>

<div class="login-box">

    <div class="logo">
        Insurance
    </div>

    <div class="sub">
        เข้าสู่ระบบจัดการเว็บไซต์
    </div>

    <?php if(isset($error)){ ?>

        <div class="error">
            <?php echo $error; ?>
        </div>

    <?php } ?>

    <form method="POST">

        <div class="input-group">

            <label>
                Username
            </label>

            <input type="text"
                   name="user"
                   placeholder="กรอก Username"
                   required>

        </div>

        <div class="input-group">

            <label>
                Password
            </label>

            <input type="password"
                   name="pass"
                   placeholder="กรอก Password"
                   required>

        </div>

        <button type="submit"
                name="login"
                class="login-btn">

            เข้าสู่ระบบ

        </button>

    </form>

    <div class="footer">
        © 2026 Insurance Admin
    </div>

</div>

</body>
</html>