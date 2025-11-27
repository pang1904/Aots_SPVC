<?php
session_start();
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST["name"] ?? '';
    $student_id = $_POST["student_id"] ?? '';

    if ($name === '' || $student_id === '') {
        $error = "กรุณากรอกชื่อและรหัสประจำตัว!";
    } else {
        $sql = "SELECT * FROM users WHERE name = ?";
        $stm = $conn->prepare($sql);
        if (!$stm) {
            die("Prepare failed: " . $conn->error);
        }

        $stm->bind_param("s", $name);
        $stm->execute();
        $result = $stm->get_result();
        $user = $result->fetch_assoc();

        if ($user && $student_id === $user["student_id"]) {
            $_SESSION["user"] = $user["name"];
            header("Location: index.php");
            exit();
        } else {
            $error = "ชื่อหรือรหัสประจำตัวไม่ถูกต้อง!";
        }
    }
}
?>

<!DOCTYPE html>

<html lang="th">
<head>
<meta charset="UTF-8">
<title>Login</title>
<style>
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: #f0f2f5;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}

.login-container {
background: #fff;
padding: 30px 40px;
border-radius: 12px;
box-shadow: 0 8px 20px rgba(0,0,0,0.1);
width: 350px;
}

.login-container h2 {
text-align: center;
margin-bottom: 20px;
color: #333;
}

.login-container input[type="text"],
.login-container input[type="password"] {
width: 100%;
padding: 12px 15px;
margin: 8px 0 16px 0;
border: 1px solid #ccc;
border-radius: 8px;
box-sizing: border-box;
}

.login-container button {
width: 100%;
padding: 12px;
background-color: #4CAF50;
color: white;
border: none;
border-radius: 8px;
cursor: pointer;
font-size: 16px;
}

.login-container button:hover {
background-color: #45a049;
}

.error {
background-color: #f8d7da;
color: #721c24;
padding: 10px 12px;
margin-bottom: 15px;
border-radius: 8px;
text-align: center;
}

/* ปุ่มสมัครสมาชิก */
.register-link {
display: block;
text-align: center;
margin-top: 15px;
color: #007bff;
text-decoration: none;
font-weight: bold;
}

.register-link:hover {
text-decoration: underline;
} </style>

</head>
<body>

<div class="login-container">
    <h2>Aots Login</h2>
    <?php if(!empty($error)) echo "<div class='error'>$error</div>"; ?>
    <form method="POST">
        <input type="text" name="name" placeholder="ชื่อ-นามสกุล">
        <input type="text" name="student_id" placeholder="รหัสประจำตัว">
        <button type="submit">เข้าสู่ระบบ</button>
    </form>
    <a class="register-link" href="register.php">ยังไม่ได้ลงทะเบียน? ลงทะเบียน</a>
</div>

</body>
</html>
