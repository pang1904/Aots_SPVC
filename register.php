<?php
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $fullname = $_POST["fullname"];
    $student_id = $_POST["student_id"];
    $faculty = $_POST["faculty"];
    $department = $_POST["department"];
    $room = $_POST["room"];
    $level = $_POST["level"];
    $level2 = $_POST["level2"];
    $department = $_POST["department"];
    $special = isset($_POST["special"]) ? 1 : 0;

    // อัปโหลดรูป
    $imageName = "";
if (!empty($_FILES["image"]["name"])) {
    // ตั้งชื่อไฟล์ใหม่เพื่อป้องกันชื่อซ้ำ
    $imageName = time() . "_" . basename($_FILES["image"]["name"]);

    // ตรวจสอบว่ามีโฟลเดอร์ uploads หรือไม่ ถ้าไม่มีให้สร้าง
    $uploadDir = "uploads/";
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $target = $uploadDir . $imageName;

    // ย้ายไฟล์และเช็คความสำเร็จ
    if (move_uploaded_file($_FILES["image"]["tmp_name"], $target)) {
        // อัปโหลดสำเร็จ
    } else {
        $error = "ไม่สามารถอัปโหลดไฟล์ได้";
        $imageName = ""; // รีเซ็ตชื่อไฟล์ถ้าอัปโหลดล้มเหลว
    }
}

   $sql = "INSERT INTO users (name, student_id, faculty, department, room, level, level2, special, image) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
$stm = $conn->prepare($sql);

if (!$stm) {
    die("Prepare failed: " . $conn->error);
}

