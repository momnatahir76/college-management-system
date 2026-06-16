<?php
// edit_teacher.php
session_start();
include '../db_connect.php';

$id = $_GET['id'];
$res = mysqli_query($conn, "SELECT * FROM teachers WHERE id = '$id'");
$data = mysqli_fetch_assoc($res);

if(isset($_POST['update_btn'])){
    $name = $_POST['full_name'];
    $dept = $_POST['department'];
    
    $update = "UPDATE teachers SET full_name='$name', department='$dept' WHERE id='$id'";
    if(mysqli_query($conn, $update)){
        header("Location: manage_teachers.php?msg=updated");
    }
}
?>
<!-- Yahan manage_teachers wala hi form copy karein bas values mein $data['full_name'] likh dein -->
<form method="POST">
    <input type="text" name="full_name" value="<?php echo $data['full_name']; ?>">
    <button name="update_btn">Update</button>
</form>