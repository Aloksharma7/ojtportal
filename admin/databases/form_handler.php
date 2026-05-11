<?php
include '../databases/conn.php';
$conn = getconn();



    $subject = $_POST['subject'];
    $class = $_POST['class'];
    $content = $_POST['content'];
    $sql = "INSERT INTO `student_letter`(`Subject`, `Class`, `Content`) VALUES ('$subject','$class','$content')";

    
if ($conn->query($sql) === TRUE) {
    $redirect_url = "../pages/form.php";
    header("Location: $redirect_url");
}



$conn->close();
?>
