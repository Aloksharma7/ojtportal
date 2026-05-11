<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Navigation Bar with Search Box</title>
    <!-- CSS -->
    <link rel="stylesheet" href="../css/showDetail.css" />
    <link rel="stylesheet" href="../css/toast.css" />
    <!-- Unicons CSS -->
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.0/css/line.css" />
    <script src="../JS/toast.js" defer></script>
</head>
<body>
    <!-- Nav Bar -->
    <?php include '../component/navbar.php' ?>

    <ul class="notifications"></ul>
    <div class="container">
        <div class="button-container">
            <form method="POST" action="../databases/request_change.php">
                <input type="hidden" name="registration" value="<?php echo htmlspecialchars($_POST['registration']); ?>" />
                <input type="hidden" name="symbol" value="<?php echo htmlspecialchars($_POST['symbol']); ?>" />
                <input type="hidden" name="email" value="<?php echo htmlspecialchars($_POST['email']); ?>" />
                <button type="submit" class="button">Request Change</button>
            </form>
        </div>
        <table>
            <tr><th class="title" colspan="2">Details</th></tr>
            <?php
            require_once '../databases/conn.php';
            $conn = getconn();

            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $registration_no = $_POST['registration'];
                $symbol_no = $_POST['symbol'];
                $email = $_POST['email'];

                // Matching data
                $sql = "SELECT * FROM `students` WHERE `Reg_No` = '$registration_no' AND `Symbol_No` = '$symbol_no' AND `Email` = '$email' AND `status`='1'";
                $result = $conn->query($sql);

                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) { 
                        echo "<tr><td>Registration No:</td><td>{$row['Reg_No']}</td></tr>";
                        echo "<tr><td>Symbol No:</td><td>{$row['Symbol_No']}</td></tr>";
                        echo "<tr><td>Full Name:</td><td>{$row['Full_Name']}</td></tr>";
                        echo "<tr><td>Full Name:</td><td>{$row['Class']}</td></tr>";
                        echo "<tr><td>Organization Class:</td><td>{$row['Org_Name']}</td></tr>";
                        echo "<tr><td>Organization Batch:</td><td>{$row['Batch']}</td></tr>";
                        echo "<tr><td>Join Date:</td><td>{$row['Join_Date']}</td></tr>";
                        echo "<tr><td>Email:</td><td>{$row['Email']}</td></tr>";
                        echo "<tr><td>Phone:</td><td>{$row['Phone']}</td></tr>";
                        echo "<tr><td>Organization No:</td><td>{$row['org_No']}</td></tr>";
                        echo "<tr><td colspan='2' >";
                        if ($row['Change_Request'] == 1) {
                            echo "<button class='button' onclick='showEditForm()'>Edit</button>";
                        } else {
                            echo "<button class='button' disabled>Edit</button>";
                        }
                        echo "</td></tr>";

                        // Edit form
                        echo "<div class='form-popup' id='editForm'>";
                        echo "<form method='POST' action='../databases/update.php' class='form-container'>";
                        echo "<input type='hidden' name='Reg_No' value='{$row['Reg_No']}' />";
                        echo "<h1>Edit Details</h1>";
                        echo "<div class='input-control'><label for='Reg_No'>Registration No.:</label>";
                        echo "<input type='number' id='Reg_No' name='Reg_No' value='{$row['Reg_No']}' /></div>";
                        echo "<div class='input-control'><label for='Symbol_No'>Symbol No.:</label>";
                        echo "<input type='number' id='Symbol_No' name='Symbol_No' value='{$row['Symbol_No']}' /></div>";
                        echo "<div class='input-control'><label for='Full_Name'>Full Name:</label>";
                        echo "<input type='text' id='Full_Name' name='Full_Name' value='{$row['Full_Name']}' /></div>";
                        echo "<div class='input-control'><label for='std'>Class:</label>";
                        echo "<input type='text' id='std' name='std' value='{$row['Class']}' /></div>";
                        echo "<div class='input-control'><label for='Org_Name'>Organization Name:</label>";
                        echo "<input type='text' id='Org_Name' name='Org_Name' value='{$row['Org_Name']}' /></div>";
                        echo "<div class='input-control'><label for='Join_Date'>Join Date:</label>";
                        echo "<input type='date' id='Join_Date' name='Join_Date' value='{$row['Join_Date']}' /></div>";
                        echo "<div class='input-control'><label for='Email'>Email:</label>";
                        echo "<input type='email' id='Email' name='Email' value='{$row['Email']}' /></div>";
                        echo "<div class='input-control'><label for='Phone'>Phone:</label>";
                        echo "<input type='number' id='Phone' name='Phone' value='{$row['Phone']}' /></div>";
                        echo "<div class='input-control'><label for='org_No'>Organization No:</label>";
                        echo "<input type='number' id='org_No' name='org_No' value='{$row['org_No']}' /></div>";
                        echo "<div class='buttons'>";
                        echo "<button type='submit' class='button'>Update</button>";
                        echo "<button type='button' class='button close-btn' onclick='closeEditForm()'>Close</button> </div>";
                        echo "</form>";
                        echo "</div>";
                    }
                } else {
                    echo "<tr><td colspan='2'>No matching records found or not approved.</td></tr>";
                }
            }
            ?>
        </table>
    </div>
    <div class="overlay" id="overlay"></div>
    <script>
        function showEditForm() {
            document.getElementById('editForm').style.display = 'block';
            document.getElementById('overlay').style.display = 'block';
        }

        function closeEditForm() {
            document.getElementById('editForm').style.display = 'none';
            document.getElementById('overlay').style.display = 'none';
        }
    </script>
</body>
</html>
