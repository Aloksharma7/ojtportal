<?php
include '../databases/conn.php';
$conn = getconn();

if (isset($_POST['id'])) {
    // Individual approval
    $id = $_POST['id'];
    $sql = "UPDATE students SET Certificate='0' WHERE Reg_No='$id'";
}
//  elseif (isset($_POST['approve_all'])) {
//     // Bulk approval
//     // Pagination and search logic
//     $search = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';
//     $search_query = $search ? "AND (Full_Name LIKE '%$search%' OR Reg_No LIKE '%$search%' OR Symbol_No LIKE '%$search%' OR Email LIKE '%$search%' OR Org_Name LIKE '%$search%')" : '';

//     // Update all records matching the search criteria
//     $sql = "UPDATE students SET status='1' WHERE status='0' $search_query";
// }

if ($conn->query($sql) === TRUE) {
    // Redirect back to the register page with pagination and search parameters
    $page_param = isset($_GET['page']) ? '?page=' . $_GET['page'] : '';
    $search_param = isset($_GET['search']) ? '&search=' . $_GET['search'] : '';
    $redirect_url = '../pages/letterPad.php?search='.$_POST['id'] . $page_param . $search_param;
    header("Location: $redirect_url");
    exit;
} else {
    echo "Error updating record: " . $conn->error;
}
$conn->close();
?>
