<?php
require_once '../databases/conn.php';
$conn = getconn();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $reg_no = $_POST['Reg_No'];
    $symbol_no = $_POST['Symbol_No'];
    $full_name = $_POST['Full_Name'];
    $org_name = $_POST['Org_Name'];
    $join_date = $_POST['Join_Date'];
    $email = $_POST['Email'];
    $phone = $_POST['Phone'];
    $org_No = $_POST['org_No'];

    // Update the database
    $sql = "UPDATE `students` SET 
            `Symbol_No` = '$symbol_no',
            `Full_Name` = '$full_name',
            `Org_Name` = '$org_name',
            `Join_Date` = '$join_date',
            `Email` = '$email',
            `Phone` = '$phone',
            `org_No` = '$org_No',
            `Change_Request` = 0
            WHERE `Reg_No` = '$reg_no'";

    if ($conn->query($sql) === TRUE) {
        echo "Record updated successfully";
        // Redirect back to details page with the POST data
        echo '<form id="redirectForm" method="POST" action="../pages/showDetail.php?status=success_update">';
        echo '<input type="hidden" name="registration" value="'.htmlspecialchars($reg_no).'">';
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
