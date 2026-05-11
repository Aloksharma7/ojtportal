<?php
require_once 'conn.php';
$conn = getconn();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $registration_no = $_POST['registration'];
    $symbol_no = $_POST['symbol'];
    $full_name = $_POST['username'];
    $org_name = $_POST['orgName'];
    $join_data = $_POST['joinDate'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $org_no = $_POST['org_no'];
    $std = $_POST['std'];
    $batch = date('Y')-1;


    // Validation for Duplication

    $Getsql = "SELECT * FROM students";
    $result = $conn->query($Getsql);
    $duplicate=0;

    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) { 
           if($registration_no == $row['Reg_No'] || $symbol_no == $row['Symbol_No'] ){
           $duplicate = 1;
           }
        }}

    if($duplicate == 0){
        // Inserting Data into Tables
    $sql="INSERT INTO `students`(`Reg_No`, `Symbol_No`, `Full_Name`,`Class`, `Batch`, `Org_Name`, `Join_Date`, `Email`,`Phone` , `org_no`) VALUES ('$registration_no','$symbol_no','$full_name','$std','$batch','$org_name','$join_data','$email','$phone','$org_no')";
    

    if ($conn->query($sql) === TRUE) {
       header("Location: ../?status=success");
    //    echo "success";
       
    } else {
       header("Location: ../?status=error");
    //    echo "error";
    }}
    else{
        header("Location: ../?status=error");
        // echo "duplicate";
    }
}

?>