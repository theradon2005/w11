<!DOCTYPE html>
<html>
<head>
    <title>Author CRUD</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'db.php'; ?>

<h2>รายการผู้เขียนบทความ</h2>
<a href="add.php">+ เพิ่มข้อมูล</a>

<table border="1">
<tr>
    <th>คำนำหน้า</th>
    <th>ชื่อ</th>
    <th>นามสกุล</th>
    <th>อีเมล</th>
    <th>โทรศัพท์</th>
    <th>มหาวิทยาลัย</th>
    <th>จัดการ</th>
</tr>

<?php
$result = mysqli_query($conn,"SELECT * FROM authors");

while($row = mysqli_fetch_assoc($result)){
?>
<tr>
    <td><?= $row['prefix']; ?></td>
    <td><?= $row['first_name']; ?></td>
    <td><?= $row['last_name']; ?></td>
    <td><?= $row['email']; ?></td>
    <td><?= $row['phone']; ?></td>
    <td><?= $row['university']; ?></td>
    <td>
        <a href="edit.php?id=<?= $row['id']; ?>">แก้ไข</a>
        <a href="delete.php?id=<?= $row['id']; ?>">ลบ</a>
    </td>
</tr>
<?php } ?>
</table>
</body>
</html>
