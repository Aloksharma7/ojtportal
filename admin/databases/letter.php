<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);


include '../databases/conn.php';
$conn = getconn();

// Function to generate certificate
function generateCertificate($id, $symbol, $name, $image_template_path, $font_path, $output_dir) {
    $font = realpath($font_path);
    if (!file_exists($font)) {
        die("Font file not found: $font");
    }
    $image = imagecreatefromjpeg($image_template_path);
    if (!$image) {
        die("Failed to load image template: $image_template_path");
    }
    $color = imagecolorallocate($image, 19, 21, 22);

    imagettftext($image, 25, 0, 200, 890, $color, $font, $name);
    imagettftext($image, 25, 0, 600, 890, $color, $font, $symbol);
    imagettftext($image, 25, 0, 900, 890, $color, $font, $id);

    $file = time() . '_' . $id;
    $file_path = $output_dir . $file . ".jpg";
    if (!imagejpeg($image, $file_path)) {
        die("Failed to save image to file: $file_path");
    }
    imagedestroy($image);

    return $file_path;
}

if (isset($_POST['id'])) {
    // Individual approval
    $id = $_POST['id'];
    $symbol = $_POST['symbol'];
    $name = $_POST['name'];
    $sql = "UPDATE students SET Certificate='1' WHERE Reg_No='$id'";

    // Paths
    $image_template_path = "../certificates/Certificate_Template.jpg";
    $font_path = "./AGENCYR.TTF";
    $output_dir = "../certificates/";

    // Generate Certificate
    $file_path = generateCertificate($id, $symbol, $name, $image_template_path, $font_path, $output_dir);
    $file_path_pdf = $output_dir . time() . '_' . $id . ".pdf";

    require('fpdf.php');
    $pdf = new FPDF();
    $pdf->AddPage();
    $pdf->Image($file_path, 0, 0, 210, 270);
    $pdf->Output($file_path_pdf, "F");

    // Execute sql file
    $conn->query($sql);

    // Output the PDF to the browser
    header('Content-Type: application/pdf');
    header('Content-Disposition: inline; filename="' . basename($file_path_pdf) . '"');
    header('Content-Transfer-Encoding: binary');
    header('Accept-Ranges: bytes');
    @readfile($file_path_pdf);

    // Delete the temporary files
    unlink($file_path);
    unlink($file_path_pdf);

} elseif (isset($_POST['approve_all'])) {
    // Bulk approval
  // Get search, batch, and class parameters from GET request
$search = isset($_POST['search']) ? $conn->real_escape_string($_POST['search']) : '';
$Batch = isset($_POST['Batch']) ? $conn->real_escape_string($_POST['Batch']) : '';
$class = isset($_POST['class']) ? $conn->real_escape_string($_POST['class']) : '';

// Filter query with search, batch, and class
$search_query = "WHERE Certificate='0'";
if ($search) {
    $search_query .= " AND (Full_Name LIKE '%$search%' OR Reg_No LIKE '%$search%' OR Symbol_No LIKE '%$search%' OR Email LIKE '%$search%' OR Org_Name LIKE '%$search%')";
}
if ($Batch) {
    $search_query .= " AND Batch='$Batch'";
}
if ($class) {
    $search_query .= " AND Class='$class'";
}

// Pagination parameters
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$items_per_page = 10; // Adjust as necessary
$offset = ($page - 1) * $items_per_page;

// Query to fetch filtered records with pagination
$sql = "SELECT * FROM students $search_query LIMIT $items_per_page OFFSET $offset";
$result = $conn->query($sql);

    if ($result->num_rows > 0) {
        require_once('fpdf.php');
        $pdf = new FPDF();

        // Paths
        $image_template_path = "../certificates/Certificate_Template.jpg";
        $font_path = "./AGENCYR.TTF";
        $output_dir = "../certificates/";

        // Loop through each record and generate PDFs
        while ($row = $result->fetch_assoc()) {
            $id = $row['Reg_No'];
            $symbol = $row['Symbol_No'];
            $name = $row['Full_Name'];

            // Generating Image of Certificate
            $file_path = generateCertificate($id, $symbol, $name, $image_template_path, $font_path, $output_dir);
            
            $pdf->AddPage();
            $pdf->Image($file_path, 0, 0, 210, 270);
            unlink($file_path); // Delete the image file after adding it to the PDF
        }

        // Output the merged PDF file
        $merged_file_path = "../certificates/merged_" . time(). ".pdf";
        $pdf->Output($merged_file_path, "F");

        // Update all records matching the search criteria
        $sql_update = "UPDATE students SET Certificate='1' $search_query";
        $conn->query($sql_update);
        // if (!$conn->query($sql_update)) {
        //     echo "Error updating records: " . $conn->error;
        // }

        // Output the merged PDF file to the browser
        header('Content-Type: application/pdf');
        header('Content-Disposition: inline; filename="' . basename($merged_file_path) . '"');
        header('Content-Transfer-Encoding: binary');
        header('Accept-Ranges: bytes');
        @readfile($merged_file_path);

        // Delete the temporary merged PDF file
        unlink($merged_file_path);

        
    } else {
        echo "No records found to approve.";
    }
}

$conn->close();
?>
