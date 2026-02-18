<!DOCTYPE html>
<html>
<head>
    <title>Author CRUD</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php
include 'db.php';

if(isset($_POST['submit'])){
    $prefix = $_POST['prefix'];
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $university = $_POST['university'];

    $sql = "INSERT INTO authors (prefix, first_name, last_name, email, phone, university)
            VALUES ('$prefix','$first_name','$last_name','$email','$phone','$university')";

    if(mysqli_query($conn,$sql)){
        header("Location: index.php");
    }else{
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<h2>เพิ่มข้อมูลผู้เขียน</h2>

<form method="POST">
    คำนำหน้า: <input type="text" name="prefix" required><br><br>
    ชื่อ: <input type="text" name="first_name" required><br><br>
    นามสกุล: <input type="text" name="last_name" required><br><br>
    อีเมล: <input type="email" name="email" required><br><br>
    โทรศัพท์: <input type="text" name="phone"><br><br>
    มหาวิทยาลัย: <input type="text" name="university"><br><br>
    <button type="submit" name="submit">บันทึก</button>
</form>

<a href="index.php">กลับหน้าหลัก</a>
</body>
</html>
