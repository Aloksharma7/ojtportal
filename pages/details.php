<!DOCTYPE html>
<!-- Coding by CodingLab | www.codinglabweb.com-->
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Navigation Bar with Search Box</title>
    <!-- CSS -->
    <link rel="stylesheet" href="../css/details.css" />
    <!-- Unicons CSS -->
    <link
      rel="stylesheet"
      href="https://unicons.iconscout.com/release/v4.0.0/css/line.css"
    />
    <script src="../JS/details.js" defer></script>
  </head>
  <body>
    <!-- Nav Bar -->
  <?php include '../component/navbar.php' ?>



       <!-- Form  -->

       <div class="container">
        <form id="form" action="../pages/showDetail.php" method="POST">
          <h1>View Details</h1>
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
            <label for="email">Email</label>
            <input id="email" name="email" type="text" />
            <div class="error"></div>
          </div>
          <button type="submit">View</button>
        </form>
      </div>
</body>
</html>
