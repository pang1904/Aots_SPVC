<?php
include 'config.php'; // เชื่อมต่อฐานข้อมูล

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // ตรวจสอบว่ามีไฟล์ถูกอัปโหลด
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        
        // สร้างโฟลเดอร์ uploads ถ้าไม่มี
        $uploadDir = 'uploads/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        // สร้างชื่อไฟล์ใหม่ ป้องกันชื่อซ้ำ
        $fileName = time() . '_' . basename($_FILES['image']['name']);
        $uploadFile = $uploadDir . $fileName;

        // ย้ายไฟล์ไปยังโฟลเดอร์ uploads
        if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadFile)) {
            echo "อัปโหลดสำเร็จ: $fileName<br>";

            // เก็บชื่อไฟล์ลงฐานข้อมูล
            $username = $_POST['username'] ?? '';
            $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

            $sql = "INSERT INTO users (username, password, image) VALUES (?, ?, ?)";
            $stm = $conn->prepare($sql);

            if (!$stm) {
                die("Prepare failed: " . $conn->error);
            }

            $stm->bind_param("sss", $username, $password, $fileName);
            if ($stm->execute()) {
                echo "บันทึกข้อมูลเรียบร้อย";
            } else {
                echo "บันทึกข้อมูลล้มเหลว: " . $stm->error;
            }

        } else {
            echo "อัปโหลดไฟล์ล้มเหลว";
        }
    } else {
        echo "ไม่มีไฟล์ถูกอัปโหลดหรือเกิดข้อผิดพลาด";
    }
}
?>

<!-- ตัวอย่างฟอร์มอัปโหลด -->

<form action="" method="post" enctype="multipart/form-data">
    <input type="text" name="username" placeholder="Username" required><br>
    <input type="password" name="password" placeholder="Password" required><br>
    <input type="file" name="image" accept="image/*" required><br>
    <button type="submit">ลงทะเบียน</button>
</form>
