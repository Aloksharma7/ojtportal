<?php
session_start();

// Check if the user is logged in
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: ./index.php");
    exit;
}
?>


<!DOCTYPE html>
<!-- Website - www.codingnepalweb.com -->
<html lang="en" dir="ltr">
  <head>
    <meta charset="UTF-8" />
    <title>Responsiive Admin Dashboard | CodingLab</title>
    <link rel="stylesheet" href="css/dashboard.css" />
    <!-- Boxicons CDN Link -->
    <link href="https://unpkg.com/boxicons@2.0.7/css/boxicons.min.css" rel="stylesheet" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  </head>
  <body>
    <div class="sidebar">
      <div class="logo-details">
        <i class="bx bxl-c-plus-plus"></i>
        <span class="logo_name">Durga School</span>
      </div>
      <ul class="nav-links">
        <li>
          <a href="./" class="active">
            <i class="bx bx-grid-alt"></i>
            <span class="links_name">Dashboard</span>
          </a>
        </li>
        <li>
          <a href="./pages/register.php">
            <i class="bx bx-user"></i>
            <span class="links_name">Register</span>
          </a>
        </li>
        <li>
          <a href="./pages/change.php">
            <i class="bx bx-list-ul"></i>
            <span class="links_name">Change Request</span>
          </a>
        </li>
        <li>
          <a href="./pages/letterPad.php">
            <i class="bx bx-book-alt"></i>
            <span class="links_name">Letter Pad</span>
          </a>
        </li>
        <li>
          <a href="./pages/studentDetails.php">
            <i class="bx bx-group"></i>
            <span class="links_name">Student Details</span>
          </a>
        </li>
        <!-- <li>
          <a href="#">
            <i class="bx bx-coin-stack"></i>
            <span class="links_name">Stock</span>
          </a>
        </li>
        <li>
          <a href="#">
            <i class="bx bx-box"></i>
            <span class="links_name">Total order</span>
          </a>
        </li>
        <li>
          <a href="#">
            <i class="bx bx-pie-chart-alt-2 "></i>
            <span class="links_name">Team</span>
          </a>
        </li>
        <li>
          <a href="#">
            <i class="bx bx-message"></i>
            <span class="links_name">Messages</span>
          </a>
        </li>
        <li>
          <a href="#">
            <i class="bx bx-heart"></i>
            <span class="links_name">Favrorites</span>
          </a>
        </li>
        <li>
          <a href="#">
            <i class="bx bx-cog"></i>
            <span class="links_name">Setting</span>
          </a>
        </li> -->
        <li class="log_out">
          <a href="./pages/logout.php">
            <i class="bx bx-log-out"></i>
            <span class="links_name">Log out</span>
          </a>
        </li>
      </ul>
    </div>
    <section class="home-section">
      <nav>
        <div class="sidebar-button">
          <i class="bx bx-menu sidebarBtn"></i>
          <span class="dashboard">Dashboard</span>
        </div>
        <!-- <div class="search-box">
          <input type="text" placeholder="Search..." />
          <i class="bx bx-search"></i>
        </div> -->
        <div class="profile-details">
          <img src="images/mukesh_yadav.jpeg" alt="" />
          <span class="admin_name">Admin</span>
          <i class="bx bx-chevron-down"></i>
        </div>
      </nav>

      <?php 
              include '../databases/conn.php';
              $conn = getconn();

              $sql = "SELECT * FROM students";
              $result = $conn->query($sql);
              $Total_Students = $result->num_rows;

              $sql = "SELECT * FROM students WHERE status='0'";
              $result = $conn->query($sql);
              $Pending_Registers = $result->num_rows;

              $sql = "SELECT * FROM students WHERE Change_Request='2'";
              $result = $conn->query($sql);
              $Change_Request = $result->num_rows;

              $sql = "SELECT * FROM students WHERE Certificate='1'";
              $result = $conn->query($sql);
              $Certificates = $result->num_rows;

      ?>

      <div class="home-content">
        <div class="overview-boxes">
          <div class="box">
            <div class="right-side">
              <div class="box-topic">Total Students</div>
              <div class="number"><?php echo $Total_Students ?></div>
              <!-- <div class="indicator">
                <i class="bx bx-up-arrow-alt"></i>
                <span class="text">Up from yesterday</span>
              </div> -->
            </div>
            <i class="bx bx-user cart"></i>
          </div>
          <div class="box">
            <div class="right-side">
              <div class="box-topic">Pending Registers</div>
              <div class="number"><?php echo $Pending_Registers ?></div>
              <!-- <div class="indicator">
                <i class="bx bx-up-arrow-alt"></i>
                <span class="text">Up from yesterday</span>
              </div> -->
            </div>
            <i class="bx bx-list-check cart two"></i>
          </div>
          <div class="box">
            <div class="right-side">
              <div class="box-topic">Request Changes</div>
              <div class="number"><?php echo $Change_Request ?></div>
              <!-- <div class="indicator">
                <i class="bx bx-up-arrow-alt"></i>
                <span class="text">Up from yesterday</span>
              </div> -->
            </div>
            <i class="bx bx-edit cart three"></i>
          </div>
          <div class="box">
            <div class="right-side">
              <div class="box-topic">Total Letter Pad</div>
              <div class="number"><?php echo $Certificates ?></div>
              <!-- <div class="indicator">
                <i class="bx bx-down-arrow-alt down"></i>
                <span class="text">Down From Today</span>
              </div> -->
            </div>
            <i class="bx bx-book-alt cart four"></i>
          </div>
          
        </div>

        <div class="sales-boxes">
          <div class="recent-sales box">
            <div class="title">Recent Registers Requests</div>
            <div class="sales-details">
            <?php 
              include_once '../Databases/conn.php';
              $conn = getconn();

              // Fetch records with pagination and search
              $sql = "SELECT * FROM `students` WHERE status='0' ORDER BY Entry_Date DESC LIMIT 15";
              $result = $conn->query($sql);

              if ($result->num_rows > 0) {
                $rows = $result->fetch_all(MYSQLI_ASSOC);


                echo '<ul class="details">';
                echo '  <li class="topic">Name</li>'; 
                foreach ($rows as $row) {
                    echo '<li><a href="#">' . $row["Full_Name"] . '</a></li>';
                }
                echo '</ul>';

                echo '<ul class="details">';
                echo '  <li class="topic">Registration No.</li>';
                foreach ($rows as $row) {
                    echo '<li><a href="#">' . $row["Reg_No"] . '</a></li>';
                }
                echo '</ul>';
                
                echo '<ul class="details">';
                echo '<li class="topic">Symbol No.</li>';
                foreach ($rows as $row) {
                    echo '<li><a href="#">' . $row["Symbol_No"] . '</a></li>';
                }
                echo '</ul>';
                
                echo '<ul class="details">';
                echo '<li class="topic">Organization Name</li>';
                foreach ($rows as $row) {
                    echo '<li><a href="#">' . $row["Org_Name"] . '</a></li>';
                }
                echo '</ul>'; }
                else {
                  echo "No recent Registers found.";
              }
              $conn->close();
              ?>
              
            </div>
            <div class="button">
              <a href="./pages/register.php">See All</a>
            </div>
          </div>
          <div class="top-sales box">
            <div class="title">Change Request</div>
            <ul class="top-sales-details">
              
                <?php 
              include_once '../databases/conn.php';
              $conn = getconn();

              // Fetch records with pagination and search
              $sql = "SELECT * FROM `students` WHERE Change_Request='2' ORDER BY Entry_Date DESC LIMIT 15";
              $result = $conn->query($sql);

              if ($result->num_rows > 0) {
                $rows = $result->fetch_all(MYSQLI_ASSOC);
                foreach ($rows as $row) {
                    echo '<li>
                    <a href="#"><span class="product">' . $row["Full_Name"] . '</span></a>
                    <span class="price">' . $row["Entry_Date"] . '</span></li>';
                }}
                else {
                  echo "No recent Registers found.";
              }
              $conn->close();
                ?>
            </ul>
            <div class="button">
            <a href="./pages/change.php">See All</a>
          </div>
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