// bind_param
$stm->bind_param(
    "sssssssis", // 8 string, 1 int, 1 string
    $fullname,
    $student_id,
    $faculty,
    $department,
    $room,
    $level,
    $level2,
    $special,
    $imageName
);

    if ($stm->execute()) {
        $success = "สมัครสมาชิกสำเร็จ!";
    } else {
        $error = "เกิดข้อผิดพลาด!";
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>Register</title>
<style>
body {
    font-family: Arial;
    background: #dfefff;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}
.container {
    background: #fff;
    padding: 30px;
    width: 420px;
    border-radius: 15px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.15);
}
h2 {
    text-align: center;
    color: #2c3e50;
    margin-bottom: 20px;
}
input, select {
    width: 100%;
    padding: 10px;
    margin: 8px 0;
    border-radius: 8px;
    border: 1px solid #ccc;
}
button {
    width: 100%;
    padding: 12px;
    border: none;
    color: #fff;
    background: #0077ff;
    font-size: 16px;
    border-radius: 8px;
    cursor: pointer;
}
button:hover {
    background: #005ad1;
}
.special-box {
    margin-top: 10px;
}
.success { color: green; text-align:center; }
.error { color: red; text-align:center; }
a{
    display: block;
    text-align: center;
    margin-top: 10px;
}
.warning {
    color: #d9534f; /* สีแดงแบบคำเตือน */
    font-weight: bold; /* ตัวหนา */
    background-color: #f8d7da; /* พื้นหลังอ่อนๆ */
    padding: 5px 10px;
    border: 1px solid #f5c6cb;
    border-radius: 4px;
    display: inline-block;
    margin: 0;
    }
.h4 {
    margin: 3;
}
</style>
</head>
<body>

<div class="container">
    <h2>Aots Register</h2>

    <?php
        if(!empty($success)) echo "<p class='success'>$success</p>";
        if(!empty($error)) echo "<p class='error'>$error</p>";
    ?>

    <form method="POST" enctype="multipart/form-data">
        <h4>ลงทะเบียนผู้ใช้งาน</h4>
        <input type="text" name="fullname" placeholder="ชื่อ - นามสกุล" required>
        <input type="text" name="student_id" placeholder="รหัสประจำตัว" required>

        <select name="faculty" required>
            <option value="">-- ประเภทวิชา --</option>
            <option value="ประเภทวิชาบริหารธุรกิจ">ประเภทวิชาบริหารธุรกิจ</option>
            <option value="ประเภทวิชาคหกรรม">ประเภทวิชาคหกรรม</option>
            <option value="ประเภทวิชาอุตสาหกรรมท่องเที่ยว">ประเภทวิชาอุตสาหกรรมท่องเที่ยว</option>
            <option value="ประเภทวิชาอุตสาหกรรมอาหาร">ประเภทวิชาอุตสาหกรรมอาหาร</option>
            <option value="ประเภทวิชาศิลปกรรมและเศรษฐกิจสร้างสรรค์">ประเภทวิชาศิลปกรรมและเศรษฐกิจสร้างสรรค์</option>
            <option value="ประเภทวิชาอุตสาหกรรมแฟชั่นและสิ่งทอ">ประเภทวิชาอุตสาหกรรมแฟชั่นและสิ่งทอ</option>
            <option value="ประเภทวิชาอุตสาหกรรมดิจิทัลและเทคโนโลยีสารสนเทศ">ประเภทวิชาอุตสาหกรรมดิจิทัลและเทคโนโลยีสารสนเทศ</option>
        </select>

         <select name="department" required>
            <option value="">-- แผนกวิชา --</option>
            <option value="แผนกวิชาการบัญชี">แผนกวิชาการบัญชี</option>
            <option value="แผนกวิชาการเลขานุการ">แผนกวิชาการเลขานุการ</option>
            <option value="แผนกวิชาการตลาด">แผนกวิชาการตลาด</option>
            <option value="แผนกวิชาคอมพิวเตอร์ธุรกิจและเทคโนโลยีธุรกิจดิจิทัล">แผนกวิชาคอมพิวเตอร์ธุรกิจและเทคโนโลยีธุรกิจดิจิทัล</option>
            <option value="แผนกวิชาคอมพิวเตอร์โปรแกรมเมอร์">แผนกวิชาคอมพิวเตอร์โปรแกรมเมอร์</option>
            <option value="แผนกวิชาคอมพิวเตอร์กราฟิก">แผนกวิชาคอมพิวเตอร์กราฟิก</option>
            <option value="แผนกวิชาการออกแบบ">แผนกวิชาการออกแบบ</option>
            <option value="แผนกวิชาการโรงแรม">แผนกวิชาการโรงแรม</option>
            <option value="แผนกวิชาการท่องเที่ยว">แผนกวิชาการท่องเที่ยว</option>
            <option value="แแผนกวิชาอาหารและโภชนาการ">แผนกวิชาอาหารและโภชนาการ</option>
            <option value="แผนกวิชาผ้าและสื่อสิ่งทอ">แผนกวิชาผ้าและสื่อสิ่งทอ</option>
            <option value="แผนกวิชาคหกรรม">แผนกวิชาคหกรรม</option>
            <option value="แผนกวิชาธุรกิจค้าปลีก">แผนกวิชาธุรกิจค้าปลีก</option>
        </select>

        <select name="level" required>
            <option value="">-- ระดับชั้น --</option>
            <option value="ปวช.1">ปวช.1</option>
            <option value="ปวช.2">ปวช.2</option>
            <option value="ปวช.3">ปวช.3</option>
            <option value="ปวส.1">ปวส.1</option>
            <option value="ปวส.2">ปวส.2</option>
        </select>

        <input type="text" name="room" placeholder="ห้อง" required>

         <select name="level2" required>
            <option value="">-- กลุ่มเรียนเงื่อนไขพิเศษ --</option>
            <option value="ไม่ได้จัดอยู่ในกลุ่มเรียนเงื่อนไขพิเศษ">ไม่ได้จัดอยู่ในกลุ่มเรียนเงื่อนไขพิเศษ</option>
            <option value="กลุ่มเรียนสำหรับนักเรียนที่มีความสามารถพิเศษ">กลุ่มเรียนสำหรับนักเรียนที่มีความสามารถพิเศษ</option>
            <option value="กลุ่มเรียนสำหรับนักเรียนที่มีความต้องการพิเศษ (Special Needs)">กลุ่มเรียนสำหรับนักเรียนที่มีความต้องการพิเศษ (Special Needs)</option>
            <option value="กลุ่มเรียนแบบคัดเลือก (Selective Class)">กลุ่มเรียนแบบคัดเลือก (Selective Class)</option>
            <option value="กลุ่มเรียนเสริมเพื่อเตรียมสอบหรือแข่งขัน">กลุ่มเรียนเสริมเพื่อเตรียมสอบหรือแข่งขัน</option>
            <option value="กลุ่มเรียนตามโครงการพิเศษของโรงเรียนหรือกระทรวง">กลุ่มเรียนตามโครงการพิเศษของโรงเรียนหรือกระทรวง</option>
        </select>


       <h4 class="h4">รูปโปรไฟล์</h4>
        <p class="warning">*ใช้รูปถ่ายทางการ*</p>
        <input type="file" name="image" accept="image/*">

        <button type="submit">ลงทะเบียน</button>
    </form>

    <a href="login.php">กลับไปหน้า AOST Login</a>
</div>

</body>
</html>
