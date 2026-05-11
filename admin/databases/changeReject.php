<?php
include '../databases/conn.php';
$conn = getconn();

if (isset($_POST['id'])) {
    // Individual approval
    $id = $_POST['id'];
    $sql = "UPDATE students SET Change_Request='0' WHERE Reg_No='$id'";
} 
// elseif (isset($_POST['approve_all'])) {
//     // Bulk approval
//     $sql = "UPDATE students SET Change_Request='1' AND status='1' WHERE Change_Request='2'";
// }

if ($conn->query($sql) === TRUE) {
    header('Location: ../pages/change.php'); // Redirect back to the register page
    exit;
} else {
    echo "Error updating record: " . $conn->error;
}
$conn->close();
?>
