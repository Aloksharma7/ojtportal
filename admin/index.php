<?php
session_start();

if(isset($_POST['username']) && isset($_POST['email']) && isset($_POST['password'])) {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    if($username === "Durga1947" && $email === "DurgaSchool@gmail.com" && $password === "DurgaSchool1947") {
        $_SESSION['loggedin'] = true;
        $_SESSION['username'] = $username;
        header("Location: ./dashboard.php");
        exit;
    } else {
        $error = "Invalid credentials";
    }
}
?>



<!DOCTYPE html>
<!-- Website - www.codingnepalweb.com -->
<html lang="en" dir="ltr">
  <head>
    <meta charset="UTF-8" />
    <title>Responsiive Admin Dashboard | CodingLab</title>
    <link rel="stylesheet" href="css/style.css" />
    <!-- Boxicons CDN Link -->
    <link
      href="https://unpkg.com/boxicons@2.0.7/css/boxicons.min.css"
      rel="stylesheet"
    />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  </head>
  <body>
    <section class="home-section">
      <div class="home-content">
        <div class="sales-boxes">
          <div class="recent-sales box">
            <div class="title">Login Admin</div>
            <div class="sales-details">
              <form id="form" action="./index.php" method="post">
                <div class="input-control">
                  <label for="username">UserName</label>
                  <input id="usename" name="username" type="text"  required/>
                  <div class="error"></div>
                </div>
                <div class="input-control">
                  <label for="email">Email</label>
                  <input id="email" name="email" type="email" required />
                  <div class="error"></div>
                </div>
                <div class="input-control">
                  <label for="password">Password</label>
                  <input id="password" name="password" type="password" required />
                  <div class="error"></div>
                </div>
            </div>
            <div class="button">
              <button>Login</button>
            </div>
              </form>
          </div>
        </div>
      </div>
    </section>
  </body>
</html>

<?php

// if(isset($_POST['username']) && isset($_POST['email']) && isset($_POST['password'])){

//     $username = $_POST['username'];
//     $email = $_POST['email'];
//     $password = $_POST['password'];

//     if($username === "Durga1947" && $email === "DurgaSchool@gmail.com" && $password === "DurgaSchool1947"){
//         header("location: ./dashboard.php");
//       }else{
//         header("location: ./index.php");
//     }
// }

?>
