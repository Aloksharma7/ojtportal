<?php
require_once '../databases/conn.php';
$conn = getconn();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $registration_no = $_POST['registration'];
    $symbol_no = $_POST['symbol'];
    $email = $_POST['email'];

    $sql = "UPDATE `students` SET `Change_Request` = 2 WHERE `Reg_No` = '$registration_no' AND `Symbol_No` = '$symbol_no' AND `Email` = '$email'";
    if ($conn->query($sql) === TRUE) {
        // After updating the record, redirect with a form submission
        echo '<form id="redirectForm" method="POST" action="../pages/showDetail.php?status=success_requested">';
        echo '<input type="hidden" name="registration" value="'.htmlspecialchars($registration_no).'">';
        echo '<input type="hidden" name="symbol" value="'.htmlspecialchars($symbol_no).'">';
        echo '<input type="hidden" name="email" value="'.htmlspecialchars($email).'">';
        echo '</form>';
        echo '<script type="text/javascript">document.getElementById("redirectForm").submit();</script>';
    } else {
        echo "Error updating record: " . $conn->error;
    }

    $conn->close();
}
?>
