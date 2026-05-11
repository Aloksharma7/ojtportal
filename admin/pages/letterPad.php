<?php
session_start();

// Check if the user is logged in
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: ../index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
  <meta charset="UTF-8">
  <title>Responsive Admin Dashboard | CodingLab</title>
  <link rel="stylesheet" href="../css/letterPad.css">
  <link href="https://unpkg.com/boxicons@2.0.7/css/boxicons.min.css" rel="stylesheet">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    .search-box {
        display: flex;
        align-items: center;
    }
    .search-box form {
        display: flex;
        align-items: center;
    }
    .search-box input[type="text"],
    .search-box select {
        padding: 10px;
        margin: 5px;
        border: 1px solid #ccc;
        border-radius: 5px;
    }
    .search-box button {
        padding: 10px 15px;
        margin: 10px;
        background-color: #5cb85c;
        border: none;
        border-radius: 5px;
        color: white;
        cursor: pointer;
    }
  </style>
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
      <li><a href="../pages/letterPad.php" class="active"><i class="bx bx-book-alt"></i><span class="links_name">Letter Pad</span></a></li>
      <li><a href="../pages/studentDetails.php"><i class="bx bx-group"></i><span class="links_name">Student Details</span></a></li>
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
        <form method="GET" action="../pages/letterPad.php" style="height:100%;">
          <input type="text" name="search" placeholder="Search......">
          <select name="Batch">
            <option value="">Select Batch</option>
            <?php
              $currentYear = date("Y");
              for ($i = $currentYear; $i >= $currentYear - 6; $i--) {
                  echo "<option value='$i'>$i</option>";
              }
            ?>
          </select>
          <select name="class">
            <option value="">Select Class</option>
            <option value="12">Class 12</option>
            <option value="11">Class 11</option>
            <option value="10">Class 10</option>
            <option value="9">Class 9</option>
            <!-- Add more classes as needed -->
          </select>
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
          <div class="title">LetterPads Request</div>
          <div class="sales-details">
            <?php 
              include '../databases/conn.php';
              $conn = getconn();

              // Pagination logic
              $limit = 15; // Number of records per page
              $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
              $offset = ($page - 1) * $limit;

              // Search logic
              $search = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';
              $Batch = isset($_GET['Batch']) ? $conn->real_escape_string($_GET['Batch']) : '';
              $class = isset($_GET['class']) ? $conn->real_escape_string($_GET['class']) : '';
              
              $search_query = "WHERE Certificate='0'";
              if ($search) {
                  $search_query .= " AND (Full_Name LIKE '%$search%' OR Reg_No LIKE '%$search%' OR Symbol_No LIKE '%$search%' OR Email LIKE '%$search%' OR Org_Name LIKE '%$search%'OR Org_No LIKE '%$search%'OR Phone LIKE '%$search%')";
              }
              if ($Batch) {
                  $search_query .= " AND Batch LIKE '%$Batch%'";
              }
              if ($class) {
                  $search_query .= " AND Class LIKE '%$class%'";
              }

              // Count total records
              $total_result = $conn->query("SELECT COUNT(*) AS total FROM students $search_query");
              $total_records = $total_result->fetch_assoc()['total'];
              $total_pages = ceil($total_records / $limit);

              // Fetch records with pagination and search
              $sql = "SELECT * FROM students $search_query LIMIT $limit OFFSET $offset";
              $result = $conn->query($sql);

              if ($result->num_rows > 0) {
                  $rows = $result->fetch_all(MYSQLI_ASSOC);

                  echo '<ul class="details">';
                  echo '<li class="topic">Date Of Join</li>';
                  foreach ($rows as $row){
                      echo '<li><a href="#">' . $row["Join_Date"] . '</a></li>';
                  }
                  echo '</ul>';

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
                  echo '</ul>';
                  
                  echo '<ul class="details">';
                  echo '<li class="topic">Certificates</li>';
                  foreach ($rows as $row) {
                      echo '<li class="button">
                              <form method="POST" action="../databases/letter.php">
                                <input type="hidden" name="id" value="' . $row["Reg_No"] . '">
                                <input type="hidden" name="symbol" value="' . $row["Symbol_No"] . '">
                                <input type="hidden" name="joinDate" value="' . $row["Join_Date"] . '">
                                <input type="hidden" name="name" value="' . $row["Full_Name"] . '">
                                <input type="hidden" name="org" value="' . $row["Org_Name"] . '">
                                <button type="submit" class="approve-btn">Generate</button>
                              </form>
                            </li>';
                  }
                  echo '</ul>';
              } else {
                  echo "No recent LetterPads found.";
              }
              $conn->close();
            ?>
          </div>
          <div class="button">
            <form method="POST" action="../databases/letter.php">
              <input type="hidden" name="approve_all" value="1">
              <input type="hidden" name="search" value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>">
              <input type="hidden" name="Batch" value="<?php echo htmlspecialchars($_GET['Batch'] ?? ''); ?>">
              <input type="hidden" name="class" value="<?php echo htmlspecialchars($_GET['class'] ?? ''); ?>">
              <input type="hidden" name="page" value="<?php echo htmlspecialchars($_GET['page'] ?? '1'); ?>">
              <button type="submit" class="approve-all-btn">Generate All</button>
            </form>
          </div>
          <div class="pagination">
            <?php
            // Display pagination links
            for ($i = 1; $i <= $total_pages; $i++) {
                echo '<a href="../pages/letterPad.php?page=' . $i . '&search=' . htmlspecialchars($_GET['search'] ?? '') . '&Batch=' . htmlspecialchars($_GET['Batch'] ?? '') . '&class=' . htmlspecialchars($_GET['class'] ?? '') . '">' . $i . '</a> ';
            }
            ?>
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
