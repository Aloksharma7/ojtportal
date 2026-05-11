
<?php
session_start();

// Check if the user is logged in
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: ../index.php");
    exit;
}
?>


<!DOCTYPE html>
<!-- Website - www.codingnepalweb.com -->
<html lang="en" dir="ltr">
<head>
  <meta charset="UTF-8">
  <title>Responsive Admin Dashboard | CodingLab</title>
  <link rel="stylesheet" href="../css/studentsDetails.css">
  <link rel="stylesheet" href="../css/details.css">
  <link href="https://unpkg.com/boxicons@2.0.7/css/boxicons.min.css" rel="stylesheet">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>
  <div class="sidebar">
    <div class="logo-details">
      <i class="bx bxl-c-plus-plus"></i>
      <span class="logo_name">Durga School</span>
    </div>
    <ul class="nav-links">
      <li><a href="../dashboard.php"><i class="bx bx-grid-alt"></i><span class="links_name">Dashboard</span></a></li>
      <li><a href="../pages/register.php" ><i class="bx bx-user"></i><span class="links_name">Register</span></a></li>
      <li><a href="../pages/change.php"><i class="bx bx-list-ul"></i><span class="links_name">Change Request</span></a></li>
      <li><a href="../pages/letterPad.php"><i class="bx bx-book-alt"></i><span class="links_name">Letter Pad</span></a></li>
      <li><a href="../pages/studentDetails.php" class="active"><i class="bx bx-group"></i><span class="links_name">Student Details</span></a></li>
      <li class="log_out"><a href="../pages/logout.php"><i class="bx bx-log-out"></i><span class="links_name">Log out</span></a></li>
    </ul>
  </div>
  <section class="home-section">
    <nav>
      <div class="sidebar-button">
        <i class="bx bx-menu sidebarBtn"></i>
        <span class="dashboard">Dashboard</span>
      </div>
      <div class="search-box">
        <form method="GET" action="../pages/studentDetails.php" style="height:100%;">
          <input type="text" name="search" placeholder="Search...">
          <button type="submit"><i class="bx bx-search"></i></button>
        </form>
      </div>
      <div class="profile-details">
        <img src="../images/mukesh_yadav.jpeg" alt="">
        <span class="admin_name">Admin</span>
        <i class="bx bx-chevron-down"></i>
      </div>
    </nav>

    <div class="home-content">
      <div class="sales-boxes">
        <div class="recent-sales box">
          <!-- <div class="title">Registers Request</div> -->

          <table>
            <tr><th class="title" colspan="2">Details</th></tr>
            <?php
            require_once '../databases/conn.php';
            $conn = getconn();
            $id = $_POST['id'];
             // Matching data
             $sql = "SELECT * FROM `students` WHERE `Reg_No` = '$id' AND `status`='1'";
             $result = $conn->query($sql);

             if ($result->num_rows > 0) {
                 while ($row = $result->fetch_assoc()) { 
                     echo "<tr><td>Registration No:</td><td>{$row['Reg_No']}</td></tr>";
                     echo "<tr><td>Symbol No:</td><td>{$row['Symbol_No']}</td></tr>";
                     echo "<tr><td>Full Name:</td><td>{$row['Full_Name']}</td></tr>";
                     echo "<tr><td>Full Name:</td><td>{$row['Batch']}</td></tr>";
                     echo "<tr><td>Full Name:</td><td>{$row['Class']}</td></tr>";
                     echo "<tr><td>Organization Name:</td><td>{$row['Org_Name']}</td></tr>";
                     echo "<tr><td>Join Date:</td><td>{$row['Join_Date']}</td></tr>";
                     echo "<tr><td>Email:</td><td>{$row['Email']}</td></tr>";
                     echo "<tr><td>Phone:</td><td>{$row['Phone']}</td></tr>";
                     echo "<tr><td>Organization No:</td><td>{$row['org_No']}</td></tr>";
                     echo "<tr><td colspan='2' >";
                     echo "<tr><td><a href='../Pages/StudentDetails.php'>Go back </a></td></tr>";


                 }} ?>
                  </table>

        </div>
      </div>
    </div>
  </section>




  <script>
    let sidebar = document.querySelector(".sidebar");
    let sidebarBtn = document.querySelector(".sidebarBtn");
    sidebarBtn.onclick = function () {
      sidebar.classList.toggle("active");
      if (sidebar.classList.contains("active")) {
        sidebarBtn.classList.replace("bx-menu", "bx-menu-alt-right");
      } else sidebarBtn.classList.replace("bx-menu-alt-right", "bx-menu");
    };
  </script>
</body>
</html>