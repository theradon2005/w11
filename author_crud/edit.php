<!DOCTYPE html>
<html>
<head>
    <title>Author CRUD</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php
include 'db.php';

$id = $_GET['id'];
$result = mysqli_query($conn,"SELECT * FROM authors WHERE id=$id");
$row = mysqli_fetch_assoc($result);

if(isset($_POST['update'])){
    $prefix = $_POST['prefix'];
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $university = $_POST['university'];

    $sql = "UPDATE authors SET
            prefix='$prefix',
            first_name='$first_name',
            last_name='$last_name',
            email='$email',
            phone='$phone',
            university='$university'
            WHERE id=$id";

    if(mysqli_query($conn,$sql)){
        header("Location: index.php");
    }else{
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<h2>แก้ไขข้อมูล</h2>

<form method="POST">
    คำนำหน้า: <input type="text" name="prefix" value="<?= $row['prefix']; ?>" required><br><br>
    ชื่อ: <input type="text" name="first_name" value="<?= $row['first_name']; ?>" required><br><br>
    นามสกุล: <input type="text" name="last_name" value="<?= $row['last_name']; ?>" required><br><br>
    อีเมล: <input type="email" name="email" value="<?= $row['email']; ?>" required><br><br>
    โทรศัพท์: <input type="text" name="phone" value="<?= $row['phone']; ?>"><br><br>
    มหาวิทยาลัย: <input type="text" name="university" value="<?= $row['university']; ?>"><br><br>
    <button type="submit" name="update">อัปเดต</button>
</form>

<a href="index.php">กลับหน้าหลัก</a>
</body>
</html>
