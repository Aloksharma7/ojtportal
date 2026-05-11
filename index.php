<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Navigation Bar with Search Box</title>
    <!-- CSS -->
    <link rel="stylesheet" href="css/style.css" />
    <link rel="stylesheet" href="css/toast.css" />
    <!-- Unicons css -->
    <link
      rel="stylesheet"
      href="https://unicons.iconscout.com/release/v4.0.0/css/line.css"
    />
    <script src="js/script.js" defer></script>
    <script src="js/toast.js" defer></script>
  </head>
  <body>

  <nav class="nav">
        <i class="uil uil-bars navOpenBtn"></i>
        <a href="./"><img src="./images/logo.png" width="320px" height="auto" /></a>
        <!-- <a href="./" class="logo">Shree Durga Secondary School</a> -->
        <ul class="nav-links">
            <i class="uil uil-times navCloseBtn"></i>
            <li><a href="./">Register</a></li>
            <li><a href="./pages/details.php">View Details</a></li>
        </ul>
        <i id="searchIcon"></i>
    </nav>
    <!-- Form  -->
    <ul class="notifications"></ul>

    <div class="container">
      <form id="form" action="./databases/index_form_handler.php" method="POST">
        <h1>Registration</h1>
        <div class="input-control">
          <label for="registration">Registration No.</label>
          <input id="registration" name="registration" type="number" />
          <div class="error"></div>
        </div>
        <div class="input-control">
          <label for="symbol">Symbol No.</label>
          <input id="symbol" name="symbol" type="number" />
          <div class="error"></div>
        </div>
        <div class="input-control">
          <label for="username">Full name</label>
          <input id="username" name="username" type="text" />
          <div class="error"></div>
        </div>

        <div class="input-control">
          <label for="orgName">Organization Name</label>
          <input id="orgName" name="orgName" type="text" />
          <div class="error"></div>
        </div>
        <div class="input-control">
          <label for="joinDate">Join Date</label>
          <input id="joinDate" name="joinDate" type="Date" />
          <div class="error"></div>
        </div>
        <div class="input-control">
          <label for="class">Class</label>
          <!-- <input id="class" name="class" type="number" /> -->
          <select name="std" id="std">
            <option value="12">Class 12</option>
            <option value="11">Class 11</option>
            <option value="10">Class 10</option>
            <option value="9">Class 9</option>
          </select>
          <div class="error"></div>
        </div>
        <div class="input-control">
          <label for="phone">Phone No.</label>
          <input id="phone" name="phone" type="number" />
          <div class="error"></div>
        </div>
        <div class="input-control">
          <label for="org_no">Organization Phone no.</label>
          <input id="org_no" name="org_no" type="number" />
          <div class="error"></div>
        </div>
        <div class="input-control">
          <label for="email">Email</label>
          <input id="email" name="email" type="text" />
          <div class="error"></div>
        </div>
        <button type="submit">Register</button>
      </form>
    </div>
  </body>
</html>
