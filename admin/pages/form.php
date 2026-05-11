<?php
session_start();

// Check if the user is logged in
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: ../index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form</title>
    <link rel="stylesheet" href="../css/form.css">
</head>
<body>
    

<div class="container">
      <form id="form" action="../databases/form_handler.php" method="POST">
        <h1>Letter Pad Format</h1>
        <div class="input-control">
          <label for="subject">Class</label>
          <!-- <input id="subject" name="subject" type="text" /> -->
           <select name="class" id="class" >
            <option value="9">class 9</option>
            <option value="10">class 10</option>
            <option value="11">class 11</option>
            <option value="12">class 12</option>
           </select>
          <div class="error"></div>
        </div>
        <div class="input-control">
          <label for="subject">Subject</label>
          <input id="subject" name="subject" type="text" />
          <div class="error"></div>
        </div>
        <div class="input-control">
          <label for="symbol">Content</label>
          <!-- <input id="symbol" name="symbol" type="number" /> -->
          <textarea name="content" id="content" rows='10'></textarea>
          <div class="error"></div>
        </div>
        <button type="submit">Update</button>
      </form>
    </div>
    </body>
</html>